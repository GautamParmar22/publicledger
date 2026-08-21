<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataChange extends Model
{
    protected $fillable = [
        'person_id',
        'declaration_id',
        'entity_type',
        'entity_id',
        'change_type',
        'old_value',
        'new_value',
        'severity',
        'detected_at',
        'source_document_id'
    ];

    protected $casts = [
        'old_value' => 'array',
        'new_value' => 'array',
        'detected_at' => 'datetime'
    ];

    /**
     * Get the person associated with the data change.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - DataChange person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the declaration associated with the data change.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - DataChange declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the source document verifying the change.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - DataChange document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }

    /**
     * Get the target entity of the change (polymorphic relation).
     */
    public function entity()
    {
        // GP - 21-08-2026 code comment - DataChange entity relationship
        return $this->morphTo(null, 'entity_type', 'entity_id');
    }
}
