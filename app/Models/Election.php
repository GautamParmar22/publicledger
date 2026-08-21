<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $fillable = [
        'name',
        'election_type',
        'year',
        'state_id',
        'poll_date',
        'result_date',
        'metadata'
    ];

    protected $casts = [
        'poll_date' => 'date',
        'result_date' => 'date',
        'metadata' => 'array',
        'year' => 'integer'
    ];

    /**
     * Get the state associated with the election.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - Election state relationship
        return $this->belongsTo(State::class);
    }
}
