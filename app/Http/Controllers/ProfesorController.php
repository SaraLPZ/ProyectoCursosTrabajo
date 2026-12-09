<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfesorController extends Controller
{
    public function index(Request $request): Response
    {
        $profesores = Profesor::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%");
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('profesores/Index', [
            'profesores' => $profesores,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('profesores/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:profesores,email',
            'telefono' => 'nullable|string|max:30',
            'observaciones' => 'nullable|string',
        ]);

        Profesor::create($validated);

        return redirect()
            ->route('profesores')
            ->with('success', 'Profesor creado correctamente.');
    }

    public function edit(Profesor $profesor): Response
    {
        return Inertia::render('profesores/Edit', [
            'profesor' => $profesor,
        ]);
    }

    public function update(Request $request, Profesor $profesor): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:profesores,email,'.$profesor->id,
            'telefono' => 'nullable|string|max:30',
            'observaciones' => 'nullable|string',
        ]);

        $profesor->update($validated);

        return redirect()
            ->route('profesores')
            ->with('success', 'Profesor actualizado correctamente.');
    }

    public function destroy(Profesor $profesor): RedirectResponse
    {
        $profesor->delete();

        return redirect()
            ->route('profesores')
            ->with('success', 'Profesor eliminado correctamente.');
    }
}
