<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly UpdateDocumentUseCase $updateUseCase
    ) {
    }

    public function execute(CreateDocumentData $data): Document
    {
        return DB::transaction(function () use ($data) {
            // 1. Crear el nuevo documento
            $entity = Document::create($data);
            $createdDocument = $this->repository->create($entity);

            // 2. Si se está creando a partir de otros documentos, registrar vínculos y actualizar estados
            if (!empty($data->parent_ids)) {
                $newDocTypeCode = $data->document_type_code;
                $parentStatusKey = null;

                // Definir el estado que debe tomar el padre dependiendo del tipo del documento hijo creado
                if (in_array($newDocTypeCode, ['INV', 'PINV'])) {
                    $parentStatusKey = 'invoiced';
                }

                foreach ($data->parent_ids as $parentId) {
                    // Registrar el vínculo en el repositorio (el repositorio Eloquent manejará la tabla document_links)
                    $this->repository->addLink($parentId, $createdDocument->getId(), 'conversion');

                    if ($parentStatusKey) {
                        $statusUpdate = new UpdateDocumentData(
                            status_key: $parentStatusKey,
                            updated_by: $data->created_by,
                        );
                        $this->updateUseCase->execute($parentId, $statusUpdate);
                    }
                }
            }

            return $createdDocument;
        });
    }
}
