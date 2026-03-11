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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerCrudController extends Controller
{
    public function __construct(
        private readonly PartnerService $service
    ) {
    }

    public function index(Request $request)
    {
        $partners = $this->service->index($request->query('type'), $request->query('q'));

        return new PartnerCollection($partners);
    }

    public function store(StorePartnerRequest $request)
    {
        $data = CreatePartnerData::fromRequest($request->validated());
        $partner = $this->service->create($data);

        return (new PartnerResource($partner))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $partner = $this->service->show($id);

        if (!$partner) {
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
}
