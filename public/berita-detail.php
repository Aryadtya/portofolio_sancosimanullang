<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

// Ambil ID dari URL secara aman
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$db = db();
$item = null;
$relatedItems = [];

if ($db) {
    // 1. Ambil data berita berdasarkan ID
    if ($id > 0) {
        $stmt = $db->prepare('SELECT b.*, k.nama AS kategori_nama 
                            FROM berita b 
                            LEFT JOIN kategori k ON k.id = b.kategori_id 
                            WHERE b.id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $rawItem = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($rawItem) {
            $item = array_change_key_case($rawItem, CASE_LOWER);
        }
    }

    // 2. Jika ID tidak ditemukan/kosong, ambil berita terbaru di database sebagai fallback
    if (!$item) {
        $stmtFallback = $db->query('SELECT b.*, k.nama AS kategori_nama 
                                    FROM berita b 
                                    LEFT JOIN kategori k ON k.id = b.kategori_id 
                                    ORDER BY b.id DESC LIMIT 1');
        $rawItem = $stmtFallback ? $stmtFallback->fetch(PDO::FETCH_ASSOC) : null;
        if ($rawItem) {
            $item = array_change_key_case($rawItem, CASE_LOWER);
        }
    }

    // 3. Jika berita ditemukan, update views & ambil berita terbaru lainnya untuk sidebar
    if ($item && isset($item['id'])) {
        $currentId = (int) $item['id'];

        // Update jumlah tayangan (views)
        try {
            $db->prepare('UPDATE berita SET views = COALESCE(views, 0) + 1 WHERE id = :id')->execute([':id' => $currentId]);
            $item['views'] = ((int) ($item['views'] ?? 0)) + 1;
        } catch (Throwable $e) {
            // Abaikan jika kolom views tidak tersedia
        }

        // Ambil 5 berita lainnya untuk sidebar kanan
        $relatedStmt = $db->prepare('SELECT b.*, k.nama AS kategori_nama 
                                      FROM berita b 
                                      LEFT JOIN kategori k ON k.id = b.kategori_id 
                                      WHERE b.id != :current_id 
                                      ORDER BY b.id DESC LIMIT 5');
        $relatedStmt->execute([':current_id' => $currentId]);
        $rawRelated = $relatedStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($rawRelated as $relRow) {
            $relatedItems[] = array_change_key_case($relRow, CASE_LOWER);
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<style>
    .news-content .ql-align-center { text-align: center; }
    .news-content .ql-align-right { text-align: right; }
    .news-content .ql-align-justify { text-align: justify; }
    .news-content img { max-width: 100%; height: auto; border-radius: 1rem; margin: 1.5rem auto; }
    .news-content iframe { max-width: 100%; border-radius: 1rem; }
</style>

<main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <?php if (!$item): ?>
        <!-- State Jika Database Berita Kosong -->
        <div class="mx-auto max-w-2xl my-12 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 text-red-500">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h2 class="mt-4 text-xl font-bold text-slate-900">Belum Ada Berita Tersedia</h2>
            <p class="mt-2 text-sm text-slate-500">Silakan tambahkan berita terlebih dahulu melalui dashboard admin.</p>
            <a href="<?= appUrl('public/berita.php') ?>" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#fa3939] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#e02e2e]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Berita</span>
            </a>
        </div>
    <?php else: ?>

        <?php
            // Extract Judul Berita
            $title = '';
            foreach (['judul', 'title', 'judul_berita', 'nama'] as $k) {
                if (!empty($item[$k])) { $title = (string)$item[$k]; break; }
            }
            if ($title === '') $title = 'Tanpa Judul';

            // Extract Isi Konten Berita
            $content = '';
            foreach (['konten', 'content', 'isi', 'isi_berita', 'deskripsi', 'body'] as $k) {
                if (!empty($item[$k])) { $content = (string)$item[$k]; break; }
            }

            // Extract Ringkasan Singkat (Auto Generate dari Konten Jika Kosong)
            $summary = '';
            foreach (['ringkasan', 'excerpt', 'summary', 'deskripsi_singkat'] as $k) {
                if (!empty($item[$k])) { $summary = (string)$item[$k]; break; }
            }
            if ($summary === '' && $content !== '') {
                $plainText = trim(strip_tags($content));
                if (!empty($plainText)) {
                    $summary = mb_substr($plainText, 0, 160, 'UTF-8') . (mb_strlen($plainText, 'UTF-8') > 160 ? '...' : '');
                }
            }

            // Extract Meta Data
            $categoryName = $item['kategori_nama'] ?? $item['kategori'] ?? 'Umum';
            $viewsCount = (int) ($item['views'] ?? $item['view'] ?? $item['hits'] ?? 0);
            $createdAt = $item['created_at'] ?? $item['tanggal'] ?? $item['date'] ?? $item['updated_at'] ?? null;

            // Format Jalur Gambar Berita
            $thumb = '';
            foreach (['thumbnail', 'gambar', 'image', 'foto', 'cover'] as $k) {
                if (!empty($item[$k])) { $thumb = (string)$item[$k]; break; }
            }

            $mainImageUrl = '';
            if ($thumb !== '') {
                if (str_starts_with($thumb, 'http://') || str_starts_with($thumb, 'https://')) {
                    $mainImageUrl = $thumb;
                } elseif (str_starts_with($thumb, 'uploads/')) {
                    $mainImageUrl = appUrl($thumb);
                } else {
                    $mainImageUrl = appUrl('uploads/berita/' . ltrim($thumb, '/'));
                }
            }
        ?>

        <!-- Layout Utama Portal Berita (Grid 2 Kolom) -->
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            
            <!-- KOLOM KIRI: Konten Berita Utama (8/12) -->
            <article class="lg:col-span-8 overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
                <!-- Meta Berita -->
                <div class="mb-4 flex flex-wrap items-center gap-3 text-xs sm:text-sm text-slate-500">
                    <span class="inline-flex items-center rounded-full bg-[#fa3939]/10 px-3 py-1 font-bold text-[#fa3939]">
                        <?= e($categoryName) ?>
                    </span>
                    <span>•</span>
                    <span><?= e(formatDate($createdAt)) ?></span>
                    <span>•</span>
                    <span class="flex items-center gap-1">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <?= e((string)$viewsCount) ?> views
                    </span>
                </div>

                <!-- Judul Berita -->
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                    <?= e($title) ?>
                </h1>

                <!-- Gambar Utama Berita -->
                <?php if (!empty($mainImageUrl)): ?>
                    <div class="mt-6 aspect-[16/9] w-full overflow-hidden rounded-2xl bg-slate-100">
                        <img 
                            src="<?= e($mainImageUrl) ?>" 
                            alt="<?= e($title) ?>" 
                            class="h-full w-full object-cover"
                            onerror="this.onerror=null; this.parentElement.style.display='none';"
                        >
                    </div>
                <?php endif; ?>

                <!-- Isi Konten Berita -->
                <div class="news-content prose prose-slate max-w-none mt-8 text-slate-700 leading-relaxed space-y-4 dark:prose-invert">
                    <?= !empty($content) ? $content : '<p class="text-slate-500 italic">Tidak ada isi berita.</p>' ?>
                </div>
            </article>

            <!-- KOLOM KANAN: Sidebar Berita Lainnya (4/12) -->
            <aside class="lg:col-span-4">
                <div class="sticky top-24 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Berita Terbaru</span>
                        <span class="h-2 w-2 rounded-full bg-[#fa3939]"></span>
                    </h3>

                    <div class="mt-5 space-y-5">
                        <?php if (empty($relatedItems)): ?>
                            <p class="text-sm text-slate-400 italic">Belum ada berita lainnya.</p>
                        <?php else: ?>
                            <?php foreach ($relatedItems as $rel): ?>
                                <?php 
                                    $relTitle = '';
                                    foreach (['judul', 'title', 'judul_berita', 'nama'] as $k) {
                                        if (!empty($rel[$k])) { $relTitle = (string)$rel[$k]; break; }
                                    }
                                    if ($relTitle === '') $relTitle = 'Tanpa Judul';

                                    $relCategory = $rel['kategori_nama'] ?? $rel['kategori'] ?? 'Umum';
                                    $relDate = $rel['created_at'] ?? $rel['tanggal'] ?? $rel['date'] ?? null;
                                    
                                    $relThumb = '';
                                    foreach (['thumbnail', 'gambar', 'image', 'foto', 'cover'] as $k) {
                                        if (!empty($rel[$k])) { $relThumb = (string)$rel[$k]; break; }
                                    }

                                    $relThumbUrl = '';
                                    if ($relThumb !== '') {
                                        if (str_starts_with($relThumb, 'http://') || str_starts_with($relThumb, 'https://')) {
                                            $relThumbUrl = $relThumb;
                                        } elseif (str_starts_with($relThumb, 'uploads/')) {
                                            $relThumbUrl = appUrl($relThumb);
                                        } else {
                                            $relThumbUrl = appUrl('uploads/berita/' . ltrim($relThumb, '/'));
                                        }
                                    }
                                    $relId = (int) ($rel['id'] ?? 0);
                                ?>
                                <a href="<?= appUrl('public/berita-detail.php?id=' . $relId) ?>" class="group flex gap-4 items-start transition hover:opacity-90">
                                    <!-- Thumbnail Kecil Sidebar -->
                                    <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl bg-slate-100 relative">
                                        <?php if (!empty($relThumbUrl)): ?>
                                            <img 
                                                src="<?= e($relThumbUrl) ?>" 
                                                alt="<?= e($relTitle) ?>" 
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                                onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'flex h-full w-full items-center justify-center bg-slate-100 text-slate-400\'><svg class=\'h-6 w-6\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg></div>';"
                                            >
                                        <?php else: ?>
                                            <div class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-400">
                                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Detail Ringkas Sidebar -->
                                    <div class="flex-1 min-w-0">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#fa3939]">
                                            <?= e($relCategory) ?>
                                        </span>
                                        <h4 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2 transition-colors group-hover:text-[#fa3939]">
                                            <?= e($relTitle) ?>
                                        </h4>
                                        <p class="mt-1 text-xs text-slate-400">
                                            <?= e(formatDate($relDate)) ?>
                                        </p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>

        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>