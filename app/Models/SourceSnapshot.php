<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SourceSnapshot extends Model
{
    protected $fillable = [
        'source_document_id',
        'content_type',
        'content_hash',
        'raw_content',
        'normalized_payload',
        'fetched_at',
        'parser_version'
    ];

    protected $casts = [
        'normalized_payload' => 'array',
        'fetched_at' => 'datetime'
    ];

    /**
     * Get the source document that owns the snapshot.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - SourceSnapshot document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
