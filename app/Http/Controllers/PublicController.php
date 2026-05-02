<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Experience;

class PublicController extends Controller
{
    /**
     * Homepage — shows featured projects & all experiences.
     */
    public function home()
    {
        $featuredProjects = Project::featured()->ordered()->get();
        $experiences      = Experience::chronological()->get();

        return view('public.home', compact('featuredProjects', 'experiences'));
    }

    /**
     * All projects page.
     */
    public function projects()
    {
        $projects = Project::ordered()->get();

        return view('public.projects', compact('projects'));
    }

    /**
     * Single project detail page.
     */
    public function projectShow(Project $project)
    {
        return view('public.project-show', compact('project'));
    }
}
