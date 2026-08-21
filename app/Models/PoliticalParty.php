<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliticalParty extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'abbreviation',
        'election_commission_code',
        'state_id',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Get the state associated with the political party.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - PoliticalParty state relationship
        return $this->belongsTo(State::class);
    }
}
