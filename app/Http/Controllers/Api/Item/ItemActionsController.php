<?php

namespace App\Http\Controllers\Api\Item;

use App\Application\Item\Services\ItemService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\UpdateStockAlertRequest;
use App\Http\Resources\InventoryStock\CriticalStockCollection;
use App\Http\Resources\Item\ItemResource;
use App\Models\Item;
use App\Models\ItemPhysicalProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemActionsController extends Controller
{
    public function __construct(
        private ItemService $service
    ) {}

    public function updateStockAlert(UpdateStockAlertRequest $request, int $id)
    {
        $profile = ItemPhysicalProfile::where('item_id', $id)->first();

        if (! $profile) {
            return response()->json([
                'message' => 'Este artículo no tiene perfil físico',
            ], 404);
        }

        $profile->update([
            'has_stock_alert' => $request->validated('has_stock_alert'),
            'stock_min' => $request->validated('stock_min'),
        ]);

        $item = $this->service->show($id);

        return new ItemResource($item);
    }

    public function stockAvailability(Request $request, int $id)
    {
        $storeId = $request->query('store_id');
        $quantity = (float) $request->query('quantity', 0.0);

        if (! $storeId) {
            return response()->json([
                'message' => 'El store_id es requerido',
            ], 422);
        }

        // Obtener stock disponible en la sucursal destino
        $stock = DB::table('inventory_stock')
            ->where('item_id', $id)
            ->where('store_id', $storeId)
            ->first();

        $targetStoreName = DB::table('stores')
            ->where('id', $storeId)
            ->value('name') ?? 'Por Defecto';

        $available = $stock
            ? ((float) $stock->quantity_on_hand - (float) $stock->quantity_reserved)
            : 0.0;

        $hasSerials = DB::table('item_physical_profiles')
            ->where('item_id', $id)
            ->value('has_serials') ?? false;

        $serialsAvailableCount = 0;
        $availableSerialNumbers = [];
        $physicalStockAvailable = $stock
            ? ((float) $stock->quantity_on_hand - (float) $stock->quantity_reserved)
            : 0.0;

        if ($hasSerials) {
            $availableSerialNumbers = DB::table('item_serials')
                ->where('item_id', $id)
                ->where('store_id', $storeId)
                ->where('status', 'available')
                ->pluck('serial_number')
                ->toArray();
            $serialsAvailableCount = count($availableSerialNumbers);
            $available = min($available, (float) $serialsAvailableCount);
        }

        $isInsufficient = $available < $quantity;

        $deficit = $isInsufficient
            ? ($quantity - $available)
            : 0.0;

        $isFullySerialized = $hasSerials && ($serialsAvailableCount >= $physicalStockAvailable);

        $alternatives = [];

        if ($isInsufficient) {
            $companyId = $request->user()->active_company_id;

            $alternatives = DB::table('inventory_stock')
                ->join('stores', 'inventory_stock.store_id', '=', 'stores.id')
                ->where('inventory_stock.item_id', $id)
                ->where('stores.company_id', $companyId)
                ->where('stores.is_active', true)
                ->where('stores.id', '!=', $storeId)
                ->select(
                    'stores.id as store_id',
                    'stores.name as name',
                    DB::raw(
                        'inventory_stock.quantity_on_hand - inventory_stock.quantity_reserved as available_stock'
                    )
                )
                ->get()
                ->map(function ($row) use ($id, $hasSerials) {
                    $rowAvailable = (float) $row->available_stock;
                    if ($hasSerials) {
                        $rowSerials = DB::table('item_serials')
                            ->where('item_id', $id)
                            ->where('store_id', $row->store_id)
                            ->where('status', 'available')
                            ->count();
                        $rowAvailable = min($rowAvailable, (float) $rowSerials);
                    }

                    return [
                        'store_id' => $row->store_id,
                        'name' => $row->name,
                        'available_stock' => $rowAvailable,
                    ];
                })
                ->toArray();
        }

        return response()->json([
            'item_id' => $id,
            'store_id' => (int) $storeId,
            'store_name' => $targetStoreName,
            'available_stock' => $available,
            'is_insufficient' => $isInsufficient,
            'deficit' => $deficit,
            'alternative_stores' => $alternatives,
            'serialization' => [
                'has_serials' => (bool) $hasSerials,
                'available_serials_count' => $serialsAvailableCount,
                'physical_stock' => $stock ? (float) $stock->quantity_on_hand : 0.0,
                'is_fully_serialized' => $isFullySerialized,
                'available_serial_numbers' => $availableSerialNumbers,
            ],
        ]);
    }

    //  public function lowStock(int $threshold = 5)
    // {
    //     return Item::query()
    //         // 1. Filtramos usando EXISTS (no trae la relación a memoria, solo verifica)
    //         ->whereHas('physicalProfile', fn($q) => $q->where('is_inventoriable', true))
    //         // 2. Calcula la suma mediante una subconsulta (crea la propiedad inventory_sum_quantity_on_hand)
    //         ->withSum('inventory', 'quantity_on_hand')
    //         // 3. Agrupamos/Filtramos por el resultado de la suma para obtener el stock crítico
    //         ->having('inventory_sum_quantity_on_hand', '<=', $threshold)
    //         ->get();
    // }

    public function lowStock()
    {
        $query = Item::query()
            ->select(
                'items.id',
                'items.name',
                'item_physical_profiles.stock_min'
            )
            ->join(
                'item_physical_profiles',
                'item_physical_profiles.item_id',
                '=',
                'items.id'
            )
            ->withSum('inventory', 'quantity_on_hand')
            ->where('item_physical_profiles.is_inventoriable', true)
            ->where('item_physical_profiles.has_stock_alert', true)
            ->havingRaw(
                'COALESCE(inventory_sum_quantity_on_hand, 0) < item_physical_profiles.stock_min'
            )
            ->get();

        return new CriticalStockCollection($query);
    }

    public function suppliersMatrix(Request $request)
    {
        $activeCompanyId = null;

        if (auth()->check()) {
            $user = auth()->user();
            if ($user instanceof \App\Models\Employee) {
                $activeCompanyId = $user->company_id;
            } else {
                $activeCompanyId = $user->active_company_id;
            }
        }

        if ($activeCompanyId === null) {
            $activeCompanyId = 1;
        }

        $query = \App\Models\Partner::query()
            ->where('company_id', $activeCompanyId)
            ->whereExists(function ($q) use ($activeCompanyId) {
                $q->select(DB::raw(1))
                    ->from('item_partner')
                    ->join('items', 'item_partner.item_id', '=', 'items.id')
                    ->whereColumn('item_partner.partner_id', 'partners.id')
                    ->where('items.company_id', $activeCompanyId);
            })
            ->with(['contacts']);

        if ($request->has('search') && ! empty($request->query('search'))) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search, $activeCompanyId) {
                $q->where('partners.name', 'like', "%{$search}%")
                    ->orWhere('partners.comercial_name', 'like', "%{$search}%")
                    ->orWhereExists(function ($sub) use ($search, $activeCompanyId) {
                        $sub->select(DB::raw(1))
                            ->from('item_partner')
                            ->join('items', 'item_partner.item_id', '=', 'items.id')
                            ->whereColumn('item_partner.partner_id', 'partners.id')
                            ->where('items.company_id', $activeCompanyId)
                            ->where(function ($inner) use ($search) {
                                $inner->where('items.name', 'like', "%{$search}%")
                                    ->orWhere('items.sku', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->has('partner_id') && ! empty($request->query('partner_id'))) {
            $query->where('partners.id', $request->query('partner_id'));
        }

        if ($request->has('is_default') && $request->query('is_default') !== null && $request->query('is_default') !== '') {
            $isDefault = filter_var($request->query('is_default'), FILTER_VALIDATE_BOOLEAN);
            if ($isDefault) {
                $query->whereExists(function ($q) use ($activeCompanyId) {
                    $q->select(DB::raw(1))
                        ->from('item_partner')
                        ->join('items', 'item_partner.item_id', '=', 'items.id')
                        ->whereColumn('item_partner.partner_id', 'partners.id')
                        ->where('item_partner.is_default', true)
                        ->where('items.company_id', $activeCompanyId);
                });
            }
        }

        // Optional server pagination
        if ($request->has('page') || $request->has('per_page')) {
            $perPage = (int) $request->query('per_page', 10);
            $paginator = $query->paginate($perPage);
            $partnersCollection = collect($paginator->items());
            $meta = [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ];
        } else {
            $partnersCollection = $query->get();
            $meta = [
                'total' => $partnersCollection->count(),
            ];
        }

        $partners = $partnersCollection->map(function ($partner) use ($activeCompanyId, $request) {
            $associationsQuery = \App\Models\ItemPartner::query()
                ->join('items', 'item_partner.item_id', '=', 'items.id')
                ->where('item_partner.partner_id', $partner->id)
                ->where('items.company_id', $activeCompanyId)
                ->with(['item'])
                ->select('item_partner.*');

            if ($request->has('search') && ! empty($request->query('search'))) {
                $search = $request->query('search');
                $associationsQuery->where(function ($q) use ($search) {
                    $q->where('items.name', 'like', "%{$search}%")
                        ->orWhere('items.sku', 'like', "%{$search}%");
                });
            }

            if ($request->has('is_default') && $request->query('is_default') !== null && $request->query('is_default') !== '') {
                $isDefault = filter_var($request->query('is_default'), FILTER_VALIDATE_BOOLEAN);
                if ($isDefault) {
                    $associationsQuery->where('item_partner.is_default', true);
                }
            }

            $associations = $associationsQuery->get();

            $items = $associations->map(function ($association) {
                $itemId = $association->item_id;
                $partnerId = $association->partner_id;

                // Fetch last general purchase service for this item
                $lastGeneralService = DB::table('document_lines')
                    ->join('documents', 'document_lines.document_id', '=', 'documents.id')
                    ->join('partners', 'documents.partner_id', '=', 'partners.id')
                    ->where('document_lines.item_id', $itemId)
                    ->where('documents.operation', 'purchase')
                    ->whereNull('documents.deleted_at')
                    ->orderBy('documents.issue_date', 'desc')
                    ->orderBy('documents.id', 'desc')
                    ->select(
                        'partners.id as partner_id',
                        'partners.name as partner_name',
                        'documents.issue_date',
                        'documents.number_serie',
                        'documents.number',
                        'documents.id as document_id'
                    )
                    ->first();

                $lastGeneralData = null;
                if ($lastGeneralService) {
                    $issueDate = $lastGeneralService->issue_date;
                    $daysAgo = null;
                    if ($issueDate) {
                        try {
                            $daysAgo = \Carbon\Carbon::parse($issueDate)->diffInDays(now());
                        } catch (\Exception $e) {
                            // ignore
                        }
                    }
                    $lastGeneralData = [
                        'partner_id' => $lastGeneralService->partner_id,
                        'partner_name' => $lastGeneralService->partner_name,
                        'date' => $issueDate,
                        'document_id' => $lastGeneralService->document_id,
                        'document_number' => trim(($lastGeneralService->number_serie ?? '').' '.($lastGeneralService->number ?? '')),
                        'days_ago' => $daysAgo,
                    ];
                }

                // Fetch last purchase service for this specific item-partner relationship
                $lastSupplierService = DB::table('document_lines')
                    ->join('documents', 'document_lines.document_id', '=', 'documents.id')
                    ->where('document_lines.item_id', $itemId)
                    ->where('documents.partner_id', $partnerId)
                    ->where('documents.operation', 'purchase')
                    ->whereNull('documents.deleted_at')
                    ->orderBy('documents.issue_date', 'desc')
                    ->orderBy('documents.id', 'desc')
                    ->select(
                        'documents.issue_date',
                        'documents.number_serie',
                        'documents.number',
                        'documents.id as document_id'
                    )
                    ->first();

                $lastSupplierData = null;
                if ($lastSupplierService) {
                    $issueDate = $lastSupplierService->issue_date;
                    $daysAgo = null;
                    if ($issueDate) {
                        try {
                            $daysAgo = \Carbon\Carbon::parse($issueDate)->diffInDays(now());
                        } catch (\Exception $e) {
                            // ignore
                        }
                    }
                    $lastSupplierData = [
                        'date' => $issueDate,
                        'document_id' => $lastSupplierService->document_id,
                        'document_number' => trim(($lastSupplierService->number_serie ?? '').' '.($lastSupplierService->number ?? '')),
                        'days_ago' => $daysAgo,
                    ];
                }

                return [
                    'association_id' => $association->id,
                    'item_id' => $association->item_id,
                    'is_default' => (bool) $association->is_default,
                    'provider_sku' => $association->provider_sku,
                    'internal_code' => $association->internal_code,
                    'purchase_price' => (float) $association->purchase_price,
                    'lead_time_days' => $association->lead_time_days,
                    'min_order_quantity' => (float) $association->min_order_quantity,
                    'is_active' => (bool) $association->is_active,
                    'name' => $association->item?->name ?? 'N/A',
                    'sku' => $association->item?->sku ?? 'N/A',
                    'type' => $association->item?->type ?? 'physical',
                    'last_supplier_service' => $lastSupplierData,
                    'last_general_service' => $lastGeneralData,
                ];
            });

            return [
                'id' => $partner->id,
                'name' => $partner->name,
                'comercial_name' => $partner->comercial_name,
                'contacts' => $partner->contacts->map(fn ($c) => [
                    'id' => $c->id,
                    'email' => $c->email,
                    'phone' => $c->phone,
                    'default' => (bool) $c->default,
                ]),
                'items_count' => $items->count(),
                'items' => $items,
            ];
        });

        return response()->json([
            'data' => $partners,
            'meta' => $meta,
        ]);
    }

    public function pendingSerialization(Request $request)
    {
        $companyId = null;
        if (auth()->check()) {
            $user = auth()->user();
            if ($user instanceof \App\Models\Employee) {
                $companyId = $user->company_id;
            } else {
                $companyId = $user->active_company_id;
            }
        }
        if ($companyId === null) {
            $companyId = 1;
        }

        $items = DB::table('items')
            ->join('item_physical_profiles', 'items.id', '=', 'item_physical_profiles.item_id')
            ->join('inventory_stock', 'items.id', '=', 'inventory_stock.item_id')
            ->where('items.company_id', $companyId)
            ->where('item_physical_profiles.has_serials', true)
            ->select(
                'items.id',
                'items.name',
                'items.sku',
                'inventory_stock.store_id',
                DB::raw('(SELECT name FROM stores WHERE id = inventory_stock.store_id) as store_name'),
                'inventory_stock.quantity_on_hand as physical_stock',
                DB::raw('(SELECT COUNT(*) FROM item_serials WHERE item_id = items.id AND store_id = inventory_stock.store_id AND status = "available") as serials_count')
            )
            ->get()
            ->map(function ($row) {
                $row->pending_count = max(0, (float) $row->physical_stock - (int) $row->serials_count);

                return $row;
            })
            ->filter(function ($row) {
                return $row->pending_count > 0;
            })
            ->values();

        return response()->json([
            'pending_items' => $items,
        ]);
    }

    public function registerSerials(Request $request, int $id)
    {
        $validated = $request->validate([
            'store_id' => 'required|integer|exists:stores,id',
            'serial_numbers' => 'required|array',
            'serial_numbers.*' => 'required|string|distinct',
        ]);

        $storeId = (int) $validated['store_id'];
        $serialNumbers = $validated['serial_numbers'];

        $item = Item::findOrFail($id);

        // Verify if the item is serialized
        $hasSerials = DB::table('item_physical_profiles')
            ->where('item_id', $id)
            ->value('has_serials') ?? false;

        if (! $hasSerials) {
            return response()->json([
                'message' => 'Este artículo no se maneja con lógica de números seriales.',
            ], 422);
        }

        // Calculate pending serials for this item in this store
        $stock = DB::table('inventory_stock')
            ->where('item_id', $id)
            ->where('store_id', $storeId)
            ->first();

        $physicalStock = $stock ? (float) $stock->quantity_on_hand : 0.0;

        $existingSerialsCount = DB::table('item_serials')
            ->where('item_id', $id)
            ->where('store_id', $storeId)
            ->where('status', 'available')
            ->count();

        $pendingCount = max(0, $physicalStock - $existingSerialsCount);

        if (count($serialNumbers) > $pendingCount) {
            return response()->json([
                'message' => 'La cantidad de series a registrar ('.count($serialNumbers).") supera el stock pendiente de serializar ({$pendingCount}) para este almacén.",
            ], 422);
        }

        // Verify if any of the serials are already registered
        $duplicates = DB::table('item_serials')
            ->where('item_id', $id)
            ->whereIn('serial_number', $serialNumbers)
            ->pluck('serial_number')
            ->toArray();

        if (! empty($duplicates)) {
            return response()->json([
                'message' => 'Los siguientes números de serie ya están registrados para este artículo: '.implode(', ', $duplicates),
                'duplicates' => $duplicates,
            ], 422);
        }

        // Insert serials transactionally using Eloquent model
        DB::transaction(function () use ($id, $storeId, $serialNumbers) {
            foreach ($serialNumbers as $serial) {
                \App\Models\ItemSerial::create([
                    'item_id' => $id,
                    'store_id' => $storeId,
                    'serial_number' => $serial,
                    'status' => 'available',
                ]);
            }
        });

        return response()->json([
            'message' => 'Números de serie registrados exitosamente.',
        ]);
    }

    public function serialsList(Request $request)
    {
        $companyId = null;
        if (auth()->check()) {
            $user = auth()->user();
            if ($user instanceof \App\Models\Employee) {
                $companyId = $user->company_id;
            } else {
                $companyId = $user->active_company_id;
            }
        }
        if ($companyId === null) {
            $companyId = 1;
        }

        $query = DB::table('item_serials')
            ->join('items', 'item_serials.item_id', '=', 'items.id')
            ->leftJoin('stores', 'item_serials.store_id', '=', 'stores.id')
            ->leftJoin('document_lines as purchase_lines', 'item_serials.purchase_line_id', '=', 'purchase_lines.id')
            ->leftJoin('documents as purchase_docs', 'purchase_lines.document_id', '=', 'purchase_docs.id')
            ->leftJoin('document_lines as sale_lines', 'item_serials.sale_line_id', '=', 'sale_lines.id')
            ->leftJoin('documents as sale_docs', 'sale_lines.document_id', '=', 'sale_docs.id')
            ->where('items.company_id', $companyId)
            ->select(
                'item_serials.id',
                'item_serials.serial_number',
                'item_serials.status',
                'item_serials.item_id',
                'items.name as item_name',
                'items.sku as item_sku',
                'item_serials.store_id',
                'stores.name as store_name',
                'item_serials.purchase_line_id',
                'purchase_docs.number_serie as purchase_doc_number',
                'item_serials.sale_line_id',
                'sale_docs.number_serie as sale_doc_number',
                'item_serials.created_at'
            );

        // Filtro por buscador (Número de Serie, Nombre de Artículo o SKU)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('item_serials.serial_number', 'like', "%{$search}%")
                  ->orWhere('items.name', 'like', "%{$search}%")
                  ->orWhere('items.sku', 'like', "%{$search}%");
            });
        }

        // Filtro por Estado
        if ($request->filled('status')) {
            $query->where('item_serials.status', $request->input('status'));
        }

        // Filtro por Tipo de Documento
        if ($request->filled('document_type')) {
            $docType = $request->input('document_type');
            if ($docType === 'purchase') {
                $query->whereNotNull('item_serials.purchase_line_id');
            } elseif ($docType === 'sale') {
                $query->whereNotNull('item_serials.sale_line_id');
            }
        }

        // Filtro de Rango de Fechas
        if ($request->filled('start_date')) {
            $query->whereDate('item_serials.created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('item_serials.created_at', '<=', $request->input('end_date'));
        }

        // Paginación
        $perPage = $request->input('per_page', 15);
        $serials = $query->orderBy('item_serials.created_at', 'desc')->paginate($perPage);

        return response()->json([
            'data' => $serials->items(),
            'meta' => [
                'current_page' => $serials->currentPage(),
                'last_page' => $serials->lastPage(),
                'per_page' => $serials->perPage(),
                'total' => $serials->total(),
            ]
        ]);
    }
}
