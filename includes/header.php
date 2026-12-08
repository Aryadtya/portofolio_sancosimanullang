<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$flash = getFlash();
$home = fetchHomeSettings();$contact = fetchContactInfo();

$navItems = [
    ['label' => 'Home', 'url' => appUrl('public/index.php')],
    ['label' => 'Biodata', 'url' => appUrl('public/biodata.php')],
    ['label' => 'Yayasan', 'url' => appUrl('public/yayasan.php')],
    ['label' => 'Publikasi', 'url' => appUrl('public/publikasi.php')],
    ['label' => 'Berita', 'url' => appUrl('public/berita.php')],
    ['label' => 'Galeri', 'url' => appUrl('public/galeri.php')],
    ['label' => 'Kontak', 'url' => appUrl('public/kontak.php')],
];

// Deteksi Halaman Aktif untuk Highlight Menu Navigasi
$currentScript = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($home['judul_utama'] ?? 'PortofolioHub') ?></title>
    <meta name="description" content="<?= e($home['ringkasan'] ?? '') ?>">
    
    <!-- External Scripts & Frameworks -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>

    <!-- Script Anti-Flicker Mode Gelap -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: '#10b981',
                        dark: '#0f172a',
                        light: '#fafafa'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        :root {
            --accent: #047857;
            --accent-strong: #065f46;
            --accent-soft: #ecfdf5;
            --accent-glow: rgba(16, 185, 129, 0.22);
        }
        .dark {
            --accent: #6ee7b7;
            --accent-strong: #34d399;
            --accent-soft: rgba(16, 185, 129, 0.16);
            --accent-glow: rgba(52, 211, 153, 0.24);
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Keep legacy page classes aligned with the shared emerald theme. */
        [class*="[#fa3939]"], [class*="red-"] , [class*="rose-"] { --tw-ring-color: #10b981 !important; }
        [class*="bg-[#fa3939]"] { background-color: #10b981 !important; }
        [class*="text-[#fa3939]"] { color: var(--accent) !important; }
        [class*="border-[#fa3939]"] { border-color: #10b981 !important; }
        [class*="from-[#fa3939]"] { --tw-gradient-from: #10b981 var(--tw-gradient-from-position) !important; }
        [class*="to-[#d92323]"], [class*="to-[#e62f2f]"], [class*="to-[#e02e2e]"], [class*="to-[#e92f2f]"] { --tw-gradient-to: #047857 var(--tw-gradient-to-position) !important; }
        [class*="bg-red-50"], [class*="bg-rose-50"] { background-color: #ecfdf5 !important; }
        [class*="bg-red-100"], [class*="bg-rose-100"] { background-color: #d1fae5 !important; }
        [class*="bg-red-400"], [class*="bg-rose-400"] { background-color: #34d399 !important; }
        [class*="bg-red-500"], [class*="bg-rose-500"] { background-color: #10b981 !important; }
        [class*="bg-red-600"], [class*="bg-rose-600"] { background-color: #059669 !important; }
        [class*="text-red-"], [class*="text-rose-"] { color: var(--accent) !important; }
        [class*="border-red-"], [class*="border-rose-"] { border-color: #a7f3d0 !important; }
        .dark [class*="bg-red-50"], .dark [class*="bg-rose-50"] { background-color: var(--accent-soft) !important; }
        .dark [class*="text-red-"], .dark [class*="text-rose-"], .dark [class*="text-[#fa3939]"] { color: #6ee7b7 !important; }
        .dark [class*="border-red-"], .dark [class*="border-rose-"] { border-color: rgba(52, 211, 153, 0.35) !important; }

        .brand-accent { color: var(--accent); }
        .brand-glow { box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.12), 0 10px 28px var(--accent-glow); }
        .blur-3xl { opacity: 0.45; }
        .animate-ping { opacity: 0.45 !important; }
        .dark [class*="bg-white"] { background-color: #0f172a !important; }
        .dark [class*="bg-slate-50"] { background-color: #1e293b !important; }
        .dark [class*="bg-slate-100"] { background-color: #334155 !important; }
        .dark [class*="text-slate-900"] { color: #f8fafc !important; }
        .dark [class*="text-slate-800"] { color: #e2e8f0 !important; }
        .dark [class*="text-slate-700"], .dark [class*="text-slate-600"] { color: #cbd5e1 !important; }
        .dark [class*="border-slate-100"] { border-color: #1e293b !important; }
        .dark [class*="border-slate-200"], .dark [class*="border-slate-300"] { border-color: #334155 !important; }
        [class*="bg-emerald-500"]:has(svg) svg,
        [class*="bg-emerald-600"]:has(svg) svg,
        [class*="bg-emerald-700"]:has(svg) svg,
        [class*="bg-gradient"]:has(svg) svg { color: #fff !important; }
        
        .scroll-reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s ease; }
        .scroll-reveal.is-visible { opacity: 1; transform: translateY(0); }

        /* =========================================================
           HILANGKAN BANNER & NOTIFIKASI GOOGLE TRANSLATE TOTAL
           ========================================================= */
        .goog-te-banner-frame,
        .goog-te-banner-frame.skiptranslate,
        iframe.goog-te-banner-frame,
        iframe[id^=":"][src*="translate"],
        iframe[id*=":"][src*="translate"],
        .VIpgJd-yA0eb5-r421-b300,
        .VIpgJd-Z31Spd,
        #goog-gt-tt,
        .goog-te-balloon-frame,
        .goog-tooltip,
        .goog-tooltip:hover {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            height: 0 !important;
            width: 0 !important;
            pointer-events: none !important;
        }

        html, body {
            top: 0px !important;
            position: static !important;
            margin-top: 0px !important;
        }

        font {
            background-color: transparent !important;
            box-shadow: none !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
        #google_translate_element {
            display: none !important;
        }
    </style>
</head>
<body class="bg-[#fafafa] text-slate-800 antialiased transition-colors duration-300 dark:bg-[#0f172a] dark:text-slate-100 flex flex-col min-h-screen">
    
    <!-- Element Google Translate Tersembunyi -->
    <div id="google_translate_element"></div>

    <!-- 1. Scroll Progress Bar -->
    <div id="scroll-progress" class="fixed top-0 left-0 h-[3px] bg-emerald-500 z-[100] transition-all duration-75 ease-out shadow-[0_0_10px_rgba(16,185,129,0.9)]" style="width: 0%;"></div>

    <!-- 2. Header Container Melayang (Floating Oval Wrapper) -->
    <header id="main-header" class="sticky top-3 sm:top-4 z-50 w-full px-3 sm:px-6 lg:px-8 transition-all duration-300">
        
        <!-- INNER CONTAINER: OVAL / PILL MELAYANG -->
        <nav class="mx-auto flex max-w-7xl items-center justify-between rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-2.5 shadow-lg shadow-slate-900/5 backdrop-blur-xl transition-all duration-300 dark:border-slate-800/80 dark:bg-slate-900/90 dark:shadow-black/30 sm:px-6 sm:py-3">
            
            <!-- Logo & Brand Title -->
            <a href="<?= appUrl('public/index.php') ?>" class="group flex items-center gap-3 transition-transform duration-300 hover:scale-[1.02] pl-1">
                <div class="brand-glow relative flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-700 text-lg font-black text-white transition-all duration-300 group-hover:shadow-xl group-hover:shadow-emerald-500/30 sm:h-11 sm:w-11">
                    P
                    <span class="absolute -right-0.5 -top-0.5 flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="brand-accent text-base font-extrabold tracking-tight text-slate-900 transition-colors duration-200 dark:text-white sm:text-lg">
                        <?= e($home['judul_utama'] ?? 'PortofolioHub') ?>
                    </span>
                    <span class="hidden sm:block text-[11px] font-semibold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                        Official Website
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Menu (Font Size: text-sm -> 14px) -->
            <div class="hidden items-center gap-1 lg:flex rounded-full border border-slate-200/70 bg-slate-100/70 px-3 py-1.5 backdrop-blur-md dark:border-slate-700/60 dark:bg-slate-800/60">
                <?php foreach ($navItems as $navItem): ?>
                    <?php 
                        $itemScript = basename(parse_url($navItem['url'], PHP_URL_PATH) ?? '');$isActive = ($currentScript ===$itemScript);
                    ?>
                    <a href="<?= e($navItem['url']) ?>" 
                       class="relative rounded-full px-4 py-2 text-sm font-semibold transition-all duration-200 <?= $isActive ? 'bg-white text-emerald-700 shadow-sm dark:bg-slate-900 dark:text-emerald-300' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' ?>">
                        <?= e($navItem['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Area Control Header (Language, Theme, Admin, & Mobile Toggle) -->
            <div class="flex items-center gap-2 sm:gap-2.5 pr-1">
                
                <!-- 1. Tombol Switcher Bahasa (Font Size: text-sm) -->
                <button id="lang-toggle" type="button" 
                        class="flex h-9 sm:h-10 items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 text-sm font-bold text-slate-700 shadow-sm transition-all hover:border-slate-300 hover:bg-slate-50 active:scale-95 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700" 
                        title="Ganti Bahasa / Switch Language" aria-label="Ganti Bahasa">
                    <span id="lang-id-wrapper" class="flex items-center gap-1.5">
                        <iconify-icon icon="circle-flags:id" class="text-lg"></iconify-icon>
                        <span class="tracking-wide text-xs sm:text-sm">ID</span>
                    </span>
                    <span id="lang-en-wrapper" class="hidden items-center gap-1.5">
                        <iconify-icon icon="circle-flags:uk" class="text-lg"></iconify-icon>
                        <span class="tracking-wide text-xs sm:text-sm">EN</span>
                    </span>
                </button>

                <!-- 2. Tombol Dark / Light Mode -->
                <button id="theme-toggle" type="button" 
                        class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full border border-slate-200/80 bg-white text-slate-700 shadow-sm transition-all hover:border-slate-300 hover:bg-slate-50 active:scale-95 dark:border-slate-800 dark:bg-slate-800 dark:text-amber-400 dark:hover:bg-slate-700" 
                        title="Ubah Mode Tampilan" aria-label="Ubah Mode Tampilan">
                    <svg id="theme-toggle-sun" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="theme-toggle-moon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- 3. Tombol Login Admin (Font Size: text-sm) -->
                <a href="<?= appUrl('admin/login.php') ?>" 
                   class="group relative inline-flex h-9 sm:h-10 items-center justify-center overflow-hidden rounded-full bg-gradient-to-r from-emerald-500 to-teal-700 px-4 text-sm font-bold text-white shadow-sm transition-all duration-300 hover:shadow-md hover:shadow-emerald-500/30 active:scale-95" 
                   title="Login Admin" aria-label="Login Admin">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <span class="hidden sm:inline">Admin</span>
                    </span>
                </a>

                <!-- 4. Tombol Mobile Menu Hamburger -->
                <button id="mobile-menu-button" type="button" 
                        class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full border border-slate-200/80 bg-white text-slate-700 transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200 lg:hidden" 
                        aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu">
                    <svg id="hamburger-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Floating Mobile Menu Drawer (Font Size: text-base) -->
        <div id="mobile-menu" class="hidden mt-2 mx-auto max-w-7xl rounded-3xl border border-slate-200/80 bg-white/95 p-3.5 shadow-2xl backdrop-blur-2xl transition-all duration-300 dark:border-slate-800/80 dark:bg-slate-900/95 lg:hidden">
            <div class="space-y-1">
                <?php foreach ($navItems as $navItem): ?>
                    <?php 
                        $itemScript = basename(parse_url($navItem['url'], PHP_URL_PATH) ?? '');$isActive = ($currentScript ===$itemScript);
                    ?>
                    <a href="<?= e($navItem['url']) ?>" 
                       class="mobile-menu-link flex items-center justify-between rounded-2xl px-4 py-3 text-base font-semibold transition-all duration-200 <?= $isActive ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800/60' ?>">
                        <span><?= e($navItem['label']) ?></span>
                        <?php if ($isActive): ?>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                        <?php else: ?>
                            <span class="text-sm text-slate-400">→</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- Skrip Engine Header (Dark Mode, Translate, Scroll Progress, & Mobile Toggle) -->
    <script>
        // --- 1. SCROLL PROGRESS BAR ---
        (() => {
            const progressBar = document.getElementById('scroll-progress');

            window.addEventListener('scroll', () => {
                const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                
                if (height > 0 && progressBar) {
                    const scrolled = (winScroll / height) * 100;
                    progressBar.style.width = scrolled + '%';
                }
            }, { passive: true });
        })();

        // --- 2. DARK / LIGHT MODE ENGINE ---
        (() => {
            const themeToggleBtn = document.getElementById('theme-toggle');
            const sunIcon = document.getElementById('theme-toggle-sun');
            const moonIcon = document.getElementById('theme-toggle-moon');

            const updateThemeUI = () => {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                } else {
                    sunIcon.classList.add('hidden');
                    moonIcon.classList.remove('hidden');
                }
            };

            updateThemeUI();

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    updateThemeUI();
                });
            }
        })();

        // --- 3. GOOGLE TRANSLATE ENGINE & AUTO-HIDE BANNER ---
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'id,en',
                autoDisplay: false
            }, 'google_translate_element');
        }

        (() => {
            const killGoogleBanner = () => {
                document.body.style.top = '0px';
                document.body.style.position = 'static';
                
                const iframes = document.querySelectorAll('iframe.goog-te-banner-frame, iframe[id^=":"]');
                iframes.forEach(iframe => {
                    iframe.style.display = 'none';
                    iframe.style.visibility = 'hidden';
                });
            };

            const observer = new MutationObserver(() => {
                killGoogleBanner();
            });

            observer.observe(document.body, { attributes: true, attributeFilter: ['style', 'class'] });

            const langToggleBtn = document.getElementById('lang-toggle');
            const langIdWrapper = document.getElementById('lang-id-wrapper');
            const langEnWrapper = document.getElementById('lang-en-wrapper');

            const getCookie = (name) => {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) return parts.pop().split(';').shift();
                return '';
            };

            const setTranslateCookie = (lang) => {
                const domain = window.location.hostname;
                document.cookie = `googtrans=/id/${lang}; path=/; domain=${domain}`;
                document.cookie = `googtrans=/id/${lang}; path=/`;
            };

            const updateLanguageUI = () => {
                const googtrans = getCookie('googtrans');
                const isEn = googtrans.endsWith('/en');

                if (isEn) {
                    langIdWrapper.classList.add('hidden');
                    langIdWrapper.classList.remove('flex');
                    langEnWrapper.classList.remove('hidden');
                    langEnWrapper.classList.add('flex');
                } else {
                    langIdWrapper.classList.remove('hidden');
                    langIdWrapper.classList.add('flex');
                    langEnWrapper.classList.add('hidden');
                    langEnWrapper.classList.remove('flex');
                }
            };

            if (langToggleBtn) {
                langToggleBtn.addEventListener('click', () => {
                    const googtrans = getCookie('googtrans');
                    const isEn = googtrans.endsWith('/en');
                    const targetLang = isEn ? 'id' : 'en';

                    setTranslateCookie(targetLang);
                    location.reload();
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                updateLanguageUI();
                killGoogleBanner();
            });
        })();

        // --- 4. MOBILE MENU & SCROLL REVEAL ---
        (() => {
            const button = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            if (!button || !menu) return;

            const closeMenu = () => {
                menu.classList.add('hidden');
                if (hamburgerIcon && closeIcon) {
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                }
                button.setAttribute('aria-expanded', 'false');
                button.setAttribute('aria-label', 'Buka menu');
            };

            button.addEventListener('click', () => {
                const isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden', isOpen);
                
                if (hamburgerIcon && closeIcon) {
                    hamburgerIcon.classList.toggle('hidden', !isOpen);
                    closeIcon.classList.toggle('hidden', isOpen);
                }

                button.setAttribute('aria-expanded', String(!isOpen));
                button.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
            });

            menu.querySelectorAll('.mobile-menu-link').forEach((link) => {
                link.addEventListener('click', closeMenu);
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) closeMenu();
            });
        })();

        // Intersection Observer untuk Scroll Reveal Global
        document.querySelectorAll('main > section, main > article, main > div').forEach((element) => element.classList.add('scroll-reveal'));
        const revealObserver = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); revealObserver.unobserve(entry.target); } }), { threshold: 0.12 });
        document.querySelectorAll('.scroll-reveal').forEach((element) => revealObserver.observe(element));
    </script>

    <!-- Google Translate Script Library -->
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <?php if ($flash): ?>
        <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-<?= $flash['type'] === 'success' ? 'green' : ($flash['type'] === 'error' ? 'red' : 'blue') ?>-200 bg-<?= $flash['type'] === 'success' ? 'green' : ($flash['type'] === 'error' ? 'red' : 'blue') ?>-50/80 px-4 py-3 text-sm font-medium text-<?= $flash['type'] === 'success' ? 'green' : ($flash['type'] === 'error' ? 'red' : 'blue') ?>-700 shadow-sm backdrop-blur-md">
                <?= e($flash['message']) ?>
            </div>
        </div>
    <?php endif; ?>