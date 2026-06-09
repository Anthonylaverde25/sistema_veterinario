<?php

namespace App\Events;

use App\Services\Document\DocumentCancellationService;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use function PHPUnit\Framework\isObject;

class DocumentCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $documentId;

    public $documentTypeCode;

    public $companyId;

    /**
     * Create a new event instance.
     */
    public function __construct($document)
    {
        // Soporta tanto Entity (DDD) como Model (Eloquent)
        if (is_object($document)) {
            $this->documentId = method_exists($document, 'getId') ? $document->getId() : ($document->id ?? null);
            $this->documentTypeCode = method_exists($document, 'getDocumentTypeCode') ? $document->getDocumentTypeCode() : ($document->document_type_code ?? null);
            $this->companyId = method_exists($document, 'getCompanyId') ? $document->getCompanyId() : ($document->company_id ?? null);

            // si es documento de anulacion de venta, enviamos al servicio de registro de anulados
            // if($this->documentTypeCode === 'CRN'){
            //   $service = new DocumentCancellationService();
            //   $service->registerCancellations($document);
            // }
        }

        

        
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('company.'.$this->companyId),
        ];
    }

    /**
     * Nombre del evento para Laravel Echo
     */
    public function broadcastAs(): string
    {
        return 'document.created';
    }
}
