<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
if ($db) {
    $stmt = $db->prepare('DELETE FROM kategori WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
redirect('/admin/kategori/index.php');
