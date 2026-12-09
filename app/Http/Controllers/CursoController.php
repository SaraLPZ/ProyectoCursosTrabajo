<?php

namespace App\Http\Controllers;
<<<<<<< HEAD

use App\Models\Curso;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CursoController extends Controller
{
    public function index(Request $request)
    {
        $cursos = Curso::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombre_curso', 'like', "%{$search}%")
                    ->orWhere('cod_especialidad', 'like', "%{$search}%");
            })
            ->orderBy('nombre_curso')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('cursos/Index', [
            'cursos' => $cursos,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('cursos/Create');
=======
use Inertia\Inertia;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        return Inertia::render('Cursos',[
            'cursos' => Curso::orderBy('id','desc')->get(),
        ]);
    }
    public function show(Curso $curso)
    {
        return Inertia::render('CursoDetalle', [
        'curso' => $curso,
    ]);
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    }

    public function store(Request $request)
    {
<<<<<<< HEAD
        $validated = $request->validate([
            'cod_especialidad' => 'required|string|max:255|unique:cursos,cod_especialidad',
            'nombre_curso' => 'required|string|max:255',
            'duracion' => 'nullable|integer|min:0',
            'h_practicas' => 'nullable|integer|min:0',
            'software_pliego' => 'boolean',
            'material_pliego' => 'boolean',
        ]);

        Curso::create($validated);

        return redirect()
            ->route('cursos')
            ->with('success', 'Curso creado correctamente.');
    }

    public function show(Curso $curso)
    {
        $curso->load(['software', 'materiales']);

        return Inertia::render('cursos/Show', [
            'curso' => $curso,
            'ediciones' => $curso->ediciones()
                ->with(['profesor', 'aula', 'turno'])
                ->orderBy('f_inicio')
                ->orderBy('num_curso')
                ->get(),
        ]);
    }

    public function edit(Curso $curso)
    {
        return Inertia::render('cursos/Edit', [
            'curso' => $curso,
        ]);
    }

    public function update(Request $request, Curso $curso)
    {
        $validated = $request->validate([
            'cod_especialidad' => 'required|string|max:255|unique:cursos,cod_especialidad,'.$curso->id,
            'nombre_curso' => 'required|string|max:255',
            'duracion' => 'nullable|integer|min:0',
            'h_practicas' => 'nullable|integer|min:0',
            'software_pliego' => 'boolean',
            'material_pliego' => 'boolean',
        ]);

        $curso->update($validated);

        return redirect()
            ->route('cursos')
            ->with('success', 'Curso actualizado correctamente.');
    }

    public function destroy(Curso $curso)
    {
        $curso->delete();

        return redirect()
            ->route('cursos')
            ->with('success', 'Curso eliminado correctamente.');
    }
}
=======
        $data = $request->validate([
            'nombre_curso' => 'required|string',
            'profesor' => 'required|string',
            'email' => 'required|string',
            'aula' => 'required|string',
            'temario' => 'required|string',
            'turno' => 'required|in:manana,tarde',
            'dia_comienzo' => 'required|date',
            'dia_final' => 'required|date',
            'tecnico' => 'required|string',
            'codigo_especialidad' => 'required|string',
        ]);

        Curso::create($data);

        return redirect()->back()->with('success','Curso creado correctamente');
    }
    //Editar registro
    public function update(Request $request, Curso $curso)
     {
        $data = $request->validate([
            'nombre_curso' => 'required|string',
            'profesor' => 'required|string',
            'email' => 'required|string',
            'aula' => 'required|string',
            'temario' => 'required|string',
            'turno' => 'required|in:manana,tarde',
            'dia_comienzo' => 'required|date',
            'dia_final' => 'required|date',
            'tecnico' => 'required|string',
            'codigo_especialidad' => 'required|string',
        ]);

        $curso->update($data);

        return back()->with('success', 'Curso actualizado correctamente');
     }
    //Delete
    public function destroy(Curso $curso)
    {
        $curso->delete();//aunque salga en rojo en vsc es problema del propio visual, funciona

        return redirect()->back()->with('success', 'Curso eliminado');
    }
    
}
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
