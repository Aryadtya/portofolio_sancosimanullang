<?php

declare(strict_types=1);

function renderPagination(int $currentPage, int $totalPages, string $baseUrl): string
{
    if ($totalPages <= 1) {
        return '';
    }

    $items = [];

    for ($page = 1; $page <= $totalPages; $page++) {
        $active = $page === $currentPage ? 'bg-emerald-500 text-white' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50';
        $items[] = '<a href="' . e($baseUrl . '&page=' . $page) . '" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-sm font-medium ' . e($active) . '">' . $page . '</a>';
    }

    return '<div class="flex items-center gap-2">' . implode('', $items) . '</div>';
}
