<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentPayment;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    // Pending delivery notes to be invoiced
    public function pendingInvoice(): JsonResponse
    {
        // 1. Build a SINGLE query with all necessary filters
        $baseQuery = Document::forActiveCompany()
            ->whereHas('documentType', function ($q) {
                $q->where('code', 'DLV'); // Must be a Delivery Note (Albarán)
            })
            ->whereHas('status', function ($q) {
                $q->where('key', 'delivered'); // Related status must be 'delivered'
            })
            ->where('operation', 'sale'); // Must be a sale operation

        // 2. Extract total and count by cloning the base query
        // (Using clone so sum() doesn't consume the query before calling count())
        $totalAmount = (clone $baseQuery)->sum('total');
        $count = (clone $baseQuery)->count();

        // 3. Return the response
        return response()->json([
            'count' => $count,
            'total_amount' => (float) $totalAmount,
        ]);
    }

    public function monthlyPayments(): JsonResponse
    {
        $paymentsByMonth = DocumentPayment::forActiveCompany()
            ->monthlySummary()
            ->get();

        return response()->json([
            'payment_monthly' => $paymentsByMonth,
        ]);
    }

    // public function pendingAmount(): JsonResponse
    // {
    //     // 1. Consultamos los documentos en deuda y le pedimos a Laravel que
    //     // SUME matemáticamente la columna 'amount' de la relación de pagos.
    //     $documents = Document::forActiveCompany()
    //         ->where('operation', 'sale')
    //         ->whereHas('status', function ($q) {
    //             $q->whereIn('key', ['partially_collected', 'issued']);
    //         })->sum('total');
    //         // ->withSum('payments', 'amount') // NOTA: Asumo que tu relación se llama 'payments' en el modelo Document
    //         // ->get();

    //     // 2. Iteramos la colección para calcular la deuda real documento por documento
    //     $pendingAmount = $documents->sum(function ($document) {
    //         // withSum crea una propiedad dinámica llamada {relacion}_sum_{columna}.
    //         // Si el documento es 'invoiced' y aún no tiene pagos, esto será null, por eso usamos ?? 0.
    //         $totalPaid = $document->payments_sum_amount ?? 0;

    //         // Retornamos el saldo deudor de este documento en particular
    //         return $document->total - $totalPaid;
    //     });

    //     return response()->json([
    //         // 'pending_amount' => round((float) $pendingAmount, 2)
    //         'pending_amount' =>  $documents,

    //     ]);
    // }

    public function pendingAmount(): JsonResponse
    {
        // 1. Ejecutamos la consulta delegando la sub-suma a MySQL
        $documents = Document::forActiveCompany()
            ->where('operation', 'sale')
            ->whereHas('documentType', function ($q) {
                $q->where('code', 'INV'); // Sintaxis simplificada si es un solo valor
            })
            ->whereHas('status', function ($q) {
                $q->whereIn('key', ['partially_collected', 'issued']);
            })
            ->withSum('payments', 'amount')
            ->get();

        // 2. Extraemos el gran total sumando la propiedad virtual generada por withSum
        $totalPaymentsAmount = $documents->sum('payments_sum_amount');

        // 3. Retornamos estrictamente el valor financiero requerido
        return response()->json([
            'total_payments' => round((float) $totalPaymentsAmount, 2),
        ]);
    }
}
