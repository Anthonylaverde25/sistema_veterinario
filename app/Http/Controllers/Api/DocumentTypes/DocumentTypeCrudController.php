<?php

namespace App\Http\Controllers\API\DocumentTypes;

use App\Http\Controllers\Controller;
use App\Application\DocumentTypes\Services\DocumentTypeService;
use App\Http\Resources\DocumentTypes\DocumentTypeCollection;
use App\Http\Resources\DocumentTypes\DocumentTypeResource;
use Illuminate\Http\Request;

class DocumentTypeCrudController extends Controller
{
    public function __construct(
        private readonly DocumentTypeService $documentTypeService
    ) {
    }

    public function index(Request $request)
    {
        if ($request->has('module')) {
            $documentTypes = $this->documentTypeService->indexByModule($request->get('module'));
        } else {
            $documentTypes = $this->documentTypeService->index();
        }

        return new DocumentTypeCollection($documentTypes);
    }

    public function show(int $id)
    {
        $documentType = $this->documentTypeService->show($id);
        return new DocumentTypeResource($documentType);
    }
}
