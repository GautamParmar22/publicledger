<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constituency extends Model
{
    protected $fillable = ['state_id', 'name', 'code', 'constituency_type', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Get the state that owns the constituency.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - Constituency state relationship
        return $this->belongsTo(State::class);
    }
}
