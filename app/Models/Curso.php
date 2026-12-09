<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'cod_especialidad',
        'nombre_curso',
        'duracion',
        'h_practicas',
        'software_pliego',
        'material_pliego',
    ];

    protected function casts(): array
    {
        return [
            'duracion' => 'integer',
            'h_practicas' => 'integer',
            'software_pliego' => 'boolean',
            'material_pliego' => 'boolean',
        ];
    }

    public function ediciones(): HasMany
    {
        return $this->hasMany(Edicion::class);
    }

    public function software(): BelongsToMany
    {
        return $this->belongsToMany(Software::class, 'cursos_software')
            ->withTimestamps();
    }

    public function materiales(): BelongsToMany
    {
        return $this->belongsToMany(Material::class, 'cursos_materiales')
            ->withTimestamps();
    }
}
