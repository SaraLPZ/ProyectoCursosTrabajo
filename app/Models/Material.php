<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Material extends Model
{
    protected $table = 'materiales';

    protected $fillable = ['nombre'];

    public function cursos(): BelongsToMany
    {
        return $this->belongsToMany(Curso::class, 'cursos_materiales')
            ->withTimestamps();
    }
}
