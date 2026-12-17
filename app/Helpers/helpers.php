<?php

if (!function_exists('linkify')) {
    /**
     * Convert URLs and meeting links inside plain text into clickable HTML links.
     * Automatically escapes text to prevent XSS, strips trailing sentence punctuation,
     * and supports Tailwind classes as well as inline email styles.
     *
     * @param string|null $text
     * @param string $styleOrClass
     * @return string
     */
    function linkify(?string $text, string $styleOrClass = 'text-blue-600 underline hover:text-blue-800 font-semibold break-all'): string
    {
        if ($text === null || trim($text) === '') {
            return '';
        }

        // 1. Escape HTML entities for XSS prevention
        $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        // 2. Determine class vs style attribute: Tailwind classes may contain ':' (e.g. hover:underline), so check for ';' or CSS properties
        $isInlineStyle = str_contains($styleOrClass, ';') || preg_match('/^(color|font|background|text|padding|margin|display):/i', trim($styleOrClass));
        $attr = $isInlineStyle
            ? 'style="' . htmlspecialchars($styleOrClass, ENT_QUOTES, 'UTF-8') . '"'
            : 'class="' . htmlspecialchars($styleOrClass, ENT_QUOTES, 'UTF-8') . '"';

        // External link icon for web UI (omitted for inline styles / email)
        $icon = '';
        if (!$isInlineStyle) {
            $icon = ' <svg class="w-3.5 h-3.5 inline shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>';
        }

        // 3. Match URLs starting with http://, https://, www., or common platforms (meet.google.com, zoom.us, bit.ly, wa.me, etc.)
        $pattern = '~(https?://[^\s<]+|www\.[^\s<]+|(?:meet\.google\.com|zoom\.us|bit\.ly|wa\.me|teams\.microsoft\.com)/[^\s<]+)~i';

        $result = preg_replace_callback($pattern, function ($matches) use ($attr, $icon) {
            $url = $matches[1];
            $trailing = '';

            // Strip trailing punctuation that belongs to the sentence, not the URL
            while (preg_match('/[.,;:!?)]$/', $url)) {
                $trailing = substr($url, -1) . $trailing;
                $url = substr($url, 0, -1);
            }

            $href = $url;
            if (stripos($href, 'http://') !== 0 && stripos($href, 'https://') !== 0) {
                $href = 'https://' . $href;
            }

            return '<a href="' . $href . '" target="_blank" rel="noopener noreferrer" ' . $attr . '>' . $url . $icon . '</a>' . $trailing;
        }, $safeText);

        return nl2br($result);
    }
}
