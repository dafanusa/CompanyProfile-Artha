<?php

namespace App\Support;

use App\Models\Project;

final class ProjectGallery
{
    /** @param iterable<Project> $projects */
    public static function forProjects(iterable $projects): array
    {
        $galleries = [];
        foreach ($projects as $project) {
            $galleries[$project->id] = self::forProject($project);
        }

        return $galleries;
    }

    public static function forProject(Project $project): array
    {
        $title = ab_tr($project->title);
        // Keep the admin's sort order intact and show the selected cover only once.
        $images = $project->images->pluck('image_path')
            ->prepend($project->coverPath())
            ->filter()
            ->unique()
            ->values()
            ->map(fn (string $path) => ['url' => asset($path), 'caption' => $title]);

        return [
            'title' => $title,
            'category' => ab_tr($project->category->name ?? 'Proyek EPC'),
            'location' => ab_tr($project->location ?? ''),
            'images' => $images->all(),
        ];
    }
}
