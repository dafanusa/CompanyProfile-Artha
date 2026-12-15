<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $members = TeamMember::ordered()->paginate(12);

        return view('admin.team-members.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.team-members.form', ['member' => new TeamMember()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['photo'] = $this->replacePublicFile($request->file('photo'), 'team');

        TeamMember::create($data);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Anggota struktur organisasi berhasil ditambahkan.');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('admin.team-members.form', ['member' => $teamMember]);
    }

    public function update(Request $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['photo'] = $this->replacePublicFile($request->file('photo'), 'team', $teamMember->photo);

        $teamMember->update($data);

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Data anggota organisasi berhasil diperbarui.');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $this->deletePublicFile($teamMember->photo);
        $teamMember->delete();

        return redirect()->route('admin.team-members.index')
            ->with('success', 'Anggota organisasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMember(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:120'],
            'photo' => $this->imageUploadRules(),
            'bio' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:150'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
