<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$foundation = fetchFoundationSettings();
$decodeList = static function (string $value): array {
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : [];
};
$values = $decodeList((string) $foundation['values_json']);
$pillars = $decodeList((string) $foundation['pillars_json']);
$programs = $decodeList((string) $foundation['programs_json']);
$legalAid = $decodeList((string) $foundation['legal_aid_json']);
$research = $decodeList((string) $foundation['research_json']);
$sustainability = $decodeList((string) $foundation['sustainability_json']);
$governance = $decodeList((string) $foundation['governance_json']);
$roadmap = $decodeList((string) $foundation['roadmap_json']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
    /* Background Grid & Base Cards */
    .foundation-grid { 
        background-image: linear-gradient(rgba(16, 185, 129, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(16, 185, 129, .06) 1px, transparent 1px); 
        background-size: 32px 32px; 
    }
    .foundation-card { 
        transition: transform .35s cubic-bezier(0.34, 1.56, 0.64, 1), border-color .3s ease, box-shadow .3s ease, background-color .3s ease; 
    }
    .foundation-card:hover { 
        transform: translateY(-6px) scale(1.01); 
    }

    /* System Animasi Scroll Reveal Interaktif (Pure CSS & JS Observer) */
    .reveal-item {
        opacity: 0;
        will-change: transform, opacity;
        transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .reveal-fade-up { transform: translateY(35px); }
    .reveal-fade-down { transform: translateY(-35px); }
    .reveal-fade-left { transform: translateX(40px); }
    .reveal-fade-right { transform: translateX(-40px); }
    .reveal-zoom-in { transform: scale(0.92); }
    .reveal-flip-up { transform: perspective(1000px) rotateX(20deg) translateY(30px); }

    /* State Aktif saat masuk viewport */
    .reveal-item.is-visible {
        opacity: 1;
        transform: translateY(0) translateX(0) scale(1) rotateX(0deg);
    }
    /* Animasi Gelombang Warna Berjalan di Huruf */
@keyframes textWave {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.animate-text-wave {
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: textWave 8s ease infinite;
}
</style>

<main class="foundation-grid overflow-hidden">
    <!-- SECTION 1: HERO & MASTER CONCEPT -->
    <section class="relative mx-auto max-w-7xl px-4 pt-12 pb-14 sm:px-6 sm:pt-16 sm:pb-16 lg:px-8 lg:pt-20 lg:pb-20">
        <div class="pointer-events-none absolute -right-40 top-0 h-96 w-96 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="relative grid items-center gap-10 lg:grid-cols-[1.15fr_.85fr]">
            <!-- Hero Left (Slide In Right) -->
            <div class="reveal-item reveal-fade-right">
    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50/90 px-4 py-2 text-xs font-bold uppercase tracking-[.2em] text-emerald-700 dark:border-emerald-400/30 dark:bg-emerald-400/10 dark:text-emerald-300">
        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
        Sanco Simanullang Foundation
    </span>
    
    <h1 class="mt-5 max-w-4xl pb-2 text-4xl font-extrabold leading-[1.15] tracking-tight drop-shadow-sm sm:text-5xl lg:text-6xl bg-gradient-to-r from-slate-900 via-emerald-600 to-slate-900 dark:from-white dark:via-emerald-400 dark:to-white bg-clip-text text-transparent animate-text-wave">
        Yayasan Sanco Simanullang
    </h1>
    
    <p class="mt-4 max-w-2xl text-lg font-semibold text-emerald-700 dark:text-emerald-300 sm:text-xl">
        <?= e($foundation['tagline']) ?>
    </p>
    
    <p class="mt-5 max-w-2xl text-xl font-bold leading-relaxed text-slate-700 dark:text-slate-200 sm:text-2xl lg:text-3xl">
        “<?= e($foundation['hero_statement']) ?>”
    </p>

    <!-- Garis Lengkung Kurva Aksen (Sesuai Gambar Referensi) -->
    <div class="mt-6">
        <svg class="h-5 w-56 sm:w-72" viewBox="0 0 260 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 14C65 4 195 4 257 11" stroke="url(#emerald-line-gradient)" stroke-width="6" stroke-linecap="round" />
            <defs>
                <linearGradient id="emerald-line-gradient" x1="0" y1="0" x2="260" y2="0" gradientUnits="userSpaceOnUse">
                <stop stop-color="#10b981" />
                    <stop offset="1" stop-color="#0d9488" />




                    
                </linearGradient>
            </defs>
        </svg>
    </div>
</div>

            <!-- Master Concept Box (Zoom In Effect) -->
            <div class="reveal-item reveal-zoom-in relative rounded-[2rem] border border-emerald-200/70 bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 p-8 text-white shadow-2xl shadow-emerald-900/15 dark:border-emerald-400/20 dark:from-emerald-800 dark:to-teal-950">
                <div class="absolute right-6 top-6 h-20 w-20 rounded-full border border-white/20"></div>
                <div class="absolute right-12 top-12 h-8 w-8 rounded-full bg-white/20"></div>
                <p class="text-xs font-bold uppercase tracking-[.22em] text-emerald-100">Master Concept</p>
                <h2 class="mt-6 text-2xl sm:text-3xl font-extrabold leading-tight">Bersama membangun manusia dan memberdayakan masyarakat.</h2>
                <p class="mt-5 text-sm leading-7 text-emerald-50">Sebuah ekosistem nirlaba untuk pendidikan, kepemimpinan, akses keadilan, riset, dan pembangunan berkelanjutan.</p>
            </div>
        </div>
    </section>

    <!-- SECTION 2: SANCO VALUES -->
    <section class="bg-slate-100/70 py-14 dark:bg-slate-900/60 transition-colors">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal-item reveal-fade-up">

            
                <p class="text-sm font-bold uppercase tracking-[.2em] text-emerald-700 dark:text-emerald-300">Nilai-Nilai Utama Institusi</p>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white sm:text-4xl">SANCO Values</h2>
            </div>
            
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <?php foreach ($values as $index => $value): ?>
                    <article class="reveal-item reveal-flip-up foundation-card rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-600 to-emerald-700 p-5 text-white shadow-lg shadow-emerald-900/10" style="transition-delay: <?= $index * 120 ?>ms;">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-xl font-extrabold text-emerald-700 shadow-md">
                            <?= e($value['letter'] ?? '') ?>
                        </div>
                        <p class="mt-6 text-xs font-extrabold uppercase tracking-wider text-emerald-100"><?= e($value['title'] ?? '') ?></p>
                        <h3 class="mt-1 text-lg font-extrabold"><?= e($value['label'] ?? '') ?></h3>
                        <p class="mt-2 text-xs sm:text-sm leading-6 text-emerald-50/90"><?= e($value['description'] ?? '') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION 3: VISI & 10 PILAR -->
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-start">
            <!-- Visi Box (Slide Right) -->
            <div class="reveal-item reveal-fade-right rounded-[2rem] bg-slate-950 p-8 text-white shadow-2xl shadow-slate-950/20 dark:bg-slate-900 border border-slate-800">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-400">Arah Strategis</p>
                <h2 class="mt-4 text-3xl font-extrabold">Visi & Misi Strategis SSF</h2>
                <p class="mt-6 border-l-2 border-emerald-400 pl-5 text-base sm:text-lg leading-8 text-slate-200">“<?= e($foundation['vision']) ?>”</p>
            </div>

            <!-- 10 Pilar Box (Slide Left) -->
            <div class="reveal-item reveal-fade-left">
                <p class="text-sm font-bold uppercase tracking-[.2em] text-emerald-700 dark:text-emerald-300">Cakupan Operasional</p>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">10 Pilar Portfolio Program</h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($pillars as $index => $pillar): ?>
                        <div class="reveal-item reveal-fade-up foundation-card flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900/80" style="transition-delay: <?= $index * 60 ?>ms;">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-sm font-extrabold text-white shadow-md shadow-emerald-500/20"><?= $index + 1 ?></span>
                            <span class="font-bold text-sm sm:text-base text-slate-800 dark:text-slate-100"><?= e((string) $pillar) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: FEATURE SECTIONS (PROGRAM, LEGAL, RESEARCH, SUSTAINABILITY) -->
    <?php
    $featureSections = [
        ['eyebrow' => 'Program Unggulan', 'title' => 'Sanco Education & Human Capital', 'items' => $programs, 'anim' => 'reveal-zoom-in'],
        ['eyebrow' => 'Tata Kelola Bantuan Hukum', 'title' => 'Sanco Legal Ecosystem', 'items' => $legalAid, 'anim' => 'reveal-fade-up'],
        ['eyebrow' => 'Riset dan Pemberdayaan', 'title' => 'Research Institute & Economic Empowerment', 'items' => $research, 'anim' => 'reveal-flip-up'],
        ['eyebrow' => 'Pembangunan Berkelanjutan', 'title' => 'Environment, Health & Culture', 'items' => $sustainability, 'anim' => 'reveal-fade-up'],
    ];
    foreach ($featureSections as $sectionIndex => $section):
    ?>
        <section class="<?= $sectionIndex % 2 === 0 ? 'bg-slate-100/70 dark:bg-slate-900/60' : '' ?> py-14 transition-colors">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal-item reveal-fade-up">
                    <p class="text-sm font-bold uppercase tracking-[.2em] text-emerald-700 dark:text-emerald-300"><?= e($section['eyebrow']) ?></p>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white sm:text-4xl"><?= e($section['title']) ?></h2>
                </div>
                <div class="mt-8 grid gap-5 <?= count($section['items']) === 2 ? 'lg:grid-cols-2' : 'lg:grid-cols-3' ?>">
                    <?php foreach ($section['items'] as $itemIndex => $entry): ?>
                        <article class="reveal-item <?= $section['anim'] ?> foundation-card rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900/80" style="transition-delay: <?= $itemIndex * 100 ?>ms;">
                            <?php if (!empty($entry['eyebrow'])): ?>
                                <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400"><?= e($entry['eyebrow']) ?></p>
                            <?php endif; ?>
                            <h3 class="mt-2 text-xl font-extrabold text-slate-900 dark:text-white"><?= e($entry['title'] ?? '') ?></h3>
                            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300"><?= e($entry['description'] ?? '') ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <!-- SECTION 5: STRUKTUR ORGANISASI INTERAKTIF -->
    <section class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Ambient Glow Background -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -z-10 h-[500px] w-[500px] -translate-x-1/2 rounded-full bg-emerald-500/10 blur-3xl"></div>

        <!-- Section Header -->
        <div class="reveal-item reveal-fade-up text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-950/80 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/50">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Struktur Organisasi
            </span>
            <h2 class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white sm:text-4xl lg:text-5xl tracking-tight">
                Tata Kelola Institusi Transparan
            </h2>
            <p class="mt-2 text-sm font-medium text-slate-600 dark:text-slate-400">
                Alur kepemimpinan dan koordinasi unit kerja terpadu secara akuntabel.
            </p>
        </div>

        <!-- Diagram Struktur Organisasi Interaktif -->
        <div class="relative max-w-4xl mx-auto">
            <!-- TINGKAT 1: Organ Pembina & Organ Pengawas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                <!-- Box 1: Organ Pembina -->
                <div class="reveal-item reveal-fade-right group relative rounded-3xl border border-emerald-200/80 dark:border-emerald-800/40 bg-gradient-to-br from-white via-emerald-50/30 to-emerald-100/20 dark:from-slate-900 dark:via-slate-900/90 dark:to-emerald-950/30 p-6 shadow-lg shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-500/15">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-block rounded-xl bg-emerald-500/10 dark:bg-emerald-400/10 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                            ORGAN PEMBINA
                        </span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 transition-transform duration-300 group-hover:scale-150 group-hover:shadow-lg group-hover:shadow-emerald-500/50"></span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                        Dr. Ir. Sanco Simanullang
                    </h3>
                </div>

                <!-- Box 2: Organ Pengawas -->
                <div class="reveal-item reveal-fade-left group relative rounded-3xl border border-emerald-200/80 dark:border-emerald-800/40 bg-gradient-to-br from-white via-emerald-50/30 to-emerald-100/20 dark:from-slate-900 dark:via-slate-900/90 dark:to-emerald-950/30 p-6 shadow-lg shadow-emerald-900/5 transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-500/15">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-block rounded-xl bg-emerald-500/10 dark:bg-emerald-400/10 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                            ORGAN PENGAWAS
                        </span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 transition-transform duration-300 group-hover:scale-150 group-hover:shadow-lg group-hover:shadow-emerald-500/50"></span>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                        Tim Pengawas Independen
                    </h3>
                </div>
            </div>

            <!-- GARIS PENGHUBUNG INTERAKTIF 1 -->
            <div class="reveal-item reveal-fade-up flex flex-col items-center justify-center my-3 relative z-0">
                <div class="w-0.5 h-10 bg-gradient-to-b from-emerald-500 via-teal-400 to-emerald-500 animate-pulse"></div>
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg shadow-emerald-500/40 text-xs font-bold -mt-1 ring-4 ring-white dark:ring-slate-950">
                    ↓
                </div>
            </div>

            <!-- TINGKAT 2: Organ Pengurus -->
            <div class="reveal-item reveal-zoom-in max-w-xl mx-auto relative z-10">
                <div class="group relative rounded-3xl border-2 border-emerald-400/60 bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-600 p-6 sm:p-7 text-white shadow-xl shadow-emerald-600/20 transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl hover:shadow-emerald-600/35 text-center">
                    <span class="inline-block rounded-full bg-white/20 backdrop-blur-md px-4 py-1 text-[11px] font-extrabold uppercase tracking-widest text-white border border-white/30 shadow-xs">
                        ORGAN PENGURUS
                    </span>
                    <h3 class="mt-3 text-2xl font-black text-white tracking-wide">
                        Ketua Umum &amp; Direktur Eksekutif
                    </h3>
                </div>
            </div>

            <!-- GARIS PENGHUBUNG INTERAKTIF 2 -->
            <div class="reveal-item reveal-fade-up flex flex-col items-center justify-center my-3 relative z-0">
                <div class="w-0.5 h-10 bg-gradient-to-b from-emerald-500 via-teal-400 to-emerald-500 animate-pulse"></div>
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg shadow-emerald-500/40 text-xs font-bold -mt-1 ring-4 ring-white dark:ring-slate-950">
                    ↓
                </div>
            </div>

            <!-- TINGKAT 3: 10 Unit Pelaksana Kegiatan -->
            <div class="reveal-item reveal-fade-up relative z-10 rounded-3xl border border-emerald-200/80 dark:border-emerald-800/40 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-xl shadow-emerald-900/5 transition-all duration-300 hover:border-emerald-500">
                <div class="text-center mb-6">
                    <span class="inline-block rounded-xl bg-emerald-500/10 dark:bg-emerald-400/10 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 border border-emerald-500/20">
                        10 Unit Pelaksana Kegiatan
                    </span>
                </div>

                <!-- Interactive Chips untuk 10 Unit Pelaksana -->
                <div class="flex flex-wrap justify-center gap-2.5">
                    <?php 
                    $units = [
                        'Education', 'Human Capital', 'Social Care', 'Community', 
                        'Research', 'Youth', 'Legal Aid', 'Environment', 
                        'Health', 'Professional Services'
                    ];
                    foreach ($units as $chipIndex => $unit): 
                    ?>
                        <span class="reveal-item reveal-zoom-in group inline-flex items-center gap-2 rounded-2xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-emerald-800/50 px-4 py-2.5 text-xs font-bold text-slate-700 dark:text-emerald-200 transition-all duration-200 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 hover:scale-105 hover:shadow-md hover:shadow-emerald-500/20 cursor-default" style="transition-delay: <?= $chipIndex * 50 ?>ms;">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 group-hover:bg-white transition-colors"></span>
                            <?= e($unit) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 6: ROADMAP PENGEMBANGAN -->
    <section class="bg-slate-100/70 py-14 dark:bg-slate-900/60 transition-colors">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal-item reveal-fade-up">
                <p class="text-sm font-bold uppercase tracking-[.2em] text-emerald-700 dark:text-emerald-300">Peta Jalan Strategis</p>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white sm:text-4xl">Roadmap Pengembangan 2026–2030</h2>
            </div>
            
            <div class="mt-8 grid gap-4 md:grid-cols-5">
                <?php foreach ($roadmap as $rmIndex => $entry): ?>
                    <article class="reveal-item reveal-fade-up foundation-card rounded-3xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900/80" style="transition-delay: <?= $rmIndex * 100 ?>ms;">
                        <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400"><?= e($entry['year'] ?? '') ?></span>
                        <h3 class="mt-3 font-extrabold text-slate-900 dark:text-white"><?= e($entry['title'] ?? '') ?></h3>
                        <p class="mt-2 text-xs sm:text-sm leading-6 text-slate-600 dark:text-slate-300"><?= e($entry['description'] ?? '') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION 7: PROYEKSI DAMPAK SOSIAL (COUNTER UP) -->
    <section class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 overflow-hidden">
        <div class="reveal-item reveal-zoom-in relative overflow-hidden rounded-[2.5rem] bg-slate-950 px-6 py-12 text-center text-white shadow-2xl shadow-slate-950/20 dark:bg-slate-900 border border-slate-800/80 sm:px-10 sm:py-16">
            
            <!-- Background Ambient Glow -->
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>

            <!-- Subtitle Badge -->
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[.2em] text-emerald-400 border border-emerald-500/20">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Target Capaian Kunci
            </span>

            <!-- Judul -->
            <h2 class="mt-4 text-3xl font-extrabold sm:text-4xl lg:text-5xl tracking-tight text-white">
                Proyeksi Dampak Sosial 5 Tahun
            </h2>

            <!-- Grid Cards -->
            <div class="mt-10 grid gap-6 sm:grid-cols-3">
                <?php foreach ([
                    [$foundation['impact_beneficiaries'] ?? '10000+', 'Penerima Manfaat Langsung'],
                    [$foundation['impact_provinces'] ?? '38', 'Provinsi Jaringan Program'],
                    [$foundation['impact_partners'] ?? '50+', 'Mitra Strategis Terjalin']
                ] as $cardIndex => $impact): ?>
                    <div class="reveal-item reveal-flip-up group relative rounded-3xl border border-slate-800/90 bg-slate-900/60 p-8 backdrop-blur-sm transition-all duration-300 hover:border-emerald-500/50 hover:bg-slate-900/90 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10" style="transition-delay: <?= $cardIndex * 150 ?>ms;">
                        <p class="counter-number text-4xl sm:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-200 tracking-tight"
                           data-target="<?= e($impact[0]) ?>">
                            0
                        </p>
                        <p class="mt-3 text-xs sm:text-sm font-semibold text-slate-300 transition-colors group-hover:text-emerald-300">
                            <?= e($impact[1]) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION 8: KEMITRAAN & KOLABORASI CTA -->
    <section class="reveal-item reveal-fade-up mx-auto max-w-5xl px-4 pt-8 pb-16 text-center sm:px-6 lg:px-8 sm:pb-20">
        <p class="text-sm font-bold uppercase tracking-[.2em] text-emerald-700 dark:text-emerald-300">Kemitraan & Kolaborasi Strategis</p>
        <h2 class="mt-4 text-3xl font-extrabold text-slate-900 dark:text-white sm:text-5xl">Bersama membangun manusia & memberdayakan masyarakat.</h2>
        <p class="mx-auto mt-5 max-w-3xl text-base sm:text-lg leading-8 text-slate-600 dark:text-slate-300"><?= e($foundation['partnership_text']) ?></p>
    </section>
</main>

<!-- SCRIPT SYSTEM ANIMASI SCROLL REVEAL & COUNTER UP -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll Reveal Observer
    const revealElements = document.querySelectorAll('.reveal-item');
    if (revealElements.length) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Hanya berjalan 1x saat di-scroll
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    }

    // 2. Counter Up Observer (Angka Berjalan)
    const counters = document.querySelectorAll('.counter-number');
    if (counters.length) {
        const animateCounter = (counter) => {
            const rawTarget = counter.getAttribute('data-target') || '0';
            const cleanNumberStr = rawTarget.replace(/[^0-9]/g, '');
            const targetNum = parseInt(cleanNumberStr, 10) || 0;
            const suffix = rawTarget.replace(/[0-9.,]/g, '').trim();

            const duration = 2000;
            const startTime = performance.now();

            const updateCount = (currentTime) => {
                const elapsedTime = currentTime - startTime;
                const progress = Math.min(elapsedTime / duration, 1);

                // Easing cubic easeOut
                const easeProgress = 1 - Math.pow(1 - progress, 3);
                const currentNum = Math.floor(easeProgress * targetNum);

                counter.innerText = currentNum.toLocaleString('id-ID') + suffix;

                if (progress < 1) {
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = targetNum.toLocaleString('id-ID') + suffix;
                }
            };

            requestAnimationFrame(updateCount);
        };

        const counterObserver = new IntersectionObserver((entries, observerInstance) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observerInstance.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(counter => counterObserver.observe(counter));
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>