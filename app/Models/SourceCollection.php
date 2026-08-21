<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SourceCollection extends Model
{
    protected $fillable = [
        'source_id',
        'name',
        'collection_type',
        'index_url',
        'election_id',
        'state_id',
        'status',
        'last_crawled_at',
        'next_crawl_at',
        'metadata'
    ];

    protected $casts = [
        'last_crawled_at' => 'datetime',
        'next_crawl_at' => 'datetime',
        'metadata' => 'array'
    ];

    /**
     * Get the source that owns the collection.
     */
    public function source()
    {
        // GP - 21-08-2026 code comment - SourceCollection source relationship
        return $this->belongsTo(Source::class);
    }

    /**
     * Get the election associated with the collection.
     */
    public function election()
    {
        // GP - 21-08-2026 code comment - SourceCollection election relationship
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the state associated with the collection.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - SourceCollection state relationship
        return $this->belongsTo(State::class);
    }

    /**
     * Get the documents discovered for the collection.
     */
    public function documents()
    {
        // GP - 21-08-2026 code comment - SourceCollection documents relationship
        return $this->hasMany(SourceDocument::class);
    }
}
