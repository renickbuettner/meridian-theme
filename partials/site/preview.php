<?php
/** Draft preview for manually-routed pages: onStart() runs before the section component checks `_preview_token`. */

if (!function_exists('meridian_preview_same_path')) {
    /** Core compares the stored uri incl. its query (?draft=5) with the query-less current URL and never matches; compare paths. */
    function meridian_preview_same_path(string $storedUri, string $currentUrl): bool
    {
        $strip = static fn (string $uri): string => (string) strtok(\Url::makeRelative($uri), '?#');

        return $strip($storedUri) === $strip($currentUrl);
    }
}

if (!function_exists('meridian_preview_entry')) {
    function meridian_preview_entry(string $handle): ?\Tailor\Models\EntryRecord
    {
        $token = get('_preview_token');
        if (!is_string($token) || trim($token) === '' || !class_exists(\Tailor\Models\PreviewToken::class)) {
            return null;
        }

        try {
            // Validity, expiry and use count stay enforced by Tailor
            $record = \Tailor\Models\PreviewToken::checkToken(trim($token));
            if (!$record || !meridian_preview_same_path((string) $record->getRouteParam('uri', ''), \Url::current())) {
                return null;
            }
            if ($record->site_id && (int) $record->site_id !== (int) \Site::getSiteIdFromContext()) {
                return null;
            }

            $previewId = $record->getRouteParam('id');
            if (!$previewId) {
                return null;
            }

            return \Tailor\Models\EntryRecord::inSection($handle)->withoutGlobalScopes()->find($previewId);
        } catch (\Throwable) {
            return null;
        }
    }
}
