<?php

namespace App\Providers;

use App\Models\ContactInquiry;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        $forwardedProto = strtolower((string) request()->header('x-forwarded-proto', ''));
        $host = strtolower((string) request()->getHost());
        if ($forwardedProto === 'https' || str_contains($host, 'ngrok')) {
            URL::forceScheme('https');
        }

        Service::saved(fn () => Cache::forget('layout.footer_services'));
        Service::deleted(fn () => Cache::forget('layout.footer_services'));

        View::composer(['layouts.*', 'frontend.*', 'components.*', 'admin.*'], function ($view) {
            static $footerServicesMemo = null;

            $view->with('siteSettings', WebsiteSetting::getAllKeyed());

            if ($footerServicesMemo === null) {
                try {
                    $footerServicesMemo = Cache::remember('layout.footer_services', 300, function () {
                        if (! Schema::hasTable('services')) {
                            return collect();
                        }

                        return Service::active()->ordered()->take(6)->get(['id', 'title', 'slug']);
                    });
                } catch (\Throwable) {
                    $footerServicesMemo = collect();
                }
            }

            $view->with('footerServices', $footerServicesMemo);
        });

        View::composer('admin.*', function ($view) {
            static $unreadMemo = null;

            if ($unreadMemo === null) {
                try {
                    $unreadMemo = Schema::hasTable('contact_inquiries')
                        ? ContactInquiry::whereNull('read_at')->count()
                        : 0;
                } catch (\Throwable) {
                    $unreadMemo = 0;
                }
            }

            $view->with('unreadInquiriesCount', $unreadMemo);
        });
    }
}
