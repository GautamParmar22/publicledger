<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name', 'code', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Get the constituencies for the state.
     */
    public function constituencies()
    {
        // GP - 21-08-2026 code comment - State constituencies relationship
        return $this->hasMany(Constituency::class);
    }
}
