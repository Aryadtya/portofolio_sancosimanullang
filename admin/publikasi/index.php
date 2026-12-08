<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$db = db();
$rows = [];
if ($db) {
    $stmt = $db->query('SELECT * FROM publikasi ORDER BY created_at DESC');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Menghitung statistik data untuk ringkasan interaktif
$totalPublikasi = count($rows);
$totalJurnal = 0;
$totalEksternal = 0;

foreach ($rows as $row) {
    if (in_array($row['jenis'] ?? '', ['berita', 'eksternal'], true)) {
        $totalEksternal++;
    } else {
        $totalJurnal++;
    }
}

$currentPage = 'publikasi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Publikasi - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6">
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content Area -->
        <main class="flex-1 space-y-6">

            <!-- Top Header & Card Profil / Biodata Admin Interaktif -->
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8">
                <!-- Decorative Subtle Background Glow -->
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-rose-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-slate-900/5 blur-3xl pointer-events-none"></div>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between relative z-10">
                    <div class="flex items-center gap-4">
                        <!-- Avatar / Status Badge Interaktif -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#fa3939] to-rose-500 text-white shadow-lg shadow-[#fa3939]/30 transition-transform duration-300 hover:scale-105">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Kelola Publikasi</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Modul Jurnal
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Kelola daftar karya ilmiah, jurnal akademik, dan rujukan berita eksternal</p>
                        </div>
                    </div>

                    <!-- Tombol Tambah Publikasi -->
                    <a href="<?= appUrl('admin/publikasi/create.php') ?>" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Publikasi</span>
                    </a>
                </div>
            </div>

            <!-- Ringkasan Statistik Data Interaktif -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <!-- Total Card -->
                <div class="group rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-200/40 transition duration-300 hover:-translate-y-1 hover:border-[#fa3939]/30">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total Publikasi</span>
                        <div class="rounded-2xl bg-slate-100 p-2 text-slate-600 group-hover:bg-rose-50 group-hover:text-[#fa3939] transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl font-black text-slate-900"><?= $totalPublikasi ?></p>
                </div>

                <!-- Jurnal Card -->
                <div class="group rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-200/40 transition duration-300 hover:-translate-y-1 hover:border-sky-500/30">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Jurnal Akademik</span>
                        <div class="rounded-2xl bg-sky-50 p-2 text-sky-600 transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl font-black text-sky-600"><?= $totalJurnal ?></p>
                </div>

                <!-- Berita Eksternal Card -->
                <div class="group rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-200/40 transition duration-300 hover:-translate-y-1 hover:border-amber-500/30">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Berita Eksternal</span>
                        <div class="rounded-2xl bg-amber-50 p-2 text-amber-600 transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </div>
                    </div>
                    <p class="mt-3 text-2xl font-black text-amber-600"><?= $totalEksternal ?></p>
                </div>
            </div>

            <!-- Flash Message Notifikasi -->
            <?php if (function_exists('getFlash') && $flash = getFlash('success')): ?>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span><?= e($flash) ?></span>
                </div>
            <?php endif; ?>

            <!-- Table Container -->
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/40">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50/70 text-slate-400 uppercase tracking-wider font-extrabold">
                            <tr>
                                <th class="px-6 py-4">Judul Publikasi</th>
                                <th class="px-6 py-4">Kategori / Jenis</th>
                                <th class="px-6 py-4 text-center">Tahun Rilis</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100">
                                            <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </div>
                                        Belum ada data publikasi yang ditambahkan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php 
                                        $isEksternal = in_array($row['jenis'] ?? '', ['berita', 'eksternal'], true);
                                    ?>
                                    <tr class="transition duration-150 hover:bg-slate-50/80">
                                        <!-- Judul -->
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-slate-900 line-clamp-2 hover:text-[#fa3939] transition">
                                                <?= e($row['judul']) ?>
                                            </span>
                                        </td>

                                        <!-- Jenis Badge -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if ($isEksternal): ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-700 border border-amber-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    Berita Eksternal
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-[11px] font-bold text-sky-700 border border-sky-200/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                                    Jurnal Akademik
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Tahun -->
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="inline-block rounded-xl bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                                <?= e((string)$row['tahun']) ?>
                                            </span>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <!-- Edit Button -->
                                                <a href="<?= appUrl('admin/publikasi/edit.php?id=' . (int) $row['id']) ?>" 
                                                   class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 hover:text-slate-900 active:scale-95">
                                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    Edit
                                                </a>

                                                <!-- Delete Button -->
                                                <form method="POST" action="<?= e(appUrl('admin/publikasi/delete.php')) ?>" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus publikasi ini?')">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 border border-rose-100 transition hover:bg-rose-100 hover:text-rose-700 active:scale-95">
                                                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>