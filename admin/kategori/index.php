<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$db = db();
$rows = [];
if ($db) {
    $stmt = $db->query('SELECT * FROM kategori ORDER BY nama ASC');
    $rows = $stmt->fetchAll();
}
$currentPage = 'kategori';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Kelola Kategori</h1>
                </div>
                <a href="<?= appUrl('admin/kategori/create.php') ?>" class="rounded-lg bg-[#fa3939] px-4 py-2 text-sm font-semibold text-white">Tambah Kategori</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr class="border-t border-slate-200">
                            <td class="px-4 py-3 font-medium text-slate-900"><?= e($row['nama']) ?></td>
                            <td class="px-4 py-3 text-slate-600"><?= e($row['slug']) ?></td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="<?= appUrl('admin/kategori/edit.php?id=' . (int) $row['id']) ?>" class="rounded-md bg-slate-200 px-2 py-1 text-xs font-medium">Edit</a>
                                    <a href="<?= appUrl('admin/kategori/delete.php?id=' . (int) $row['id']) ?>" class="rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700" onclick="return confirm('Yakin hapus?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>
