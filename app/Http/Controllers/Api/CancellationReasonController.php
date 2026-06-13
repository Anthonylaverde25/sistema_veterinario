<?php

namespace App\Http\Controllers\Api; // <-- CORREGIDO: Añadido \Api

use App\Http\Controllers\Controller; // <-- OBLIGATORIO: Al mover el namespace, hay que importar el controlador base
use App\Models\CancellationReason;
use Illuminate\Http\Request; // <-- Importamos Request

class CancellationReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Así maneja dinámicamente si React envía ?country_code=AR (o cae en 'ES' por defecto)
        $countryCode = $request->query('country_code', 'ES');

        $cancelationReason = CancellationReason::where('country_code', $countryCode)
            ->where('is_active', true) // Solo mostrar los vigentes
            ->get(['id', 'code', 'label', 'reason', 'country_code']);

        return response()->json(['reasons' => $cancelationReason]);
    }
}
