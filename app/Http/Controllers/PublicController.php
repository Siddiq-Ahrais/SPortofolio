<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Experience;

class PublicController extends Controller
{
    /**
     * Homepage — shows projects & experiences from database.
     * Falls back gracefully if DB is unavailable.
     */
    public function home()
    {
        try {
            $projects    = Project::ordered()->get();
            $experiences = Experience::chronological()->get();
        } catch (\Exception $e) {
            $projects    = collect();
            $experiences = collect();
        }

        return view('public.home', compact('projects', 'experiences'));
    }

    /**
     * All projects page.
     */
    public function projects()
    {
        try {
            $projects = Project::ordered()->get();
        } catch (\Exception $e) {
            $projects = collect();
        }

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
