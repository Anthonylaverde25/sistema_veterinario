<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemSerial;
use App\Models\ItemSerialReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemSerialReturnController extends Controller
{
    /**
     * Display a listing of returned serials, with relationships and filtering.
     */
    public function index(Request $request)
    {
        $query = ItemSerialReturn::with([
            'itemSerial.item',
            'document.documentType',
            'reason',
            'processedBy',
        ]);

        if ($request->has('is_processed')) {
            $isProcessed = filter_var($request->query('is_processed'), FILTER_VALIDATE_BOOLEAN);
            $query->where('is_processed', $isProcessed);
        }

        $returns = $query->orderBy('created_at', 'desc')->get();

        return response()->json(['returns' => $returns]);
    }

    /**
     * Process a pending technical return of a serial number.
     */
    public function process(Request $request, int $id)
    {
        $request->validate([
            'decision' => 'required|in:approve,reject',
            'item_return_reason_id' => 'required|exists:item_return_reasons,id',
            'technical_notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $id) {
            /** @var ItemSerialReturn $serialReturn */
            $serialReturn = ItemSerialReturn::findOrFail($id);

            if ($serialReturn->is_processed) {
                return response()->json([
                    'message' => 'Esta devolución ya fue procesada anteriormente.',
                ], 422);
            }

            $decision = $request->input('decision');
            $newStatus = ($decision === 'approve') ? 'available' : 'damaged';

            // 1. Update the ItemSerial status
            /** @var ItemSerial $itemSerial */
            $itemSerial = $serialReturn->itemSerial;
            $itemSerial->update([
                'status' => $newStatus,
            ]);

            // 2. Mark the return record as processed
            $serialReturn->update([
                'is_processed' => true,
                'item_return_reason_id' => $request->input('item_return_reason_id'),
                'processed_by' => Auth::id() ?? 1, // Fallback to 1 for tests or CLI
                'processed_at' => now(),
                'technical_notes' => $request->input('technical_notes'),
            ]);

            return response()->json([
                'message' => 'Inspección técnica registrada exitosamente.',
                'return' => $serialReturn->load(['itemSerial.item', 'reason', 'processedBy']),
            ]);
        });
    }
}
