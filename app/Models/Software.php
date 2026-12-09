<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Software extends Model
{
    protected $table = 'software';

    protected $fillable = ['nombre'];

    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'cursos_software')
            ->withTimestamps();
    }

    public function licencias(): HasMany
    {
        return $this->hasMany(Licencia::class);
    }
}
