<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;
if ($db) {
    $stmt = $db->prepare('SELECT * FROM publikasi WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
}
if (!$item) {
    redirect('/admin/publikasi/index.php');
}

$item = array_merge([
    'judul' => '',
    'tahun' => date('Y'),
    'jenis' => 'jurnal',
    'link_eksternal' => '',
], $item);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validatePublikasiInput($_POST);
    if (!$result['errors']) {
        $payload = $result['data'];
        $stmt = $db->prepare('UPDATE publikasi SET judul = :judul, penulis = :penulis, tahun = :tahun, jenis = :jenis, deskripsi = :deskripsi, link_eksternal = :link_eksternal, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            ':judul' => $payload['judul'],
            ':penulis' => '',
            ':tahun' => $payload['tahun'],
            ':jenis' => $payload['jenis'],
            ':deskripsi' => '',
            ':link_eksternal' => $payload['link_eksternal'],
            ':id' => $id,
        ]);
        redirect('/admin/publikasi/index.php');
    }
}
$currentPage = 'publikasi';
$formTitle = (string) ($_POST['judul'] ?? $item['judul']);
$formYear = (string) ($_POST['tahun'] ?? $item['tahun']);
$formType = (string) ($_POST['jenis'] ?? $item['jenis']);
$formLink = (string) ($_POST['link_eksternal'] ?? $item['link_eksternal']);
if (!in_array($formType, ['eksternal', 'jurnal'], true)) {
    $formType = 'eksternal';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Publikasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Edit Publikasi</h1>
            <form method="POST" class="mt-6 space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
                    <input type="text" name="judul" value="<?= e($formTitle) ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Tahun</label>
                        <input type="number" name="tahun" value="<?= e($formYear) ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Jenis</label>
                        <select id="jenis" name="jenis" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                            <option value="eksternal" <?= $formType === 'eksternal' ? 'selected' : '' ?>>Berita Eksternal</option>
                            <option value="jurnal" <?= $formType === 'jurnal' ? 'selected' : '' ?>>Jurnal</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Link Eksternal</label>
                    <input id="link_eksternal" type="url" name="link_eksternal" value="<?= e($formLink) ?>" placeholder="https://tvonenews.com/..." class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                </div>
                <button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white">Update Publikasi</button>
            </form>
        </main>
    </div>
</div>
</body>
</html>
