<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Security extends Model
{
    protected $fillable = [
        'security_type',
        'name',
        'symbol',
        'isin',
        'exchange',
        'issuer_name',
        'sector',
        'industry',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    /**
     * Get the holdings associated with this security.
     */
    public function holdings()
    {
        // GP - 21-08-2026 code comment - Security holdings relationship
        return $this->hasMany(SecurityHolding::class);
    }
}
