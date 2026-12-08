<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$db = db();
$keyword = trim((string) ($_GET['q'] ?? ''));
$jenis = trim((string) ($_GET['jenis'] ?? ''));

$query = 'SELECT * FROM publikasi WHERE 1=1';
$params = [];
if ($keyword !== '') {
    $query .= ' AND judul LIKE :keyword';
    $params[':keyword'] = '%' . $keyword . '%';
}
if ($jenis !== '') {
    $query .= ' AND jenis = :jenis';
    $params[':jenis'] = $jenis;
}

$query .= ' ORDER BY created_at DESC';

$items = [];
if ($db) {
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mb-8 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#fa3939]">Publikasi</p>
        <h1 class="mt-3 text-4xl font-bold text-slate-900 dark:text-white">Berita Eksternal & Jurnal Sanco Simanullang</h1>
    </div>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900/80 dark:shadow-black/20">
        <form method="GET" class="grid gap-4 md:grid-cols-[1fr_220px_auto]">
            <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari judul publikasi" class="rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-500">
            <select name="jenis" class="rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua Jenis</option>
                <option value="eksternal" <?= $jenis === 'eksternal' ? 'selected' : '' ?>>Berita Eksternal</option>
                <option value="jurnal" <?= $jenis === 'jurnal' ? 'selected' : '' ?>>Jurnal</option>
            </select>
            <button type="submit" class="rounded-xl bg-gradient-to-r from-emerald-500 to-teal-700 px-5 py-3 font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:-translate-y-0.5 hover:shadow-lg">Cari</button>
        </form>
    </section>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        <?php if (empty($items)): ?>
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 dark:border-slate-600 dark:bg-slate-900/80 dark:text-slate-400">
                Belum ada publikasi yang tersedia.
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-emerald-400 hover:shadow-lg dark:border-slate-700 dark:bg-slate-900/80 dark:hover:border-emerald-500/60 dark:hover:shadow-black/30">
                    <?php if (!empty($item['thumbnail_url'])): ?><img src="<?= e($item['thumbnail_url']) ?>" alt="<?= e($item['judul']) ?>" class="h-44 w-full object-cover"><?php endif; ?>
                    <div class="p-6">
                    <div class="mb-4 inline-flex rounded-full <?= in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'bg-[#fa3939]/10 text-[#fa3939]' : 'bg-blue-100 text-blue-700' ?> px-2.5 py-1 text-xs font-medium"><?= e(in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'BERITA EKSTERNAL' : 'JURNAL') ?></div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white"><?= e($item['judul']) ?></h2>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400"><?= e(in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'Sumber eksternal' : 'Jurnal') ?> • <?= e($item['tahun']) ?></p>
                    <div class="mt-6 flex gap-3">
                        <?php if (!empty($item['link_eksternal'])): ?>
                            <a href="<?= e($item['link_eksternal']) ?>" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-gradient-to-r from-emerald-500 to-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-emerald-500/20 transition hover:-translate-y-0.5">Buka Sumber</a>
                        <?php endif; ?>
                    </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>