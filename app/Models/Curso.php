<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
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
=======

class Curso extends Model
{
    protected $fillable = [
        'nombre_curso',
        'profesor',
        'email',
        'aula',
        'temario',
        'turno',
        'dia_comienzo',
        'dia_final',
        'tecnico',
        'codigo_especialidad',
    ];
    public function alumnos()
{
    return $this->hasMany(Alumno::class);
}
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
}
