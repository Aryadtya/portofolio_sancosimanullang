<?php

declare(strict_types=1);

function renderBadge(string $label, string $variant = 'default'): string
{
    $classes = [
        'default' => 'bg-slate-100 text-slate-700',
        'success' => 'bg-emerald-100 text-emerald-700',
        'warning' => 'bg-yellow-100 text-yellow-700',
        'danger' => 'bg-emerald-100 text-emerald-700',
        'info' => 'bg-blue-100 text-blue-700',
    ];

    $class = $classes[$variant] ?? $classes['default'];
    return '<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ' . e($class) . '">' . e($label) . '</span>';
}
