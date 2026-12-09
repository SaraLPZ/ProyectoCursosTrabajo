<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    protected $table = 'alumnos';

    protected $fillable = [
        'nombre', 'apellidos', 'email', 'dni_nie',
        'domicilio', 'cod_postal', 'observaciones',
    ];

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
=======

class Alumno extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'dni',
        'f_nacimiento',
        'email',
        'telefono',
        'codigo_postal',
        'curso_id',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function faltas()
    {
        return $this->hasMany(Falta::class);
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    }
}
