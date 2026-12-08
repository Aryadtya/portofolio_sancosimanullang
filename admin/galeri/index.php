<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

// Helper function e() jika belum terdefinisi di project
if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$rows = fetchGallery();
$totalFoto = is_array($rows) ? count($rows) : 0;
$currentPage = 'galeri';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6">
    <div class="flex flex-col gap-8 lg:flex-row">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Workspace -->
        <main class="flex-1 space-y-6">

            <!-- Top Header & Hero Card -->
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8">
                <!-- Decorative Glow Background -->
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-rose-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-slate-900/5 blur-3xl pointer-events-none"></div>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between relative z-10">
                    <div class="flex items-center gap-4">
                        <!-- Icon Header -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#fa3939] to-rose-500 text-white shadow-lg shadow-[#fa3939]/30 transition-transform duration-300 hover:scale-105">
                            <iconify-icon icon="solar:gallery-wide-bold-duotone" width="28" height="28"></iconify-icon>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Kelola Galeri</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Publik
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Dokumentasi foto yang tampil di halaman publik website Anda</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Counter Badge -->
                        <div class="hidden sm:flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-2.5 text-xs font-bold text-slate-700">
                            <iconify-icon icon="solar:camera-square-bold-duotone" width="18" class="text-[#fa3939]"></iconify-icon>
                            <span><?= $totalFoto ?> Foto Tersimpan</span>
                        </div>

                        <!-- Tombol Tambah Foto -->
                        <a href="<?= e(appUrl('admin/galeri/create.php')) ?>" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] active:scale-95 shrink-0">
                            <iconify-icon icon="solar:add-circle-bold-duotone" width="18"></iconify-icon>
                            <span>Tambah Foto</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Flash Message Notifikasi -->
            <?php if (function_exists('getFlash') && ($flash = getFlash())): 
                $flashMessage = is_array($flash) ? ($flash['message'] ?? $flash['text'] ?? reset($flash)) : (string) $flash;
            ?>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span><?= e((string) $flashMessage) ?></span>
                </div>
            <?php endif; ?>

            <!-- Grid Galeri (Masonry / Column Layout) -->
            <?php if (empty($rows)): ?>
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-slate-200 bg-white p-12 text-center shadow-sm">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 mb-4 border border-slate-100">
                        <iconify-icon icon="solar:gallery-remove-bold-duotone" width="36"></iconify-icon>
                    </div>
                    <h3 class="text-base font-bold text-slate-800">Belum Ada Foto Galeri</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm">Foto yang Anda unggah akan ditampilkan dalam format galeri acak di halaman ini.</p>
                </div>
            <?php else: ?>
                <div class="columns-1 gap-5 sm:columns-2 xl:columns-3 space-y-5">
                    <?php foreach ($rows as $row): ?>
                        <article class="group relative break-inside-avoid overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-md shadow-slate-200/30 transition-all duration-300 hover:shadow-xl hover:border-slate-300">
                            <!-- Frame Foto -->
                            <div class="relative overflow-hidden bg-slate-100">
                                <img src="<?= e(mediaUrl($row['file_path'])) ?>" alt="Foto galeri" class="block h-auto w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100 pointer-events-none"></div>
                            </div>

                            <!-- Footer Action Card -->
                            <div class="flex items-center justify-between p-4 bg-white border-t border-slate-100">
                                <span class="text-[11px] font-bold text-slate-400 flex items-center gap-1">
                                    <iconify-icon icon="solar:camera-minimalistic-bold-duotone" width="14" class="text-slate-400"></iconify-icon>
                                    Dokumentasi
                                </span>

                                <div class="flex items-center gap-2">
                                    <a href="<?= e(appUrl('admin/galeri/edit.php?id=' . (int) $row['id'])) ?>" class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-200 active:scale-95" title="Edit Foto">
                                        <iconify-icon icon="solar:pen-2-bold-duotone" width="14"></iconify-icon>
                                        <span>Edit</span>
                                    </a>

                                    <form method="POST" action="<?= e(appUrl('admin/galeri/delete.php')) ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white active:scale-95" title="Hapus Foto">
                                            <iconify-icon icon="solar:trash-bin-trash-bold-duotone" width="14"></iconify-icon>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

</body>
</html>