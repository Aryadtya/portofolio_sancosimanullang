<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['error' => 'File gambar tidak ditemukan.']);
    exit;
}

$file = $_FILES['file'];
if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'Upload gambar gagal.']);
    exit;
}

if ((int) $file['size'] > 5 * 1024 * 1024) {
    http_response_code(413);
    echo json_encode(['error' => 'Ukuran gambar maksimal 5 MB.']);
    exit;
}

$allowedMimeTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
];

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);
if (!isset($allowedMimeTypes[$mimeType]) || @getimagesize($file['tmp_name']) === false) {
    http_response_code(415);
    echo json_encode(['error' => 'Format gambar harus JPG, PNG, GIF, atau WEBP.']);
    exit;
}

$uploadDirectory = __DIR__ . '/../../uploads/berita/quileditor';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
    http_response_code(500);
    echo json_encode(['error' => 'Folder upload tidak dapat dibuat.']);
    exit;
}

$fileName = bin2hex(random_bytes(16)) . '.' . $allowedMimeTypes[$mimeType];
$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    http_response_code(500);
    echo json_encode(['error' => 'Gambar tidak dapat disimpan.']);
    exit;
}

echo json_encode([
    // URL ini disimpan oleh Quill di dalam HTML kolom `konten`.
    'location' => appUrl('uploads/berita/quileditor/' . $fileName),
]);
