<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'source_type',
        'base_url',
        'is_official',
        'is_active',
        'robots_checked_at',
        'terms_checked_at',
        'metadata'
    ];

    protected $casts = [
        'is_official' => 'boolean',
        'is_active' => 'boolean',
        'robots_checked_at' => 'datetime',
        'terms_checked_at' => 'datetime',
        'metadata' => 'array'
    ];

    /**
     * Get the collections for the source.
     */
    public function collections()
    {
        // GP - 21-08-2026 code comment - Source collections relationship
        return $this->hasMany(SourceCollection::class);
    }

    /**
     * Get the documents for the source.
     */
    public function documents()
    {
        // GP - 21-08-2026 code comment - Source documents relationship
        return $this->hasMany(SourceDocument::class);
    }
}
