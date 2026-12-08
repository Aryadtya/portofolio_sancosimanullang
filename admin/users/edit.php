<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;
if ($db) {
    $stmt = $db->prepare('SELECT id, nama, email FROM admin WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
}
if (!$item) redirect('/admin/users/index.php');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize_text($_POST['nama'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if ($password !== '' && strlen($password) < 8) $errors[] = 'Password baru minimal 8 karakter.';
    if ($password !== $passwordConfirmation) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors && $db) {
        $stmt = $db->prepare('SELECT id FROM admin WHERE email = :email AND id <> :id LIMIT 1');
        $stmt->execute([':email' => $email, ':id' => $id]);
        if ($stmt->fetch()) {
            $errors[] = 'Email tersebut sudah digunakan user lain.';
        } else {
            if ($password !== '') {
                $stmt = $db->prepare('UPDATE admin SET nama = :nama, email = :email, password = :password, updated_at = NOW() WHERE id = :id');
                $stmt->execute([':nama' => $nama, ':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
            } else {
                $stmt = $db->prepare('UPDATE admin SET nama = :nama, email = :email, updated_at = NOW() WHERE id = :id');
                $stmt->execute([':nama' => $nama, ':email' => $email, ':id' => $id]);
            }

            if ($id === (int) ($_SESSION['admin_id'] ?? 0)) {
                $_SESSION['admin_name'] = $nama;
            }
            setFlash('success', 'Data user berhasil diperbarui.');
            redirect('/admin/users/index.php');
        }
    } elseif (!$errors) {
        $errors[] = 'Database tidak tersedia.';
    }
}

$currentPage = 'users';
$values = $_POST ?: $item;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="mx-auto max-w-7xl px-4 py-8"><div class="flex flex-col gap-6 lg:flex-row">
    <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
    <main class="flex-1 rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Edit User Admin</h1>
        <p class="mt-1 text-sm text-slate-500">Kosongkan password jika tidak ingin mengubahnya.</p>
        <?php if ($errors): ?><div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="POST" class="mt-6 max-w-2xl space-y-4">
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Nama</label><input type="text" name="nama" value="<?= e($values['nama'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Email</label><input type="email" name="email" value="<?= e($values['email'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Password Baru</label><input type="password" name="password" minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-3"></div>
            <div><label class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" minlength="8" class="w-full rounded-xl border border-slate-300 px-4 py-3"></div>
            <button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white hover:bg-[#e92f2f]">Update User</button>
        </form>
    </main>
</div></div>
</body>
</html>
