<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

// Helper function e() jika belum terdefinisi di project
if (!function_exists('e')) {
    function e(?string $value): string {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$db = db();$item = null;
if ($db) {
    $stmt =$db->query('SELECT * FROM home_settings ORDER BY id DESC LIMIT 1');
    $item =$stmt->fetch(PDO::FETCH_ASSOC);
}

// 1. Ambil daftar gambar yang tersedia di folder assets/uploads untuk slider
$uploadsDir = __DIR__ . '/../../assets/uploads/';$existingImages = [];
if (is_dir($uploadsDir)) {
    $files = scandir($uploadsDir);
    foreach ($files as$file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            $existingImages[] =$file;
        }
    }
}

// 2. Tentukan nama foto profil saat ini
$currentFotoName = !empty($item['foto_profile']) ? basename($item['foto_profile']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judulInput     = trim((string) ($_POST['judul_utama'] ?? ''));
    $taglineInput   = trim((string) ($_POST['tagline'] ?? ''));
    $ringkasanInput = trim((string) ($_POST['ringkasan'] ?? ''));
    $selectedFoto   = trim((string) ($_POST['selected_foto_profile'] ?? ''));

    $judul     =$judulInput !== '' ? $judulInput : (string) ($item['judul_utama'] ?? '');
    $tagline   =$taglineInput !== '' ? $taglineInput : (string) ($item['tagline'] ?? '');
    $ringkasan =$ringkasanInput !== '' ? $ringkasanInput : (string) ($item['ringkasan'] ?? '');

    // Default foto awal
    $fotoProfile = (string) ($item['foto_profile'] ?? '');

    // 3. Proses upload file baru dari komputer jika ada
    if (isset($_FILES['foto_profile_file']) &&$_FILES['foto_profile_file']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }
        $originalName = basename($_FILES['foto_profile_file']['name']);
        $cleanName    = preg_replace('/[^a-zA-Z0-9\._-]/', '',$originalName);
        $newFileName  = time() . '_' .$cleanName;
        $targetPath   = $uploadsDir .$newFileName;

        if (move_uploaded_file($_FILES['foto_profile_file']['tmp_name'],$targetPath)) {
            $fotoProfile =$newFileName;
        }
    } elseif ($selectedFoto !== '') {
        // Jika tidak ada upload baru, gunakan pilihan dari slider
        $fotoProfile =$selectedFoto;
    }

    if (function_exists('resolveImageUrl')) {
        $fotoProfile = resolveImageUrl($fotoProfile);
    }

    if ($db && $item) {$stmt = $db->prepare('UPDATE home_settings SET judul_utama = :judul_utama, tagline = :tagline, ringkasan = :ringkasan, foto_profile = :foto_profile, updated_at = NOW() WHERE id = :id');$stmt->execute([
            ':judul_utama'  => $judul,
            ':tagline'      => $tagline,
            ':ringkasan'    => $ringkasan,
            ':foto_profile' => $fotoProfile,
            ':id'           => (int) $item['id'],
        ]);
    } elseif ($db) {$stmt = $db->prepare('INSERT INTO home_settings (judul_utama, tagline, ringkasan, foto_profile, updated_at) VALUES (:judul_utama, :tagline, :ringkasan, :foto_profile, NOW())');$stmt->execute([
            ':judul_utama'  => $judul,
            ':tagline'      => $tagline,
            ':ringkasan'    => $ringkasan,
            ':foto_profile' => $fotoProfile,
        ]);
    }

    if (function_exists('setFlash')) {
        setFlash('success', 'Pengaturan beranda & profil berhasil diperbarui.');
    }

    if (function_exists('redirect')) {
        redirect('/admin/home-settings/edit.php');
    } else {
        header('Location: /admin/home-settings/edit.php');
    }
    exit;
}

$currentPage = 'home-settings';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil & Home - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Edit Profil & Beranda</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Homepage
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Atur tampilan teks hero section, tagline, dan foto utama halaman depan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Message Notifikasi -->
<?php 
if (function_exists('getFlash') && ($flash = getFlash())): 
    // Ambil teks pesan jika $flash berbentuk array
    $flashMessage = is_array($flash) ? ($flash['message'] ?? $flash['text'] ?? reset($flash)) : (string) $flash;
?>
    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur-sm flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span><?= e((string) $flashMessage) ?></span>
    </div>
<?php endif; ?>

            <!-- Form Edit Profil & Beranda (dengan enctype multipart untuk upload file) -->
            <form method="POST" enctype="multipart/form-data" class="space-y-6">

                <!-- Helper Banner Info -->
                <div class="rounded-2xl border border-amber-200/80 bg-amber-50/60 p-4 text-xs text-amber-800 flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="font-medium leading-relaxed">
                        <span class="font-bold">Catatan:</span> Cukup edit bidang yang ingin Anda ubah. Jika ada bidang yang dibiarkan kosong, sistem secara otomatis akan mempertahankan data lama yang tersimpan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    
                    <!-- Kolom Kiri: Input Teks Utama -->
                    <div class="space-y-6 lg:col-span-2">
                        
                        <!-- Input Judul Utama -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                            <div class="mb-3 flex items-center gap-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-[#fa3939]">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                </div>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Judul Utama (Hero Title)</label>
                            </div>
                            <input type="text" 
                                   name="judul_utama" 
                                   value="<?= e($item['judul_utama'] ?? '') ?>" 
                                   placeholder="<?= e($item['judul_utama'] ?? 'Masukkan judul utama beranda...') ?>" 
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-bold text-slate-900 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                        </div>

                        <!-- Input Tagline -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                            <div class="mb-3 flex items-center gap-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Tagline / Subjudul</label>
                            </div>
                            <input type="text" 
                                   name="tagline" 
                                   value="<?= e($item['tagline'] ?? '') ?>" 
                                   placeholder="<?= e($item['tagline'] ?? 'Masukkan tagline...') ?>" 
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-semibold text-slate-800 placeholder-slate-400 transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10">
                        </div>

                        <!-- Input Ringkasan -->
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                            <div class="mb-3 flex items-center gap-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                                </div>
                                <label class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Ringkasan Deskripsi Profil</label>
                            </div>
                            <textarea name="ringkasan" 
                                      rows="5" 
                                      placeholder="<?= e($item['ringkasan'] ?? 'Tuliskan ringkasan profil singkat...') ?>" 
                                      class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 leading-relaxed transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($item['ringkasan'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <!-- Kolom Kanan: Panel Slider Foto & File Upload -->
                    <div class="space-y-6">
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40">
                            <h3 class="mb-3 flex items-center gap-2 border-b border-slate-100 pb-3 text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                <svg class="w-4 h-4 text-[#fa3939]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                GALERI FOTO PROFIL
                            </h3>

                            <p class="text-[11px] font-medium text-slate-400 mb-4">Gunakan tombol panah untuk memilih gambar dari galeri server.</p>

                            <!-- Display Foto + Navigasi Panah Slide Control -->
                            <div id="imageSliderContainer" class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 h-64 flex items-center justify-center">
                                <!-- Element Gambar Slider -->
                                <img id="sliderImg" 
                                     src="" 
                                     alt="Preview Foto Profil" 
                                     class="h-full w-full object-cover transition-all duration-300">

                                <!-- Tombol Navigasi Kiri -->
                                <button type="button" 
                                        id="prevSlideBtn" 
                                        class="absolute left-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-full bg-slate-900/60 text-white shadow-lg backdrop-blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-[#fa3939]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                <!-- Tombol Navigasi Kanan -->
                                <button type="button" 
                                        id="nextSlideBtn" 
                                        class="absolute right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 items-center justify-center rounded-full bg-slate-900/60 text-white shadow-lg backdrop-blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-[#fa3939]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </button>

                                <!-- Indicator Counter Slide -->
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-slate-900/70 px-3 py-1 text-[10px] font-bold text-white backdrop-blur-md">
                                    <span id="slideCounter">1 / 1</span>
                                </div>
                            </div>

                            <!-- Input tersembunyi menyimpan nama file pilihan dari slider -->
                            <input type="hidden" name="selected_foto_profile" id="selectedFotoInput" value="<?= e($currentFotoName) ?>">

                            <!-- Area Upload Baru dari Perangkat -->
                            <div class="mt-5 border-t border-slate-100 pt-4">
                                <label class="mb-2 block text-xs font-bold text-slate-700">Atau Upload Foto Baru dari Perangkat:</label>
                                <div class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 p-4 transition hover:border-[#fa3939]">
                                    <svg class="h-8 w-8 text-[#fa3939] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                    <span class="text-xs font-bold text-slate-700">Pilih File dari Komputer</span>
                                    <span class="text-[10px] text-slate-400 mt-0.5">Otomatis disimpan ke folder assets/uploads</span>
                                    <input type="file" name="foto_profile_file" id="fotoFileInput" accept="image/*" class="absolute inset-0 cursor-pointer opacity-0">
                                </div>
                                <p id="fileNamePreview" class="mt-2 text-center text-[11px] font-bold text-emerald-600 hidden"></p>
                            </div>

                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 py-3.5 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                </div>

            </form>
        </main>
    </div>
</div>

<!-- Script Interaktif Slider & Preview -->
<script>
    // Array daftar nama file murni dalam folder assets/uploads
    const images = <?= json_encode($existingImages) ?>;
    
    // Path relative menuju folder uploads dari file admin
    const uploadBaseUrl = "../../assets/uploads/";
    let currentIndex = 0;

    const currentSavedFoto = "<?= e($currentFotoName) ?>";
    if (currentSavedFoto && images.indexOf(currentSavedFoto) !== -1) {
        currentIndex = images.indexOf(currentSavedFoto);
    }

    const sliderImg = document.getElementById('sliderImg');
    const slideCounter = document.getElementById('slideCounter');
    const selectedFotoInput = document.getElementById('selectedFotoInput');

    function updateSlider() {
        if (images.length > 0) {
            const fileName = images[currentIndex];
            sliderImg.src = uploadBaseUrl + fileName;
            selectedFotoInput.value = fileName;
            slideCounter.textContent = (currentIndex + 1) + " / " + images.length;
        } else {
            sliderImg.src = "https://via.placeholder.com/400x400?text=Tidak+Ada+Gambar";
            slideCounter.textContent = "0 / 0";
        }
    }

    // Tombol Panah Kiri (Prev)
    document.getElementById('prevSlideBtn').addEventListener('click', function(e) {
        e.preventDefault();
        if (images.length > 0) {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateSlider();
        }
    });

    // Tombol Panah Kanan (Next)
    document.getElementById('nextSlideBtn').addEventListener('click', function(e) {
        e.preventDefault();
        if (images.length > 0) {
            currentIndex = (currentIndex + 1) % images.length;
            updateSlider();
        }
    });

    // Live Preview ketika user mengunggah file baru dari komputer
    const fotoFileInput = document.getElementById('fotoFileInput');
    const fileNamePreview = document.getElementById('fileNamePreview');

    fotoFileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                sliderImg.src = event.target.result;
            };
            reader.readAsDataURL(file);
            fileNamePreview.textContent = "File terpilih: " + file.name;
            fileNamePreview.classList.remove('hidden');
        }
    });

    // Inisialisasi awal slider saat halaman pertama kali dibuka
    updateSlider();
</script>

</body>
</html>