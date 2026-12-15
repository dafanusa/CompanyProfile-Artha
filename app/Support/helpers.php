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
