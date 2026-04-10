<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class projects extends Controller
{
    public function index(Request $request)
    {
        $query = Project::where('created_by', Auth::id())->latest();

        $search = trim($request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $status = trim($request->input('status', ''));
        if ($status !== '' && $status !== 'all') {
            $query->where('status', $status);
        }

        $projects = $query->paginate(12)->withQueryString();

        return view('projects', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:En cours,En pause,Terminé'],
        ]);

        Project::create([
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'status'      => $validated['status'],
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('projects')->with('success', 'Projet créé.');
    }

    public function show(Project $project)
    {
        return view('project-detail', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:En cours,En pause,Terminé'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Projet mis à jour.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects')->with('success', 'Projet supprimé.');
    }
}
