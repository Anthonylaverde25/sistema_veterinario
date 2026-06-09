<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    // Albaranes pendientes de facturar
    public function pendingInvoice(): JsonResponse
    {
        // 1. Construimos una ÚNICA consulta con todos los filtros necesarios
        $baseQuery = Document::forActiveCompany()
            ->whereHas('documentType', function ($q) {
                $q->where('code', 'DLV'); // Que sea Albarán
            })
            ->whereHas('status', function ($q) {
                $q->where('key', 'delivered'); // Que su estado relacionado sea 'delivered'
            })
            ->where('operation', 'sale'); // Que sea de venta

        // 2. Extraemos el total y la cantidad clonando la consulta base
        // (Usamos clone para que el sum() no destruya la consulta antes de hacer el count())
        $totalAmount = (clone $baseQuery)->sum('total');
        $count = (clone $baseQuery)->count();

        // 3. Retornamos la respuesta
        return response()->json([
            'count' => $count,
            'total_amount' => (float) $totalAmount // Casteamos a float por seguridad
        ]);
    }
}