<?php

declare(strict_types=1);

function renderAlert(string $type, string $message): string
{
    $styles = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'error' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'info' => 'border-blue-200 bg-blue-50 text-blue-700',
        'warning' => 'border-yellow-200 bg-yellow-50 text-yellow-700',
    ];

    $class = $styles[$type] ?? $styles['info'];
    return '<div class="rounded-lg border px-4 py-3 ' . e($class) . '">' . e($message) . '</div>';
}
