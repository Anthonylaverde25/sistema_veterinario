<?php

namespace App\Http\Controllers\API\NumberSeries;

use App\Http\Controllers\Controller;
use App\Application\NumberSeries\Services\NumberSeriesService;
use App\Http\Resources\NumberSeries\NumberSeriesCollection;
use App\Http\Resources\NumberSeries\NumberSeriesResource;
use App\Http\Resources\NumberSeries\NumberSeriesCreatedResource;
use App\Http\Resources\NumberSeries\NumberSeriesUpdatedResource;
use App\Http\Requests\NumberSeries\StoreNumberSeriesRequest;
use App\Http\Requests\NumberSeries\UpdateNumberSeriesRequest;
use App\Domain\Entities\NumberSeries\DTOs\CreateNumberSeriesData;
use App\Domain\Entities\NumberSeries\DTOs\UpdateNumberSeriesData;

class NumberSeriesCrudController extends Controller
{
    public function __construct(
        private readonly NumberSeriesService $numberSeriesService
    ) {
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $documentTypeCode = $request->query('document_type_code');
        $series = $this->numberSeriesService->index($documentTypeCode);
        return new NumberSeriesCollection($series);
    }

    public function show(int $id)
    {
        $serie = $this->numberSeriesService->show($id);
        return new NumberSeriesResource($serie);
    }

    public function store(StoreNumberSeriesRequest $request)
    {
        $data = CreateNumberSeriesData::fromArray($request->validated());
        $serie = $this->numberSeriesService->create($data);
        return (new NumberSeriesCreatedResource($serie))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateNumberSeriesRequest $request, int $id)
    {
        $data = UpdateNumberSeriesData::fromArray($request->validated());
        $serie = $this->numberSeriesService->update($id, $data);
        return new NumberSeriesUpdatedResource($serie);
    }
}
