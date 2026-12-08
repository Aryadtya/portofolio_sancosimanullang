<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

// Helper function e() jika belum terdefinisi di project
if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

// Helper function formatDate() jika belum terdefinisi
if (!function_exists('formatDate')) {
    function formatDate(?string $date): string {
        if (!$date) return '-';
        $time = strtotime($date);
        return $time ? date('d M Y', $time) : $date;
    }
}

$db = db();
$keyword = trim((string) ($_GET['q'] ?? ''));
$rows = [];

if ($db) {
    $query = 'SELECT * FROM sertifikat';
    $params = [];
    if ($keyword !== '') {
        $query .= ' WHERE nama LIKE :nama OR penerbit LIKE :penerbit OR nomor_sertifikat LIKE :nomor';
        $term = '%' . $keyword . '%';
        $params = [':nama' => $term, ':penerbit' => $term, ':nomor' => $term];
    }
    $query .= ' ORDER BY tanggal_terbit DESC, created_at DESC';
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
}

$currentPage = 'sertifikat';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Sertifikat - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        html, body { overflow-x: hidden; }
        #imagePreviewModal[aria-hidden="true"] { display: none; }
        #previewCanvas { display: block; max-width: 100%; max-height: calc(100vh - 12rem); width: auto; height: auto; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6">
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Workspace -->
        <main class="flex-1 space-y-6">

            <!-- Top Header & Hero Settings Card -->
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8">
                <!-- Decorative Glow Background -->
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-rose-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-slate-900/5 blur-3xl pointer-events-none"></div>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between relative z-10">
                    <div class="flex items-center gap-4">
                        <!-- Icon Header -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#fa3939] to-rose-500 text-white shadow-lg shadow-[#fa3939]/30 transition-transform duration-300 hover:scale-105">
                            <iconify-icon icon="solar:diploma-bold-duotone" width="28" height="28"></iconify-icon>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>
                        

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Arsip Sertifikat</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Internal Admin
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Penyimpanan dokumen sertifikat internal (tidak ditampilkan di website publik)</p>
                        </div>
                    </div>

                    <!-- Tombol Tambah Sertifikat -->
                    <a href="<?= appUrl('admin/sertifikat/create.php') ?>" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] active:scale-95 shrink-0">
                        <iconify-icon icon="solar:add-circle-bold-duotone" width="18"></iconify-icon>
                        <span>Tambah Sertifikat</span>
                    </a>
                </div>
            </div>

            <!-- Flash Message Notifikasi jika ada -->
            <?php if (function_exists('getFlash') && ($flash = getFlash())): 
                $flashMessage = is_array($flash) ? ($flash['message'] ?? $flash['text'] ?? reset($flash)) : (string) $flash;
            ?>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span><?= e((string) $flashMessage) ?></span>
                </div>
            <?php endif; ?>

            <!-- Pencarian & Filter Card -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-slate-200/40">
                <form method="GET" class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <iconify-icon icon="solar:magnifer-bold-duotone" width="18" height="18" style="color: #94a3b8;"></iconify-icon>
                        </div>
                        <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Cari nama, penerbit, atau nomor sertifikat..." class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-3 text-xs font-semibold text-slate-800 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-900 px-6 py-3 text-xs font-bold text-white shadow-md shadow-slate-900/10 transition hover:bg-slate-800 active:scale-95 w-full sm:w-auto">
                            <span>Cari</span>
                        </button>
                        
                        <?php if ($keyword !== ''): ?>
                            <a href="<?= appUrl('admin/sertifikat/index.php') ?>" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-xs font-bold text-slate-600 transition hover:bg-slate-200 active:scale-95">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Tabel Data Sertifikat Modern -->
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/40">
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed text-left text-xs">
                        <colgroup>
                            <col class="w-[23%]">
                            <col class="w-[15%]">
                            <col class="w-[14%]">
                            <col class="w-[17%]">
                            <col class="w-[11%]">
                            <col class="w-[20%]">
                        </colgroup>
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80 font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="px-3 py-4">Nama Sertifikat</th>
                                <th class="px-3 py-4">Penerbit</th>
                                <th class="px-3 py-4">Tanggal Terbit</th>
                                <th class="px-3 py-4">Nomor Sertifikat</th>
                                <th class="px-3 py-4 text-center">Gambar</th>
                                <th class="px-3 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <iconify-icon icon="solar:document-bold-duotone" width="32" class="text-slate-300"></iconify-icon>
                                            <p class="font-bold text-slate-500">Belum Ada Data Sertifikat</p>
                                            <p class="text-[11px] text-slate-400">Gunakan tombol "Tambah Sertifikat" di atas untuk menambahkan data baru.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php 
                                        // Deteksi field gambar dari database
                                        $gambarUrl = $row['gambar'] ?? $row['file_gambar'] ?? $row['preview_gambar'] ?? $row['link_dokumen'] ?? '';
                                        $fileExtension = strtolower(pathinfo((string) parse_url((string) $gambarUrl, PHP_URL_PATH), PATHINFO_EXTENSION));
                                        $isPreviewable = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf'], true);
                                        $isUploadedCertificate = str_contains((string) $gambarUrl, '/assets/uploads/sertifikat/');
                                        $previewSource = $isUploadedCertificate
                                            ? appUrl('admin/sertifikat/preview.php?id=' . (int) $row['id'])
                                            : $gambarUrl;
                                    ?>
                                    <tr class="transition hover:bg-slate-50/80">
                                        <!-- Nama Sertifikat -->
                                        <td class="break-words px-3 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-[#fa3939] border border-rose-100">
                                                    <iconify-icon icon="solar:verified-check-bold-duotone" width="18"></iconify-icon>
                                                </div>
                                                <span class="font-extrabold text-slate-900 text-sm"><?= e($row['nama']) ?></span>
                                            </div>
                                        </td>

                                        <!-- Penerbit -->
                                        <td class="break-words px-3 py-4 font-bold text-slate-600">
                                            <?= e($row['penerbit']) ?>
                                        </td>

                                        <!-- Tanggal Terbit -->
                                        <td class="px-3 py-4 text-slate-500">
                                            <div class="flex items-center gap-1.5">
                                                <iconify-icon icon="solar:calendar-bold-duotone" width="15" class="text-slate-400"></iconify-icon>
                                                <span><?= e(formatDate($row['tanggal_terbit'] ?? '')) ?></span>
                                            </div>
                                        </td>

                                        <!-- Nomor Sertifikat -->
                                        <td class="break-words px-3 py-4">
                                            <?php if (!empty($row['nomor_sertifikat'])): ?>
                                                <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-mono font-bold text-slate-600 border border-slate-200/60">
                                                    <?= e($row['nomor_sertifikat']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-slate-400 italic">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Preview Gambar (Kolom Tambahan) -->
                                        <td class="px-3 py-4 text-center">
                                            <?php if (!empty($gambarUrl) && $isPreviewable): ?>
                                                <button type="button" 
                                                        onclick="openImagePreview('<?= e($previewSource) ?>', '<?= e($row['nama']) ?>', '<?= e($fileExtension) ?>')"
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm transition hover:bg-indigo-600 hover:text-white active:scale-95" 
                                                        title="Klik untuk melihat preview sertifikat">
                                                    <iconify-icon icon="solar:gallery-wide-bold-duotone" width="18"></iconify-icon>
                                                </button>
                                            <?php else: ?>
                                                <span class="text-slate-300" title="Tidak ada preview gambar">
                                                    <iconify-icon icon="solar:gallery-remove-bold-duotone" width="20"></iconify-icon>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-3 py-4 text-right">
                                            <div class="flex flex-wrap items-center justify-end gap-1">
                                                <?php if (!empty($row['link_dokumen'])): ?>
                                                    <button type="button" onclick="downloadCertificate('<?= e(appUrl('admin/sertifikat/download.php?id=' . (int) $row['id'] . '&format=json')) ?>', '<?= e($row['nama']) ?>', this)" class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 transition hover:bg-emerald-600 hover:text-white" title="Download Sertifikat">
                                                        <iconify-icon icon="solar:download-minimalistic-bold-duotone" width="15"></iconify-icon>
                                                    </button>
                                                <?php endif; ?>

                                                <a href="<?= e(appUrl('admin/sertifikat/edit.php?id=' . (int) $row['id'])) ?>" class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-700 transition hover:bg-slate-200" title="Edit Data">
                                                    <iconify-icon icon="solar:pen-2-bold-duotone" width="15"></iconify-icon>
                                                </a>

                                                <form method="POST" action="<?= e(appUrl('admin/sertifikat/delete.php')) ?>" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat <?= e($row['nama']) ?>?')">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600 border border-rose-100 transition hover:bg-rose-600 hover:text-white" title="Hapus Data">
                                                        <iconify-icon icon="solar:trash-bin-trash-bold-duotone" width="15"></iconify-icon>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- ================= MODAL PREVIEW GAMBAR FULLSCREEN ================= -->
<div id="imagePreviewModal" aria-hidden="true" class="fixed inset-0 z-50 hidden items-center justify-center overflow-hidden bg-slate-900/80 p-3 backdrop-blur-md transition-opacity duration-300" onclick="closeImagePreview(event)">
    <div class="relative flex max-h-[calc(100vh-1.5rem)] w-full max-w-4xl flex-col overflow-hidden rounded-3xl bg-white p-4 shadow-2xl border border-slate-200/80 sm:p-6" onclick="event.stopPropagation()">
        
        <!-- Header Modal -->
        <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <iconify-icon icon="solar:gallery-wide-bold-duotone" width="20" class="text-[#fa3939]"></iconify-icon>
                <h3 id="previewTitle" class="text-sm font-extrabold text-slate-900 truncate max-w-md">Preview Sertifikat</h3>
            </div>
            
            <!-- Tombol Close (X) -->
            <button type="button" onclick="forceCloseImagePreview()" class="flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 transition hover:bg-rose-500 hover:text-white active:scale-95" title="Tutup Preview (Esc)">
                <iconify-icon icon="solar:close-circle-bold-duotone" width="22"></iconify-icon>
            </button>
        </div>

        <!-- Wadah Gambar -->
        <div class="flex min-h-0 flex-1 items-center justify-center overflow-hidden rounded-2xl bg-slate-950/5 p-2">
            <img id="previewImage" src="" alt="Sertifikat Preview" class="hidden max-h-[70vh] w-auto rounded-xl object-contain shadow-md">
            <div id="previewPdfLoading" class="hidden text-center text-xs font-semibold text-slate-500">Memuat halaman pertama PDF...</div>
            <canvas id="previewCanvas" class="hidden rounded-xl bg-white shadow-md"></canvas>
        </div>
        
        <p id="previewHint" class="mt-3 text-center text-[11px] font-medium text-slate-400">Klik di luar kotak ini atau tekan tombol X untuk menutup.</p>
    </div>
</div>

<!-- Script Control Modal Preview -->
<script>
let previewObjectUrl = null;

function payloadToBlob(payload) {
    const binary = atob(payload.data);
    const bytes = new Uint8Array(binary.length);
    for (let index = 0; index < binary.length; index++) bytes[index] = binary.charCodeAt(index);
    return new Blob([bytes], { type: payload.mime });
}

async function fetchPreviewPayload(src) {
    const response = await fetch(src, { credentials: 'same-origin', cache: 'no-store' });
    if (!response.ok) throw new Error('File sertifikat tidak dapat dipreview.');
    const payload = await response.json();
    if (!payload.data || !payload.mime) throw new Error('Data preview sertifikat tidak valid.');
    return payload;
}

function openImagePreview(src, title, extension) {
    const modal = document.getElementById('imagePreviewModal');
    const img = document.getElementById('previewImage');
    const canvas = document.getElementById('previewCanvas');
    const loading = document.getElementById('previewPdfLoading');
    const hint = document.getElementById('previewHint');
    const titleEl = document.getElementById('previewTitle');

    img.classList.add('hidden');
    canvas.classList.add('hidden');
    loading.classList.add('hidden');
    img.src = '';
    if (previewObjectUrl) {
        URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = null;
    }
    canvas.width = 0;
    canvas.height = 0;
    if (extension === 'pdf') {
        loading.classList.remove('hidden');
        hint.textContent = 'Menampilkan halaman pertama PDF agar pas dalam satu tampilan.';
        renderPdfPreview(src);
    } else {
        loading.classList.remove('hidden');
        hint.textContent = 'Memuat preview sertifikat...';
        renderImagePreview(src);
    }
    titleEl.textContent = title;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.setAttribute('aria-hidden', 'false');
}

async function renderImagePreview(src) {
    const img = document.getElementById('previewImage');
    const loading = document.getElementById('previewPdfLoading');
    const hint = document.getElementById('previewHint');

    try {
        const payload = await fetchPreviewPayload(src);
        previewObjectUrl = URL.createObjectURL(payloadToBlob(payload));
        img.src = previewObjectUrl;
        img.classList.remove('hidden');
        loading.classList.add('hidden');
        hint.textContent = 'Klik di luar kotak ini atau tekan tombol X untuk menutup.';
    } catch (error) {
        loading.textContent = 'Preview gambar tidak dapat dimuat.';
        console.error(error);
    }
}

async function renderPdfPreview(src) {
    const canvas = document.getElementById('previewCanvas');
    const loading = document.getElementById('previewPdfLoading');

    try {
        if (!window.pdfjsLib) throw new Error('PDF viewer tidak tersedia.');
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        const payload = await fetchPreviewPayload(src);
        const blob = payloadToBlob(payload);
        const buffer = await blob.arrayBuffer();
        const pdf = await pdfjsLib.getDocument({ data: new Uint8Array(buffer) }).promise;
        const page = await pdf.getPage(1);
        const baseViewport = page.getViewport({ scale: 1 });
        const maxWidth = Math.min(820, window.innerWidth - 64);
        const maxHeight = Math.max(280, window.innerHeight - 210);
        const scale = Math.min(maxWidth / baseViewport.width, maxHeight / baseViewport.height);
        const viewport = page.getViewport({ scale });
        const context = canvas.getContext('2d', { alpha: false });
        canvas.width = Math.ceil(viewport.width);
        canvas.height = Math.ceil(viewport.height);
        await page.render({ canvasContext: context, viewport }).promise;
        loading.classList.add('hidden');
        canvas.classList.remove('hidden');
    } catch (error) {
        loading.textContent = 'Preview PDF tidak dapat dimuat. Gunakan tombol Download untuk membuka file.';
        console.error(error);
    }
}

function closeImagePreview(event) {
    // Tutup jika area luar (backdrop) diklik
    if (event.target.id === 'imagePreviewModal') {
        forceCloseImagePreview();
    }
}

function forceCloseImagePreview() {
    const modal = document.getElementById('imagePreviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    modal.setAttribute('aria-hidden', 'true');
    document.getElementById('previewImage').src = '';
    if (previewObjectUrl) {
        URL.revokeObjectURL(previewObjectUrl);
        previewObjectUrl = null;
    }
    document.getElementById('previewCanvas').classList.add('hidden');
    document.getElementById('previewPdfLoading').classList.add('hidden');
}

async function downloadCertificate(url, certificateName, button) {
    if (button) button.disabled = true;

    try {
        const response = await fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store'
        });
        if (!response.ok) throw new Error('File sertifikat tidak dapat diunduh.');

        const payload = await response.json();
        if (!payload.data || !payload.mime || !payload.extension) throw new Error('Data file sertifikat tidak valid.');

        const binary = atob(payload.data);
        const bytes = new Uint8Array(binary.length);
        for (let index = 0; index < binary.length; index++) bytes[index] = binary.charCodeAt(index);
        const blob = new Blob([bytes], { type: payload.mime });
        const safeName = certificateName.replace(/[^a-z0-9-_]+/gi, '-').replace(/^-+|-+$/g, '') || 'sertifikat';
        const objectUrl = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = objectUrl;
        link.download = `${safeName}.${payload.extension}`;
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
    } catch (error) {
        window.alert(error.message || 'Download sertifikat gagal.');
    } finally {
        if (button) button.disabled = false;
    }
}

// Tutup modal jika tombol Keyboard Escape (Esc) ditekan
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        forceCloseImagePreview();
    }
});
</script>

</body>
</html>
