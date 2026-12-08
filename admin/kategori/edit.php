<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;
if ($db) {
    $stmt = $db->prepare('SELECT * FROM kategori WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
}
if (!$item) {
    redirect('/admin/kategori/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    if ($nama !== '' && $db) {
        $stmt = $db->prepare('UPDATE kategori SET nama = :nama, slug = :slug, updated_at = NOW() WHERE id = :id');
        $stmt->execute([':nama' => $nama, ':slug' => slugify($nama), ':id' => $id]);
    }
    redirect('/admin/kategori/index.php');
}
$currentPage = 'kategori';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold text-slate-900">Edit Kategori</h1>
            <form method="POST" class="mt-6 space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Nama Kategori</label>
                    <input type="text" name="nama" value="<?= e($_POST['nama'] ?? $item['nama']) ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required>
                </div>
                <button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white">Update</button>
            </form>
        </main>
    </div>
</div>
</body>
</html>
