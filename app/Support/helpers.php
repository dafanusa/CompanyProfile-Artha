<?php

use App\Support\LocaleTranslator;

if (! function_exists('ab_tr')) {
    /**
     * Translate dynamic database / settings copy to the active frontend locale ('id' or 'en').
     */
    function ab_tr(?string $text): string
    {
        return LocaleTranslator::translate($text);
    }
}

if (! function_exists('ab_video_url')) {
    /**
     * Serve video directly as a static CDN-cacheable file in production (Apache/LiteSpeed/Nginx),
     * while falling back to the stateless Range-capable /stream-video route under php artisan serve.
     */
    function ab_video_url(?string $relativePath): ?string
    {
        $normalized = ltrim(str_replace('\\', '/', (string) $relativePath), '/');
        if ($normalized === '' || ! is_file(public_path($normalized))) {
            return null;
        }

        if (PHP_SAPI === 'cli-server') {
            return route('media.video', ['path' => $normalized]);
        }

        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $normalized)));

        return asset($encodedPath);
    }
}
