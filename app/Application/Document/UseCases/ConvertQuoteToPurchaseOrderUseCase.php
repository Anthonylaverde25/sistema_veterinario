<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Caso de Uso Especializado: De Presupuesto a Pedido de Venta.
 * 
 * Propósito: Gestionar el flujo en ventas para transformar un Presupuesto aceptado (QUO) 
 * en un Pedido de Venta oficial (PORD), asegurando la integridad del ciclo comercial.
 */
class ConvertQuoteToPurchaseOrderUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository,
        private readonly CreateDocumentUseCase $createUseCase,
    ) {}

    /**
     * Convierte un presupuesto de venta en una orden de compra en borrador.
     *
     * @param  int  $sourceId  ID del presupuesto origen (QUO).
     * @param  int  $createdBy  ID del usuario que realiza la conversión.
     * @return Document La orden de compra recién creada.
     */
    public function execute(int $sourceId, int $createdBy): Document
    {
        $source = $this->repository->show($sourceId);

        if ($source->getDocumentTypeCode() !== DocumentTypeCode::QUOTE->value) {
            throw new InvalidArgumentException('Solo se pueden convertir presupuestos de venta (QUO).');
        }

        return DB::transaction(function () use ($source, $sourceId, $createdBy) {
            // 1. Transformar líneas: Mantener cantidad pero resetear precio e impuestos
            $lines = $source->getLines()->map(fn ($line) => [
                'item_id' => $line->getItemId(),
                'name' => $line->getName(),
                'quantity' => $line->getQuantity(),
                'unit_price' => 0.0, // El precio de compra debe ser negociado/definido
                'discount_percentage' => 0.0,
                'tax_ids' => [], // Los impuestos de compra pueden ser distintos
            ])->toArray();

            // 2. Preparar el nuevo documento de compra (Pedido de Compra PORD)
            $purchaseOrderData = new CreateDocumentData(
                company_id: $source->getCompanyId(),
                document_type_code: DocumentTypeCode::PURCHASE_ORDER->value,
                partner_id: null, // Se deja en blanco para elegir el Proveedor
                issue_date: now()->toDateString(),
                lines: $lines,
                created_by: $createdBy,
                status_key: 'draft',
                currency_id: $source->getCurrencyId(),
                exchange_rate: $source->getExchangeRate(),
                parent_document_id: $sourceId,
                notes: 'Generado a partir del Presupuesto: '.($source->getNumberSerie() ?? $sourceId),
            );

            return $this->createUseCase->execute($purchaseOrderData);
        });
    }
}
