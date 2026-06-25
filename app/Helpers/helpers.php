<?php
/**
 * Extract the YouTube video ID from a URL.
 * Supports standard, shortened, and embed URLs.
 */
if (!function_exists('getYoutubeId')) {
    function getYoutubeId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        $pattern = '/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([^&\/\s]+)/';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
}

if (!function_exists('getYoutubeEmbedUrl')) {
    /**
     * Convert a YouTube URL to an embed URL.
     * Returns null if URL is empty or invalid.
     */
    function getYoutubeEmbedUrl(?string $url): ?string
    {
        $id = getYoutubeId($url);
        if (empty($id)) {
            return null;
        }
        return "https://www.youtube.com/embed/{$id}";
    }
}
?>
