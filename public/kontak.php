<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$contact = fetchContactInfo();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validateKontakForm($_POST);
    $errors = $result['errors'];

    if (!$errors) {
        $db = db();
        if ($db) {
            $stmt = $db->prepare('INSERT INTO pesan_masuk (nama, email, subjek, pesan, status) VALUES (:nama, :email, :subjek, :pesan, :status)');
            $stmt->execute([
                ':nama' => $result['data']['nama'],
                ':email' => $result['data']['email'],
                ':subjek' => $result['data']['subjek'],
                ':pesan' => $result['data']['pesan'],
                ':status' => 'belum_dibaca',
            ]);
            $success = true;
        } else {
            $errors[] = 'Database belum tersedia, pesan tidak dapat dikirim.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
    <!-- Header Section (Format Kompak Sesuai Versi Pertama) -->
    <div class="mb-12 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#fa3939]">Kontak</p>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
            Hubungi Saya
        </h1>
        <p class="mt-3 text-base text-slate-600 sm:text-lg">
            Punya ide proyek, pertanyaan, atau ingin berkolaborasi? Jangan ragu untuk mengirimkan pesan.
        </p>
    </div>

    <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
        <!-- Info Kontak Section (5 cols) -->
        <section class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xl shadow-slate-200/40 lg:col-span-5">
            <div>
                <!-- Availability Status Badge -->
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200/60 mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Terbuka untuk Freelance & Kolaborasi
                </div>

                <h2 class="text-2xl font-bold text-slate-900">Informasi Kontak</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Silakan hubungi melalui salah satu saluran di bawah ini atau isi formulir di samping.
                </p>

                <!-- Contact Items -->
                <div class="mt-8 space-y-4">
                   <!-- Email Card -->
<a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= urlencode($contact['email'] ?? 'sanco@example.com') ?>" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50/50 p-4 transition-all duration-200 hover:border-[#fa3939]/30 hover:bg-white hover:shadow-md">
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#fa3939]/10 text-[#fa3939] transition-transform duration-200 group-hover:scale-110">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
    </div>
    <div class="overflow-hidden">
        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Email</p>
        <p class="mt-0.5 text-sm font-semibold text-slate-800 group-hover:text-[#fa3939] truncate">
            <?= e($contact['email'] ?? 'sanco@example.com') ?>
        </p>
    </div>
</a>

                    <!-- Phone Card -->
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $contact['telepon'] ?? '') ?>" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50/50 p-4 transition-all duration-200 hover:border-[#fa3939]/30 hover:bg-white hover:shadow-md">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#fa3939]/10 text-[#fa3939] transition-transform duration-200 group-hover:scale-110">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Telepon / WhatsApp</p>
                            <p class="mt-0.5 text-sm font-semibold text-slate-800 group-hover:text-[#fa3939]">
                                <?= e($contact['telepon'] ?? '+62 812-xxxx-xxxx') ?>
                            </p>
                        </div>
                    </a>

                    <!-- Address Card -->
                    <div class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50/50 p-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#fa3939]/10 text-[#fa3939]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Alamat</p>
                            <p class="mt-0.5 text-sm font-semibold text-slate-800">
                                <?= e($contact['alamat'] ?? 'Indonesia') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form Pesan Section (7 cols) -->
        <section class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-xl shadow-slate-200/40 lg:col-span-7">
            <h2 class="text-2xl font-bold text-slate-900">Kirim Pesan</h2>
            <p class="mt-2 text-sm text-slate-600">
                Isi formulir berikut dan pesan Anda akan terhubung langsung ke sistem admin saya.
            </p>

            <!-- Success Alert -->
            <?php if ($success): ?>
                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm">
                        <p class="font-bold">Pesan Terkirim!</p>
                        <p class="mt-0.5">Terima kasih telah menghubungi saya. Saya akan merespon pesan Anda secepatnya.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Error Alert -->
            <?php if (!empty($errors)): ?>
                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                    <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm">
                        <p class="font-bold">Gagal Mengirim Pesan:</p>
                        <ul class="mt-1 list-disc pl-4 space-y-0.5">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" class="mt-6 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <!-- Input Nama -->
                    <div>
                        <label for="nama" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Nama Lengkap <span class="text-[#fa3939]">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nama" 
                            name="nama" 
                            value="<?= e($_POST['nama'] ?? '') ?>" 
                            placeholder="John Doe" 
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 transition duration-200 focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                            required
                        >
                    </div>

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            Alamat Email <span class="text-[#fa3939]">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?= e($_POST['email'] ?? '') ?>" 
                            placeholder="nama@email.com" 
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 transition duration-200 focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                            required
                        >
                    </div>
                </div>

                <!-- Input Subjek -->
                <div>
                    <label for="subjek" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Subjek Pesan <span class="text-[#fa3939]">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="subjek" 
                        name="subjek" 
                        value="<?= e($_POST['subjek'] ?? '') ?>" 
                        placeholder="Contoh: Penawaran Proyek / Pertanyaan" 
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 transition duration-200 focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                        required
                    >
                </div>

                <!-- Input Pesan -->
                <div>
                    <label for="pesan" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-700">
                        Isi Pesan <span class="text-[#fa3939]">*</span>
                    </label>
                    <textarea 
                        id="pesan" 
                        name="pesan" 
                        rows="5" 
                        placeholder="Tuliskan detail pesan Anda di sini..." 
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 placeholder-slate-400 transition duration-200 focus:border-[#fa3939] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#fa3939]/10" 
                        required
                    ><?= e($_POST['pesan'] ?? '') ?></textarea>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="group inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-700 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-500/30 active:scale-[0.99] sm:w-auto"
                >
                    <span>Kirim Pesan</span>
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>