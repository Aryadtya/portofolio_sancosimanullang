<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$errors = [];
$categories = fetchCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validateBeritaInput($_POST);
    $errors = $result['errors'];

    // Penanganan Upload Gambar Utama / Thumbnail
    $thumbnailName = null;
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['thumbnail']['tmp_name'];
        $fileName = $_FILES['thumbnail']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($fileExtension, $allowedExtensions, true)) {
            $newFileName = 'news_' . uniqid('', true) . '.' . $fileExtension;
            $uploadFileDir = __DIR__ . '/../../uploads/berita/';

            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0777, true);
            }

            $destPath = $uploadFileDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $thumbnailName = $newFileName;
            } else {
                $errors[] = 'Gagal menyimpan file gambar ke server.';
            }
        } else {
            $errors[] = 'Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.';
        }
    }

    if (!$errors) {
        $db = db();
        if ($db) {
            $payload = $result['data'];
            $slug = slugify($payload['judul']);
            
            $stmt = $db->prepare('
                INSERT INTO berita (kategori_id, judul, slug, thumbnail, ringkasan, konten, status, created_at, updated_at) 
                VALUES (:kategori_id, :judul, :slug, :thumbnail, :ringkasan, :konten, :status, NOW(), NOW())
            ');
            
            $stmt->execute([
                ':kategori_id' => $payload['kategori_id'],
                ':judul'       => $payload['judul'],
                ':slug'        => $slug,
                ':thumbnail'   => $thumbnailName,
                ':ringkasan'   => $payload['ringkasan'] ?? '',
                ':konten'      => trim((string) ($_POST['konten'] ?? '')),
                ':status'      => $payload['status'],
            ]);

            setFlash('success', 'Berita berhasil dipublikasikan.');
            redirect('/admin/berita/index.php');
        }
        $errors[] = 'Koneksi database tidak tersedia.';
    }
}
$currentPage = 'berita';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita Baru - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Rich Text Editor: Quill.js (Stabil, Gratis, tanpa Kunci API) -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .ql-toolbar.ql-snow { border-top-left-radius: 1rem; border-top-right-radius: 1rem; border-color: #e2e8f0; background-color: #f8fafc; }
        .ql-container.ql-snow { border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem; border-color: #e2e8f0; min-height: 380px; font-size: 15px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6">
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Workspace -->
        <main class="flex-1">
            <!-- Form dimulainya penulisan berita -->
            <form method="POST" enctype="multipart/form-data" id="articleForm">
                
                <!-- Page Top Bar -->
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                    <div class="flex items-center gap-3">
                        <a href="<?= appUrl('admin/berita/index.php') ?>" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 text-slate-600 transition hover:bg-slate-200">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-xl font-extrabold text-slate-900">Tambah Berita Baru</h1>
                            <p class="text-xs text-slate-500">Tulis artikel berita dan terbitkan ke portal website</p>
                        </div>
                    </div>
                </div>

                <!-- Error Alert Box -->
                <?php if ($errors): ?>
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50/80 p-4 text-xs font-semibold text-rose-800 shadow-sm backdrop-blur-sm">
                        <div class="font-bold mb-1 flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Terdapat beberapa kendala:
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Editor Grid Layout (Gaya WordPress / Modern CMS) -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    
                    <!-- Kolom Kiri Utama: Judul & Isi Teks -->
                    <div class="space-y-6 lg:col-span-2">
                        
                        <!-- Input Judul -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Judul Artikel</label>
                            <input type="text" 
                                   name="judul" 
                                   value="<?= e($_POST['judul'] ?? '') ?>" 
                                   placeholder="Ketikan judul berita di sini..." 
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-base font-bold text-slate-900 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                                   required>
                        </div>

                        <!-- Ringkasan / Excerpt Singkat -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Ringkasan Singkat (Opsional)</label>
                            <textarea name="ringkasan" rows="2" placeholder="Ringkasan singkat untuk tampilan kartu depan..." class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($_POST['ringkasan'] ?? '') ?></textarea>
                        </div>

                        <!-- Rich Text Editor (Isi Berita) -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-3 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Isi Lengkap Berita</label>
                            
                            <!-- Area Editor Quill -->
                            <div id="quillEditor"><?= $_POST['konten'] ?? '' ?></div>
                            <input type="hidden" name="konten" id="kontenInput">
                        </div>

                    </div>

                    <!-- Kolom Kanan Sidebar: Settings, Gambar, & Publikasi -->
                    <div class="space-y-6">
                        
                        <!-- Panel Terbitkan / Status -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <h3 class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3 text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                <svg class="w-4 h-4 text-[#fa3939]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Penerbitan
                            </h3>
                            
                            <div class="mb-5">
                                <label class="mb-1.5 block text-xs font-bold text-slate-700">Status Artikel</label>
                                <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-bold text-slate-800 transition focus:border-[#fa3939] focus:bg-white focus:outline-none">
                                    <option value="draft" <?= ($_POST['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft (Simpan sementara)</option>
                                    <option value="publish" <?= ($_POST['status'] ?? 'draft') === 'publish' ? 'selected' : '' ?>>Publish (Terbitkan langsung)</option>
                                </select>
                            </div>

                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Simpan Berita
                            </button>
                        </div>

                        <!-- Panel Kategori -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <h3 class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3 text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                <svg class="w-4 h-4 text-[#fa3939]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                Kategori Berita
                            </h3>
                            <div>
                                <select name="kategori_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-bold text-slate-800 transition focus:border-[#fa3939] focus:bg-white focus:outline-none" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= (int) $category['id'] ?>" <?= (string) ($_POST['kategori_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                                            <?= e($category['nama']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Panel Gambar Utama / Thumbnail (Upload Device) -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <h3 class="mb-4 flex items-center gap-2 border-b border-slate-100 pb-3 text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                <svg class="w-4 h-4 text-[#fa3939]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Gambar Sampul
                            </h3>

                            <!-- Box Preview & Upload -->
                            <div class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 p-4 transition hover:border-[#fa3939]">
                                <img id="imagePreview" src="" class="hidden mb-3 max-h-48 w-full rounded-xl object-cover shadow-sm">
                                
                                <div id="uploadPlaceholder" class="text-center py-4">
                                    <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-rose-50 text-[#fa3939]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                    <span class="block text-xs font-bold text-slate-700">Pilih Foto dari Perangkat</span>
                                    <span class="block text-[10px] text-slate-400 mt-0.5">JPG, PNG, WEBP (Maks. 2MB)</span>
                                </div>

                                <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*" class="absolute inset-0 cursor-pointer opacity-0">
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<!-- Script Inisialisasi Editor & Live Preview -->
<script>
    // Upload gambar Quill ke server, bukan menyisipkan base64 yang mudah hilang saat submit.
    async function uploadQuillImage() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/gif,image/webp';
        input.click();

        input.addEventListener('change', async () => {
            const file = input.files && input.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);

            try {
                const response = await fetch('<?= e(appUrl('admin/berita/upload-image.php')) ?>', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                const result = await response.json();
                if (!response.ok || !result.location) throw new Error(result.error || 'Upload gambar gagal.');

                const range = quill.getSelection(true);
                quill.insertEmbed(range ? range.index : quill.getLength(), 'image', result.location, 'user');
                quill.setSelection((range ? range.index : quill.getLength()) + 1, 0, 'silent');
            } catch (error) {
                window.alert(error.message || 'Upload gambar gagal.');
            }
        });
    }

    // 1. Inisialisasi Text Editor Quill.js
    const quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Tuliskan konten berita secara mendalam di sini...',
        modules: {
            toolbar: {
                container: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['blockquote', 'code-block'],
                    [{ 'align': [] }],
                    ['link', 'image'],
                    ['clean']
                ],
                handlers: { image: uploadQuillImage }
            }
        }
    });

    // 2. Kirim HTML dari Quill ke Input Hidden sebelum Form Submit
    const form = document.getElementById('articleForm');
    const kontenInput = document.getElementById('kontenInput');

    form.addEventListener('submit', function() {
        kontenInput.value = quill.root.innerHTML;
    });

    // 3. Live Preview Upload Gambar dari Perangkat
    const thumbnailInput = document.getElementById('thumbnailInput');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');

    thumbnailInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('hidden');
                uploadPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>