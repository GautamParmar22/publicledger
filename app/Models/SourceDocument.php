<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SourceDocument extends Model
{
    protected $fillable = [
        'source_id',
        'source_collection_id',
        'url',
        'document_type',
        'external_id',
        'title',
        'content_hash',
        'storage_path',
        'http_status',
        'published_at',
        'fetched_at',
        'parser_version',
        'status',
        'metadata'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'fetched_at' => 'datetime',
        'metadata' => 'array',
        'http_status' => 'integer'
    ];

    /**
     * Get the source that owns the document.
     */
    public function source()
    {
        // GP - 21-08-2026 code comment - SourceDocument source relationship
        return $this->belongsTo(Source::class);
    }

    /**
     * Get the collection that discovered the document.
     */
    public function collection()
    {
        // GP - 21-08-2026 code comment - SourceDocument collection relationship
        return $this->belongsTo(SourceCollection::class, 'source_collection_id');
    }

    /**
     * Get the snapshots for the document.
     */
    public function snapshots()
    {
        // GP - 21-08-2026 code comment - SourceDocument snapshots relationship
        return $this->hasMany(SourceSnapshot::class);
    }
}
