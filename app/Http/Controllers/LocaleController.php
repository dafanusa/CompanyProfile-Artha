<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    /**
     * Switch application UI language between Indonesian (id) and English (en).
     */
    public function switch(string $locale): RedirectResponse
    {
        if (in_array($locale, ['id', 'en'], true)) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
            cookie()->queue(cookie('ab_locale', $locale, 60 * 24 * 30));
        }

        return back();
    }
}
