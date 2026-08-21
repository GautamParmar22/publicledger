<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Liability extends Model
{
    protected $fillable = [
        'declaration_id',
        'person_id',
        'liability_type',
        'institution',
        'description',
        'principal_amount',
        'outstanding_amount',
        'interest_rate',
        'source_document_id',
        'metadata'
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'outstanding_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'metadata' => 'array'
    ];

    /**
     * Get the declaration containing the liability.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - Liability declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the person who owes the liability.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - Liability person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the source document verifying the liability.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - Liability document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
