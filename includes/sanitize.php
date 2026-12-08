<?php

declare(strict_types=1);

function sanitize_text(string $value, bool $allowHtml = false): string
{
    $trimmed = trim($value);
    if ($allowHtml) {
        return strip_tags($trimmed, '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><code><pre><span><img>');
    }

    return htmlspecialchars(strip_tags($trimmed), ENT_QUOTES, 'UTF-8');
}

function sanitize_email(string $value): string
{
    return strtolower(trim(filter_var($value, FILTER_SANITIZE_EMAIL) ?: ''));
}

function sanitize_url(string $value): string
{
    $trimmed = trim($value);
    if ($trimmed === '') {
        return '';
    }

    $sanitized = filter_var($trimmed, FILTER_SANITIZE_URL);
    return is_string($sanitized) ? $sanitized : '';
}

function sanitize_int(mixed $value, int $default = 0): int
{
    $cleaned = filter_var($value, FILTER_VALIDATE_INT);
    return $cleaned !== false ? (int) $cleaned : $default;
}

function sanitize_json_array(mixed $value): array
{
    if (!is_array($value)) {
        return [];
    }

    $result = [];
    foreach ($value as $item) {
        $result[] = is_scalar($item) ? (string) $item : null;
    }

    return array_values(array_filter($result, fn ($item) => $item !== null));
}
