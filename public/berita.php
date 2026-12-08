<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$db = db();
$keyword = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['kategori'] ?? ''));

$query = 'SELECT b.*, k.nama AS kategori_nama FROM berita b LEFT JOIN kategori k ON k.id = b.kategori_id WHERE b.status = :status';
$params = [':status' => 'publish'];
if ($keyword !== '') {
    $query .= ' AND (b.judul LIKE :keyword OR b.konten LIKE :keyword2)';
    $params[':keyword'] = '%' . $keyword . '%';
    $params[':keyword2'] = '%' . $keyword . '%';
}
if ($category !== '') {
    $query .= ' AND b.kategori_id = :category';
    $params[':category'] = (int) $category;
}

$query .= ' ORDER BY b.created_at DESC';

$items = [];
if ($db) {
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
}

$categories = fetchCategories();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
    <!-- Header Section -->
    <div class="mx-auto max-w-2xl mb-12 text-center">
        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-emerald-700 dark:border-emerald-400/30 dark:bg-emerald-400/10 dark:text-emerald-300">
            Berita & Artikel
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl lg:text-5xl">
            Blog & Informasi Terkini
        </h1>
        <p class="mt-3 text-base text-slate-600 dark:text-slate-300 sm:text-lg">
            Temukan artikel, wawasan teknis, dan pembaruan proyek terbaru dari Sanco Simanullang.
        </p>
    </div>

    <!-- Search & Filter Card -->
    <section class="mb-12 rounded-3xl border border-slate-200/80 bg-white/80 p-4 shadow-xl shadow-slate-200/40 backdrop-blur-md transition-all dark:border-slate-700 dark:bg-slate-900/80 dark:shadow-black/20 sm:p-6">
        <form method="GET" class="grid gap-3 sm:gap-4 md:grid-cols-[1fr_220px_auto]">
            <!-- Search Input -->
            <div class="relative flex items-center">
                <svg class="pointer-events-none absolute left-4 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                    type="text" 
                    name="q" 
                    value="<?= e($keyword) ?>" 
                    placeholder="Cari judul atau isi berita..." 
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-800 placeholder-slate-400 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10 dark:border-slate-600 dark:bg-slate-800/70 dark:text-slate-100 dark:placeholder-slate-500 dark:focus:bg-slate-800"
                >
            </div>

            <!-- Category Dropdown -->
            <div class="relative flex items-center">
                <select 
                    name="kategori" 
                    class="w-full appearance-none rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 pr-10 text-sm font-medium text-slate-800 transition focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-500/10 dark:border-slate-600 dark:bg-slate-800/70 dark:text-slate-100 dark:focus:bg-slate-800"
                >
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $categoryItem): ?>
                        <option value="<?= (int) $categoryItem['id'] ?>" <?= $category === (string) $categoryItem['id'] ? 'selected' : '' ?>>
                            <?= e($categoryItem['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <svg class="pointer-events-none absolute right-4 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-700 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-500/30 active:scale-[0.98]"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.447.894l-4 2A1 1 0 017 21v-7.586L2.293 6.707A1 1 0 012 6V4z" />
                </svg>
                <span>Filter</span>
            </button>
        </form>
    </section>

    <!-- News Grid -->
    <div class="grid gap-6 sm:gap-8 md:grid-cols-2 xl:grid-cols-3">
        <?php if (empty($items)): ?>
            <!-- Empty State -->
            <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm dark:border-slate-600 dark:bg-slate-900/80">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">Tidak ada berita ditemukan</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <?php if ($keyword !== '' || $category !== ''): ?>
                    <a href="<?= appUrl('public/berita.php') ?>" class="mt-5 inline-flex items-center text-sm font-semibold text-emerald-700 hover:text-emerald-600 hover:underline dark:text-emerald-300 dark:hover:text-emerald-200">
                        Reset Pencarian
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <?php 
                    // Konstruksi URL Gambar yang Valid dari Root Uploads
                    $hasThumbnail = !empty($item['thumbnail']);
                    $imageUrl = $hasThumbnail ? appUrl('uploads/berita/' . $item['thumbnail']) : null;
                ?>
                <!-- Article Card -->
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-slate-200/60 dark:border-slate-700 dark:bg-slate-900/80 dark:hover:border-emerald-500/50 dark:hover:shadow-black/30">
                    <!-- Image Wrapper -->
                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                        <?php if ($hasThumbnail): ?>
                            <img 
                                src="<?= e($imageUrl) ?>" 
                                alt="<?= e($item['judul']) ?>" 
                                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                loading="lazy"
                                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'flex h-full w-full items-center justify-center bg-slate-100 text-slate-400\'><svg class=\'h-10 w-10\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg></div>';"
                            >
                        <?php else: ?>
                            <!-- Fallback Placeholder jika Gambar Kosong -->
                            <div class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-400">
                                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        <?php endif; ?>

                        <!-- Category Floating Badge -->
                        <div class="absolute left-4 top-4">
                            <span class="inline-flex items-center rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-emerald-700 shadow-sm backdrop-blur-md dark:bg-slate-900/95 dark:text-emerald-300">
                                <?= e($item['kategori_nama'] ?? 'Umum') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <!-- Date -->
                            <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span><?= e(formatDate($item['created_at'] ?? null)) ?></span>
                            </div>

                            <!-- Title -->
                            <h2 class="mt-3 text-lg font-bold leading-snug text-slate-900 transition-colors duration-200 group-hover:text-emerald-700 dark:text-white dark:group-hover:text-emerald-300 line-clamp-2">
                                <?= e($item['judul']) ?>
                            </h2>

                            <!-- Excerpt -->
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-300 line-clamp-3">
                                <?= e(mb_substr($item['ringkasan'] ?? strip_tags($item['konten']), 0, 150, 'UTF-8')) ?>...
                            </p>
                        </div>

                        <!-- Read More Button Link -->
                        <div class="mt-6 border-t border-slate-100 pt-4 dark:border-slate-700">
                            <a 
                                href="<?= appUrl('public/berita-detail.php?id=' . (int) $item['id']) ?>" 
                                class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 transition-all duration-200 group-hover:gap-3 dark:text-emerald-300"
                            >
                                <span>Baca Selengkapnya</span>
                                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>