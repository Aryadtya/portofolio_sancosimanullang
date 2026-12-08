<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$data = fetchBiodata();
$pendidikan = parseJsonList((string) ($data['riwayat_pendidikan'] ?? '[]'));
$pengalaman = parseJsonList((string) ($data['pengalaman_kerja'] ?? '[]'));
$keahlian = parseJsonList((string) ($data['keahlian'] ?? '[]'));

// Variabel data pendukung dengan fallback aman
$nama = $data['nama'] ?? $data['nama_lengkap'] ?? 'Dr. Ir. Sanco Simanullang, S.T., M.T., IPU, ASEAN Eng., S.H';
$profesi = $data['profesi'] ?? $data['jabatan'] ?? 'Kepala BPJSTK & Akademisi';
$bio = $data['deskripsi'] ?? $data['bio'] ?? 'Seorang profesional senior dan akademisi yang berdedikasi dalam bidang jaminan sosial ketenagakerjaan, kepemimpinan publik, dan pengembangan sumber daya manusia. Memiliki pengalaman ekstensif dalam memimpin organisasi strategis, merumuskan kebijakan operasional, serta aktif dalam dunia akademis melalui riset dan pengajaran. Berkomitmen tinggi untuk mendorong peningkatan kesejahteraan pekerja, memperluas cakupan perlindungan sosial, serta membangun tata kelola kelembagaan yang transparan, akuntabel, dan inovatif.';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 space-y-8">

    <!-- HERO PROFILE CARD -->
    <section class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-slate-700 dark:bg-slate-900/80 sm:p-10">
        <!-- Ornamen Glow Latar Belakang -->
        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-emerald-400/8 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 -bottom-20 h-64 w-64 rounded-full bg-emerald-100/8 blur-3xl dark:bg-emerald-950/30"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-left">
            <!-- Detail Profil Utama -->
            <div class="w-full flex-1 space-y-3">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-300">Biodata Resmi</p>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug dark:text-white">
                    <?= e($nama) ?>
                </h1>

                <p class="text-sm sm:text-base font-semibold text-emerald-700 dark:text-emerald-300">
                    <?= e($profesi) ?>
                </p>

                <!-- Teks Bio: Ukuran font disamakan (text-sm sm:text-base) & rata kiri-kanan membentang penuh -->
                <p class="w-full text-sm sm:text-base text-slate-600 leading-relaxed text-justify dark:text-slate-300">
                    <?= e($bio) ?>
                </p>
            </div>
        </div>
    </section>

    <!-- TIMELINE: PENDIDIKAN & PENGALAMAN KERJA -->
    <div class="grid gap-8 lg:grid-cols-2">
        
        <!-- Riwayat Pendidikan -->
<section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-shadow duration-300 hover:shadow-md dark:border-slate-700 dark:bg-slate-900/80 sm:p-6">
    <!-- Header -->
    <div class="flex items-center gap-3 border-b border-slate-100 pb-3 mb-4">
        <div class="relative flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
            </svg>
        </div>
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight dark:text-white">Riwayat Pendidikan</h2>
            <p class="text-[11px] sm:text-xs text-slate-500">Latar belakang pendidikan formal</p>
        </div>
    </div>

    <!-- Timeline Wrapper -->
    <div class="relative pl-5 ml-2 space-y-3">
        <!-- Garis Timeline Vertikal Bergradien -->
        <div class="absolute bottom-2 left-0 top-2 w-px rounded-full bg-emerald-200 dark:bg-emerald-800"></div>

        <?php if (!empty($pendidikan)): ?>
            <?php foreach ($pendidikan as $item): ?>
                <div class="relative group cursor-pointer">
                    <!-- Node / Titik Aksen Interaktif Presisi -->
                    <span class="absolute left-0 top-3 h-3 w-3 -translate-x-1/2 rounded-full border-2 border-white bg-emerald-600 transition-all duration-300 group-hover:scale-110 dark:border-slate-900 dark:bg-emerald-400"></span>
                    
                    <!-- Kartu Konten dengan Animasi Geser & Gradien Soft -->
                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3 transition-all duration-300 ease-out group-hover:translate-x-1 group-hover:border-emerald-200 group-hover:bg-emerald-50/70 group-hover:shadow-sm dark:border-slate-700 dark:bg-slate-800/60 dark:group-hover:border-emerald-800 dark:group-hover:bg-emerald-950/30 sm:px-4 sm:py-2.5">
                        <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed transition-colors group-hover:text-slate-900 dark:text-slate-200 dark:group-hover:text-white">
                            <?= e($item) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="py-2 text-xs text-slate-400 italic flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Belum ada data riwayat pendidikan.
            </div>
        <?php endif; ?>
    </div>
</section>
        
        <!-- Pengalaman Kerja -->
<section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-shadow duration-300 hover:shadow-md dark:border-slate-700 dark:bg-slate-900/80 sm:p-6">
    <!-- Header -->
    <div class="flex items-center gap-3 border-b border-slate-100 pb-3 mb-4">
        <div class="relative flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight dark:text-white">Pengalaman Kerja</h2>
            <p class="text-[11px] sm:text-xs text-slate-500">Perjalanan karir & pengerjaan proyek</p>
        </div>
    </div>

    <!-- Timeline Wrapper -->
    <div class="relative pl-5 ml-2 space-y-3">
        <!-- Garis Timeline Vertikal Bergradien -->
        <div class="absolute bottom-2 left-0 top-2 w-px rounded-full bg-emerald-200 dark:bg-emerald-800"></div>

        <?php if (!empty($pengalaman)): ?>
            <?php foreach ($pengalaman as $item): ?>
                <div class="relative group cursor-pointer">
                    <!-- Node / Titik Aksen Interaktif Presisi -->
                    <span class="absolute left-0 top-3 h-3 w-3 -translate-x-1/2 rounded-full border-2 border-white bg-emerald-600 transition-all duration-300 group-hover:scale-110 dark:border-slate-900 dark:bg-emerald-400"></span>
                    
                    <!-- Kartu Konten dengan Animasi Geser & Gradien Soft -->
                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3 transition-all duration-300 ease-out group-hover:translate-x-1 group-hover:border-emerald-200 group-hover:bg-emerald-50/70 group-hover:shadow-sm dark:border-slate-700 dark:bg-slate-800/60 dark:group-hover:border-emerald-800 dark:group-hover:bg-emerald-950/30 sm:px-4 sm:py-2.5">
                        <p class="text-xs sm:text-sm font-semibold text-slate-800 leading-relaxed transition-colors group-hover:text-slate-900 dark:text-slate-200 dark:group-hover:text-white">
                            <?= e($item) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="py-2 text-xs text-slate-400 italic flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Belum ada data pengalaman kerja.
            </div>
        <?php endif; ?>
    </div>
</section>

    </div>
    <!-- KEAHLIAN / SKILLS SECTION -->
    <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900/80 sm:p-8">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-600 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Keahlian & Kompetensi</h2>
                <p class="text-xs text-slate-500">Keterampilan teknis dan kemampuan profesional</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <?php if (!empty($keahlian)): ?>
                <?php foreach ($keahlian as $item): ?>
                    <span class="inline-flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-800 transition-all hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-sm dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-200 dark:hover:border-emerald-700 dark:hover:bg-emerald-950/30">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                        <?= e($item) ?>
                    </span>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-xs text-slate-400 italic">Belum ada data keahlian.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>