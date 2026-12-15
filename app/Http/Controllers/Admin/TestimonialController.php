<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $testimonials = Testimonial::with('project')->ordered()->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $projects = Project::active()->ordered()->get(['id', 'title']);

        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['rating' => 5]),
            'projects' => $projects,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['avatar'] = $this->replacePublicFile($request->file('avatar'), 'testimonials');

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni rekanan berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $projects = Project::active()->ordered()->get(['id', 'title']);

        return view('admin.testimonials.form', compact('testimonial', 'projects'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['avatar'] = $this->replacePublicFile($request->file('avatar'), 'testimonials', $testimonial->avatar);

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni rekanan berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->deletePublicFile($testimonial->avatar);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimoni rekanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTestimonial(Request $request): array
    {
        $validated = $request->validate([
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'client_name' => ['required', 'string', 'max:150'],
            'client_position' => ['required', 'string', 'max:150'],
            'company_name' => ['required', 'string', 'max:150'],
            'avatar' => $this->imageUploadRules(),
            'quote' => ['required', 'string', 'max:1500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured', true);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
