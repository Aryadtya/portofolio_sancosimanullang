<?php

declare(strict_types=1);

$contact = fetchContactInfo();
$socials = array_merge(defaultSocialLinks(), json_decode((string) ($contact['link_sosial'] ?? '{}'), true) ?: []);
$platforms = socialPlatforms();

// Format nomor WhatsApp dinamis dari database
$rawWa = $contact['whatsapp'] ?? $contact['no_hp'] ?? '081376502229';
$waNumber = preg_replace('/[^0-9]/', '', (string)$rawWa);
if (str_starts_with($waNumber, '0')) {
    $waNumber = '62' . substr($waNumber, 1);
}
?>

<!-- FOOTER UTAMA -->
<footer class="relative mt-24 border-t border-slate-800/80 bg-slate-950 text-slate-300 transition-colors duration-300">

    <!-- Background Ambient Glow Halus -->
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 flex justify-center overflow-hidden">
        <div class="h-44 w-[600px] bg-gradient-to-r from-emerald-500/10 via-teal-500/10 to-indigo-500/10 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 pt-12 pb-8 sm:px-6 lg:px-8">

        <!-- 1. BANNER CTA TOP (MINI CARD GLASSMORPHISM) -->
        <div class="relative overflow-hidden rounded-3xl border border-slate-800/80 bg-gradient-to-br from-slate-900/90 via-slate-900/50 to-slate-950 p-6 sm:p-8 shadow-2xl backdrop-blur-xl mb-12">
            <div class="absolute -right-10 -bottom-10 h-40 w-40 rounded-full bg-emerald-500/10 blur-2xl"></div>
            <div class="relative z-10 flex flex-col items-center justify-between gap-6 text-center lg:flex-row lg:text-left">
                <div class="max-w-xl space-y-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-bold text-emerald-400 border border-emerald-500/20">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Terbuka untuk Kolaborasi & Konsultasi
                    </span>
                    <h3 class="text-xl font-extrabold text-white sm:text-2xl tracking-tight">
                        Punya Pertanyaan atau Ingin Bekerja Sama?
                    </h3>
                    <p class="text-sm text-slate-400">
                        Silakan hubungi saya langsung melalui WhatsApp atau telusuri karya dan publikasi terbaru saya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 w-full lg:w-auto">
                    <a href="<?= appUrl('public/kontak.php') ?>"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 px-6 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:shadow-emerald-500/30 active:scale-95">
                        <iconify-icon icon="ri:mail-send-line" class="text-lg"></iconify-icon>
                        <span>Kirim Pesan</span>
                    </a>
                    <a href="<?= appUrl('public/publikasi.php') ?>"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-slate-700 bg-slate-800/60 px-6 text-sm font-semibold text-slate-200 transition-all duration-300 hover:border-slate-500 hover:bg-slate-700 hover:text-white active:scale-95">
                        <iconify-icon icon="ri:book-open-line" class="text-lg"></iconify-icon>
                        <span>Lihat Karya</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. GRID KONTEN FOOTER (4 KOLOM) -->
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8 pb-12 border-b border-slate-800/80">

            <!-- Kolom 1: Profil & Social Media (lg:col-span-4) -->
            <div class="space-y-4 lg:col-span-4">
                <h3 class="text-lg font-bold text-white tracking-wide">
                    <?= e($contact['email'] ?? 'sancosimanullang.com') ?>
                </h3>
                <p class="text-sm leading-relaxed text-slate-400 max-w-sm">
                    <?= e($contact['alamat'] ?? 'Gorontalo, Indonesia') ?>
                </p>

                <!-- Social Media Links (Dinamis dari PHP) -->
                <div class="pt-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-3">Temui Saya</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <?php foreach ($platforms as $key => $platform): ?>
                            <?php if (trim((string) ($socials[$key] ?? '')) !== ''): ?>
                                <a href="<?= e($socials[$key]) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?= e($platform['label']) ?>"
                                    title="<?= e($platform['label']) ?>"
                                    class="group inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-800 bg-slate-900/80 text-slate-400 transition duration-300 hover:-translate-y-1 hover:border-emerald-500/50 hover:bg-slate-800 hover:text-white hover:shadow-lg hover:shadow-emerald-500/10">
                                    <iconify-icon icon="<?= e($platform['icon']) ?>" width="20" height="20" style="color:<?= e($platform['color']) ?>"></iconify-icon>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Utama (lg:col-span-3) -->
            <div class="space-y-4 lg:col-span-3">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white border-l-2 border-emerald-500 pl-2.5">
                    Navigasi Utama
                </h4>
                <ul class="space-y-2.5 text-sm font-medium text-slate-400">
                    <li>
                        <a href="<?= appUrl('public/index.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= appUrl('public/biodata.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <span>Biodata</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= appUrl('public/tentang.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <span>Tentang Saya</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= appUrl('public/kontak.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <span>Hubungi Saya</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Informasi & Konten (lg:col-span-3) -->
            <div class="space-y-4 lg:col-span-3">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white border-l-2 border-emerald-500 pl-2.5">
                    Menu & Informasi
                </h4>
                <ul class="space-y-2.5 text-sm font-medium text-slate-400">
                    <li>
                        <a href="<?= appUrl('public/publikasi.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <iconify-icon icon="ri:file-list-3-line" class="text-slate-500"></iconify-icon>
                            <span>Publikasi</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= appUrl('public/galeri.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <iconify-icon icon="ri:gallery-line" class="text-slate-500"></iconify-icon>
                            <span>Galeri</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= appUrl('public/berita.php') ?>" class="inline-flex items-center gap-2 transition-all duration-200 hover:text-emerald-400 hover:translate-x-1">
                            <iconify-icon icon="ri:newspaper-line" class="text-slate-500"></iconify-icon>
                            <span>Berita & Artikel</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak Cepat (lg:col-span-2) -->
            <div class="space-y-4 lg:col-span-2">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white border-l-2 border-emerald-500 pl-2.5">
                    Kontak Cepat
                </h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <?php if (!empty($contact['email'])): ?>
                        <li class="flex items-center gap-2">
                            <iconify-icon icon="ri:mail-line" class="text-emerald-400 shrink-0"></iconify-icon>

                            <!-- Membuka halaman tulis pesan Gmail langsung di tab baru -->
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= urlencode($contact['email']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="hover:text-white transition-colors truncate">
                                <?= e($contact['email']) ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($rawWa)): ?>
                        <li class="flex items-center gap-2">
                            <iconify-icon icon="ic:baseline-whatsapp" class="text-emerald-400 shrink-0"></iconify-icon>
                            <a href="https://wa.me/<?= $waNumber ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">
                                <?= e($rawWa) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>

        <!-- 3. BOTTOM FOOTER BAR (COPYRIGHT & SYSTEM STATUS) -->
        <div class="pt-8 flex flex-col items-center justify-between gap-4 sm:flex-row text-xs text-slate-400">

            <!-- System Status Indicator -->
            <div class="flex items-center gap-2 rounded-full border border-slate-800 bg-slate-900/60 px-3 py-1">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                </span>
                <span class="font-medium text-slate-300">Sistem Portal Aktif</span>
            </div>

            <!-- Copyright Text -->
            <p class="text-center sm:text-left">
                &copy; <?= date('Y') ?> <span class="font-bold text-white">SancoSimanullang</span>. All rights reserved.
            </p>

            <!-- Admin Link / Legal -->
            <div class="flex items-center gap-4">
                <a href="<?= appUrl('admin/login.php') ?>" class="transition-colors hover:text-emerald-400">
                    Portal Admin
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- =========================================================
         FLOATING WIDGETS (WHATSAPP & BACK TO TOP)
         ========================================================= -->
<div id="wa-widget-container" class="fixed bottom-6 right-6 z-50 flex flex-col items-end transition-all duration-300">

    <!-- Pop-up Kartu Chat -->
    <div id="wa-chat-box" class="hidden mb-4 w-80 sm:w-96 rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden transition-all duration-300 transform scale-95 opacity-0 dark:bg-slate-900 dark:border-slate-800">
        <!-- Header Chat -->
        <div class="bg-gradient-to-r from-emerald-600 to-teal-700 p-4 text-white flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="relative flex h-10 w-10 items-center justify-center rounded-full bg-white text-emerald-600 font-bold text-lg shadow">
                    <span>P</span>
                    <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-green-400 border-2 border-white"></span>
                </div>
                <div>
                    <h4 class="text-sm font-bold leading-tight">Sanco Simanullang</h4>
                    <p class="text-[11px] text-emerald-100 flex items-center gap-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        Online | Membalas dalam beberapa menit
                    </p>
                </div>
            </div>
            <button id="wa-close-btn" type="button" class="text-white/80 hover:text-white transition p-1 rounded-lg hover:bg-white/10" aria-label="Tutup Chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Body Chat (Bubble Pesan) -->
        <div class="p-4 bg-slate-50 dark:bg-slate-950 space-y-3 max-h-72 overflow-y-auto text-xs">
            <div class="flex justify-center">
                <span class="bg-slate-200/70 text-slate-600 text-[10px] px-2.5 py-1 rounded-full font-medium dark:bg-slate-800 dark:text-slate-400">
                    Hari ini
                </span>
            </div>

            <!-- Bubble Pesan Masuk -->
            <div class="flex items-start gap-2 max-w-[88%]">
                <div class="bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 dark:border-slate-700 space-y-1">
                    <p class="leading-relaxed">Halo! 👋 Selamat datang di website saya. Ada yang bisa saya bantu?</p>
                    <span class="block text-[9px] text-slate-400 text-right" id="wa-time-stamp">12:00</span>
                </div>
            </div>
        </div>

        <!-- Footer Chat (Input & Tombol Kirim) -->
        <div class="p-3 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 space-y-2">
            <div class="relative">
                <input id="wa-message-input" type="text" placeholder="Ketik pesan Anda di sini..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-emerald-500 dark:bg-slate-800 dark:border-slate-700 dark:text-white dark:placeholder-slate-400">
            </div>
            <button id="wa-send-btn" type="button" class="w-full flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#20bd5a] text-white font-semibold py-2.5 px-4 rounded-xl text-xs shadow-md transition active:scale-[0.98]">
                <iconify-icon icon="ic:baseline-whatsapp" width="18" height="18"></iconify-icon>
                <span>Hubungi melalui WhatsApp</span>
            </button>
        </div>
    </div>

    <!-- Group Tombol Melayang (Back to Top + WhatsApp Toggle) -->
    <div class="flex items-center gap-3">

        <!-- Tombol Back To Top -->
        <button id="back-to-top" type="button"
            class="hidden h-12 w-12 items-center justify-center rounded-full border border-slate-700 bg-slate-900/90 text-slate-300 shadow-xl backdrop-blur-md transition-all duration-300 hover:scale-110 hover:border-emerald-500 hover:bg-emerald-500 hover:text-white active:scale-95"
            aria-label="Kembali ke atas" title="Kembali ke atas">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>

        <!-- Tombol Gelembung WhatsApp Melayang -->
        <button id="wa-toggle-btn" type="button" class="relative group flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95" aria-label="Chat WhatsApp">
            <!-- Indikator Notifikasi Merah -->
            <span class="absolute top-0 right-0 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white dark:border-slate-900"></span>
            </span>

            <!-- Ikon WhatsApp -->
            <iconify-icon icon="ic:baseline-whatsapp" width="32" height="32"></iconify-icon>
        </button>
    </div>
</div>

<!-- Script Engine WhatsApp Widget & Back to Top -->
<script>
    (() => {
        const waNumber = '<?= $waNumber ?>';
        const widgetContainer = document.getElementById('wa-widget-container');
        const toggleBtn = document.getElementById('wa-toggle-btn');
        const closeBtn = document.getElementById('wa-close-btn');
        const chatBox = document.getElementById('wa-chat-box');
        const sendBtn = document.getElementById('wa-send-btn');
        const inputMsg = document.getElementById('wa-message-input');
        const timeStamp = document.getElementById('wa-time-stamp');
        const backToTopBtn = document.getElementById('back-to-top');

        // Format Jam Otomatis
        if (timeStamp) {
            const now = new Date();
            timeStamp.textContent = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Buka & Tutup Chat Pop-up
        const openChat = () => {
            chatBox.classList.remove('hidden');
            setTimeout(() => {
                chatBox.classList.remove('scale-95', 'opacity-0');
                chatBox.classList.add('scale-100', 'opacity-100');
            }, 10);
        };

        const closeChat = () => {
            chatBox.classList.remove('scale-100', 'opacity-100');
            chatBox.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                chatBox.classList.add('hidden');
            }, 300);
        };

        toggleBtn.addEventListener('click', () => {
            if (chatBox.classList.contains('hidden')) {
                openChat();
            } else {
                closeChat();
            }
        });

        closeBtn.addEventListener('click', closeChat);

        // Fungsi Kirim Langsung ke WhatsApp
        const sendToWA = () => {
            const userText = inputMsg.value.trim();
            const defaultText = 'Halo, saya tertarik berkonsultasi / bertanya melalui website portofolio Anda.';
            const textToSend = userText !== '' ? userText : defaultText;

            const encodedText = encodeURIComponent(textToSend);
            window.open(`https://wa.me/${waNumber}?text=${encodedText}`, '_blank');
        };

        sendBtn.addEventListener('click', sendToWA);
        inputMsg.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendToWA();
            }
        });

        // Back to Top functionality
        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Scroll Handler (Tampilkan/Sembunyikan Widget & Back To Top)
        let lastScrollY = window.scrollY;
        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;

            // Kontrol Tombol Back to Top
            if (backToTopBtn) {
                if (currentScrollY > 300) {
                    backToTopBtn.classList.remove('hidden');
                    backToTopBtn.classList.add('flex');
                } else {
                    backToTopBtn.classList.add('hidden');
                    backToTopBtn.classList.remove('flex');
                }
            }

            // Otomatis Sembunyi saat Scroll ke Bawah (Mencegah menimpa konten)
            if (currentScrollY > lastScrollY && currentScrollY > 250) {
                widgetContainer.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
                closeChat();
            } else {
                widgetContainer.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
            }
            lastScrollY = currentScrollY;
        }, {
            passive: true
        });
    })();
</script>
</body>

</html>