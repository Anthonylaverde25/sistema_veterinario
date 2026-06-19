<?php

namespace App\Http\Controllers\Api\Partner;

use App\Application\Partner\Services\PartnerService;
use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\StorePartnerRequest;
use App\Http\Requests\Partner\UpdatePartnerRequest;
use App\Http\Resources\Partner\PartnerCollection;
use App\Http\Resources\Partner\PartnerResource;
use App\Services\GeoService\GetCoordinateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PartnerCrudController extends Controller
{
    public function __construct(
        private readonly PartnerService $service
    ) {}

    public function index(Request $request)
    {
        $partners = $this->service->index($request->query('type'), $request->query('q'));

        return new PartnerCollection($partners);
    }

    public function store(StorePartnerRequest $request)
    {
        $data = CreatePartnerData::fromRequest($request->validated());
        $partner = $this->service->create($data);
        Log::info('el partnersito', [$partner->toPrimitives()]);

        DB::transaction(function () use ($partner) {
            GetCoordinateService::getCoordinates($partner->getAddresses());
        });
        // una vez creado el partnert, si tiene adrees lo enviare a un servicio

        return (new PartnerResource($partner))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $partner = $this->service->show($id);

        if (! $partner) {
            return response()->json(['message' => 'Partner not found'], 404);
        }

        return new PartnerResource($partner);
    }

    public function suppliers()
    {
        $partners = $this->service->suppliers();

        return new PartnerCollection($partners);
    }

    public function update(UpdatePartnerRequest $request, $id)
    {
        $data = UpdatePartnerData::fromRequest($request->validated());
        $partner = $this->service->update($id, $data);

        return new PartnerResource($partner);
    }

    public function destroy($id)
    {
        // Not implemented in service yet
    }

    public function financialSummary($id)
    {
        $partnerExists = DB::table('partners')->where('id', $id)->exists();
        if (! $partnerExists) {
            return response()->json(['message' => 'Partner not found'], 404);
        }

        // Get total invoiced sales (INV, TKT)
        $salesTotal = (float) DB::table('documents')
            ->join('document_types', 'documents.document_type_id', '=', 'document_types.id')
            ->where('documents.partner_id', $id)
            ->where('documents.operation', 'sale')
            ->whereIn('document_types.code', ['INV', 'TKT'])
            ->whereNull('documents.deleted_at')
            ->sum('documents.total');

        // Get total invoiced purchases (PINV)
        $purchasesTotal = (float) DB::table('documents')
            ->join('document_types', 'documents.document_type_id', '=', 'document_types.id')
            ->where('documents.partner_id', $id)
            ->where('documents.operation', 'purchase')
            ->whereIn('document_types.code', ['PINV'])
            ->whereNull('documents.deleted_at')
            ->sum('documents.total');

        // Get total collected amount from payments (Sales)
        $collectedTotal = (float) DB::table('document_payments')
            ->join('documents', 'document_payments.document_id', '=', 'documents.id')
            ->where('documents.partner_id', $id)
            ->where('documents.operation', 'sale')
            ->whereNull('document_payments.deleted_at')
            ->whereNull('documents.deleted_at')
            ->sum('document_payments.amount');

        // Get total paid amount from payments (Purchases)
        $paidTotal = (float) DB::table('document_payments')
            ->join('documents', 'document_payments.document_id', '=', 'documents.id')
            ->where('documents.partner_id', $id)
            ->where('documents.operation', 'purchase')
            ->whereNull('document_payments.deleted_at')
            ->whereNull('documents.deleted_at')
            ->sum('document_payments.amount');

        $pendingCollection = max(0, $salesTotal - $collectedTotal);
        $pendingPayment = max(0, $purchasesTotal - $paidTotal);

        // Get monthly payments breakdown for current year
        $currentYear = now()->year;
        $monthlyPaymentsRaw = DB::table('document_payments')
            ->join('documents', 'document_payments.document_id', '=', 'documents.id')
            ->selectRaw("
                MONTH(document_payments.payment_date) as month,
                SUM(CASE WHEN documents.operation = 'sale' THEN document_payments.amount ELSE 0 END) as collected,
                SUM(CASE WHEN documents.operation = 'purchase' THEN document_payments.amount ELSE 0 END) as paid
            ")
            ->where('documents.partner_id', $id)
            ->whereYear('document_payments.payment_date', $currentYear)
            ->whereNull('document_payments.deleted_at')
            ->whereNull('documents.deleted_at')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Map months to Ene-Dic structure
        $monthNames = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $monthlyPayments = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthData = $monthlyPaymentsRaw->firstWhere('month', $i);
            $monthlyPayments[] = [
                'month' => $monthNames[$i - 1],
                'collected' => $monthData ? (float) $monthData->collected : 0.0,
                'paid' => $monthData ? (float) $monthData->paid : 0.0,
            ];
        }

        return response()->json([
            'sales_total' => (float) $salesTotal,
            'purchases_total' => (float) $purchasesTotal,
            'collected_total' => (float) $collectedTotal,
            'paid_total' => (float) $paidTotal,
            'pending_collection' => (float) $pendingCollection,
            'pending_payment' => (float) $pendingPayment,
            'monthly_payments' => $monthlyPayments,
        ]);
    }
}
