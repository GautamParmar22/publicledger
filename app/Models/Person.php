<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Person extends Model
{
    protected $fillable = [
        'uuid',
        'full_name',
        'first_name',
        'middle_name',
        'last_name',
        'person_type',
        'gender',
        'date_of_birth',
        'status',
        'metadata'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'metadata' => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        // GP - 21-08-2026 code comment - Person boot and generate UUID
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the declarations for the person.
     */
    public function declarations()
    {
        // GP - 21-08-2026 code comment - Person declarations relationship
        return $this->hasMany(Declaration::class);
    }

    /**
     * Get the positions for the person.
     */
    public function positions()
    {
        // GP - 21-08-2026 code comment - Person positions relationship
        return $this->hasMany(PoliticalPosition::class);
    }

    /**
     * Get the assets for the person.
     */
    public function assets()
    {
        // GP - 21-08-2026 code comment - Person assets relationship
        return $this->hasMany(Asset::class);
    }

    /**
     * Get the properties for the person.
     */
    public function properties()
    {
        // GP - 21-08-2026 code comment - Person properties relationship
        return $this->hasMany(Property::class);
    }

    /**
     * Get the security holdings for the person.
     */
    public function holdings()
    {
        // GP - 21-08-2026 code comment - Person holdings relationship
        return $this->hasMany(SecurityHolding::class);
    }

    /**
     * Get the liabilities for the person.
     */
    public function liabilities()
    {
        // GP - 21-08-2026 code comment - Person liabilities relationship
        return $this->hasMany(Liability::class);
    }

    /**
     * Get the income records for the person.
     */
    public function incomeRecords()
    {
        // GP - 21-08-2026 code comment - Person income records relationship
        return $this->hasMany(IncomeRecord::class);
    }

    /**
     * Get the changes detected for the person.
     */
    public function changes()
    {
        // GP - 21-08-2026 code comment - Person data changes relationship
        return $this->hasMany(DataChange::class);
    }

    /**
     * Get the workspaces watchlist items referencing the person.
     */
    public function watchlists()
    {
        // GP - 21-08-2026 code comment - Person watchlists relationship
        return $this->hasMany(WatchlistItem::class);
    }
}
