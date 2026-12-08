<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize_text($_POST['nama'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($password !== $passwordConfirmation) $errors[] = 'Konfirmasi password tidak sama.';

    $db = db();
    if (!$errors && $db) {
        $stmt = $db->prepare('SELECT id FROM admin WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email tersebut sudah digunakan.';
        } else {
            $stmt = $db->prepare('INSERT INTO admin (nama, email, password) VALUES (:nama, :email, :password)');
            $stmt->execute([
                ':nama' => $nama,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            setFlash('success', 'User admin berhasil ditambahkan.');
            redirect('/admin/users/index.php');
        }
    } elseif (!$errors) {
        $errors[] = 'Database tidak tersedia.';
    }
}

$currentPage = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8"><div class="flex flex-col gap-6 lg:flex-row">
    <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
    <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Tambah User Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Berikan akses hanya kepada orang yang dipercaya.</p>
        <?php if ($errors): ?><div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="POST" class="mt-6 max-w-2xl space-y-4">
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Nama</label><input type="text" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Email</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Password</label><input type="password" name="password" minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Password</label><input type="password" name="password_confirmation" minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white hover:bg-[#e92f2f]">Simpan User</button>
        </form>
    </main>
</div></div>
</body>
</html>
