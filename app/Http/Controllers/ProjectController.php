<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display full paginated project portfolio with server-side category & status filter.
     */
    public function index(Request $request): View
    {
        $categorySlug = $request->query('kategori');
        $status = $request->query('status');

        $categories = ProjectCategory::active()
            ->ordered()
            ->withCount(['projects' => fn ($q) => $q->active()])
            ->get();

        $projects = Project::active()
            ->with(['category', 'images'])
            ->withCount('images')
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when(in_array($status, ['completed', 'ongoing'], true), fn ($q) => $q->where('status', $status))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('frontend.projects.index', compact('projects', 'categories', 'categorySlug', 'status'));
    }

    /**
     * Display the detail page and full gallery for a project.
     */
    public function show(Project $project): View
    {
        abort_unless($project->is_active, 404);

        $project->load(['category', 'images', 'testimonials' => fn ($q) => $q->active()]);

        $relatedProjects = Project::active()
            ->with(['category', 'images'])
            ->withCount('images')
            ->where('id', '!=', $project->id)
            ->where('project_category_id', $project->project_category_id)
            ->ordered()
            ->take(3)
            ->get();

        return view('frontend.projects.show', compact('project', 'relatedProjects'));
    }
}
