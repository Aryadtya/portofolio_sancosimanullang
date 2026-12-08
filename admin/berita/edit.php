<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;

// Ambil data berita dari database berdasarkan ID
if ($db && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM berita WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Redirect jika ID tidak ditemukan
if (!$item) {
    redirect('/admin/berita/index.php');
    exit;
}

$errors = [];
$categories = fetchCategories();

// Nilai default/pre-fill form dari POST jika ada error, atau dari database
$judul       = $_POST['judul']       ?? $item['judul']       ?? '';
$kategori_id = $_POST['kategori_id'] ?? $item['kategori_id'] ?? '';
$ringkasan   = $_POST['ringkasan']   ?? $item['ringkasan']   ?? '';
$konten      = $_POST['konten']      ?? $item['konten']      ?? '';
$status      = $_POST['status']      ?? $item['status']      ?? 'draft';
$thumbnail   = $item['thumbnail']    ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validateBeritaInput($_POST);
    $errors = $result['errors'];

    $thumbnailName = $thumbnail; // Gunakan thumbnail lama sebagai default

    // Penanganan Upload Gambar Utama / Thumbnail Baru (Opsional)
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
                // Hapus thumbnail lama dari direktori server jika ada gambar baru
                if (!empty($thumbnail) && file_exists($uploadFileDir . $thumbnail)) {
                    @unlink($uploadFileDir . $thumbnail);
                }
                $thumbnailName = $newFileName;
            } else {
                $errors[] = 'Gagal menyimpan file gambar ke server.';
            }
        } else {
            $errors[] = 'Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.';
        }
    }

    if (!$errors) {
        $payload = $result['data'];
        $slug = slugify($payload['judul']);

        $stmt = $db->prepare('
            UPDATE berita 
            SET kategori_id = :kategori_id, 
                judul = :judul, 
                slug = :slug, 
                thumbnail = :thumbnail, 
                ringkasan = :ringkasan, 
                konten = :konten, 
                status = :status, 
                updated_at = NOW() 
            WHERE id = :id
        ');

        $stmt->execute([
            ':kategori_id' => $payload['kategori_id'],
            ':judul'       => $payload['judul'],
            ':slug'        => $slug,
            ':thumbnail'   => $thumbnailName,
            ':ringkasan'   => $payload['ringkasan'] ?? '',
            ':konten'      => trim((string) ($_POST['konten'] ?? '')),
            ':status'      => $payload['status'],
            ':id'          => $id,
        ]);

        setFlash('success', 'Berita berhasil diperbarui.');
        redirect('/admin/berita/index.php');
        exit;
    }
}

$currentPage = 'berita';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Rich Text Editor: Quill.js -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .ql-toolbar.ql-snow { border-top-left-radius: 1rem; border-top-right-radius: 1rem; border-color: #e2e8f0; background-color: #f8fafc; }
        .ql-container.ql-snow { border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem; border-color: #e2e8f0; min-height: 380px; font-size: 15px; }
        #quillEditor .ql-editor img { cursor: pointer; transition: outline .15s ease, opacity .15s ease; }
        #quillEditor .ql-editor img.ql-image-selected { outline: 3px solid #fa3939; outline-offset: 3px; opacity: .9; }
        #imageEditToolbar { position: absolute; z-index: 20; display: flex; gap: .5rem; padding: .5rem; border: 1px solid #fecaca; border-radius: .75rem; background: #fff; box-shadow: 0 10px 25px rgba(15, 23, 42, .15); }
        #imageEditToolbar[hidden] { display: none; }
        #cropModal[hidden] { display: none; }
        #cropPreview { display: block; max-width: 100%; max-height: 65vh; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6">
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Workspace -->
        <main class="flex-1">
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
                            <h1 class="text-xl font-extrabold text-slate-900">Edit Berita</h1>
                            <p class="text-xs text-slate-500">Perbarui informasi dan konten berita yang sudah ada</p>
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

                <!-- Editor Grid Layout -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    
                    <!-- Kolom Kiri Utama: Judul & Isi Teks -->
                    <div class="space-y-6 lg:col-span-2">
                        
                        <!-- Input Judul -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Judul Artikel</label>
                            <input type="text" 
                                   name="judul" 
                                   value="<?= e($judul) ?>" 
                                   placeholder="Ketikan judul berita di sini..." 
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-base font-bold text-slate-900 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                                   required>
                        </div>

                        <!-- Ringkasan / Excerpt Singkat -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-2 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Ringkasan Singkat (Opsional)</label>
                            <textarea name="ringkasan" rows="2" placeholder="Ringkasan singkat untuk tampilan kartu depan..." class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($ringkasan) ?></textarea>
                        </div>

                        <!-- Rich Text Editor (Isi Berita) -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <label class="mb-3 block text-xs font-extrabold uppercase tracking-wider text-slate-400">Isi Lengkap Berita</label>
                            
                            <!-- Area Editor Quill (Diisi dengan konten HTML yang sudah ada) -->
                            <div class="relative">
                                <div id="quillEditor"><?= $konten ?></div>
                                <div id="imageEditToolbar" hidden>
                                    <button type="button" id="replaceImageButton" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100">Ganti gambar</button>
                                    <button type="button" id="cropImageButton" class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 transition hover:bg-amber-100">Crop gambar</button>
                                    <button type="button" id="deleteImageButton" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200">Hapus</button>
                                </div>
                            </div>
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
                                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft (Simpan sementara)</option>
                                    <option value="publish" <?= $status === 'publish' ? 'selected' : '' ?>>Publish (Terbitkan langsung)</option>
                                </select>
                            </div>

                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Perbarui Berita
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
                                        <option value="<?= (int) $category['id'] ?>" <?= ((string) $kategori_id) === ((string) $category['id']) ? 'selected' : '' ?>>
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

                            <?php 
                                $hasThumbnail = !empty($thumbnail);
                                $thumbnailPath = $hasThumbnail ? appUrl('uploads/berita/' . $thumbnail) : '';
                            ?>

                            <!-- Box Preview & Upload -->
                            <div class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 p-4 transition hover:border-[#fa3939]">
                                <img id="imagePreview" 
                                     src="<?= e($thumbnailPath) ?>" 
                                     class="<?= $hasThumbnail ? '' : 'hidden' ?> mb-3 max-h-48 w-full rounded-xl object-cover shadow-sm">
                                
                                <div id="uploadPlaceholder" class="<?= $hasThumbnail ? 'hidden' : '' ?> text-center py-4">
                                    <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-rose-50 text-[#fa3939]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </div>
                                    <span class="block text-xs font-bold text-slate-700">Ganti Foto Sampul</span>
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

<div id="cropModal" hidden class="fixed inset-0 z-50 items-center justify-center bg-slate-950/70 p-4">
    <div class="w-full max-w-4xl rounded-3xl bg-white p-5 shadow-2xl">
        <div class="mb-4 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Crop gambar berita</h2>
                <p class="text-xs text-slate-500">Geser gambar dan gunakan zoom untuk mengatur area crop.</p>
            </div>
            <button type="button" id="closeCropButton" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">Tutup</button>
        </div>
        <div class="overflow-hidden rounded-2xl bg-slate-100 p-2 text-center">
            <img id="cropPreview" src="" alt="Preview crop gambar" class="mx-auto">
        </div>
        <div class="mt-4 flex flex-wrap justify-end gap-2">
            <button type="button" id="zoomOutButton" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">− Zoom</button>
            <button type="button" id="zoomInButton" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">+ Zoom</button>
            <button type="button" id="resetCropButton" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Reset</button>
            <button type="button" id="applyCropButton" class="rounded-xl bg-[#fa3939] px-4 py-2 text-xs font-bold text-white hover:bg-rose-600">Terapkan Crop</button>
        </div>
    </div>
</div>

<!-- Script Inisialisasi Editor & Live Preview -->
<script>
    const quillEditorElement = document.getElementById('quillEditor');
    const imageEditToolbar = document.getElementById('imageEditToolbar');
    const replaceImageButton = document.getElementById('replaceImageButton');
    const cropImageButton = document.getElementById('cropImageButton');
    const deleteImageButton = document.getElementById('deleteImageButton');
    const cropModal = document.getElementById('cropModal');
    const cropPreview = document.getElementById('cropPreview');
    let cropper = null;
    let selectedImage = null;

    function hideImageEditToolbar() {
        if (selectedImage) selectedImage.classList.remove('ql-image-selected');
        selectedImage = null;
        imageEditToolbar.hidden = true;
    }

    function showImageEditToolbar(image) {
        hideImageEditToolbar();
        selectedImage = image;
        selectedImage.classList.add('ql-image-selected');

        const imageRect = image.getBoundingClientRect();
        const editorRect = quillEditorElement.parentElement.getBoundingClientRect();
        imageEditToolbar.style.left = `${Math.max(0, imageRect.left - editorRect.left)}px`;
        imageEditToolbar.style.top = `${Math.max(0, imageRect.top - editorRect.top - 48)}px`;
        imageEditToolbar.hidden = false;
    }

    function selectedImageIndex() {
        if (!selectedImage) return -1;
        const blot = Quill.find(selectedImage);
        return blot ? quill.getIndex(blot) : -1;
    }

    async function uploadImageFile(file) {
        const formData = new FormData();
        formData.append('file', file, file.name || 'cropped-image.jpg');
        const response = await fetch('<?= e(appUrl('admin/berita/upload-image.php')) ?>', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        });
        const result = await response.json();
        if (!response.ok || !result.location) throw new Error(result.error || 'Upload gambar gagal.');
        return result.location;
    }

    // Upload gambar Quill ke server agar gambar dan teks setelahnya tetap tersimpan saat edit.
    async function uploadQuillImage() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/gif,image/webp';
        input.click();

        input.addEventListener('change', async () => {
            const file = input.files && input.files[0];
            if (!file) return;

            try {
                const location = await uploadImageFile(file);

                const range = quill.getSelection(true);
                quill.insertEmbed(range ? range.index : quill.getLength(), 'image', location, 'user');
                quill.setSelection((range ? range.index : quill.getLength()) + 1, 0, 'silent');
            } catch (error) {
                window.alert(error.message || 'Upload gambar gagal.');
            }
        });
    }

    function closeCropModal() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        cropPreview.removeAttribute('src');
        cropModal.hidden = true;
        cropModal.classList.remove('flex');
    }

    function openCropModal() {
        if (!selectedImage) return;

        cropModal.hidden = false;
        cropModal.classList.add('flex');
        cropPreview.src = selectedImage.currentSrc || selectedImage.src;
        cropPreview.onload = function() {
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropPreview, {
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                responsive: true,
                background: false,
                guides: true,
                center: true,
                movable: true,
                zoomable: true,
                cropBoxMovable: true,
                cropBoxResizable: true
            });
        };
    }

    async function applyCrop() {
        const index = selectedImageIndex();
        if (!cropper || index < 0) return;

        const canvas = cropper.getCroppedCanvas({
            maxWidth: 2400,
            maxHeight: 2400,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });
        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.9));
        if (!blob) {
            window.alert('Hasil crop gambar gagal dibuat.');
            return;
        }

        try {
            const location = await uploadImageFile(blob);
            quill.deleteText(index, 1, 'user');
            quill.insertEmbed(index, 'image', location, 'user');
            quill.setSelection(index + 1, 0, 'silent');
            closeCropModal();
            hideImageEditToolbar();
        } catch (error) {
            window.alert(error.message || 'Gagal menyimpan hasil crop gambar.');
        }
    }

    async function replaceSelectedImage() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/jpeg,image/png,image/gif,image/webp';
        input.click();

        input.addEventListener('change', async () => {
            const file = input.files && input.files[0];
            const index = selectedImageIndex();
            if (!file || index < 0) return;

            try {
                const location = await uploadImageFile(file);
                quill.deleteText(index, 1, 'user');
                quill.insertEmbed(index, 'image', location, 'user');
                quill.setSelection(index + 1, 0, 'silent');
                hideImageEditToolbar();
            } catch (error) {
                window.alert(error.message || 'Ganti gambar gagal.');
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

    // Gambar lama dapat dipilih dan diedit langsung di dalam Quill.
    quillEditorElement.addEventListener('click', function(event) {
        const image = event.target.closest('img');
        if (image && quillEditorElement.contains(image)) {
            event.preventDefault();
            showImageEditToolbar(image);
            return;
        }
        if (!event.target.closest('#imageEditToolbar')) hideImageEditToolbar();
    });

    replaceImageButton.addEventListener('mousedown', event => event.preventDefault());
    replaceImageButton.addEventListener('click', replaceSelectedImage);
    cropImageButton.addEventListener('mousedown', event => event.preventDefault());
    cropImageButton.addEventListener('click', openCropModal);
    deleteImageButton.addEventListener('mousedown', event => event.preventDefault());
    deleteImageButton.addEventListener('click', function() {
        const index = selectedImageIndex();
        if (index >= 0) quill.deleteText(index, 1, 'user');
        hideImageEditToolbar();
    });

    document.getElementById('closeCropButton').addEventListener('click', closeCropModal);
    document.getElementById('zoomInButton').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('zoomOutButton').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('resetCropButton').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('applyCropButton').addEventListener('click', applyCrop);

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
