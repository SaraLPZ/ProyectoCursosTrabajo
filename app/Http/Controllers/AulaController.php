<?php

namespace App\Http\Controllers;
use App\Models\Curso;
use Inertia\Inertia;

use Illuminate\Http\Request;

class AulaController extends Controller
{
     public function index()
    {
        return Inertia::render('AulasDirecto', [
            'cursos' => Curso::all(),
        ]);
    }
}
