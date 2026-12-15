<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $inquiries = ContactInquiry::with('service')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'status'));
    }

    public function show(ContactInquiry $inquiry): View
    {
        if (is_null($inquiry->read_at)) {
            $inquiry->update(['read_at' => now()]);
        }

        $inquiry->load('service');

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,quoted,closed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated + [
            'read_at' => $inquiry->read_at ?? now(),
        ]);

        return back()->with('success', 'Status pengajuan penawaran berhasil diperbarui.');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Data pengajuan penawaran berhasil dihapus.');
    }
}
