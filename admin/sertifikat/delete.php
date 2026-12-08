<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_POST['id'] ?? 0);
$db = db();
if ($db) {
    $stmt = $db->prepare('DELETE FROM sertifikat WHERE id = :id');
    $stmt->execute([':id' => $id]);
    setFlash('success', 'Sertifikat berhasil dihapus.');
}
redirect('/admin/sertifikat/index.php');
