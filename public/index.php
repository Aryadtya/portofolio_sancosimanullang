<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Ambil data non-gambar dari database (Berita, Publikasi, & Setting Teks)
$home = fetchHomeSettings();
$latestBerita = fetchLatestBerita(6);
$latestPublikasi = fetchLatestPublikasi(3);

// --- SCANNING GAMBAR DARI FOLDER UPLOADS SECARA OTOMATIS ---
$carouselImages = [];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

// Folder lokasi penyimpanan gambar
$targetFolders = [
    '/../assets/uploads',
    '/../assets/uploads/profile'
];

foreach ($targetFolders as $folder) {
    $dirPath = __DIR__ . $folder;
    if (is_dir($dirPath)) {
        $files = scandir($dirPath);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $fullPath = $dirPath . '/' . $file;
            if (is_file($fullPath)) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExtensions, true)) {
                    $relativePath = str_replace('/..', '', $folder) . '/' . $file;
                    $imageUrl = function_exists('mediaUrl') ? mediaUrl($relativePath) : $relativePath;
                    
                    $carouselImages[] = [
                        'src' => $imageUrl,
                        'alt' => pathinfo($file, PATHINFO_FILENAME)
                    ];
                }
            }
        }
    }
}

$hasImages = !empty($carouselImages);

// --- PERSIAPAN DATA GALERI 2 BARIS INFINITE SCROLL ---
$galleryList = $carouselImages;

// Jika jumlah gambar sedikit, duplikasi agar animasi marquee tidak terputus
if (!empty($galleryList)) {
    while (count($galleryList) < 12) {
        $galleryList = array_merge($galleryList, $galleryList);
    }
    
    $half = (int) ceil(count($galleryList) / 2);
    $row1Raw = array_slice($galleryList, 0, $half);
    $row2Raw = array_slice($galleryList, $half);

    // Duplikasi 2x per baris untuk looping CSS seamless (-50% translation)
    $row1Images = array_merge($row1Raw, $row1Raw);
    $row2Images = array_merge($row2Raw, $row2Raw);
} else {
    $row1Images = [];
    $row2Images = [];
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<!-- 1. Scroll Progress Bar -->
<div id="scroll-progress" class="fixed top-0 left-0 h-1 bg-emerald-500 z-[9999] transition-all duration-75 ease-out shadow-[0_0_8px_rgba(16,185,129,0.65)]" style="width: 0%;"></div>

<!-- Styling Animasi & Visual Gallery Marquee -->
<style>
    /* Animasi Scroll Reveal */
    .reveal-card {
        opacity: 0;
        transform: translateY(35px);
        transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), 
                    transform 0.7s cubic-bezier(0.16, 1, 0.3, 1),
                    border-color 0.3s ease, 
                    box-shadow 0.3s ease;
        will-change: opacity, transform;
    }
    .reveal-card.show-card {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    /* Spotlight Glow */
    .card-spotlight {
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
        will-change: transform;
    }
    .card-spotlight::before {
        content: '';
        position: absolute;
        top: var(--mouse-y, -100px);
        left: var(--mouse-x, -100px);
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
        transform: translate(-50%, -50%);
        pointer-events: none;
        transition: opacity 0.3s ease;
        opacity: 0;
        z-index: 10;
    }
    .card-spotlight:hover::before {
        opacity: 1;
    }

    /* 3D Tilt Container Hero Carousel */
    #profile-carousel {
        transform-style: preserve-3d;
        will-change: transform;
        transition: transform 0.15s ease-out;
    }

    /* Typewriter Cursor */
    .typewriter-cursor::after {
        content: '|';
        display: inline-block;
        margin-left: 2px;
        color: #059669;
        font-weight: bold;
        animation: blink 0.7s infinite;
    }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    .carousel-slide {
        backface-visibility: hidden;
        will-change: transform, opacity, filter;
    }

    /* --- ANIMASI MARQUEE BERJALAN GALERI (2 BARIS) --- */
    @keyframes marquee-left {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-50%); }
    }
    @keyframes marquee-right {
        0% { transform: translateX(-50%); }
        100% { transform: translateX(0%); }
    }

    .animate-marquee-left {
        display: flex;
        width: max-content;
        animation: marquee-left 40s linear infinite;
    }

    .animate-marquee-right {
        display: flex;
        width: max-content;
        animation: marquee-right 40s linear infinite;
    }

    /* Stop animasi saat kursor berada di atas baris gambar */
    .marquee-container:hover .animate-marquee-left,
    .marquee-container:hover .animate-marquee-right {
        animation-play-state: paused;
    }
    @keyframes waveGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.animate-text-wave {
    background-size: 200% auto;
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    animation: waveGradient 8s linear infinite;
}
</style>

<main>
    <!-- Section Hero -->
    <section class="mx-auto flex min-h-[calc(100vh-5rem)] max-w-7xl items-center px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid w-full items-center gap-8 lg:grid-cols-2">
            <div>
    <p class="mb-3 inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700 dark:border-emerald-400/30 dark:bg-emerald-400/10 dark:text-emerald-300">Portfolio & News</p>
    
    <!-- Judul Utama dengan Efek Warna Berjalan -->
    <h1 id="typewriter-title" 
        data-text="<?= e($home['judul_utama']) ?>" 
        class="text-3xl font-extrabold leading-tight tracking-tight drop-shadow-sm sm:text-4xl lg:text-5xl min-h-[1.2em] bg-gradient-to-r from-slate-900 via-emerald-700 to-slate-900 dark:from-white dark:via-emerald-300 dark:to-white animate-text-wave">
    </h1>

    <p id="typewriter-tagline" data-text="<?= e($home['tagline']) ?>" class="mt-3 text-lg font-semibold text-emerald-700 dark:text-emerald-300 sm:text-xl min-h-[1.5em]"></p>
    <p id="typewriter-text" data-text="<?= e($home['ringkasan']) ?>" class="mt-4 max-w-xl text-base leading-relaxed text-slate-600 dark:text-slate-300 sm:text-lg min-h-[80px]"></p>

    <div class="mt-6 flex flex-wrap gap-4">
        <a href="<?= appUrl('public/kontak.php') ?>" class="rounded-lg bg-gradient-to-r from-emerald-500 to-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-500/20 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-emerald-500/30">Hubungi Saya</a>
        <a href="<?= appUrl('public/publikasi.php') ?>" class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-emerald-400 dark:hover:bg-emerald-950/40">Lihat Publikasi</a>
    </div>
</div>

            <!-- Foto Profile / 3D Coverflow Carousel -->
            <div class="relative flex justify-center py-4">
                <div id="profile-carousel" class="group relative w-full max-w-md h-[340px] sm:h-[400px] lg:h-[430px]" style="perspective: 1000px;">
                    <div class="carousel-track relative w-full h-full flex items-center justify-center select-none touch-pan-y">
                        <?php foreach ($carouselImages as $index => $img): ?>
                            <div class="carousel-slide absolute w-[75%] h-[90%] transition-all duration-700 ease-out cursor-pointer rounded-[2rem] overflow-hidden shadow-2xl">
                                <img src="<?= e($img['src']) ?>" alt="<?= e($img['alt']) ?>" class="w-full h-full object-cover select-none pointer-events-none" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!$hasImages): ?>
                        <div class="flex h-full w-full items-center justify-center rounded-[2rem] bg-slate-100 text-center text-sm font-medium text-slate-400 shadow-inner">
                            Belum ada gambar di folder upload
                        </div>
                    <?php endif; ?>

                    <?php if (count($carouselImages) > 1): ?>
                        <button type="button" data-carousel-prev class="absolute left-1 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white hover:scale-110 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <button type="button" data-carousel-next class="absolute right-1 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white hover:scale-110 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Publikasi Terbaru -->
    <section class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Publikasi Terbaru</h2>
            <a href="<?= appUrl('public/publikasi.php') ?>" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600 hover:underline dark:text-emerald-300 dark:hover:text-emerald-200">Lihat semua</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($latestPublikasi as $index => $item): ?>
                <?php 
                    $publicationUrl = !empty($item['link_eksternal']) ? $item['link_eksternal'] : appUrl('public/publikasi-detail.php?id=' . (int) $item['id']); 
                    $delay = ($index % 3) * 150; 
                ?>
                <a href="<?= e($publicationUrl) ?>" <?= !empty($item['link_eksternal']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?> 
                   class="reveal-card card-spotlight group overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:border-emerald-400 hover:shadow-xl dark:border-slate-700 dark:bg-slate-900/80 dark:hover:border-emerald-400/70" 
                   style="transition-delay: <?= $delay ?>ms;">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <div class="overflow-hidden rounded-xl">
                            <img src="<?= e($item['thumbnail_url']) ?>" alt="<?= e($item['judul']) ?>" class="h-40 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                    <?php endif; ?>
                    <div class="p-2">
                        <div class="my-3 inline-flex rounded-full <?= in_array($item['jenis'] ?? '', ['berita', 'eksternal'], true) ? 'bg-[#fa3939]/10 text-[#fa3939]' : 'bg-blue-100 text-blue-700' ?> px-2.5 py-1 text-xs font-semibold">
                            <?= e(in_array($item['jenis'] ?? '', ['berita', 'eksternal'], true) ? 'BERITA EKSTERNAL' : 'JURNAL') ?>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 transition-colors duration-200 group-hover:text-emerald-700 dark:text-white dark:group-hover:text-emerald-300"><?= e($item['judul']) ?></h3>
                        <p class="mt-2 text-sm text-slate-500"><?= e(in_array($item['jenis'] ?? '', ['berita', 'eksternal'], true) ? 'Sumber eksternal' : 'Jurnal') ?> • <?= e($item['tahun']) ?></p>
                        <span class="mt-5 inline-flex items-center text-sm font-semibold text-[#fa3939]">
                            Baca publikasi <span class="ml-1.5 transition-transform duration-200 group-hover:translate-x-1.5">→</span>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Section Berita Terbaru -->
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Berita Terbaru</h2>
        <a href="<?= appUrl('public/berita.php') ?>" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600 hover:underline dark:text-emerald-300 dark:hover:text-emerald-200">Lihat semua</a>
    </div>
    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($latestBerita as $index => $item): ?>
            <?php 
                $delay = ($index % 3) * 150; 
                
                // Menentukan URL Gambar dengan path folder uploads/berita/
                $thumbnailUrl = !empty($item['thumbnail']) 
                    ? appUrl('uploads/berita/' . $item['thumbnail']) 
                    : appUrl('uploads/berita/default.jpg');
            ?>
            <a href="<?= e(appUrl('public/berita-detail.php?id=' . (int) $item['id'])) ?>" 
               class="reveal-card card-spotlight group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:border-emerald-400 hover:shadow-xl dark:border-slate-700 dark:bg-slate-900/80 dark:hover:border-emerald-400/70" 
               style="transition-delay: <?= $delay ?>ms;">
                <div class="overflow-hidden">
                    <img src="<?= e($thumbnailUrl) ?>" alt="<?= e($item['judul']) ?>" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                </div>
                <div class="p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"><?= e(formatDate($item['created_at'] ?? null)) ?></p>
                    <h3 class="mt-3 text-xl font-bold text-slate-900 transition-colors duration-200 group-hover:text-emerald-700 dark:text-white dark:group-hover:text-emerald-300"><?= e($item['judul']) ?></h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300"><?= e(mb_substr($item['ringkasan'] ?? '', 0, 120, 'UTF-8')) ?>...</p>
                    <span class="mt-5 inline-flex items-center text-sm font-semibold text-[#fa3939]">
                        Baca berita <span class="ml-1.5 transition-transform duration-200 group-hover:translate-x-1.5">→</span>
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

    <!-- STYLE TAMBAHAN UNTUK MEMASTIKAN MARQUEE TIDAK BERHENTI SAAT HOVER -->
<style>
    .animate-marquee-left,
    .animate-marquee-right {
        animation-play-state: running !important;
    }
</style>

<!-- SECTION GALERI FOTO (BERJALAN 2 BARIS / INFINITE HORIZONTAL MARQUEE) -->
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <!-- Header Seksi -->
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Galeri Foto</h2>
        <a href="<?= appUrl('public/galeri.php') ?>" class="text-sm font-semibold text-emerald-700 hover:text-emerald-600 hover:underline dark:text-emerald-300 dark:hover:text-emerald-200">Lihat semua</a>
    </div>

    <?php if (!empty($hasImages) || !empty($row1Images)): ?>
        <!-- Container Marquee dengan Gradien Mask Halus di Sisi Kiri & Kanan -->
        <div class="marquee-container relative overflow-hidden rounded-3xl border border-slate-100 bg-slate-50/50 py-6 shadow-inner dark:border-slate-700 dark:bg-slate-900/70">
            
            <div class="pointer-events-none absolute inset-y-0 left-0 z-20 w-12 bg-gradient-to-r from-slate-50 via-slate-50/80 to-transparent sm:w-24 dark:from-slate-900 dark:via-slate-900/80"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-20 w-12 bg-gradient-to-l from-slate-50 via-slate-50/80 to-transparent sm:w-24 dark:from-slate-900 dark:via-slate-900/80"></div>

            <!-- BARIS 1: BERJALAN KE KIRI -->
            <div class="flex overflow-hidden mb-6">
                <div class="animate-marquee-left flex gap-5">
                    <?php foreach ($row1Images as $img): ?>
                        <div class="gallery-card group relative w-72 sm:w-80 lg:w-[310px] h-48 sm:h-56 lg:h-60 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-[#fa3939]/80 cursor-pointer"
                             data-src="<?= e($img['src']) ?>"
                             data-title="Galeri Foto">
                            <img src="<?= e($img['src']) ?>" 
                                 alt="Galeri Foto" 
                                 loading="lazy" 
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- BARIS 2: BERJALAN KE KANAN -->
            <div class="flex overflow-hidden">
                <div class="animate-marquee-right flex gap-5">
                    <?php foreach ($row2Images as $img): ?>
                        <div class="gallery-card group relative w-72 sm:w-80 lg:w-[310px] h-48 sm:h-56 lg:h-60 shrink-0 overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-[#fa3939]/80 cursor-pointer"
                             data-src="<?= e($img['src']) ?>"
                             data-title="Galeri Foto">
                            <img src="<?= e($img['src']) ?>" 
                                 alt="Galeri Foto" 
                                 loading="lazy" 
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- TOMBOL TENGAH UNTUK MELIHAT KESELURUHAN GALERI -->
        <div class="mt-8 flex justify-center">
            <a href="<?= appUrl('public/galeri.php') ?>" 
               class="group inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-700 px-7 py-3.5 text-sm font-semibold text-white shadow-md shadow-emerald-500/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-500/30 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <span>Lihat Semua Galeri</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

    <?php else: ?>
        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm font-medium text-slate-500">
            Belum ada foto dalam galeri.
        </div>
    <?php endif; ?>
</section>

<!-- MODAL LIGHTBOX PRATINJAU GAMBAR BESAR -->
<div id="gallery-lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-md transition-all duration-300 opacity-0">
    <div class="relative max-w-4xl w-full bg-slate-900 rounded-3xl overflow-hidden border border-slate-800 shadow-2xl transform scale-95 transition-transform duration-300" id="lightbox-content">
        <button id="close-lightbox" type="button" class="absolute top-4 right-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-slate-950/60 text-white transition hover:bg-emerald-500 backdrop-blur-sm" aria-label="Tutup Pratinjau">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="max-h-[75vh] w-full overflow-hidden bg-black flex items-center justify-center">
            <img id="lightbox-img" src="" alt="" class="max-h-[75vh] w-full object-contain">
        </div>

        <div class="p-5 bg-slate-900 flex items-center justify-between border-t border-slate-800">
            <h4 id="lightbox-title" class="text-base font-bold text-white">Galeri Foto</h4>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. SCROLL PROGRESS BAR
    const progressBar = document.getElementById('scroll-progress');
    window.addEventListener('scroll', function() {
        const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        if (height > 0) {
            const scrolled = (winScroll / height) * 100;
            if (progressBar) progressBar.style.width = scrolled + '%';
        }
    }, { passive: true });

    // 2. TYPEWRITER EFFECT
    const titleEl = document.getElementById('typewriter-title');
    const taglineEl = document.getElementById('typewriter-tagline');
    const typewriterEl = document.getElementById('typewriter-text');

    function typeElement(element, speed = 30, keepCursorDelay = 0) {
        return new Promise((resolve) => {
            if (!element) return resolve();
            
            const fullText = element.getAttribute('data-text') || '';
            element.textContent = '';
            element.classList.add('typewriter-cursor');
            
            let charIndex = 0;
            function typeChar() {
                if (charIndex < fullText.length) {
                    element.textContent += fullText.charAt(charIndex);
                    charIndex++;
                    setTimeout(typeChar, speed);
                } else {
                    if (keepCursorDelay > 0) {
                        setTimeout(() => {
                            element.classList.remove('typewriter-cursor');
                            resolve();
                        }, keepCursorDelay);
                    } else {
                        element.classList.remove('typewriter-cursor');
                        resolve();
                    }
                }
            }
            typeChar();
        });
    }

    async function startTypingSequence() {
        if (titleEl) await typeElement(titleEl, 40);
        if (taglineEl) await typeElement(taglineEl, 25);
        if (typewriterEl) await typeElement(typewriterEl, 18, 1000);
    }
    startTypingSequence();

    // 3. SCROLL REVEAL OBSERVER
    const revealCards = document.querySelectorAll('.reveal-card');
    if ('IntersectionObserver' in window) {
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show-card');
                    cardObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        revealCards.forEach((card) => cardObserver.observe(card));
    } else {
        revealCards.forEach(card => card.classList.add('show-card'));
    }

    // 4. SPOTLIGHT & TILT EFEK
    const spotlightCards = document.querySelectorAll('.card-spotlight');
    spotlightCards.forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const maxTilt = 8;

            const rotateX = -((y - centerY) / centerY) * maxTilt;
            const rotateY = ((x - centerX) / centerX) * maxTilt;

            card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-6px)`;
            card.style.transition = 'transform 0.08s ease-out';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
            card.style.transition = 'transform 0.4s ease-out';
        });
    });

    const profileCarousel = document.getElementById('profile-carousel');
    if (profileCarousel) {
        profileCarousel.addEventListener('mousemove', (e) => {
            const rect = profileCarousel.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const maxTilt = 8;

            const rotateX = -((y - centerY) / centerY) * maxTilt;
            const rotateY = ((x - centerX) / centerX) * maxTilt;

            profileCarousel.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)`;
        });

        profileCarousel.addEventListener('mouseleave', () => {
            profileCarousel.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
        });
    }

    // 5. 3D COVERFLOW HERO CAROUSEL
    const carousel = document.getElementById('profile-carousel');
    if (carousel) {
        const track = carousel.querySelector('.carousel-track');
        if (track) {
            const slides = Array.from(track.querySelectorAll('.carousel-slide'));
            const nextButton = carousel.querySelector('[data-carousel-next]');
            const prevButton = carousel.querySelector('[data-carousel-prev]');
            
            if (slides.length > 0) {
                let currentIndex = 0;
                let autoSlideInterval = null;

                const updateCarousel = () => {
                    const total = slides.length;

                    slides.forEach((slide, i) => {
                        let diff = i - currentIndex;

                        if (total > 2) {
                            if (diff > total / 2) diff -= total;
                            if (diff < -total / 2) diff += total;
                        }

                        if (diff === 0) {
                            slide.style.transform = 'translateX(0%) scale(1) rotateY(0deg)';
                            slide.style.opacity = '1';
                            slide.style.filter = 'blur(0px)';
                            slide.style.zIndex = '30';
                            slide.style.pointerEvents = 'auto';
                        } else if (diff === -1 || (diff === total - 1 && total === 2)) {
                            slide.style.transform = 'translateX(-32%) scale(0.82) rotateY(25deg)';
                            slide.style.opacity = '0.35';
                            slide.style.filter = 'blur(3px)';
                            slide.style.zIndex = '20';
                            slide.style.pointerEvents = 'auto';
                        } else if (diff === 1 || (diff === -(total - 1) && total === 2)) {
                            slide.style.transform = 'translateX(32%) scale(0.82) rotateY(-25deg)';
                            slide.style.opacity = '0.35';
                            slide.style.filter = 'blur(3px)';
                            slide.style.zIndex = '20';
                            slide.style.pointerEvents = 'auto';
                        } else {
                            slide.style.transform = `translateX(${diff > 0 ? 50 : -50}%) scale(0.6) rotateY(${diff > 0 ? -35 : 35}deg)`;
                            slide.style.opacity = '0';
                            slide.style.filter = 'blur(8px)';
                            slide.style.zIndex = '10';
                            slide.style.pointerEvents = 'none';
                        }
                    });
                };

                const nextSlide = () => {
                    currentIndex = (currentIndex + 1) % slides.length;
                    updateCarousel();
                };

                const prevSlide = () => {
                    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                    updateCarousel();
                };

                const startAutoSlide = () => {
                    stopAutoSlide();
                    if (slides.length > 1) {
                        autoSlideInterval = setInterval(nextSlide, 3500);
                    }
                };

                const stopAutoSlide = () => {
                    if (autoSlideInterval) clearInterval(autoSlideInterval);
                };

                if (nextButton) {
                    nextButton.addEventListener('click', () => {
                        nextSlide();
                        startAutoSlide();
                    });
                }

                if (prevButton) {
                    prevButton.addEventListener('click', () => {
                        prevSlide();
                        startAutoSlide();
                    });
                }

                slides.forEach((slide, i) => {
                    slide.addEventListener('click', () => {
                        if (i !== currentIndex) {
                            currentIndex = i;
                            updateCarousel();
                            startAutoSlide();
                        }
                    });
                });

                let startX = 0;
                let isDragging = false;

                track.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    isDragging = true;
                    stopAutoSlide();
                }, { passive: true });

                track.addEventListener('touchend', (e) => {
                    if (!isDragging) return;
                    const endX = e.changedTouches[0].clientX;
                    const diffX = startX - endX;

                    if (Math.abs(diffX) > 40) {
                        if (diffX > 0) nextSlide();
                        else prevSlide();
                    }
                    isDragging = false;
                    startAutoSlide();
                });

                carousel.addEventListener('mouseenter', stopAutoSlide);
                carousel.addEventListener('mouseleave', startAutoSlide);

                updateCarousel();
                startAutoSlide();
            }
        }
    }

    // 6. LIGHTBOX MODAL UNTUK GALERI MARQUEE
    const galleryCards = document.querySelectorAll('.gallery-card');
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxContent = document.getElementById('lightbox-content');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const closeLightboxBtn = document.getElementById('close-lightbox');

    if (lightbox) {
        galleryCards.forEach(card => {
            card.addEventListener('click', () => {
                const src = card.getAttribute('data-src');
                const title = card.getAttribute('data-title');

                if (lightboxImg) lightboxImg.src = src;
                if (lightboxTitle) lightboxTitle.textContent = title;

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                
                setTimeout(() => {
                    lightbox.classList.remove('opacity-0');
                    lightbox.classList.add('opacity-100');
                    lightboxContent.classList.remove('scale-95');
                    lightboxContent.classList.add('scale-100');
                }, 10);
            });
        });

        const closeLightbox = () => {
            lightbox.classList.remove('opacity-100');
            lightbox.classList.add('opacity-0');
            lightboxContent.classList.remove('scale-100');
            lightboxContent.classList.add('scale-95');
            
            setTimeout(() => {
                lightbox.classList.remove('flex');
                lightbox.classList.add('hidden');
                if (lightboxImg) lightboxImg.src = '';
            }, 300);
        };

        if (closeLightboxBtn) closeLightboxBtn.addEventListener('click', closeLightbox);

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                closeLightbox();
            }
        });
    }

});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
