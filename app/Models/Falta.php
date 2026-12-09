<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Falta extends Model
{
<<<<<<< HEAD
    protected $table = 'faltas';

    protected $fillable = [
        'matricula_id', 'fecha', 'tipo_falta_id',
        'estado_justificacion', 'motivo', 'justificante_pdf', 'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    public function tipoFalta(): BelongsTo
    {
        return $this->belongsTo(TipoFalta::class);
=======
    protected $fillable = [
        'alumno_id',
        'fecha',
        'justificada',
        'observaciones',
        'user_id',
        'justificante_pdf'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    }
}
