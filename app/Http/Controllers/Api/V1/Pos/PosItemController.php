<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Application\UseCases\Pos\GetPosCatalogUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Pos\PosItemResource;
use Illuminate\Http\Request;

class PosItemController extends Controller
{
    public function index(Request $request, GetPosCatalogUseCase $useCase)
    {
        $companyId = $request->user()->active_company_id;
        
        if (!$companyId) {
            return response()->json(['message' => 'No active company found'], 400);
        }

        $items = $useCase->execute($companyId);

        return PosItemResource::collection($items);
    }
}
