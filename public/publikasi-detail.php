<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;

if ($db) {
    $stmt = $db->prepare('SELECT * FROM publikasi WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
    <?php if (!$item): ?>
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">Publikasi tidak ditemukan.</div>
    <?php else: ?>
        <article class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-4 inline-flex rounded-full <?= in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'bg-[#fa3939]/10 text-[#fa3939]' : 'bg-blue-100 text-blue-700' ?> px-2.5 py-1 text-xs font-medium"><?= e(in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'BERITA EKSTERNAL' : 'JURNAL') ?></div>
            <h1 class="text-4xl font-bold text-slate-900"><?= e($item['judul']) ?></h1>
            <p class="mt-3 text-lg text-slate-500"><?= e(in_array($item['jenis'], ['berita', 'eksternal'], true) ? 'Sumber eksternal' : 'Jurnal') ?> • <?= e($item['tahun']) ?></p>
            <?php if (!empty($item['thumbnail_url'])): ?><img src="<?= e($item['thumbnail_url']) ?>" alt="<?= e($item['judul']) ?>" class="mt-6 max-h-96 w-full rounded-2xl object-cover"><?php endif; ?>
            <?php if (!empty($item['link_eksternal'])): ?>
                <a href="<?= e($item['link_eksternal']) ?>" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white">Buka Sumber Eksternal</a>
            <?php endif; ?>
        </article>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
