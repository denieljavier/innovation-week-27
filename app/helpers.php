<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function google_form_url(mixed $value): ?string
{
    if (!is_string($value) || trim($value) === '') {
        return null;
    }

    $url = trim($value);
    $parts = parse_url($url);
    if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https') {
        return null;
    }

    $host = strtolower($parts['host'] ?? '');
    if (!in_array($host, ['docs.google.com', 'forms.gle'], true)) {
        return null;
    }

    return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
}

function google_form_embed_url(mixed $value): ?string
{
    $url = google_form_url($value);
    $host = $url === null ? '' : strtolower((string) parse_url($url, PHP_URL_HOST));
    if ($url === null || $host !== 'docs.google.com') {
        return null;
    }

    return $url;
}
