<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$db = db();
$item = null;
if ($db) {
    $stmt = $db->query('SELECT * FROM biodata ORDER BY id DESC LIMIT 1');
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $riwayat = json_encode(
        array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['riwayat_pendidikan'] ?? ''))))),
        JSON_THROW_ON_ERROR
    );
    $pengalaman = json_encode(
        array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['pengalaman_kerja'] ?? ''))))),
        JSON_THROW_ON_ERROR
    );
    $keahlian = json_encode(
        array_values(array_filter(array_map('trim', explode(",", (string) ($_POST['keahlian'] ?? ''))))),
        JSON_THROW_ON_ERROR
    );

    if ($db) {
        // Jika data biodata sudah ada, lakukan UPDATE. Jika belum, lakukan INSERT.
        if ($item && isset($item['id'])) {
            $stmt = $db->prepare('
                UPDATE biodata 
                SET riwayat_pendidikan = :riwayat_pendidikan, 
                    pengalaman_kerja = :pengalaman_kerja, 
                    keahlian = :keahlian, 
                    updated_at = NOW() 
                WHERE id = :id
            ');
            $stmt->execute([
                ':riwayat_pendidikan' => $riwayat,
                ':pengalaman_kerja'   => $pengalaman,
                ':keahlian'           => $keahlian,
                ':id'                 => $item['id'],
            ]);
        } else {
            $stmt = $db->prepare('
                INSERT INTO biodata (riwayat_pendidikan, pengalaman_kerja, keahlian, updated_at) 
                VALUES (:riwayat_pendidikan, :pengalaman_kerja, :keahlian, NOW())
            ');
            $stmt->execute([
                ':riwayat_pendidikan' => $riwayat,
                ':pengalaman_kerja'   => $pengalaman,
                ':keahlian'           => $keahlian,
            ]);
        }
    }

    if (function_exists('setFlash')) {
        setFlash('success', 'Biodata berhasil diperbarui.');
    }

    redirect('/admin/biodata/edit.php');
    exit;
}

$currentPage = 'biodata';
$riwayatValue = $item['riwayat_pendidikan'] ?? '[]';
$pengalamanValue = $item['pengalaman_kerja'] ?? '[]';
$keahlianValue = $item['keahlian'] ?? '[]';

$riwayatList = is_array(json_decode($riwayatValue, true)) ? implode("\n", json_decode($riwayatValue, true)) : '';
$pengalamanList = is_array(json_decode($pengalamanValue, true)) ? implode("\n", json_decode($pengalamanValue, true)) : '';
$keahlianList = is_array(json_decode($keahlianValue, true)) ? implode(', ', json_decode($keahlianValue, true)) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biodata - Admin Panel</title>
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

            <!-- Top Header & Biodata Identity Card -->
            <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 lg:p-8">
                <!-- Decorative Glow Background -->
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-rose-500/10 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-slate-900/5 blur-3xl pointer-events-none"></div>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between relative z-10">
                    <div class="flex items-center gap-4">
                        <!-- Icon Utama Header: Profil & ID Card Badge -->
                        <div class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#fa3939] to-rose-500 text-white shadow-lg shadow-[#fa3939]/30 transition-transform duration-300 hover:scale-105">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6m-3 6a2 2 0 100-4 2 2 0 000 4zm-5 6a5 5 0 0110 0H5z" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center gap-2">
                                <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Edit Biodata & Profil</h1>
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#fa3939] border border-rose-100">
                                    Resume
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 sm:text-sm mt-0.5">Kelola riwayat pendidikan, pengalaman kerja, serta keahlian utama Anda</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Message Notifikasi -->
            <?php if (function_exists('getFlash') && $flash = getFlash('success')): ?>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs font-semibold text-emerald-800 shadow-sm backdrop-blur-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span><?= e($flash) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form Edit Biodata -->
            <form method="POST" class="space-y-6">
                
                <!-- Card 1: Riwayat Pendidikan -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                    <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-[#fa3939]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <div>
                            <label class="block text-sm font-extrabold text-slate-900">Riwayat Pendidikan</label>
                            <p class="text-[11px] font-medium text-slate-400">Tuliskan institusi, gelar, atau jenjang pendidikan (pisahkan setiap entitas dengan **baris baru / Enter**)</p>
                        </div>
                    </div>
                    <textarea name="riwayat_pendidikan" 
                              rows="6" 
                              placeholder="Contoh:&#10;S2 Teknik Informatika - Universitas Indonesia (2020 - 2022)&#10;S1 Ilmu Komputer - Universitas Gadjah Mada (2015 - 2019)" 
                              class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 leading-relaxed transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($riwayatList) ?></textarea>
                </div>

                <!-- Card 2: Pengalaman Kerja -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                    <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <label class="block text-sm font-extrabold text-slate-900">Pengalaman Kerja</label>
                            <p class="text-[11px] font-medium text-slate-400">Tuliskan posisi, instansi/perusahaan, dan riwayat karir (pisahkan setiap entitas dengan **baris baru / Enter**)</p>
                        </div>
                    </div>
                    <textarea name="pengalaman_kerja" 
                              rows="6" 
                              placeholder="Contoh:&#10;Senior Software Engineer - Tech Company (2022 - Sekarang)&#10;Web Developer - Studio Digital (2019 - 2022)" 
                              class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 leading-relaxed transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($pengalamanList) ?></textarea>
                </div>

                <!-- Card 3: Keahlian -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-200/40 transition duration-200 hover:border-slate-300">
                    <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <div>
                            <label class="block text-sm font-extrabold text-slate-900">Keahlian & Keterampilan Utama</label>
                            <p class="text-[11px] font-medium text-slate-400">Tuliskan keahlian Anda dan gunakan **tanda koma (,)** sebagai pemisah antarkeahlian</p>
                        </div>
                    </div>
                    <textarea name="keahlian" 
                              rows="3" 
                              placeholder="Contoh: PHP, Laravel, Tailwind CSS, MySQL, REST API, Public Speaking" 
                              class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-xs font-semibold text-slate-800 placeholder-slate-400 leading-relaxed transition focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10"><?= e($keahlianList) ?></textarea>
                </div>

                <!-- Action Button Container -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#fa3939] to-rose-600 px-8 py-3.5 text-xs font-bold text-white shadow-lg shadow-[#fa3939]/25 transition hover:scale-[1.02] hover:shadow-xl active:scale-95">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>

            </form>
        </main>
    </div>
</div>

</body>
</html>