<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Declaration extends Model
{
    protected $fillable = [
        'person_id',
        'election_id',
        'source_id',
        'source_document_id',
        'declaration_type',
        'filing_date',
        'financial_year',
        'total_assets',
        'movable_assets',
        'immovable_assets',
        'total_liabilities',
        'declared_income',
        'spouse_income',
        'dependents_income',
        'criminal_cases_count',
        'education',
        'raw_payload',
        'parser_version'
    ];

    protected $casts = [
        'filing_date' => 'date',
        'total_assets' => 'decimal:2',
        'movable_assets' => 'decimal:2',
        'immovable_assets' => 'decimal:2',
        'total_liabilities' => 'decimal:2',
        'declared_income' => 'decimal:2',
        'spouse_income' => 'decimal:2',
        'dependents_income' => 'decimal:2',
        'criminal_cases_count' => 'integer',
        'raw_payload' => 'array'
    ];

    /**
     * Get the person that owns the declaration.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - Declaration person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the election associated with the declaration.
     */
    public function election()
    {
        // GP - 21-08-2026 code comment - Declaration election relationship
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the source that provides the declaration.
     */
    public function source()
    {
        // GP - 21-08-2026 code comment - Declaration source relationship
        return $this->belongsTo(Source::class);
    }

    /**
     * Get the source document from which the declaration was parsed.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - Declaration source document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }

    /**
     * Get the assets for the declaration.
     */
    public function assets()
    {
        // GP - 21-08-2026 code comment - Declaration assets relationship
        return $this->hasMany(Asset::class);
    }

    /**
     * Get the properties for the declaration.
     */
    public function properties()
    {
        // GP - 21-08-2026 code comment - Declaration properties relationship
        return $this->hasMany(Property::class);
    }

    /**
     * Get the security holdings for the declaration.
     */
    public function holdings()
    {
        // GP - 21-08-2026 code comment - Declaration holdings relationship
        return $this->hasMany(SecurityHolding::class);
    }

    /**
     * Get the liabilities for the declaration.
     */
    public function liabilities()
    {
        // GP - 21-08-2026 code comment - Declaration liabilities relationship
        return $this->hasMany(Liability::class);
    }

    /**
     * Get the income records for the declaration.
     */
    public function incomeRecords()
    {
        // GP - 21-08-2026 code comment - Declaration income records relationship
        return $this->hasMany(IncomeRecord::class);
    }
}
