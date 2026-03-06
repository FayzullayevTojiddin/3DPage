<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_active', true)->latest()->paginate(6);

        return view('frontend.project.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->increment('views');

        return view('frontend.project.show', compact('project'));
    }
}
