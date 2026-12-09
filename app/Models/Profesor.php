<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesor extends Model
{
    protected $table = 'profesores';

    protected $fillable = ['nombre', 'email', 'telefono', 'observaciones'];

    public function ediciones(): HasMany
    {
        return $this->hasMany(Edicion::class);
    }
}
