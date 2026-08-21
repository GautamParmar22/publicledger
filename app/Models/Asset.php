<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'declaration_id',
        'person_id',
        'asset_type',
        'asset_category',
        'description',
        'quantity',
        'declared_value',
        'declared_cost',
        'ownership_type',
        'holder_name',
        'acquisition_date',
        'acquisition_method',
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
     * Get the declaration that contains the asset.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - Asset declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the person who owns the asset.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - Asset person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the source document verifying the asset.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - Asset document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
