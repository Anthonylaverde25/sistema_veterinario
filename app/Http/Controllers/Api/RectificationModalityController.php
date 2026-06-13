<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RectificationModality;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RectificationModalityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $countryCode = $request->query('country_code', 'ES');

        $modalities = RectificationModality::where('country_code', $countryCode)
            ->where('is_active', true)
            ->get(['id', 'code', 'label', 'country_code']);

        return response()->json(['modalities' => $modalities]);
    }
}
