<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityHolding extends Model
{
    protected $fillable = [
        'declaration_id',
        'person_id',
        'security_id',
        'quantity',
        'declared_value',
        'declared_cost',
        'ownership_type',
        'holder_name',
        'acquisition_date',
        'source_document_id',
        'metadata'
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'declared_value' => 'decimal:2',
        'declared_cost' => 'decimal:2',
        'acquisition_date' => 'date',
        'metadata' => 'array'
    ];

    /**
     * Get the declaration containing the security holding.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - SecurityHolding declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the person owning the holding.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - SecurityHolding person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the security definition.
     */
    public function security()
    {
        // GP - 21-08-2026 code comment - SecurityHolding security relationship
        return $this->belongsTo(Security::class);
    }

    /**
     * Get the source document verifying the holding.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - SecurityHolding document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
