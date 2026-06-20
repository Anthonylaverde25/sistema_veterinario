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

    public function incompleteBatches(): JsonResponse
    {
        $incompleteBatches = \App\Models\Batch::where(function ($q) {
            $q->whereNull('supplier_batch_number')
                ->orWhere('supplier_batch_number', '');
        })
            ->whereHas('item', function ($q) {
                /** @phpstan-ignore-next-line */
                $q->forActiveCompany();
            })
            ->with(['item:id,name,sku', 'partner:id,name'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'count' => $incompleteBatches->count(),
            'batches' => $incompleteBatches->map(function (\App\Models\Batch $batch) {
                /** @var \App\Models\Item|null $item */
                $item = $batch->item;
                /** @var \App\Models\Partner|null $partner */
                $partner = $batch->partner;

                return [
                    'id' => $batch->id,
                    'internal_batch_number' => $batch->internal_batch_number,
                    'supplier_batch_number' => $batch->supplier_batch_number,
                    'manufactured_date' => $batch->manufactured_date?->toDateString(),
                    'expiry_date' => $batch->expiry_date?->toDateString(),
                    'item' => $item ? [
                        'id' => $item->id,
                        'name' => $item->name,
                        'sku' => $item->sku,
                    ] : null,
                    'partner' => $partner ? [
                        'id' => $partner->id,
                        'name' => $partner->name,
                    ] : null,
                ];
            }),
        ]);
    }

    public function kpis(): JsonResponse
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        // Ventas (Sales Documents)
        $salesTotal = (float) \App\Models\Document::forActiveCompany()
            ->where('operation', 'sale')
            ->whereBetween('issue_date', [$startOfMonth, $endOfMonth])
            ->whereHas('status', function ($q) {
                $q->where('key', '!=', 'cancelled');
            })
            ->sum('total');

        // Gastos (Purchase Documents)
        $expensesTotal = (float) \App\Models\Document::forActiveCompany()
            ->where('operation', 'purchase')
            ->whereBetween('issue_date', [$startOfMonth, $endOfMonth])
            ->whereHas('status', function ($q) {
                $q->where('key', '!=', 'cancelled');
            })
            ->sum('total');

        $salesTarget = 10000.0;
        $expensesTarget = 5000.0;

        $salesPercent = min(100, (int) round(($salesTotal / $salesTarget) * 100));
        $expensesPercent = min(100, (int) round(($expensesTotal / $expensesTarget) * 100));

        $monthName = now()->locale('es')->translatedFormat('F Y');
        $monthName = ucfirst($monthName);

        return response()->json([
            'sales' => [
                'total' => $salesTotal,
                'target' => $salesTarget,
                'percent' => $salesPercent,
                'subtitle' => $monthName,
            ],
            'expenses' => [
                'total' => $expensesTotal,
                'target' => $expensesTarget,
                'percent' => $expensesPercent,
                'subtitle' => $monthName,
            ],
        ]);
    }

    public function salesPurchases(): JsonResponse
    {
        $year = request('year');

        if ($year && is_numeric($year)) {
            $year = (int) $year;
            $startDate = \Carbon\Carbon::create($year, 1, 1)->startOfDay();
            $endDate = \Carbon\Carbon::create($year, 12, 31)->endOfDay();
            
            // Initialize 12 months for that specific year
            $months = [];
            for ($i = 1; $i <= 12; $i++) {
                $date = \Carbon\Carbon::create($year, $i, 1);
                $key = $date->format('Y-m');
                $months[$key] = [
                    'name' => ucfirst($date->locale('es')->translatedFormat('M')),
                    'ventas' => 0.0,
                    'compras' => 0.0,
                    'ventas_facturado' => 0.0,
                    'compras_facturado' => 0.0,
                ];
            }
        } else {
            $startDate = now()->subMonths(11)->startOfMonth();
            $endDate = now()->endOfMonth();

            // Trailing 12 months helper
            $months = [];
            for ($i = 0; $i < 12; $i++) {
                $date = now()->subMonths(11 - $i);
                $key = $date->format('Y-m');
                $months[$key] = [
                    'name' => ucfirst($date->locale('es')->translatedFormat('M')),
                    'ventas' => 0.0,
                    'compras' => 0.0,
                    'ventas_facturado' => 0.0,
                    'compras_facturado' => 0.0,
                ];
            }
        }

        $activeCompanyId = $this->getActiveCompanyId();

        // 1. Query actual payments made against sale/purchase documents
        $payments = \App\Models\DocumentPayment::query()
            ->where('document_payments.company_id', $activeCompanyId)
            ->join('documents', 'document_payments.document_id', '=', 'documents.id')
            ->selectRaw('
                document_payments.payment_date, 
                documents.operation, 
                document_payments.amount
            ')
            ->whereBetween('document_payments.payment_date', [$startDate, $endDate])
            ->whereNull('document_payments.deleted_at')
            ->get();

        foreach ($payments as $pay) {
            /** @var object $pay */
            if (isset($pay->payment_date)) {
                $date = \Carbon\Carbon::parse((string) $pay->payment_date);
                $key = $date->format('Y-m');
                if (isset($months[$key])) {
                    if ($pay->operation === 'sale') {
                        $months[$key]['ventas'] += (float) $pay->amount;
                    } elseif ($pay->operation === 'purchase') {
                        $months[$key]['compras'] += (float) $pay->amount;
                    }
                }
            }
        }

        // 2. Query invoice/document totals (Total Invoiced/Billed)
        $documents = \App\Models\Document::forActiveCompany()
            ->whereIn('operation', ['sale', 'purchase'])
            ->whereBetween('issue_date', [$startDate, $endDate])
            ->whereHas('status', function ($q) {
                $q->where('key', '!=', 'cancelled');
            })
            ->get();

        foreach ($documents as $doc) {
            /** @var \App\Models\Document $doc */
            $issueDate = $doc->issue_date;
            if ($issueDate) {
                $key = $issueDate->format('Y-m');
                if (isset($months[$key])) {
                    if ($doc->operation === 'sale') {
                        $months[$key]['ventas_facturado'] += (float) $doc->total;
                    } elseif ($doc->operation === 'purchase') {
                        $months[$key]['compras_facturado'] += (float) $doc->total;
                    }
                }
            }
        }

        return response()->json([
            'summary' => array_values($months),
        ]);
    }

    public function cashFlow(): JsonResponse
    {
        $startDate = now()->subMonths(11)->startOfMonth();

        // 12 months array helper
        $months = [];
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths(11 - $i);
            $key = $date->format('Y-m');
            $months[$key] = [
                'name' => ucfirst($date->locale('es')->translatedFormat('M')),
                'income' => 0.0,
                'expense' => 0.0,
            ];
        }

        $activeCompanyId = $this->getActiveCompanyId();
        $payments = \App\Models\DocumentPayment::query()
            ->where('document_payments.company_id', $activeCompanyId)
            ->join('documents', 'document_payments.document_id', '=', 'documents.id')
            ->selectRaw('
                document_payments.payment_date, 
                documents.operation, 
                document_payments.amount
            ')
            ->where('document_payments.payment_date', '>=', $startDate)
            ->whereNull('document_payments.deleted_at')
            ->get();

        foreach ($payments as $pay) {
            /** @var object $pay */
            if (isset($pay->payment_date)) {
                $date = \Carbon\Carbon::parse((string) $pay->payment_date);
                $key = $date->format('Y-m');
                if (isset($months[$key])) {
                    if ($pay->operation === 'sale') {
                        $months[$key]['income'] += (float) $pay->amount;
                    } elseif ($pay->operation === 'purchase') {
                        $months[$key]['expense'] += (float) $pay->amount;
                    }
                }
            }
        }

        return response()->json([
            'summary' => array_values($months),
        ]);
    }

    private function getActiveCompanyId(): int
    {
        $activeCompanyId = null;
        if (auth()->check()) {
            $user = auth()->user();
            if ($user instanceof \App\Models\Employee) {
                $activeCompanyId = $user->company_id;
            } elseif ($user instanceof \App\Models\User) {
                $activeCompanyId = $user->active_company_id;
            }
        }
        return $activeCompanyId ?? 1;
    }
}
