<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display all specialist EPC services.
     */
    public function index(): View
    {
        $settings = WebsiteSetting::getAllKeyed();
        $services = Service::active()->ordered()->get();

        return view('frontend.services.index', compact('settings', 'services'));
    }

    /**
     * Display the detail page for a specialist EPC service.
     */
    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        $otherServices = Service::active()
            ->where('id', '!=', $service->id)
            ->ordered()
            ->get();

        return view('frontend.services.show', compact('service', 'otherServices'));
    }
}
