<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$stmt = $db ? $db->prepare('SELECT link_dokumen FROM sertifikat WHERE id = :id LIMIT 1') : null;
if (!$stmt) {
    http_response_code(404);
    exit('Preview tidak tersedia.');
}
$stmt->execute([':id' => $id]);
$certificate = $stmt->fetch(PDO::FETCH_ASSOC);

$link = (string) ($certificate['link_dokumen'] ?? '');
$path = parse_url($link, PHP_URL_PATH);
$fileName = is_string($path) ? basename($path) : '';
$baseDirectory = realpath(__DIR__ . '/../../assets/uploads/sertifikat');
$filePath = __DIR__ . '/../../assets/uploads/sertifikat/' . $fileName;
$realFilePath = realpath($filePath);

if (!$baseDirectory || !$realFilePath || !is_file($realFilePath) || !str_starts_with($realFilePath, $baseDirectory . DIRECTORY_SEPARATOR)) {
    http_response_code(404);
    exit('File preview tidak ditemukan.');
}

$extension = strtolower(pathinfo($realFilePath, PATHINFO_EXTENSION));
$mimeTypes = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
];
$mimeType = $mimeTypes[$extension] ?? '';
if ($mimeType === '') {
    http_response_code(415);
    exit('Format preview tidak didukung.');
}

// Preview dikirim sebagai JSON agar tidak membuka PDF viewer/IDM atau halaman lain.
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'name' => basename($realFilePath),
    'mime' => $mimeType,
    'extension' => $extension,
    'data' => base64_encode((string) file_get_contents($realFilePath)),
], JSON_UNESCAPED_SLASHES);
exit;
