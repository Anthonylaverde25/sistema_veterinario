<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Events\DocumentCreated;
use App\Models\DocumentCancellation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Caso de Uso: Creación de Documentos (CRUD).
 *
 * Propósito: Punto de entrada para la generación de cualquier documento nuevo.
 * Coordina con el Repositorio, asigna numeración inteligente a través del Dominio
 * y asegura la captura de snapshots críticos del Partner y del sistema.
 */
class CreateDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly UpdateDocumentUseCase $updateUseCase,
        private readonly \App\Application\Document\Services\DocumentStockService $documentStockService
    ) {}

    public function execute(CreateDocumentData $data): Document
    {
        return DB::transaction(function () use ($data) {
            // 1. Crear el nuevo documento
            $entity = Document::create($data);
            $createdDocument = $this->repository->create($entity);
            Log::info('REQUEST DESDE EL DOCUMENT SERVICE', [$data]);
            // if($createdDocument->cancelled()){
            //   // si tenemos reason_id, es el motivo de anulacion
            //   DocumentCancellation::create([
            //     'document_id' => $createdDocument->getId(),
            //     'reason_id' => $data->reason_id,
            //   ]);
            // }

            // 2. Si se está creando a partir de otros documentos, registrar vínculos y actualizar estados
            if (! empty($data->parent_ids)) {
                $newDocTypeCode = $data->document_type_code;
                $parentStatusKey = null;

                // Definir el estado que debe tomar el padre dependiendo del tipo del documento hijo creado
                if (in_array($newDocTypeCode, [DocumentTypeCode::INVOICE->value, DocumentTypeCode::PURCHASE_INVOICE->value], true)) {
                    $parentStatusKey = 'invoiced';
                }

                foreach ($data->parent_ids as $parentId) {
                    if ($parentStatusKey) {
                        $statusUpdate = new UpdateDocumentData(
                            status_key: $parentStatusKey,
                            updated_by: $data->created_by,
                        );
                        $this->updateUseCase->execute($parentId, $statusUpdate);
                    }
                }
            }

            // 3. Afectación automática de stock
            $eloquentDoc = \App\Models\Document::with(['lines', 'documentType', 'status'])->findOrFail($createdDocument->getId());
            $this->documentStockService->handleStockImpact($eloquentDoc);

            // 4. Disparar evento de creación para broadcasting en tiempo real
            event(new DocumentCreated($createdDocument));
            

            return $createdDocument;
        });
    }
}
