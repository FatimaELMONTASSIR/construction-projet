<?php

namespace App\Http\Controllers;

use App\Models\EntrepriseConstruction;
use Illuminate\Http\Request;

class EntrepriseConstructionController extends Controller
{
    public function index()
    {
        $companies = EntrepriseConstruction::with('projects')->get();
        return view('entreprise_constructions.index', compact('companies'));
    }

    public function create()
    {
        return view('entreprise_constructions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        EntrepriseConstruction::create($request->all());

        return redirect()->route('entreprise_constructions.index')
            ->with('success', 'Construction company created successfully.');
    }

    public function show(EntrepriseConstruction $entrepriseConstruction)
    {
        $entrepriseConstruction->load('projects.client');
        return view('entreprise_constructions.show', compact('entrepriseConstruction'));
    }

    public function edit(EntrepriseConstruction $entrepriseConstruction)
    {
        return view('entreprise_constructions.edit', compact('entrepriseConstruction'));
    }

    public function update(Request $request, EntrepriseConstruction $entrepriseConstruction)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        $entrepriseConstruction->update($request->all());

        return redirect()->route('entreprise_constructions.index')
            ->with('success', 'Construction company updated successfully.');
    }

    public function destroy(EntrepriseConstruction $entrepriseConstruction)
    {
        $entrepriseConstruction->delete();

        return redirect()->route('entreprise_constructions.index')
            ->with('success', 'Construction company deleted successfully.');
    }
}
