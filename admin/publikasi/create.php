<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validatePublikasiInput($_POST);
    $errors = $result['errors'];

    if (!$errors) {
        $db = db();
        if ($db) {
            $stmt = $db->prepare('INSERT INTO publikasi (judul, penulis, tahun, jenis, deskripsi, link_eksternal, created_at, updated_at) VALUES (:judul, :penulis, :tahun, :jenis, :deskripsi, :link_eksternal, NOW(), NOW())');
            $stmt->execute([
                ':judul' => $result['data']['judul'],
                ':penulis' => '',
                ':tahun' => $result['data']['tahun'],
                ':jenis' => $result['data']['jenis'],
                ':deskripsi' => '',
                ':link_eksternal' => $result['data']['link_eksternal'],
            ]);
            setFlash('success', 'Publikasi berhasil ditambahkan.');
            redirect('/admin/publikasi/index.php');
        }
        $errors[] = 'Koneksi database tidak tersedia.';
    }
}
$currentPage = 'publikasi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Publikasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Tambah Publikasi</h1>
            <?php if ($errors): ?>
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <?php foreach ($errors as $error): ?>
                        <div><?= e($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="mt-6 space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
                    <input type="text" name="judul" value="<?= e($_POST['judul'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Tahun</label>
                        <input type="number" name="tahun" value="<?= e($_POST['tahun'] ?? date('Y')) ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Jenis</label>
                        <select id="jenis" name="jenis" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            <option value="eksternal" <?= ($_POST['jenis'] ?? 'jurnal') === 'eksternal' ? 'selected' : '' ?>>Berita Eksternal</option>
                            <option value="jurnal" <?= ($_POST['jenis'] ?? 'jurnal') === 'jurnal' ? 'selected' : '' ?>>Jurnal</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Link Eksternal</label>
                    <input id="link_eksternal" type="url" name="link_eksternal" value="<?= e($_POST['link_eksternal'] ?? '') ?>" placeholder="https://tvonenews.com/..." class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                </div>
                <button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white">Simpan Publikasi</button>
            </form>
        </main>
    </div>
</div>
</body>
</html>
