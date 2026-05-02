<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Experience;

class PublicController extends Controller
{
    /**
     * Homepage — static portfolio page with hardcoded GitHub data.
     * No database dependency for the public-facing homepage.
     */
    public function home()
    {
        return view('public.home');
    }

    /**
     * All projects page (future use — database driven).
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
