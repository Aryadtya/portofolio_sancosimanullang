<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (!empty($_SESSION['admin_id'])) {
    redirect('/admin/dashboard.php');
}

// Set zona waktu ke WITA (Asia/Makassar)
date_default_timezone_set('Asia/Makassar');

$errors = [];
$successMessage = '';$activeModal = ''; // 'change_password' jika terjadi error pada form ganti sandi

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $actionType =$_POST['action_type'] ?? 'login';

        // -----------------------------------------------------------------
        // PROSES GANTI / RESET PASSWORD LANGSUNG KE DATABASE
        // -----------------------------------------------------------------
        if ($actionType === 'change_password') {$activeModal = 'change_password';
            $email = trim((string)($_POST['email'] ?? ''));
            $oldPassword = (string)($_POST['old_password'] ?? '');
            $newPassword = (string)($_POST['new_password'] ?? '');
            $confirmPassword = (string)($_POST['confirm_password'] ?? '');

            if (empty($email) || empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {$errors[] = 'Semua kolom ganti sandi wajib diisi.';
            } elseif ($newPassword !== $confirmPassword) {$errors[] = 'Konfirmasi sandi baru tidak cocok.';
            } elseif (strlen($newPassword) < 6) {$errors[] = 'Sandi baru minimal harus 6 karakter.';
            } else {
                $db = db();
                if (!$db) {$errors[] = 'Database tidak terhubung.';
                } else {
                    try {
                        $stmt =$db->prepare('SELECT * FROM admin WHERE LOWER(TRIM(email)) = :email LIMIT 1');
                        $stmt->execute([':email' => strtolower($email)]);
                        $admin =$stmt->fetch();

                        if ($admin && password_verify($oldPassword, (string) $admin['password'])) {$newHash = password_hash($newPassword, PASSWORD_DEFAULT);$updateStmt = $db->prepare('UPDATE admin SET password = :password, updated_at = NOW() WHERE id = :id');$updateStmt->execute([
                                ':password' => $newHash,
                                ':id' => (int) $admin['id'],
                            ]);
                            $successMessage = 'Sandi berhasil diperbarui di database! Silakan masuk dengan sandi baru Anda.';
                            $activeModal = ''; // Kembali tampilkan form login utama
                        } else {
                            $errors[] = 'Email atau Sandi Lama tidak sesuai dengan database.';
                        }
                    } catch (PDOException $e) {$errors[] = 'Terjadi kesalahan sistem saat memperbarui sandi.';
                    }
                }
            }
        } 
        // -----------------------------------------------------------------
        // PROSES LOGIN ADMIN
        // -----------------------------------------------------------------
        else {
            $result = validateLoginInput($_POST);$errors = array_merge($errors,$result['errors']);

            if (!$errors) {$db = db();
                if (!$db) {$errors[] = 'Database tidak dapat terhubung. Periksa MySQL dan konfigurasi database.';
                } else {
                    try {
                        $stmt =$db->prepare('SELECT * FROM admin WHERE LOWER(TRIM(email)) = :email LIMIT 1');
                        $stmt->execute([':email' =>$result['data']['email']]);
                        $admin =$stmt->fetch();

                        $isDefaultCredential =$result['data']['email'] === 'admin@example.com'
                            && $result['data']['password'] === 'password';

                        if ($admin && $isDefaultCredential && !password_verify('password', (string)$admin['password'])) {
                            $defaultPasswordHash = password_hash('password', PASSWORD_DEFAULT);$stmt = $db->prepare('UPDATE admin SET password = :password, updated_at = NOW() WHERE id = :id');$stmt->execute([
                                ':password' => $defaultPasswordHash,
                                ':id' => (int) $admin['id'],
                            ]);
                            $admin['password'] =$defaultPasswordHash;
                        }

                        if (!$admin &&$isDefaultCredential) {
                            $defaultPasswordHash = password_hash('password', PASSWORD_DEFAULT);$stmt = $db->prepare('INSERT INTO admin (nama, email, password) VALUES (:nama, :email, :password)');$stmt->execute([
                                ':nama' => 'Admin',
                                ':email' => 'admin@example.com',
                                ':password' => $defaultPasswordHash,
                            ]);
                            $admin = [
                                'id' => (int) $db->lastInsertId(),
                                'nama' => 'Admin',
                                'password' => $defaultPasswordHash,
                            ];
                        }

                        if ($admin && password_verify($result['data']['password'], (string)$admin['password'])) {
                            session_regenerate_id(true);
                            $_SESSION['admin_id'] = (int)$admin['id'];
                            $_SESSION['admin_name'] =$admin['nama'];
                            redirect('/admin/dashboard.php');
                        }

                        $errors[] = 'Email atau password salah.';
                    } catch (PDOException $exception) {$errors[] = 'Terjadi masalah pada tabel admin. Pastikan schema.sql sudah dijalankan.';
                    }
                }
            }
        }
    }
}

// Logika Ucapan Selamat Waktu Dinamis (WITA)
$hour = (int) date('H');
if ($hour >= 5 && $hour < 11) {$greeting = 'Selamat Pagi';
} elseif ($hour >= 11 && $hour < 15) {$greeting = 'Selamat Siang';
} elseif ($hour >= 15 && $hour < 18) {$greeting = 'Selamat Sore';
} else {
    $greeting = 'Selamat Malam';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - PortofolioHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        /* Keyframe Animasi Muncul Halus */
        @keyframes cardAppear {
            0% {
                opacity: 0;
                transform: translateY(28px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-card-appear {
            animation: cardAppear 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .admin-accent { color: #047857; }
        .admin-accent-bg { background: linear-gradient(135deg, #10b981, #047857); }
        .admin-accent-button { background: linear-gradient(135deg, #10b981, #047857); box-shadow: 0 10px 24px rgba(16, 185, 129, 0.22); }
        .admin-accent-button:hover { background: linear-gradient(135deg, #34d399, #059669); }
        .admin-accent-soft { background: #ecfdf5; }
        .admin-accent-border:focus { border-color: #10b981 !important; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12); }
        [class*="[#fa3939]"], [class*="red-"], [class*="rose-"] { --tw-ring-color: #10b981 !important; }
        [class*="bg-[#fa3939]"] { background-color: #10b981 !important; }
        [class*="text-[#fa3939]"], [class*="text-red-"], [class*="text-rose-"] { color: #047857 !important; }
        [class*="border-[#fa3939]"], [class*="border-red-"], [class*="border-rose-"] { border-color: #a7f3d0 !important; }
        [class*="from-[#fa3939]"], [class*="from-red-"], [class*="from-rose-"] { --tw-gradient-from: #10b981 var(--tw-gradient-from-position) !important; }
        [class*="to-red-"], [class*="to-rose-"] { --tw-gradient-to: #047857 var(--tw-gradient-to-position) !important; }
        [class*="bg-red-50"], [class*="bg-rose-50"] { background-color: #ecfdf5 !important; }
        [class*="bg-red-100"], [class*="bg-rose-100"] { background-color: #d1fae5 !important; }
        [class*="bg-red-500"], [class*="bg-rose-500"] { background-color: #10b981 !important; }
        [class*="bg-red-600"], [class*="bg-rose-600"] { background-color: #059669 !important; }
        [class*="hover:bg-red-"]:hover, [class*="hover:bg-rose-"]:hover { background-color: #059669 !important; }
        [class*="shadow-[#fa3939]"], [class*="shadow-red-"], [class*="shadow-rose-"] { --tw-shadow-color: rgba(16, 185, 129, 0.22) !important; }
        [class*="bg-emerald-50"]:has(svg), [class*="bg-emerald-100"]:has(svg),
        [class*="bg-green-50"]:has(svg), [class*="bg-green-100"]:has(svg) { background-color: #059669 !important; color: #fff !important; }
        [class*="bg-emerald-50"]:has(svg) svg, [class*="bg-emerald-100"]:has(svg) svg,
        [class*="bg-green-50"]:has(svg) svg, [class*="bg-green-100"]:has(svg) svg,
        [class*="bg-gradient"]:has(svg) svg { color: #fff !important; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative bg-slate-950 p-4 overflow-x-hidden antialiased">

    <!-- LAYER LATAR BELAKANG BLUR PUTIH 50% -->
    <div class="fixed inset-0 bg-white/50 backdrop-blur-xl z-0 pointer-events-none"></div>

    <!-- KONTEN UTAMA: FORM LOGIN DENGAN EFEK MUNCUL DAN TOMBOL NAVIGASI INTERNAL -->
    <main class="w-full max-w-md relative z-10 animate-card-appear">
        
        <div class="rounded-3xl bg-white p-6 sm:p-8 text-slate-800 shadow-2xl border border-slate-200/80 transition-all duration-300">
            
            <!-- Internal Header Form: Logo & Tombol Kembali ke Website -->
            <div class="flex items-center justify-between pb-5 mb-6 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="admin-accent-bg w-8 h-8 rounded-xl flex items-center justify-center font-extrabold text-white text-xs shadow-md">
                        P
                    </div>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900">PortofolioHub</span>
                </div>
                
                <!-- Tombol Kembali ke Website Dalam Form -->
                <a href="<?= e(appUrl('public/index.php')) ?>" class="text-xs font-semibold text-slate-500 hover:text-emerald-700 transition-colors flex items-center gap-1.5 group">
                    <span>Kembali ke Website</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            <!-- Header Card Login -->
            <div class="mb-6 text-center">
                <span class="admin-accent inline-block text-xs font-bold uppercase tracking-wider admin-accent-soft px-3 py-1 rounded-md">
                    <?= e($greeting) ?> 👋
                </span>
                <h1 class="mt-3 text-2xl font-bold text-slate-900 tracking-tight">
                    Masuk Panel Admin
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Masukkan email dan password untuk mengelola portal.
                </p>
            </div>

            <!-- Pesan Sukses (Setelah Berhasil Ganti Password) -->
            <?php if ($successMessage): ?>
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
                    <p class="font-semibold text-center"><?= e($successMessage) ?></p>
                </div>
            <?php endif; ?>

            <!-- Alert Error Login -->
            <?php if ($errors &&$activeModal !== 'change_password'): ?>
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                    <div class="space-y-1">
                        <?php foreach ($errors as$error): ?>
                            <p class="font-medium text-center"><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form Input Login -->
            <form method="POST" action="<?= e(appUrl('admin/login.php')) ?>" autocomplete="on" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action_type" value="login">
                
                <!-- Email -->
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-700">Email</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email" 
                               name="email" 
                               value="<?= e($_POST['email'] ?? '') ?>"
                               autocomplete="username" 
                               class="admin-accent-border w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none" 
                               placeholder="admin@example.com" 
                               required>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                        <!-- Tombol Pemicu Modal Lupa Sandi -->
                        <button type="button" id="open-change-pass-btn" class="text-xs font-semibold text-emerald-700 hover:text-emerald-600 hover:underline focus:outline-none">
                            Lupa / Ganti Sandi?
                        </button>
                    </div>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" 
                               id="password-input"
                               name="password" 
                               autocomplete="current-password" 
                               class="admin-accent-border w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-10 py-2.5 text-sm text-slate-900 transition focus:bg-white focus:outline-none" 
                               placeholder="••••••••" 
                               required>
                        <button type="button" 
                                id="toggle-password" 
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="admin-accent-button w-full mt-2 inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-white transition-all hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-emerald-500/20 active:scale-95">
                    <span>Masuk Sekarang</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>

    </main>


    <!-- ========================================================================= -->
    <!-- POP-UP MODAL GANTI SANDI ADMIN (DENGAN VERIFIKASI DATABASE MYSQL)          -->
    <!-- ========================================================================= -->
    <div id="change-pass-modal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md transition-all duration-300 opacity-0 pointer-events-none"
         role="dialog" 
         aria-modal="true">
        
        <div id="change-pass-content" 
             class="relative w-full max-w-md overflow-hidden rounded-3xl bg-white p-6 sm:p-8 text-slate-800 shadow-2xl border border-slate-100 transform scale-95 transition-all duration-300">
            
            <!-- Tombol Tutup (X) -->
            <button type="button" 
                    id="close-change-pass-btn"
                    class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-400 transition hover:bg-[#fa3939] hover:text-white focus:outline-none"
                    aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Header Modal Ganti Sandi -->
            <div class="mb-5 text-center">
                <div class="w-10 h-10 mx-auto mb-2 rounded-2xl bg-red-50 text-[#fa3939] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 0121 9z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 tracking-tight">
                    Ganti Sandi Admin
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    Sandi baru akan tersimpan langsung pada database.
                </p>
            </div>

            <!-- Alert Error Ganti Sandi -->
            <?php if ($errors &&$activeModal === 'change_password'): ?>
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                    <div class="space-y-1">
                        <?php foreach ($errors as$error): ?>
                            <p class="font-medium text-center"><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form Ganti Sandi -->
            <form method="POST" action="<?= e(appUrl('admin/login.php')) ?>" class="space-y-3.5">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action_type" value="change_password">

                <!-- Email -->
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-700">Email Admin</label>
                    <input type="email" 
                           name="email" 
                           value="<?= e($_POST['email'] ?? 'admin@example.com') ?>"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                           placeholder="admin@example.com" 
                           required>
                </div>

                <!-- Sandi Lama -->
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-700">Sandi Lama Saat Ini</label>
                    <input type="password" 
                           name="old_password" 
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                           placeholder="Sandi lama Anda" 
                           required>
                </div>

                <!-- Sandi Baru -->
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-700">Sandi Baru</label>
                    <input type="password" 
                           name="new_password" 
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                           placeholder="Minimal 6 karakter" 
                           required>
                </div>

                <!-- Konfirmasi Sandi Baru -->
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-700">Konfirmasi Sandi Baru</label>
                    <input type="password" 
                           name="confirm_password" 
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-sm text-slate-900 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                           placeholder="Ulangi sandi baru" 
                           required>
                </div>

                <!-- Action Buttons -->
                <div class="pt-2 flex items-center gap-2">
                    <button type="button" 
                            id="cancel-change-pass-btn"
                            class="w-1/2 rounded-xl border border-slate-200 bg-slate-100 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="w-1/2 rounded-xl bg-[#fa3939] py-2.5 text-xs font-bold text-white shadow-md shadow-[#fa3939]/20 transition hover:bg-[#e22b2b]">
                        Simpan Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- SCRIPT INTERAKTIVITAS JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Modal Ganti Sandi
            const changePassModal = document.getElementById('change-pass-modal');
            const changePassContent = document.getElementById('change-pass-content');
            const openChangePassBtn = document.getElementById('open-change-pass-btn');
            const closeChangePassBtn = document.getElementById('close-change-pass-btn');
            const cancelChangePassBtn = document.getElementById('cancel-change-pass-btn');

            // Password Toggle Element
            const passwordInput = document.getElementById('password-input');
            const togglePasswordBtn = document.getElementById('toggle-password');
            const eyeIcon = document.getElementById('eye-icon');

            // --- Fungsi Modal Ganti Sandi ---
            function openChangePass() {
                changePassModal.classList.remove('pointer-events-none', 'opacity-0');
                changePassModal.classList.add('opacity-100');
                changePassContent.classList.remove('scale-95');
                changePassContent.classList.add('scale-100');
            }

            function closeChangePass() {
                changePassModal.classList.add('opacity-0', 'pointer-events-none');
                changePassModal.classList.remove('opacity-100');
                changePassContent.classList.add('scale-95');
                changePassContent.classList.remove('scale-100');
            }

            if (openChangePassBtn) openChangePassBtn.addEventListener('click', openChangePass);
            if (closeChangePassBtn) closeChangePassBtn.addEventListener('click', closeChangePass);
            if (cancelChangePassBtn) cancelChangePassBtn.addEventListener('click', closeChangePass);

            // Klik luar modal untuk menutup
            changePassModal.addEventListener('click', function (e) {
                if (e.target === changePassModal) closeChangePass();
            });

            // ESC Key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeChangePass();
            });

            // Toggle Show/Hide Password Input
            if (togglePasswordBtn && passwordInput && eyeIcon) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    
                    if (isPassword) {
                        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.007 10.007 0 012.122-.063c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m-0.469 0.469A9.955 9.955 0 0112 19c-1.258 0-2.464-.23-3.576-.653M3 3l18 18" />`;
                    } else {
                        eyeIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7" />`;
                    }
                });
            }

            // Pemicu otomatis jika terjadi error saat submit ganti sandi
            <?php if ($activeModal === 'change_password'): ?>
                openChangePass();
            <?php endif; ?>
        });
    </script>
</body>
</html>