<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\EntrepriseConstruction;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['entrepriseConstruction', 'client', 'employees'])->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $companies = EntrepriseConstruction::all();
        $clients = Client::all();
        $employees = Employee::all();
        return view('projects.create', compact('companies', 'clients', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'entreprise_construction_id' => 'required|exists:entreprise_constructions,id',
            'client_id' => 'required|exists:clients,id',
            'employees' => 'array',
            'employees.*' => 'exists:employees,id',
        ]);

        $project = Project::create($request->except('employees'));
        
        if ($request->has('employees')) {
            $project->employees()->attach($request->employees);
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['entrepriseConstruction', 'client', 'employees']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $companies = EntrepriseConstruction::all();
        $clients = Client::all();
        $employees = Employee::all();
        $project->load('employees');
        return view('projects.edit', compact('project', 'companies', 'clients', 'employees'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_name' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'entreprise_construction_id' => 'required|exists:entreprise_constructions,id',
            'client_id' => 'required|exists:clients,id',
            'employees' => 'array',
            'employees.*' => 'exists:employees,id',
        ]);

        $project->update($request->except('employees'));
        
        if ($request->has('employees')) {
            $project->employees()->sync($request->employees);
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function start(Project $project)
    {
        $message = $project->start();
        return redirect()->back()->with('success', $message);
    }

    public function finish(Project $project)
    {
        $message = $project->finish();
        return redirect()->back()->with('success', $message);
    }
}
