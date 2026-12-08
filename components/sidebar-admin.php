<?php

declare(strict_types=1);

$current = $currentPage ?? 'dashboard';
$adminFlash = function_exists('getFlash') ? getFlash() : null;

$menu = [
    [
        'label' => 'Dashboard',
        'url' => appUrl('admin/dashboard.php'),
        'key' => 'dashboard',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>'
    ],
    [
        'label' => 'Berita',
        'url' => appUrl('admin/berita/index.php'),
        'key' => 'berita',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>'
    ],
    [
        'label' => 'Publikasi',
        'url' => appUrl('admin/publikasi/index.php'),
        'key' => 'publikasi',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'
    ],
    [
        'label' => 'Biodata',
        'url' => appUrl('admin/biodata/edit.php'),
        'key' => 'biodata',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6m-3 6a2 2 0 100-4 2 2 0 000 4zm-5 6a5 5 0 0110 0H5z"/></svg>'
    ],
    [
        'label' => 'Profil & Home',
        'url' => appUrl('admin/home-settings/edit.php'),
        'key' => 'home-settings',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>'
    ],
    [
        'label' => 'Yayasan',
        'url' => appUrl('admin/yayasan/edit.php'),
        'key' => 'yayasan',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v5c0 4.5-3.5 7.5-8 8.5-4.5-1-8-4-8-8.5v-5L12 3zM8 11h8M9 14h6"/></svg>'
    ],
    [
        'label' => 'Kontak',
        'url' => appUrl('admin/kontak/edit.php'),
        'key' => 'kontak',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>'
    ],
    [
        'label' => 'Pesan Masuk',
        'url' => appUrl('admin/kontak/pesan.php'),
        'key' => 'pesan',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>'
    ],
    [
        'label' => 'Sertifikat',
        'url' => appUrl('admin/sertifikat/index.php'),
        'key' => 'sertifikat',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z"/></svg>'
    ],
    [
        'label' => 'Galeri',
        'url' => appUrl('admin/galeri/index.php'),
        'key' => 'galeri',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'
    ],
    [
        'label' => 'Manajemen User',
        'url' => appUrl('admin/users/index.php'),
        'key' => 'users',
        'icon' => '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>'
    ],
];
?>

<style>
    /* Style saat Sidebar ditutup (Collapsed Mode) pada layar besar (lg) */
    @media (min-width: 1024px) {
        .sidebar-collapsed {
            width: 5.25rem !important; /* 84px */
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }
        .sidebar-collapsed .sidebar-text {
            display: none !important;
        }
        .sidebar-collapsed .sidebar-header-box {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0.75rem !important;
        }
        .sidebar-collapsed .sidebar-link {
            justify-content: center !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
    }

    body { font-size: 15px; }
    .sidebar-link { font-size: 0.875rem !important; }
    .sidebar-text { line-height: 1.4; }
    .blur-3xl { opacity: 0.45; }
    .animate-ping { opacity: 0.45 !important; }
    [class*="bg-emerald-500"]:has(svg) svg,
    [class*="bg-emerald-600"]:has(svg) svg,
    [class*="bg-emerald-700"]:has(svg) svg,
    [class*="bg-gradient"]:has(svg) svg { color: #fff !important; }
    [class*="bg-emerald-50"]:has(svg), [class*="bg-emerald-100"]:has(svg) { background-color: #059669 !important; color: #fff !important; }
    [class*="bg-green-50"]:has(svg), [class*="bg-green-100"]:has(svg) { background-color: #059669 !important; color: #fff !important; }
    [class*="bg-emerald-50"]:has(svg) svg, [class*="bg-emerald-100"]:has(svg) svg,
    [class*="bg-green-50"]:has(svg) svg, [class*="bg-green-100"]:has(svg) svg { color: #fff !important; }

    /* Admin pages still contain legacy red utility classes; keep them on-brand. */
    [class*="[#fa3939]"], [class*="red-"], [class*="rose-"] { --tw-ring-color: #10b981 !important; }
    [class*="bg-[#fa3939]"] { background-color: #10b981 !important; }
    [class*="text-[#fa3939]"] { color: #059669 !important; }
    [class*="from-[#fa3939]"] { --tw-gradient-from: #10b981 var(--tw-gradient-from-position) !important; }
    [class*="from-red-"] { --tw-gradient-from: #10b981 var(--tw-gradient-from-position) !important; }
    [class*="from-rose-"] { --tw-gradient-from: #10b981 var(--tw-gradient-from-position) !important; }
    [class*="to-red-"] { --tw-gradient-to: #047857 var(--tw-gradient-to-position) !important; }
    [class*="to-rose-"] { --tw-gradient-to: #047857 var(--tw-gradient-to-position) !important; }
    [class*="shadow-[#fa3939]"] { --tw-shadow-color: rgba(16, 185, 129, 0.25) !important; }
    [class*="shadow-rose-"] { --tw-shadow-color: rgba(16, 185, 129, 0.2) !important; }
    [class*="bg-red-50"], [class*="bg-rose-50"] { background-color: #ecfdf5 !important; }
    [class*="bg-red-100"], [class*="bg-rose-100"] { background-color: #d1fae5 !important; }
    [class*="bg-red-400"], [class*="bg-rose-400"] { background-color: #34d399 !important; }
    [class*="bg-red-500"], [class*="bg-rose-500"] { background-color: #10b981 !important; }
    [class*="bg-red-600"], [class*="bg-rose-600"] { background-color: #059669 !important; }
    [class*="text-red-"], [class*="text-rose-"] { color: #047857 !important; }
    [class*="border-red-"], [class*="border-rose-"] { border-color: #a7f3d0 !important; }
    [class*="hover:bg-rose-"]:hover, [class*="hover:bg-red-"]:hover { background-color: #059669 !important; }
    [class*="hover:text-rose-"]:hover, [class*="hover:text-red-"]:hover { color: #047857 !important; }
    [class*="hover:border-rose-"]:hover, [class*="hover:border-red-"]:hover { border-color: #34d399 !important; }
</style>

<aside id="adminSidebar" class="w-full self-start rounded-3xl border border-slate-200/80 bg-white/95 p-5 shadow-xl shadow-slate-200/40 backdrop-blur-md transition-all duration-300 ease-in-out lg:sticky lg:top-6 lg:w-72">
    
    <!-- Flash Notification Banner -->
    <?php if ($adminFlash): ?>
        <?php
        $flashClasses = [
            'success' => 'border-emerald-200 bg-emerald-50/80 text-emerald-800',
            'error' => 'border-rose-200 bg-rose-50/80 text-rose-800',
            'warning' => 'border-amber-200 bg-amber-50/80 text-amber-800',
            'info' => 'border-sky-200 bg-sky-50/80 text-sky-800',
        ];
        $flashClass = $flashClasses[$adminFlash['type']] ?? $flashClasses['info'];
        ?>
        <div class="sidebar-text mb-5 flex items-center gap-2.5 rounded-2xl border px-3.5 py-3 text-xs font-semibold shadow-2xs backdrop-blur-sm transition-all animate-fade-in <?= e($flashClass) ?>">
            <span class="flex h-2 w-2 shrink-0 rounded-full bg-current animate-ping"></span>
            <span class="leading-relaxed truncate"><?= e($adminFlash['message']) ?></span>
        </div>
    <?php endif; ?>

    <!-- Brand / Logo Header & Tombol Toggle Collapse -->
<div class="sidebar-header-box mb-6 flex items-center justify-between px-1.5 pt-2">
    <!-- Container Logo & Title -->
    <div class="flex items-center gap-3.5 min-w-0 py-1">
        <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#10b981] to-emerald-400 text-lg font-black text-white shadow-md shadow-[#10b981]/30 transition-transform hover:scale-105" title="PortofolioHub">
            P
        </div>
        
        <div class="sidebar-text flex flex-col min-w-0 transition-all duration-300">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#10b981] truncate">Control Center</span>
            <h2 class="text-base font-extrabold tracking-tight text-slate-900 truncate">PortofolioHub</h2>
        </div>
    </div>

    <!-- Tombol Toggle Arah Panah (Warna Efek Hover Diubah ke Hijau #10b981) -->
    <button type="button" 
            id="sidebarToggleBtn" 
            onclick="toggleAdminSidebar()" 
            class="hidden lg:flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:bg-[#10b981] hover:border-[#10b981] hover:text-white active:scale-95 shadow-xs" 
            title="Tutup / Buka Sidebar">
        
        <!-- Panah Kiri (Menutup) -->
        <svg id="arrowLeftIcon" class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>

        <!-- Panah Kanan (Membuka) -->
        <svg id="arrowRightIcon" class="hidden w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>

    <!-- Navigation Menu List -->
    <nav class="space-y-1.5">
        <?php foreach ($menu as $item): ?>
            <?php $isActive = $current === $item['key']; ?>
            <a href="<?= e($item['url']) ?>" 
               title="<?= e($item['label']) ?>"
               class="sidebar-link group relative flex items-center justify-between rounded-2xl px-3.5 py-2.5 text-xs font-bold transition-all duration-200 <?= $isActive ? 'bg-[#fa3939] text-white shadow-lg shadow-[#fa3939]/25' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' ?>">
                
                <div class="flex items-center gap-3 min-w-0">
                    <span class="shrink-0 transition-transform duration-200 group-hover:scale-110 <?= $isActive ? 'text-white' : 'text-slate-400 group-hover:text-[#fa3939]' ?>">
                        <?= $item['icon'] ?>
                    </span>
                    <span class="sidebar-text truncate"><?= e($item['label']) ?></span>
                </div>

                <?php if ($isActive): ?>
                    <span class="sidebar-text h-1.5 w-1.5 shrink-0 rounded-full bg-white shadow-xs"></span>
                <?php else: ?>
                    <svg class="sidebar-text w-4 h-4 text-slate-300 opacity-0 -translate-x-2 transition-all duration-200 group-hover:opacity-100 group-hover:translate-x-0 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Logout Action Button -->
    <div class="mt-6 border-t border-slate-100 pt-4">
        <a href="<?= e(appUrl('admin/logout.php')) ?>" 
           title="Keluar dari Admin"
           onclick="return confirm('Apakah Anda yakin ingin keluar?');" 
           class="sidebar-link group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-2xl bg-slate-900 px-4 py-3 text-xs font-bold text-white shadow-md transition-all duration-200 hover:bg-[#fa3939] hover:shadow-lg hover:shadow-[#fa3939]/20 active:scale-95">
            <svg class="w-4 h-4 shrink-0 text-slate-400 transition-transform duration-200 group-hover:-translate-x-1 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span class="sidebar-text tracking-wide truncate">Keluar dari Admin</span>
        </a>
    </div>
</aside>

<!-- Script Kontrol Toggle Collapse Sidebar -->
<script>
(function() {
    const sidebar = document.getElementById('adminSidebar');
    const arrowLeft = document.getElementById('arrowLeftIcon');
    const arrowRight = document.getElementById('arrowRightIcon');

    function applySidebarState(isCollapsed) {
        if (!sidebar) return;
        
        if (isCollapsed) {
            sidebar.classList.add('sidebar-collapsed');
            arrowLeft?.classList.add('hidden');
            arrowRight?.classList.remove('hidden');
        } else {
            sidebar.classList.remove('sidebar-collapsed');
            arrowLeft?.classList.remove('hidden');
            arrowRight?.classList.add('hidden');
        }
    }

    const isSavedCollapsed = localStorage.getItem('admin_sidebar_collapsed') === 'true';
    applySidebarState(isSavedCollapsed);

    window.toggleAdminSidebar = function() {
        const currentlyCollapsed = sidebar.classList.contains('sidebar-collapsed');
        const newState = !currentlyCollapsed;
        
        localStorage.setItem('admin_sidebar_collapsed', newState ? 'true' : 'false');
        applySidebarState(newState);
    };
})();
</script>