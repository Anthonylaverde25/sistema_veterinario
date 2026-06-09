<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DocumentCancellation extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentCancellationFactory> */
    use HasFactory;
    protected $fillable = [
      'document_id', 'reason_id', 'cancelled_by'
    ];

    public function document(): BelongsTo
    {
      return $this->belongsTo(Document::class);
    }
    public function reason(): BelongsTo
    {
      return $this->belongsTo(CancellationReason::class);
    }
    public function cancelledBy(): BelongsTo
    {
      return $this->belongsTo(User::class);
    }
}
