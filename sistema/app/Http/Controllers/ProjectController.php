<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->user()->projects()->create($this->validar($request));

        return redirect()->route('projects.index')->with('status', 'Projeto criado.');
    }

    public function edit(Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        $project->update($this->validar($request));

        return redirect()->route('projects.index')->with('status', 'Projeto atualizado.');
    }

    public function destroy(Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);
        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Projeto removido.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', 'in:planejamento,em_andamento,concluido'],
        ]);
    }
}