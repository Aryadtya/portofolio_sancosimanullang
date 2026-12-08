<?php

declare(strict_types=1);

function renderButton(string $label, string $type = 'button', string $variant = 'primary', string $href = '', string $class = ''): string
{
    $base = 'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2';
    $styles = [
        'primary' => 'bg-emerald-500 text-white hover:bg-emerald-600 focus:ring-emerald-500',
        'secondary' => 'bg-slate-900 text-white hover:bg-slate-700 focus:ring-slate-900',
        'outline' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-200',
        'danger' => 'bg-emerald-700 text-white hover:bg-emerald-600 focus:ring-emerald-700',
    ];

    $classes = trim($base . ' ' . ($styles[$variant] ?? $styles['primary']) . ' ' . $class);

    if ($href !== '') {
        return '<a href="' . e($href) . '" class="' . e($classes) . '">' . e($label) . '</a>';
    }

    return '<button type="' . e($type) . '" class="' . e($classes) . '">' . e($label) . '</button>';
}
