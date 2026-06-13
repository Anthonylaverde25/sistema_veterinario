<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RectificationType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RectificationTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $countryCode = $request->query('country_code', 'ES');

        $types = RectificationType::where('country_code', $countryCode)
            ->where('is_active', true)
            ->get(['id', 'code', 'label', 'description', 'country_code']);

        return response()->json(['types' => $types]);
    }
}
