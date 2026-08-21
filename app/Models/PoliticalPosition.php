<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliticalPosition extends Model
{
    protected $fillable = [
        'person_id',
        'party_id',
        'position',
        'state_id',
        'constituency_id',
        'start_date',
        'end_date',
        'source_document_id',
        'metadata'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'metadata' => 'array'
    ];

    /**
     * Get the person who holds the position.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - PoliticalPosition person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the political party associated with the position.
     */
    public function party()
    {
        // GP - 21-08-2026 code comment - PoliticalPosition party relationship
        return $this->belongsTo(PoliticalParty::class);
    }

    /**
     * Get the state associated with the position.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - PoliticalPosition state relationship
        return $this->belongsTo(State::class);
    }

    /**
     * Get the constituency associated with the position.
     */
    public function constituency()
    {
        // GP - 21-08-2026 code comment - PoliticalPosition constituency relationship
        return $this->belongsTo(Constituency::class);
    }

    /**
     * Get the source document that verified the position.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - PoliticalPosition document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
