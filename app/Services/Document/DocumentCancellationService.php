<?php

namespace App\Services\Document;

use App\Domain\Entities\Document\Document;
use App\Models\DocumentCancellation;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Log;

class DocumentCancellationService
{
    public function registerCancellations(Document $document, Request $request): void
    {
        if (! $document) {
            return;
        }

        $mapToCancellation = function (Document $d) {
            return [
                'document_id' => $d->getId(),

            ];
        };

        if ($document->cancelled()) {
            // aqui estamos recupeando nuestra entidad, una vez anulada. filtrando en funcion del tipo de documento
            // deberimmos procedser a registrar en cancelados
            DocumentCancellation::create($document->toArray());
            Log::info('Se va a crear una rectificatoria del documento', ['data' => $document->toArray()]);
        }

        // Log::info('documento que vamos a registrar la cancelacion', ['data' => $document->cancelled()]);

    }
}
