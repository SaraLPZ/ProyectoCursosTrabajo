<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turno extends Model
{
    protected $table = 'turnos';

    protected $fillable = ['nombre', 'h_inicio', 'h_fin'];

    public function ediciones(): HasMany
    {
        return $this->hasMany(Edicion::class);
    }
}
