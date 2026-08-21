<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchlistItem extends Model
{
    protected $fillable = [
        'workspace_id',
        'person_id',
        'created_by'
    ];

    /**
     * Get the workspace that owns the watchlist item.
     */
    public function workspace()
    {
        // GP - 21-08-2026 code comment - WatchlistItem workspace relationship
        return $this->belongsTo(Workspace::class);
    }

    /**
     * Get the person watched.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - WatchlistItem person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the user who added the watchlist item.
     */
    public function creator()
    {
        // GP - 21-08-2026 code comment - WatchlistItem creator relationship
        return $this->belongsTo(User::class, 'created_by');
    }
}
