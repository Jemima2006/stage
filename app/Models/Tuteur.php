<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tuteur extends Model
{
    /** @use HasFactory<\Database\Factories\TuteurFactory> */
    use HasFactory;
    public function eleves(): HasMany
    {
        return $this->hasMany(Eleve::class);
    }
}
