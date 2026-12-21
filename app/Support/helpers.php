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
    /** Serve local videos through the Range-capable media endpoint on every server. */
    function ab_video_url(?string $relativePath): ?string
    {
        $normalized = ltrim(str_replace('\\', '/', (string) $relativePath), '/');
        if ($normalized === '' || ! is_file(public_path($normalized))) {
            return null;
        }

        return route('media.video', ['path' => $normalized]);
    }
}
