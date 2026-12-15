<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterSubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $subscribers = NewsletterSubscriber::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('subscribed_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.subscribers.index', compact('subscribers', 'status'));
    }

    public function update(Request $request, NewsletterSubscriber $subscriber): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,unsubscribed'],
        ]);

        $subscriber->update($validated);

        return back()->with('success', 'Status pelanggan newsletter diperbarui.');
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('success', 'Pelanggan newsletter dihapus.');
    }

    public function export(): StreamedResponse
    {
        $subscribers = NewsletterSubscriber::where('status', 'active')
            ->orderBy('email')
            ->get(['email', 'name', 'subscribed_at']);

        return response()->streamDownload(function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Email', 'Nama', 'Tanggal Langganan']);
            foreach ($subscribers as $sub) {
                fputcsv($handle, [
                    $sub->email,
                    $sub->name ?? '',
                    optional($sub->subscribed_at)->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($handle);
        }, 'newsletter-subscribers.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
