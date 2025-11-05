<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fournisseurs = Fournisseur::orderBy('raison_sociale')->paginate(10);
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fournisseurs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'raison_sociale' => ['required', 'string', 'max:255', 'unique:fournisseurs,raison_sociale'],
            'siret' => ['required', 'digits:14'],
            'ville' => ['required', 'string', 'max:100'],
            'email_contact' => ['required', 'email'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $validated['actif'] = $request->boolean('actif', true);

        Fournisseur::create($validated);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Fournisseur $fournisseur)
    {
        return view('fournisseurs.show', compact('fournisseur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'raison_sociale' => ['required', 'string', 'max:255', 'unique:fournisseurs,raison_sociale,' . $fournisseur->id],
            'siret' => ['required', 'digits:14'],
            'ville' => ['required', 'string', 'max:100'],
            'email_contact' => ['required', 'email'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $validated['actif'] = $request->boolean('actif', true);

        $fournisseur->update($validated);

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fournisseur $fournisseur)
    {
        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')
            ->with('success', 'Fournisseur supprimé.');
    }
}
