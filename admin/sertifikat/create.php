<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';
require_once __DIR__ . '/../../includes/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize_text($_POST['nama'] ?? '');
    $penerbit = sanitize_text($_POST['penerbit'] ?? '');
    $tanggal = trim((string) ($_POST['tanggal_terbit'] ?? ''));
    $nomor = sanitize_text($_POST['nomor_sertifikat'] ?? '');
    $link = sanitize_url($_POST['link_dokumen'] ?? '');
    $catatan = sanitize_text($_POST['catatan'] ?? '');
    if (($_POST['dokumen_source'] ?? 'link') === 'upload') {
        $upload = storeCertificateUpload($_FILES['dokumen_upload'] ?? []);
        if ($upload['error'] !== '') $errors[] = $upload['error'];
        $link = $upload['path'];
    }

    if ($nama === '') $errors[] = 'Nama sertifikat wajib diisi.';
    if ($penerbit === '') $errors[] = 'Penerbit sertifikat wajib diisi.';
    if ($tanggal !== '' && !DateTime::createFromFormat('Y-m-d', $tanggal)) $errors[] = 'Format tanggal tidak valid.';

    if ($link === '') $errors[] = 'Pilih link dokumen atau upload file sertifikat.';

    if (!$errors && db()) {
        $stmt = db()->prepare('INSERT INTO sertifikat (nama, penerbit, tanggal_terbit, nomor_sertifikat, link_dokumen, catatan) VALUES (:nama, :penerbit, :tanggal_terbit, :nomor_sertifikat, :link_dokumen, :catatan)');
        $stmt->execute([
            ':nama' => $nama,
            ':penerbit' => $penerbit,
            ':tanggal_terbit' => $tanggal !== '' ? $tanggal : null,
            ':nomor_sertifikat' => $nomor,
            ':link_dokumen' => $link,
            ':catatan' => $catatan,
        ]);
        setFlash('success', 'Sertifikat berhasil disimpan.');
        redirect('/admin/sertifikat/index.php');
    }
}
$currentPage = 'sertifikat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sertifikat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body { width: 100%; max-width: 100%; overflow-x: hidden; }
        @media (min-width: 1024px) {
            .certificate-page-shell { width: 100%; max-width: 1280px; margin-inline: auto; }
            .certificate-main { min-width: 0; width: 100%; }
        }
        @media (min-width: 1024px) and (max-height: 850px) {
            .certificate-page-shell { padding-top: 1rem; padding-bottom: 1rem; }
            .certificate-main { padding: 1.25rem; }
            .certificate-main > form { margin-top: 1rem; row-gap: 1rem; }
        }
        input, textarea, button, select { max-width: 100%; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
<div class="certificate-page-shell px-4 py-8">
    <div class="flex min-w-0 flex-col gap-6 lg:flex-row">
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
        
        <main class="certificate-main flex-1 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/50 transition-all sm:p-8">
            <!-- Header Section -->
            <div class="border-b border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fa3939]/10 text-[#fa3939]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Sertifikat</h1>
                        <p class="text-xs text-slate-500 sm:text-sm">Isi formulir di bawah ini untuk menambahkan data sertifikat baru.</p>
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
            <form method="POST" enctype="multipart/form-data" class="mt-6 min-w-0 space-y-5">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Sertifikat <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" placeholder="Contoh: Sertifikat Keahlian Manajemen Proyek" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" required>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Penerbit <span class="text-red-500">*</span></label>
                    <input type="text" name="penerbit" value="<?= e($_POST['penerbit'] ?? '') ?>" placeholder="Contoh: Badan Nasional Sertifikasi Profesi (BNSP)" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" required>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" value="<?= e($_POST['tanggal_terbit'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor Sertifikat</label>
                        <input type="text" name="nomor_sertifikat" value="<?= e($_POST['nomor_sertifikat'] ?? '') ?>" placeholder="Contoh: CERT/2026/001" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                    </div>
                </div>

                <!-- Dokumen Source Area -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Dokumen Sertifikat</label>
                    
                    <button type="button" id="document-source-button" class="group flex w-full items-center justify-between rounded-xl border border-dashed border-slate-300 bg-slate-50/80 px-5 py-4 text-left transition-all duration-200 hover:border-[#fa3939] hover:bg-red-50/30">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 shadow-xs transition-colors group-hover:border-[#fa3939]/30 group-hover:text-[#fa3939]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-sm font-semibold text-slate-800 group-hover:text-[#fa3939]">Pilih Link Dokumen atau Upload</span>
                                <span class="block text-xs text-slate-500">Klik untuk mengatur metode lampiran sertifikat</span>
                            </div>
                        </div>
                        <span class="rounded-lg bg-white border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-2xs group-hover:border-[#fa3939]/30 group-hover:text-[#fa3939]">Ganti</span>
                    </button>

                    <input type="hidden" id="dokumen_source" name="dokumen_source" value="<?= e($_POST['dokumen_source'] ?? 'link') ?>">

                    <!-- Modal Source Selection -->
                    <div id="document-source-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs transition-all">
                        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition-all">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <h2 class="text-lg font-bold text-slate-900">Pilih Sumber Dokumen</h2>
                                <button type="button" id="document-source-close" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-600">&times;</button>
                            </div>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                <button type="button" data-source="link" class="source-option group rounded-xl border border-slate-200 p-4 text-left transition-all duration-200 hover:border-[#fa3939] hover:bg-red-50/20 focus:outline-none focus:ring-2 focus:ring-[#fa3939]/20">
                                    <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 group-hover:bg-[#fa3939]/10 group-hover:text-[#fa3939]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                    </div>
                                    <strong class="block text-sm font-bold text-slate-800 group-hover:text-[#fa3939]">Link Dokumen</strong>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">Gunakan URL atau tautan dokumen online</span>
                                </button>
                                
                                <button type="button" data-source="upload" class="source-option group rounded-xl border border-slate-200 p-4 text-left transition-all duration-200 hover:border-[#fa3939] hover:bg-red-50/20 focus:outline-none focus:ring-2 focus:ring-[#fa3939]/20">
                                    <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 group-hover:bg-[#fa3939]/10 group-hover:text-[#fa3939]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    </div>
                                    <strong class="block text-sm font-bold text-slate-800 group-hover:text-[#fa3939]">Upload File</strong>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">Unggah berkas dari perangkat komputer</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Input Fields untuk dokumen -->
                    <div id="link-document-field" class="mt-3">
                        <input type="url" name="link_dokumen" value="<?= e($_POST['link_dokumen'] ?? '') ?>" placeholder="https://contoh.com/dokumen/sertifikat.pdf" class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                    </div>

                    <div id="upload-document-field" class="mt-3 hidden">
                        <div class="rounded-xl border border-slate-300 bg-slate-50/50 p-3 transition-all duration-200 hover:border-slate-400 hover:bg-white">
                            <input type="file" id="dokumen_upload" name="dokumen_upload" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#fa3939]/10 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#fa3939] hover:file:bg-[#fa3939]/20">
                            <div id="certificate-preview" class="mt-3 hidden overflow-hidden rounded-xl border border-slate-200 bg-white p-2">
                                <img id="certificate-preview-image" src="" alt="Preview sertifikat" class="hidden max-h-64 w-full rounded-lg object-contain">
                                <div id="certificate-preview-pdf" class="hidden items-center gap-2 rounded-lg bg-slate-50 p-4 text-sm font-semibold text-slate-700">
                                    <svg class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l4 4v14H7a2 2 0 01-2-2V5a2 2 0 012-2zM14 3v5h5"/></svg>
                                    <span id="certificate-preview-name">File PDF siap di-upload</span>
                                </div>
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Format yang didukung: <strong>PDF, JPG, PNG, WEBP</strong> (Maksimal 10 MB).</p>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan</label>
                    <textarea name="catatan" rows="4" placeholder="Tambahkan deskripsi atau catatan khusus mengenai sertifikat ini..." class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 transition-all duration-200 hover:border-slate-400 hover:bg-white focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($_POST['catatan'] ?? '') ?></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#fa3939] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#fa3939]/25 transition-all duration-200 hover:bg-[#e02d2d] hover:shadow-xl hover:shadow-[#fa3939]/30 active:scale-[0.98]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Sertifikat</span>
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<!-- Modal Control Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const btnSource = document.getElementById('document-source-button');
    const modalSource = document.getElementById('document-source-modal');
    const btnClose = document.getElementById('document-source-close');
    const inputSource = document.getElementById('dokumen_source');
    const fieldLink = document.getElementById('link-document-field');
    const fieldUpload = document.getElementById('upload-document-field');
    const sourceOptions = document.querySelectorAll('.source-option');

    function updateSourceVisibility(source) {
        if (source === 'upload') {
            fieldLink.classList.add('hidden');
            fieldUpload.classList.remove('hidden');
        } else {
            fieldUpload.classList.add('hidden');
            fieldLink.classList.remove('hidden');
        }
    }

    // Modal display controls
    if (btnSource && modalSource && btnClose) {
        btnSource.addEventListener('click', () => {
            modalSource.classList.remove('hidden');
            modalSource.classList.add('flex');
        });

        btnClose.addEventListener('click', () => {
            modalSource.classList.add('hidden');
            modalSource.classList.remove('flex');
        });

        modalSource.addEventListener('click', (e) => {
            if (e.target === modalSource) {
                modalSource.classList.add('hidden');
                modalSource.classList.remove('flex');
            }
        });
    }

    // Source Selection
    sourceOptions.forEach(opt => {
        opt.addEventListener('click', () => {
            const selected = opt.getAttribute('data-source');
            if (inputSource) inputSource.value = selected;
            updateSourceVisibility(selected);
            if (modalSource) {
                modalSource.classList.add('hidden');
                modalSource.classList.remove('flex');
            }
        });
    });

    // Initial state check
    if (inputSource) {
        updateSourceVisibility(inputSource.value);
    }

    const certificateInput = document.getElementById('dokumen_upload');
    const certificatePreview = document.getElementById('certificate-preview');
    const certificatePreviewImage = document.getElementById('certificate-preview-image');
    const certificatePreviewPdf = document.getElementById('certificate-preview-pdf');
    const certificatePreviewName = document.getElementById('certificate-preview-name');

    if (certificateInput) {
        certificateInput.addEventListener('change', () => {
            const file = certificateInput.files && certificateInput.files[0];
            if (!file) {
                certificatePreview.classList.add('hidden');
                return;
            }

            const extension = file.name.split('.').pop().toLowerCase();
            certificatePreview.classList.remove('hidden');
            certificatePreviewImage.classList.add('hidden');
            certificatePreviewPdf.classList.add('hidden');
            certificatePreviewPdf.classList.remove('flex');

            if (['jpg', 'jpeg', 'png', 'webp'].includes(extension)) {
                certificatePreviewImage.src = URL.createObjectURL(file);
                certificatePreviewImage.classList.remove('hidden');
            } else {
                certificatePreviewName.textContent = file.name + ' siap di-upload';
                certificatePreviewPdf.classList.remove('hidden');
                certificatePreviewPdf.classList.add('flex');
            }
        });
    }
});
</script>
</body>
</html>
<script>
    const sourceModal = document.getElementById('document-source-modal');
    const sourceButton = document.getElementById('document-source-button');
    const sourceInput = document.getElementById('dokumen_source');
    const linkField = document.getElementById('link-document-field');
    const uploadField = document.getElementById('upload-document-field');
    const setSource = (source) => { sourceInput.value = source; sourceModal.classList.add('hidden'); sourceModal.classList.remove('flex'); linkField.classList.toggle('hidden', source !== 'link'); uploadField.classList.toggle('hidden', source !== 'upload'); sourceButton.textContent = source === 'upload' ? 'Sumber: Upload File' : 'Sumber: Link Dokumen'; };
    sourceButton.addEventListener('click', () => { sourceModal.classList.remove('hidden'); sourceModal.classList.add('flex'); });
    document.getElementById('document-source-close').addEventListener('click', () => { sourceModal.classList.add('hidden'); sourceModal.classList.remove('flex'); });
    document.querySelectorAll('.source-option').forEach((option) => option.addEventListener('click', () => setSource(option.dataset.source)));
    setSource(sourceInput.value);
</script>
</body>
</html>
