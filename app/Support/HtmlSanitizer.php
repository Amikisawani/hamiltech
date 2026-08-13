<?php

namespace App\Support;

class HtmlSanitizer
{
    private const ALLOWED = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><a><code><pre>';

    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $clean = strip_tags($html, self::ALLOWED);

        return preg_replace_callback('/<a\s+([^>]+)>/i', function (array $matches) {
            if (! preg_match('/href\s*=\s*([\'"])(.*?)\1/i', $matches[1], $href)) {
                return '<a>';
            }

            $url = trim($href[2]);
            if (! preg_match('/^https?:\/\//i', $url)) {
                return '<a>';
            }

            return '<a href="'.e($url).'" rel="noopener noreferrer" target="_blank">';
        }, $clean) ?: $clean;
    }
}
