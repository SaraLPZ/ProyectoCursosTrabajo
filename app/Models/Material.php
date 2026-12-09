<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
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
=======

class Material extends Model
{
    //
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
}
