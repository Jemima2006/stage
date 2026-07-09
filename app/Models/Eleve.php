<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Eleve extends Model
{
    /** @use HasFactory<\Database\Factories\EleveFactory> */
    use HasFactory;

    public function classeroom(): BelongsTo
    {
        return $this->belongsTo(Classeroom::class);
    }

    public function tuteur(): BelongsTo
    {
        return $this->belongsTo(Tuteur::class);
    }

    
}
