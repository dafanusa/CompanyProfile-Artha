<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\ContactInquiryNotification;
use App\Models\ContactInquiry;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    /**
     * Store a project consultation / quotation request with optional BoQ or drawing attachment.
     */
    public function store(StoreContactInquiryRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $serviceInterest = $validated['service_interest'] ?? null;
        if (! empty($validated['service_id'])) {
            $service = Service::find($validated['service_id']);
            $serviceInterest = $service?->title ?? $serviceInterest;
        }

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = 'storage/' . $file->store('inquiries', 'public');
        }

        $inquiry = ContactInquiry::create([
            'service_id' => $validated['service_id'] ?? null,
            'full_name' => $validated['full_name'],
            'company_name' => $validated['company_name'] ?? null,
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service_interest' => $serviceInterest,
            'project_brief' => $validated['project_brief'],
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $attachmentName,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $recipientEmail = WebsiteSetting::getValue('contact_email') ?: 'arthabuana.timika@gmail.com';
        try {
            Mail::to($recipientEmail)->send(new ContactInquiryNotification($inquiry));
        } catch (\Throwable $e) {
            report($e);
        }

        $message = app()->getLocale() === 'en'
            ? 'Thank you! Your quotation inquiry has been received. Our estimating team will reach out shortly.'
            : 'Terima kasih! Pengajuan penawaran Anda telah kami terima. Tim estimator kami akan segera menghubungi Anda.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'inquiry_id' => $inquiry->id,
            ], 201);
        }

        $target = str_contains(url()->previous(), '/hubungi-kami')
            ? route('contact.index') . '#hubungi-kami'
            : url('/#hubungi-kami');

        return redirect($target)
            ->with('inquiry_success', $message);
    }
}
