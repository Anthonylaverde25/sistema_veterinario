<?php

namespace App\Http\Controllers\Api\Batch;

use App\Application\Batch\Services\BatchService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Batch\UpdateBatchRequest;
use App\Http\Resources\Batch\BatchCollection;
use App\Http\Resources\Batch\BatchResource;
use Illuminate\Http\Request;

class BatchCrudController extends Controller
{
    public function __construct(private BatchService $service) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'store_id']);
        $perPage = (int) $request->query('per_page', 15);

        return new BatchCollection($this->service->index($filters, $perPage));
    }

    public function show(int $id)
    {
        $batch = $this->service->show($id);
        if (! $batch) {
            return response()->json(['message' => 'Batch not found'], 404);
        }

        return new BatchResource($batch);
    }

    public function update(UpdateBatchRequest $request, int $id)
    {
        $batch = $this->service->update($id, $request->toDto());
        if (! $batch) {
            return response()->json(['message' => 'Batch not found'], 404);
        }

        return new BatchResource($batch);
    }
}
