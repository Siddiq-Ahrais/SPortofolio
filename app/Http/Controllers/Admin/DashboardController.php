<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Experience;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard overview.
     */
    public function index()
    {
        $stats = [
            'total_projects'    => Project::count(),
            'featured_projects' => Project::featured()->count(),
            'total_experiences' => Experience::count(),
        ];

        $recentProjects = Project::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProjects'));
    }
}
