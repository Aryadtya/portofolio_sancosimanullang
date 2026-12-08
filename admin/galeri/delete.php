<?php

declare(strict_types=1);
require_once __DIR__ . '/../../includes/auth_check.php';
$id=sanitize_int($_POST['id']??0); if($id>0&&db()){ $stmt=db()->prepare('DELETE FROM galeri WHERE id=:id');$stmt->execute([':id'=>$id]);setFlash('success','Foto galeri dihapus.'); } redirect('/admin/galeri/index.php');
