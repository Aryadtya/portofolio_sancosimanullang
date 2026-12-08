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
$rows = [];
if ($db) {
    $stmt = $db->query('SELECT id, nama, email, photo, created_at, updated_at FROM admin ORDER BY nama ASC');
    $rows = $stmt->fetchAll();
}

$totalUsers = is_array($rows) ? count($rows) : 0;
$currentAdminId = (int) ($_SESSION['admin_id'] ?? 0);
$currentPage = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Admin Panel</title>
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
                            <iconify-icon icon="solar:shield-user-bold-duotone" width="28" height="28"></iconify-icon>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Manajemen User</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Akses Internal
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Kelola akun pengguna administrator yang memiliki hak akses ke dashboard</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Counter Badge -->
                        <div class="hidden sm:flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-2.5 text-xs font-bold text-slate-700">
                            <iconify-icon icon="solar:users-group-two-rounded-bold-duotone" width="18" class="text-[#fa3939]"></iconify-icon>
                            <span><?= $totalUsers ?> User Admin</span>
                        </div>

                        <!-- Tombol Tambah User -->
                        <a href="<?= e(appUrl('admin/users/create.php')) ?>" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] active:scale-95 shrink-0">
                            <iconify-icon icon="solar:user-plus-bold-duotone" width="18"></iconify-icon>
                            <span>Tambah User</span>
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

            <!-- Tabel User Administrator Modern -->
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xl shadow-slate-200/40">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80 font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="px-6 py-4">Pengguna</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Dibuat Pada</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-semibold text-slate-700">
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <iconify-icon icon="solar:user-block-bold-duotone" width="32" class="text-slate-300"></iconify-icon>
                                            <p class="font-bold text-slate-500">Belum Ada User Admin</p>
                                            <p class="text-[11px] text-slate-400">Gunakan tombol "Tambah User" di atas untuk menambahkan administrator baru.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php 
                                        $userId = (int) $row['id'];
                                        $isSelf = ($userId === $currentAdminId);
                                        $photoUrl = !empty($row['photo']) && function_exists('mediaUrl') ? mediaUrl($row['photo']) : $row['photo'] ?? '';
                                    ?>
                                    <tr class="transition hover:bg-slate-50/80">
                                        <!-- Nama & Foto / Avatar -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3.5">
                                                <!-- Avatar Foto / Inisial -->
                                                <?php if (!empty($photoUrl)): ?>
                                                    <img src="<?= e($photoUrl) ?>" alt="<?= e($row['nama']) ?>" class="h-10 w-10 shrink-0 rounded-2xl object-cover border border-slate-200 shadow-sm">
                                                <?php else: ?>
                                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-slate-800 to-slate-700 font-black text-xs text-white uppercase shadow-sm border border-slate-700">
                                                        <?= e(substr($row['nama'] ?? 'A', 0, 2)) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="space-y-0.5">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-extrabold text-slate-900 text-sm"><?= e($row['nama']) ?></span>
                                                        <?php if ($isSelf): ?>
                                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">
                                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                                Anda
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Email -->
                                        <td class="px-6 py-4">
                                            <a href="mailto:<?= e($row['email']) ?>" class="inline-flex items-center gap-1.5 font-bold text-slate-600 hover:text-[#fa3939] transition-colors">
                                                <iconify-icon icon="solar:letter-bold-duotone" width="15" class="text-slate-400"></iconify-icon>
                                                <span><?= e($row['email']) ?></span>
                                            </a>
                                        </td>

                                        <!-- Tanggal Dibuat -->
                                        <td class="px-6 py-4 text-slate-500">
                                            <div class="flex items-center gap-1.5">
                                                <iconify-icon icon="solar:calendar-bold-duotone" width="15" class="text-slate-400"></iconify-icon>
                                                <span><?= e(formatDate($row['created_at'] ?? '')) ?></span>
                                            </div>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="<?= e(appUrl('admin/users/edit.php?id=' . $userId)) ?>" class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3 py-1.5 font-bold text-slate-700 transition hover:bg-slate-200 active:scale-95" title="Edit Data User">
                                                    <iconify-icon icon="solar:pen-2-bold-duotone" width="14"></iconify-icon>
                                                    <span>Edit</span>
                                                </a>

                                                <?php if (!$isSelf): ?>
                                                    <form method="POST" action="<?= e(appUrl('admin/users/delete.php')) ?>" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user <?= e($row['nama']) ?>?')">
                                                        <input type="hidden" name="id" value="<?= $userId ?>">
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white active:scale-95" title="Hapus User">
                                                            <iconify-icon icon="solar:trash-bin-trash-bold-duotone" width="14"></iconify-icon>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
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

</body>
</html>