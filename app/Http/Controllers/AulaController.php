<?php

namespace App\Http\Controllers;
<<<<<<< HEAD

use App\Models\Aula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AulaController extends Controller
{
    public function index(Request $request): Response
    {
        $aulas = Aula::query()
            ->when($request->search, function ($query, $search) {
                $query->where('num_aula', 'like', "%{$search}%")
                    ->orWhere('planta', 'like', "%{$search}%")
                    ->orWhere('modelo', 'like', "%{$search}%");
            })
            ->orderBy('num_aula')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('aulas/Index', [
            'aulas' => $aulas,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('aulas/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'num_aula' => 'required|string|max:255|unique:aulas,num_aula',
            'planta' => 'nullable|string|max:255',
            'n_equipos' => 'nullable|integer|min:0',
            'modelo' => 'nullable|string|max:255',
        ]);

        $validated['n_equipos'] ??= 0;

        Aula::create($validated);

        return redirect()
            ->route('aulas')
            ->with('success', 'Aula creada correctamente.');
    }

    public function edit(Aula $aula): Response
    {
        return Inertia::render('aulas/Edit', [
            'aula' => $aula,
        ]);
    }

    public function update(Request $request, Aula $aula): RedirectResponse
    {
        $validated = $request->validate([
            'num_aula' => 'required|string|max:255|unique:aulas,num_aula,'.$aula->id,
            'planta' => 'nullable|string|max:255',
            'n_equipos' => 'nullable|integer|min:0',
            'modelo' => 'nullable|string|max:255',
        ]);

        $validated['n_equipos'] ??= 0;

        $aula->update($validated);

        return redirect()
            ->route('aulas')
            ->with('success', 'Aula actualizada correctamente.');
    }

    public function destroy(Aula $aula): RedirectResponse
    {
        $aula->delete();

        return redirect()
            ->route('aulas')
            ->with('success', 'Aula eliminada correctamente.');
    }
=======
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
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
}
