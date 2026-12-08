<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_POST['id'] ?? 0);
$currentAdminId = (int) ($_SESSION['admin_id'] ?? 0);

if ($id > 0 && $id !== $currentAdminId) {
    $db = db();
    if ($db) {
        $stmt = $db->prepare('DELETE FROM admin WHERE id = :id');
        $stmt->execute([':id' => $id]);
        setFlash('success', 'User admin berhasil dihapus.');
    }
} else {
    setFlash('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
}

redirect('/admin/users/index.php');
