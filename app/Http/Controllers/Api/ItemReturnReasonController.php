<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ItemReturnReason;
use Illuminate\Http\Request;

class ItemReturnReasonController extends Controller
{
    /**
     * Display a listing of active item return reasons.
     */
    public function index(Request $request)
    {
        $reasons = ItemReturnReason::where('is_active', true)
            ->get(['id', 'name', 'is_active']);

        return response()->json(['reasons' => $reasons]);
    }
}
