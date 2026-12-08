<?php

declare(strict_types=1);
require_once __DIR__ . '/../../includes/auth_check.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sumber = ($_POST['sumber'] ?? 'upload') === 'link' ? 'link' : 'upload';
    $path = $sumber === 'link' ? sanitize_url($_POST['file_path'] ?? '') : '';
    if ($sumber === 'link' && $path === '') $errors[] = 'Link gambar wajib diisi.';
    if ($sumber === 'upload') { $upload = storeGalleryUpload($_FILES['foto'] ?? []); if ($upload['error']) $errors[] = $upload['error']; $path = $upload['path']; }
    if (!$errors && db()) { $stmt = db()->prepare('INSERT INTO galeri (judul, sumber, file_path, deskripsi) VALUES (:judul, :sumber, :file_path, :deskripsi)'); $stmt->execute([':judul' => '', ':sumber' => $sumber, ':file_path' => $path, ':deskripsi' => '']); setFlash('success', 'Foto galeri berhasil ditambahkan.'); redirect('/admin/galeri/index.php'); }
}
$currentPage = 'galeri';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Foto Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        
        <main class="flex-1 rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xl shadow-slate-200/50 transition-all">
            <!-- Header Section -->
            <div class="border-b border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fa3939]/10 text-[#fa3939]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Foto Galeri</h1>
                        <p class="text-xs text-slate-500 sm:text-sm">Isi formulir di bawah ini untuk menambahkan foto baru ke album galeri.</p>
                    </div>
                </div>
            </div>

            <!-- Error Notification -->
            <?php if ($errors): ?>
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50/80 p-4 text-sm text-red-700 backdrop-blur-sm">
                    <div class="flex items-center gap-2 font-semibold text-red-800 mb-1">
                        <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Perhatikan kesalahan berikut:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 pl-1">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Judul Foto <span class="text-red-500">*</span></label>
                    <input name="judul" value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Kegiatan Bakti Sosial 2026" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" required>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Sumber Foto</label>
                    <div class="relative">
                        <select id="sumber" name="sumber" class="w-full appearance-none rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 pr-10 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                            <option value="upload">Upload dari komputer</option>
                            <option value="link">Link eksternal</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div id="upload-field">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Pilih Foto</label>
                    <div class="rounded-xl border border-slate-300 bg-slate-50/50 p-3 transition-all duration-200 hover:border-slate-400 hover:bg-white">
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#fa3939]/10 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#fa3939] hover:file:bg-[#fa3939]/20">
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">Format yang didukung: <strong>JPG, PNG, WEBP, GIF</strong>.</p>
                </div>

                <div id="link-field" class="hidden">
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">URL Foto Eksternal</label>
                    <input type="url" name="file_path" placeholder="https://images.unsplash.com/photo-..." class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi Foto</label>
                    <textarea name="deskripsi" rows="4" placeholder="Tambahkan deskripsi singkat mengenai foto ini..." class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#fa3939] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#fa3939]/25 transition-all duration-200 hover:bg-[#e02d2d] hover:shadow-xl hover:shadow-[#fa3939]/30 active:scale-[0.98]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Foto</span>
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    const s = document.getElementById('sumber'),
          u = document.getElementById('upload-field'),
          l = document.getElementById('link-field');
          
    s.addEventListener('change', () => {
        u.classList.toggle('hidden', s.value !== 'upload');
        l.classList.toggle('hidden', s.value !== 'link');
    });
</script>
</body>
</html>
