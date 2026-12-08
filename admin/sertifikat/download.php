<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();

if (!$db || $id <= 0) {
    http_response_code(404);
    exit('Sertifikat tidak ditemukan.');
}

$stmt = $db->prepare('SELECT nama, link_dokumen FROM sertifikat WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$certificate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$certificate || empty($certificate['link_dokumen'])) {
    http_response_code(404);
    exit('Dokumen sertifikat tidak ditemukan.');
}

$link = (string) $certificate['link_dokumen'];
$path = parse_url($link, PHP_URL_PATH);
$fileName = is_string($path) ? basename($path) : '';
$filePath = __DIR__ . '/../../assets/uploads/sertifikat/' . $fileName;

if ($fileName === '' || !is_file($filePath) || !str_starts_with(realpath($filePath) ?: '', realpath(__DIR__ . '/../../assets/uploads/sertifikat') . DIRECTORY_SEPARATOR)) {
    // Link eksternal tetap bisa diunduh/dibuka melalui URL aslinya.
    if (filter_var($link, FILTER_VALIDATE_URL)) {
        header('Location: ' . $link, true, 302);
        exit;
    }

    http_response_code(404);
    exit('File sertifikat tidak tersedia.');
}

$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$mimeTypes = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
];
$mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
$downloadName = preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) ($certificate['nama'] ?? 'sertifikat'));
$downloadName = trim($downloadName, '-') . ($extension !== '' ? '.' . $extension : '');

// Mode JSON dipakai oleh tombol download agar browser/IDM tidak menerima
// response attachment secara langsung.
if (($_GET['format'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'name' => $downloadName,
        'mime' => $mimeType,
        'extension' => $extension !== '' ? $extension : 'bin',
        'data' => base64_encode((string) file_get_contents($filePath)),
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . (string) filesize($filePath));
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('X-File-Extension: ' . ($extension !== '' ? $extension : 'bin'));
header('X-Content-Type-Options: nosniff');
readfile($filePath);
exit;
