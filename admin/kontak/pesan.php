<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

// Helper function e() jika belum terdefinisi di project
if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$db = db();

// Process Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db) {
    // 1. Tandai Pesan Dibaca
    if (isset($_POST['mark_read'])) {
        $id = function_exists('sanitize_int') ? sanitize_int($_POST['mark_read'] ?? 0) : (int) ($_POST['mark_read'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare('UPDATE pesan_masuk SET status = :status WHERE id = :id');
            $stmt->execute([':status' => 'sudah_dibaca', ':id' => $id]);
            if (function_exists('setFlash')) setFlash('success', 'Pesan telah ditandai sebagai dibaca.');
        }
    } 
    // 2. Hapus Pesan dari Database
    elseif (isset($_POST['delete_id'])) {
        $id = function_exists('sanitize_int') ? sanitize_int($_POST['delete_id'] ?? 0) : (int) ($_POST['delete_id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare('DELETE FROM pesan_masuk WHERE id = :id');
            $stmt->execute([':id' => $id]);
            if (function_exists('setFlash')) setFlash('success', 'Pesan berhasil dihapus secara permanen.');
        }
    }

    if (function_exists('redirect')) {
        redirect('/admin/kontak/pesan.php');
    } else {
        header('Location: /admin/kontak/pesan.php');
    }
    exit;
}

// Fetch Messages
$rows = [];
if ($db) {
    $stmt = $db->query('SELECT * FROM pesan_masuk ORDER BY created_at DESC');
    $rows = $stmt->fetchAll();
}

// Hitung jumlah pesan belum dibaca
$unreadCount = 0;
foreach ($rows as $r) {
    if (($r['status'] ?? '') !== 'sudah_dibaca') {
        $unreadCount++;
    }
}

$currentPage = 'pesan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin Panel</title>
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

            <!-- Top Header & Hero Settings Card -->
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8">
                <!-- Decorative Glow Background -->
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-rose-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-slate-900/5 blur-3xl pointer-events-none"></div>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between relative z-10">
                    <div class="flex items-center gap-4">
                        <!-- Icon Header -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#fa3939] to-rose-500 text-white shadow-lg shadow-[#fa3939]/30 transition-transform duration-300 hover:scale-105">
                            <iconify-icon icon="solar:mailbox-bold-duotone" width="28" height="28"></iconify-icon>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="<?= $unreadCount > 0 ? 'animate-ping' : '' ?> absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 <?= $unreadCount > 0 ? 'bg-[#fa3939]' : 'bg-emerald-500' ?> border-2 border-white"></span>
                            </span>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Pesan Masuk</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Kotak Masuk
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Kelola dan tanggapi pertanyaan atau pesan dari pengunjung situs Anda</p>
                        </div>
                    </div>

                    <!-- Counter Badge / Status Info -->
                    <?php if ($unreadCount > 0): ?>
                        <div class="flex items-center gap-2 rounded-2xl border border-rose-200 bg-rose-50/80 px-4 py-2.5 text-xs font-bold text-[#fa3939]">
                            <iconify-icon icon="solar:bell-bing-bold-duotone" width="18"></iconify-icon>
                            <span><?= $unreadCount ?> Pesan Belum Dibaca</span>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-2.5 text-xs font-bold text-emerald-700">
                            <iconify-icon icon="solar:check-circle-bold-duotone" width="18"></iconify-icon>
                            <span>Semua Pesan Dibaca</span>
                        </div>
                    <?php endif; ?>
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

            <!-- Daftar Pesan Masuk -->
            <div class="space-y-4">
                <?php if (empty($rows)): ?>
                    <!-- Empty State -->
                    <div class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-slate-200 bg-white p-12 text-center shadow-sm">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 mb-4 border border-slate-100">
                            <iconify-icon icon="solar:inbox-line-bold-duotone" width="36"></iconify-icon>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Belum Ada Pesan Masuk</h3>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm">Kotak masuk Anda saat ini masih kosong. Pesan yang dikirim oleh pengunjung akan muncul di sini.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <?php 
                            $isUnread = ($row['status'] ?? '') !== 'sudah_dibaca';
                            $msgId = (int) $row['id'];
                        ?>
                        <div class="group relative overflow-hidden rounded-3xl border transition-all duration-300 <?= $isUnread ? 'border-rose-200 bg-gradient-to-r from-rose-50/40 via-white to-white shadow-lg shadow-rose-100/50' : 'border-slate-200/80 bg-white shadow-md shadow-slate-200/30 hover:border-slate-300' ?>">
                            
                            <!-- Indicator Bar untuk Pesan Belum Dibaca -->
                            <?php if ($isUnread): ?>
                                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#fa3939]"></div>
                            <?php endif; ?>

                            <!-- Header Kartu Pesan (Dapat Di-klik Untuk Buka/Tutup) -->
                            <div class="p-5 sm:p-6 cursor-pointer flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between select-none" onclick="toggleMessage(<?= $msgId ?>)">
                                
                                <!-- Info Pengirim & Subjek -->
                                <div class="flex items-center gap-3.5">
                                    <!-- Avatar Inisial Pengirim -->
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl font-black text-xs uppercase shadow-sm border <?= $isUnread ? 'bg-[#fa3939] text-white border-rose-400' : 'bg-slate-100 text-slate-600 border-slate-200' ?>">
                                        <?= e(substr($row['nama'] ?? 'A', 0, 2)) ?>
                                    </div>

                                    <div class="space-y-0.5">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="text-sm font-extrabold text-slate-900"><?= e($row['nama']) ?></h3>
                                            <a href="mailto:<?= e($row['email']) ?>" onclick="event.stopPropagation();" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-400 hover:text-[#fa3939] transition-colors">
                                                <iconify-icon icon="solar:letter-bold-duotone" width="14" style="color:#94a3b8;"></iconify-icon>
                                                <span><?= e($row['email']) ?></span>
                                            </a>
                                        </div>
                                        <p class="text-xs font-bold text-slate-600 flex items-center gap-1.5">
                                            <iconify-icon icon="solar:bookmark-square-bold-duotone" width="14" class="text-[#fa3939] shrink-0"></iconify-icon>
                                            <span class="truncate max-w-xs sm:max-w-md">Subjek: <?= e($row['subjek'] ?? 'Tanpa Subjek') ?></span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Status Badge, Tombol Aksi, & Tombol Panah Buka/Tutup -->
                                <div class="flex items-center justify-between lg:justify-end gap-2 sm:gap-3 border-t border-slate-100 pt-3 lg:border-t-0 lg:pt-0" onclick="event.stopPropagation();">
                                    <div class="flex items-center gap-2">
                                        <!-- Status Badge -->
                                        <?php if ($isUnread): ?>
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-100/80 px-2.5 py-1 text-[11px] font-bold text-[#fa3939] border border-rose-200">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#fa3939] animate-pulse"></span>
                                                Belum Dibaca
                                            </span>
                                            
                                            <!-- Tombol Tandai Dibaca -->
                                            <form method="POST" class="inline-block">
                                                <input type="hidden" name="mark_read" value="<?= $msgId ?>">
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-bold text-white shadow-md shadow-slate-900/10 transition hover:bg-[#fa3939] active:scale-95" title="Tandai Sudah Dibaca">
                                                    <iconify-icon icon="solar:check-read-bold-duotone" width="15"></iconify-icon>
                                                    <span class="hidden sm:inline">Tandai Dibaca</span>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                                                <iconify-icon icon="solar:check-circle-bold-duotone" width="14"></iconify-icon>
                                                Sudah Dibaca
                                            </span>
                                        <?php endif; ?>

                                        <!-- Tombol Hapus Pesan -->
                                        <form method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan dari <?= e($row['nama']) ?>? Data yang dihapus tidak dapat dikembalikan.');">
                                            <input type="hidden" name="delete_id" value="<?= $msgId ?>">
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white active:scale-95" title="Hapus Pesan">
                                                <iconify-icon icon="solar:trash-bin-trash-bold-duotone" width="15"></iconify-icon>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Tombol Trigger Panah Arah Bawah -->
                                    <button type="button" onclick="toggleMessage(<?= $msgId ?>)" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-slate-900 active:scale-95 ml-1" title="Lihat/Sembunyikan Isi Pesan">
                                        <iconify-icon id="chevron-<?= $msgId ?>" icon="solar:alt-arrow-down-bold-duotone" width="18" class="chevron-icon transition-transform duration-300"></iconify-icon>
                                    </button>
                                </div>
                            </div>

                            <!-- Isi Pesan Container (Hidden by Default) -->
                            <div id="msg-body-<?= $msgId ?>" class="message-body hidden border-t border-slate-100 bg-slate-50/80 p-5 space-y-3">
                                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                                    <span class="flex items-center gap-1 uppercase tracking-wider">
                                        <iconify-icon icon="solar:chat-round-dots-bold-duotone" width="14"></iconify-icon>
                                        Isi Pesan Lengkap:
                                    </span>
                                    <?php if (!empty($row['created_at'])): ?>
                                        <span class="flex items-center gap-1">
                                            <iconify-icon icon="solar:clock-circle-bold-duotone" width="14"></iconify-icon>
                                            <?= e($row['created_at']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="rounded-2xl bg-white p-4 text-xs font-medium text-slate-800 border border-slate-200/80 leading-relaxed shadow-sm whitespace-pre-line">
                                    <?= e($row['pesan']) ?>
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </main>
    </div>
</div>

<!-- Script Accordion Buka-Tutup Pesan -->
<script>
function toggleMessage(id) {
    const targetBody = document.getElementById('msg-body-' + id);
    const targetChevron = document.getElementById('chevron-' + id);
    
    const isCurrentlyOpen = !targetBody.classList.contains('hidden');

    // Sembunyikan semua pesan yang sedang terbuka & reset animasi panah
    document.querySelectorAll('.message-body').forEach(el => {
        el.classList.add('hidden');
    });
    document.querySelectorAll('.chevron-icon').forEach(el => {
        el.classList.remove('rotate-180');
    });

    // Jika pesan yang diklik tadinya belum terbuka, buka pesan tersebut
    if (!isCurrentlyOpen) {
        targetBody.classList.remove('hidden');
        targetChevron.classList.add('rotate-180');
    }
}
</script>

</body>
</html>