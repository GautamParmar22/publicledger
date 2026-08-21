<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeRecord extends Model
{
    protected $fillable = [
        'declaration_id',
        'person_id',
        'income_type',
        'financial_year',
        'amount',
        'source_document_id',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array'
    ];

    /**
     * Get the declaration containing the income record.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - IncomeRecord declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the person associated with the income record.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - IncomeRecord person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the source document verifying the income record.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - IncomeRecord document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
