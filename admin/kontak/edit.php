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
$item = null;
if ($db) {
    $stmt = $db->query('SELECT * FROM kontak_info ORDER BY id DESC LIMIT 1');
    $item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db) {
    if (($_POST['action'] ?? '') === 'save_socials') {
        $social = [];
        foreach (socialPlatforms() as $key => $platform) {
            $social[$key] = sanitize_url($_POST[$key] ?? '');
        }

        if ($item) {
            $stmt = $db->prepare('UPDATE kontak_info SET link_sosial = :link_sosial, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                ':link_sosial' => json_encode($social, JSON_THROW_ON_ERROR),
                ':id' => (int) $item['id'],
            ]);
        } else {
            $stmt = $db->prepare('INSERT INTO kontak_info (email, telepon, alamat, link_sosial, updated_at) VALUES (:email, :telepon, :alamat, :link_sosial, NOW())');
            $stmt->execute([
                ':email' => 'hello@example.com',
                ':telepon' => '',
                ':alamat' => '',
                ':link_sosial' => json_encode($social, JSON_THROW_ON_ERROR),
            ]);
        }
        setFlash('success', 'Media sosial berhasil disimpan.');
    } else {
        $email = sanitize_email($_POST['email'] ?? '');
        $telepon = sanitize_text($_POST['telepon'] ?? '');
        $alamat = sanitize_text($_POST['alamat'] ?? '');

        if ($item) {
            $stmt = $db->prepare('UPDATE kontak_info SET email = :email, telepon = :telepon, alamat = :alamat, updated_at = NOW() WHERE id = :id');
            $stmt->execute([
                ':email' => $email,
                ':telepon' => $telepon,
                ':alamat' => $alamat,
                ':id' => (int) $item['id'],
            ]);
        } else {
            $stmt = $db->prepare('INSERT INTO kontak_info (email, telepon, alamat, link_sosial, updated_at) VALUES (:email, :telepon, :alamat, :link_sosial, NOW())');
            $stmt->execute([
                ':email' => $email,
                ':telepon' => $telepon,
                ':alamat' => $alamat,
                ':link_sosial' => json_encode(defaultSocialLinks(), JSON_THROW_ON_ERROR),
            ]);
        }
        setFlash('success', 'Kontak berhasil disimpan.');
    }

    redirect('/admin/kontak/edit.php');
    exit;
}

$socials = array_merge(defaultSocialLinks(), json_decode((string) ($item['link_sosial'] ?? '{}'), true) ?: []);
$platforms = socialPlatforms();
$currentPage = 'kontak';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontak & Media Sosial - Admin Panel</title>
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
                            <iconify-icon icon="solar:phone-calling-bold-duotone" width="28" height="28"></iconify-icon>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Kontak & Media Sosial</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Pengaturan
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Kelola informasi kontak publik dan tautan media sosial profil Anda</p>
                        </div>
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

            <!-- Section 1: Informasi Kontak Utama -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-[#fa3939]">
                            <iconify-icon icon="solar:letter-unread-bold-duotone" width="22" height="22"></iconify-icon>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Informasi Kontak Utama</h2>
                            <p class="text-xs text-slate-400">Email, nomor telepon, dan alamat lokasi fisik</p>
                        </div>
                    </div>
                </div>

                <form method="POST" class="space-y-5">
                    <input type="hidden" name="action" value="save_contact">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- Email Input -->
    <div class="space-y-1.5">
        <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Email Publik</label>
        <div class="relative flex items-center">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none z-10">
                <iconify-icon icon="solar:letter-bold-duotone" width="18" height="18" style="color: #94a3b8;"></iconify-icon>
            </div>
            <input type="email" 
                   name="email" 
                   value="<?= e($_POST['email'] ?? ($item['email'] ?? '')) ?>" 
                   required 
                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-3 text-sm font-semibold text-slate-800 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                   placeholder="nama@domain.com">
        </div>
    </div>

    <!-- Telepon Input -->
    <div class="space-y-1.5">
        <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Nomor Telepon / WhatsApp</label>
        <div class="relative flex items-center">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none z-10">
                <iconify-icon icon="solar:phone-bold-duotone" width="18" height="18" style="color: #94a3b8;"></iconify-icon>
            </div>
            <input type="text" 
                   name="telepon" 
                   value="<?= e($_POST['telepon'] ?? ($item['telepon'] ?? '')) ?>" 
                   required 
                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-3 text-sm font-semibold text-slate-800 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                   placeholder="+62 811-3486-7800">
        </div>
    </div>
</div>

                    <!-- Alamat Input -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" required class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-sm font-semibold text-slate-800 leading-relaxed transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" placeholder="Tuliskan alamat lokasi lengkap..."><?= e($_POST['alamat'] ?? ($item['alamat'] ?? '')) ?></textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 px-6 py-3.5 text-xs font-bold text-white shadow-lg shadow-slate-900/20 transition hover:scale-[1.02] active:scale-95">
                            <iconify-icon icon="solar:diskette-bold-duotone" width="18"></iconify-icon>
                            <span>Simpan Kontak</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Section 2: Media Sosial -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <iconify-icon icon="solar:share-circle-bold-duotone" width="22" height="22"></iconify-icon>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Tautan Media Sosial</h2>
                            <p class="text-xs text-slate-400">Tautan akan tampil sebagai kartu interaktif pada bagian footer publik</p>
                        </div>
                    </div>
                </div>

                <!-- Helper Banner Info -->
                <div class="rounded-2xl border border-amber-200/80 bg-amber-50/60 p-4 text-xs text-amber-800 flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-medium leading-relaxed">
                        <span class="font-bold">Tips:</span> Cukup isi akun yang ingin Anda tampilkan. Sertakan protokol lengkap (misal: <code class="bg-amber-100/80 px-1.5 py-0.5 rounded font-mono text-amber-900">https://</code>).
                    </p>
                </div>

                <form method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="save_socials">

                    <!-- Grid Kartu Media Sosial Bertema Gelap (Mirip Footer) -->
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($platforms as $key => $platform): ?>
                            <div class="group rounded-2xl border border-slate-800 bg-slate-900 p-4 transition duration-300 hover:border-[#fa3939] hover:bg-slate-900/90 hover:shadow-lg hover:shadow-[#fa3939]/10">
                                <label class="mb-3 flex items-center gap-2.5 text-xs font-bold text-slate-200">
                                    <!-- Container Ikon Gelap -->
                                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-800 border border-slate-700/80 shadow-inner transition group-hover:scale-105">
                                        <iconify-icon icon="<?= e($platform['icon']) ?>" width="18" height="18" style="color:<?= e($platform['color']) ?>"></iconify-icon>
                                    </div>
                                    <span class="group-hover:text-white transition-colors"><?= e($platform['label']) ?></span>
                                </label>
                                <!-- Input Box Mode Dark -->
                                <input type="url" name="<?= e($key) ?>" value="<?= e($_POST[$key] ?? ($socials[$key] ?? '')) ?>" placeholder="https://..." class="w-full rounded-xl border border-slate-800 bg-slate-950/70 px-3.5 py-2.5 text-xs font-semibold text-slate-100 placeholder-slate-500 transition focus:border-[#fa3939] focus:bg-slate-950 focus:outline-none focus:ring-2 focus:ring-[#fa3939]/30">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-6 py-3.5 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                            <iconify-icon icon="solar:check-circle-bold-duotone" width="18"></iconify-icon>
                            <span>Simpan Media Sosial</span>
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>

</body>
</html>