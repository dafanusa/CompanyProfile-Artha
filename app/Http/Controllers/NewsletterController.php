<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterSubscriberRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    /**
     * Subscribe or reactivate an email address for company insights & updates.
     */
    public function store(StoreNewsletterSubscriberRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $email = strtolower(trim($validated['email']));

        $existing = NewsletterSubscriber::where('email', $email)->first();

        $isEn = app()->getLocale() === 'en';

        if ($existing && $existing->status === 'active') {
            $message = $isEn
                ? 'Your email address is already subscribed to our insights bulletin.'
                : 'Email Anda sudah terdaftar sebagai pelanggan buletin informasi kami.';
        } else {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $validated['name'] ?? $existing?->name,
                    'status' => 'active',
                    'subscribed_at' => now(),
                    'ip_address' => $request->ip(),
                ]
            );
            $message = $isEn
                ? 'Subscribed successfully! Look forward to our latest project updates and technical insights.'
                : 'Berhasil berlangganan! Nantikan pembaruan proyek dan artikel teknis terbaru kami.';
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 200);
        }

        return redirect(url()->previous() . '#artikel')
            ->with('newsletter_success', $message);
    }
}
