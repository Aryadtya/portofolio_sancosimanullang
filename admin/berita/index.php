<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$db = db();
$statusFilter = in_array($_GET['status'] ?? '', ['publish', 'draft'], true) ? $_GET['status'] : '';
$rows = [];
$publishCount = 0;
$draftCount = 0;

if ($db) {
    // Hitung ringkasan statistik berita
    $countStmt = $db->query("SELECT status, COUNT(*) as cnt FROM berita GROUP BY status");
    if ($countStmt) {
        $rawCounts = $countStmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $publishCount = (int) ($rawCounts['publish'] ?? 0);
        $draftCount = (int) ($rawCounts['draft'] ?? 0);
    }

    $query = 'SELECT b.*, k.nama AS kategori_nama FROM berita b LEFT JOIN kategori k ON k.id = b.kategori_id';
    $params = [];
    if ($statusFilter !== '') {
        $query .= ' WHERE b.status = :status';
        $params[':status'] = $statusFilter;
    }
    $query .= ' ORDER BY b.created_at DESC';
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
}
$currentPage = 'berita';
$totalCount = $publishCount + $draftCount;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Panel</title>
    <!-- Font Plus Jakarta Sans -->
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
        <!-- Sidebar Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content Area -->
        <main class="flex-1 space-y-6">
            
            <!-- HEADER CARD (Dengan Indikator Hijau Aktif) -->
            <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm sm:p-7">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <!-- Sisi Kiri: Kotak Ikon Merah + Indikator Hijau Aktif -->
                    <div class="flex items-center gap-4">
                        <!-- Kotak Ikon Merah -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#fa3939] text-white shadow-lg shadow-[#fa3939]/30">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <!-- Titik Indikator Hijau dengan Efek Aktif (Ping & Glow) -->
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <!-- Judul, Badge & Subtitle -->
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h1 class="text-2xl font-extrabold text-slate-900">Kelola Berita</h1>
                                <span class="rounded-md bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939]">
                                    MODUL BERITA
                                </span>
                            </div>
                            <p class="mt-1 text-xs font-medium text-slate-500">
                                Kelola daftar karya ilmiah, jurnal akademik, dan rujukan berita eksternal.
                            </p>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Tombol Tambah Berita -->
                    <div class="shrink-0">
                        <a href="<?= appUrl('admin/berita/create.php') ?>" 
                           class="inline-flex items-center gap-2 rounded-full bg-[#fa3939] px-6 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition-all hover:bg-rose-600 hover:shadow-xl hover:shadow-[#fa3939]/35 active:scale-95">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Berita</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- STATISTIC CARDS (3 Ringkasan Data) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <!-- Card 1: Total Berita -->
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-xs">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL BERITA</p>
                        <h3 class="mt-2 text-2xl font-extrabold text-slate-900"><?= $totalCount ?></h3>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                </div>

                <!-- Card 2: Sudah Publish -->
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-xs">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">SUDAH PUBLISH</p>
                        <h3 class="mt-2 text-2xl font-extrabold text-emerald-600"><?= $publishCount ?></h3>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Card 3: Masih Draft -->
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-xs">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MASIH DRAFT</p>
                        <h3 class="mt-2 text-2xl font-extrabold text-amber-500"><?= $draftCount ?></h3>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- CONTAINER UTAMA TABEL & FILTER -->
            <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-xs sm:p-7">
                
                <!-- Toolbar: Filters & Instant Search -->
                <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <!-- Filter Status Navigasi -->
                    <div class="flex items-center gap-1.5 rounded-2xl bg-slate-100/80 p-1.5 border border-slate-200/60 w-fit">
                        <a href="<?= e(appUrl('admin/berita/index.php')) ?>" 
                           class="rounded-xl px-4 py-2 text-xs font-bold transition-all duration-200 <?= $statusFilter === '' ? 'bg-white text-slate-900 shadow-xs border border-slate-200/60' : 'text-slate-500 hover:text-slate-900' ?>">
                            Semua
                        </a>
                        <a href="<?= e(appUrl('admin/berita/index.php?status=publish')) ?>" 
                           class="rounded-xl px-4 py-2 text-xs font-bold transition-all duration-200 <?= $statusFilter === 'publish' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/20' : 'text-slate-500 hover:text-emerald-600' ?>">
                            Sudah Publish
                        </a>
                        <a href="<?= e(appUrl('admin/berita/index.php?status=draft')) ?>" 
                           class="rounded-xl px-4 py-2 text-xs font-bold transition-all duration-200 <?= $statusFilter === 'draft' ? 'bg-amber-500 text-white shadow-md shadow-amber-500/20' : 'text-slate-500 hover:text-amber-600' ?>">
                            Masih Draft
                        </a>
                    </div>

                    <!-- Instant Search Input -->
                    <div class="relative w-full md:w-64">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                               id="searchInput" 
                               placeholder="Cari judul berita..." 
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-semibold text-slate-800 placeholder-slate-400 transition-all focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                    </div>
                </div>

                <!-- Data Table Container -->
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="border-b border-slate-200/80 bg-slate-50/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-4">Informasi Berita</th>
                                    <th class="px-5 py-4">Kategori</th>
                                    <th class="px-5 py-4">Status</th>
                                    <th class="px-5 py-4">Total Views</th>
                                    <th class="px-5 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white" id="newsTableBody">
                                <?php if (empty($rows)): ?>
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center">
                                            <div class="mx-auto flex max-w-xs flex-col items-center justify-center text-center">
                                                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm font-bold text-slate-800">Tidak ada artikel ditemukan</p>
                                                <p class="mt-1 text-xs text-slate-500">Belum ada data berita yang dipublikasikan atau sesuai filter.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($rows as $row): ?>
                                        <tr class="news-row transition-colors duration-150 hover:bg-slate-50/80">
                                            <!-- Judul Berita -->
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                                                        <svg class="h-4 w-4 text-[#fa3939]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                    </div>
                                                    <div class="flex flex-col">
                                                        <span class="news-title font-bold text-slate-900 hover:text-[#fa3939] transition-colors">
                                                            <?= e($row['judul']) ?>
                                                        </span>
                                                        <span class="text-[10px] text-slate-400 mt-0.5">
                                                            Dibuat: <?= isset($row['created_at']) ? date('d M Y, H:i', strtotime($row['created_at'])) : '-' ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Kategori -->
                                            <td class="px-5 py-4">
                                                <span class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200/60">
                                                    <?= e($row['kategori_nama'] ?? 'Tanpa Kategori') ?>
                                                </span>
                                            </td>

                                            <!-- Status Badge dengan Indikator Aktif -->
                                            <td class="px-5 py-4">
                                                <?php if ($row['status'] === 'publish'): ?>
                                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold text-emerald-700 ring-1 ring-emerald-600/20">
                                                        <span class="relative flex h-2 w-2">
                                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                                                        </span>
                                                        Publish
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-[11px] font-extrabold text-amber-700 ring-1 ring-amber-600/20">
                                                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                                        Draft
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Total Views -->
                                            <td class="px-5 py-4 font-semibold text-slate-700">
                                                <div class="flex items-center gap-1.5">
                                                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span><?= number_format((int) ($row['views'] ?? 0)) ?></span>
                                                </div>
                                            </td>

                                            <!-- Action Buttons -->
                                            <td class="px-5 py-4 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    <a href="<?= appUrl('admin/berita/edit.php?id=' . (int) $row['id']) ?>" 
                                                       title="Edit Artikel"
                                                       class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition-all hover:bg-indigo-600 hover:text-white hover:shadow-md hover:shadow-indigo-600/30">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>
                                                    <form method="POST" action="<?= e(appUrl('admin/berita/delete.php')) ?>" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                        <button type="submit" 
                                                                title="Hapus Artikel"
                                                                class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600 transition-all hover:bg-rose-600 hover:text-white hover:shadow-md hover:shadow-rose-600/30">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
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

            </div>

        </main>
    </div>
</div>

<!-- Instant Search Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('.news-row');

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();
                rows.forEach(row => {
                    const title = row.querySelector('.news-title')?.textContent.toLowerCase() || '';
                    if (title.includes(query)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
</body>
</html>