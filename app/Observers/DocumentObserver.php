<?php

namespace App\Observers;

use App\Models\Document;

class DocumentObserver
{
    public function updating(Document $document): void
    {
        if (auth()->check()) {
            $document->updated_by = auth()->id();
        }
    }

    public function creating(Document $document): void
    {
        if (auth()->check()) {
            $document->created_by = auth()->id();
        }
    }

    /**
     * Handle the Document "deleted" event.
     */
    public function deleted(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "restored" event.
     */
    public function restored(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "force deleted" event.
     */
    public function forceDeleted(Document $document): void
    {
        //
    }
}
