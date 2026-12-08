<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth_check.php';

$currentPage = 'dashboard';$stats = [
    'berita' => 0,
    'publikasi' => 0,
    'pesan' => 0,
    'views' => 0,
    'sertifikat' => 0,
    'users' => 0,
];

$db = db();
if ($db) {
    $stats['berita'] = (int)$db->query('SELECT COUNT(*) FROM berita')->fetchColumn();
    $stats['publikasi'] = (int)$db->query('SELECT COUNT(*) FROM publikasi')->fetchColumn();
    $stats['pesan'] = (int)$db->query('SELECT COUNT(*) FROM pesan_masuk WHERE status = "belum_dibaca"')->fetchColumn();
    $stats['views'] = (int)$db->query('SELECT COALESCE(SUM(views), 0) FROM berita')->fetchColumn();
    $stats['sertifikat'] = (int)$db->query('SELECT COUNT(*) FROM sertifikat')->fetchColumn();
    $stats['users'] = (int)$db->query('SELECT COUNT(*) FROM admin')->fetchColumn();
}

$chartItems = [
    ['label' => 'Berita', 'value' => $stats['berita'], 'color' => '#fa3939', 'description' => 'Jumlah berita tersimpan'],
    ['label' => 'Publikasi', 'value' => $stats['publikasi'], 'color' => '#3b82f6', 'description' => 'Jumlah publikasi & jurnal'],
    ['label' => 'Pesan Baru', 'value' => $stats['pesan'], 'color' => '#f59e0b', 'description' => 'Pesan belum dibaca'],
    ['label' => 'Sertifikat', 'value' => $stats['sertifikat'], 'color' => '#10b981', 'description' => 'Arsip sertifikat'],
    ['label' => 'User Admin', 'value' => $stats['users'], 'color' => '#8b5cf6', 'description' => 'Pengelola sistem'],
];
$chartData = json_encode($chartItems, JSON_THROW_ON_ERROR);

$publishedNews = [];$draftNews = [];
if ($db) {
    $publishedStatement =$db->query("SELECT id, judul, updated_at FROM berita WHERE status = 'publish' ORDER BY updated_at DESC LIMIT 5");
    $draftStatement =$db->query("SELECT id, judul, updated_at FROM berita WHERE status = 'draft' ORDER BY updated_at DESC LIMIT 5");
    $publishedNews =$publishedStatement->fetchAll();
    $draftNews =$draftStatement->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50/50 min-h-full">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 lg:flex-row">
            <!-- Sidebar -->
            <?php include __DIR__ . '/../components/sidebar-admin.php'; ?>

            <!-- Main Content -->
            <main class="flex-1 space-y-8">
                
                <!-- Welcome Banner -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-6 sm:p-8 text-white shadow-xl shadow-slate-900/10">
                    <div class="absolute -right-10 -bottom-10 h-64 w-64 rounded-full bg-[#fa3939]/10 blur-3xl pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                        <div class="space-y-1">
                            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/80 backdrop-blur-md">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                System Online
                            </div>
                            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                                Selamat Datang, <?= e(explode(' ', trim($_SESSION['admin_name'] ?? 'Admin'))[0]) ?> 👋
                            </h1>
                            <p class="text-sm text-slate-300">
                                Ringkasan statistik dan aktivitas terbaru situs web Anda hari ini.
                            </p>
                        </div>
                        <a href="<?= e(appUrl('public/index.php')) ?>" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-md transition-all duration-200 hover:scale-105 active:scale-95 shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Lihat Website</span>
                        </a>
                    </div>
                </div>

                <!-- KPI Metric Cards Grid -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Pembaca/Views -->
                    <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-[#fa3939]/30 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Views</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-[#fa3939] transition-transform group-hover:scale-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900"><?= number_format($stats['views']) ?></h3>
                            <p class="mt-1 text-xs text-slate-500">Total pembaca berita</p>
                        </div>
                    </div>

                    <!-- Total Berita -->
                    <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-blue-300 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Berita</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-transform group-hover:scale-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900"><?= number_format($stats['berita']) ?></h3>
                            <p class="mt-1 text-xs text-slate-500">Artikel telah dibuat</p>
                        </div>
                    </div>

                    <!-- Pesan Baru -->
                    <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-amber-300 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pesan Masuk</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition-transform group-hover:scale-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3 flex items-baseline justify-between">
                            <h3 class="text-2xl font-bold text-slate-900"><?= number_format($stats['pesan']) ?></h3>
                            <?php if ($stats['pesan'] > 0): ?>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Perlu Dibaca</span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Pesan belum dibaca</p>
                    </div>

                    <!-- User Admin -->
                    <div class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-purple-300 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Administrator</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition-transform group-hover:scale-110">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="text-2xl font-bold text-slate-900"><?= number_format($stats['users']) ?></h3>
                            <p class="mt-1 text-xs text-slate-500">Pengelola aktif</p>
                        </div>
                    </div>
                </div>

                <!-- Section Visual Analytics & Distribution -->
                <section class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-8 shadow-sm">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-slate-100 pb-5">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Distribution Analytics</h2>
                            <p class="text-xs text-slate-500">Visualisasi komparasi seluruh resource dalam database</p>
                        </div>
                        <div class="inline-flex items-center gap-2 self-start rounded-full bg-slate-100/80 px-3 py-1 text-xs font-semibold text-slate-600">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Live Realtime
                        </div>
                    </div>

                    <div class="mt-8 grid items-center gap-8 lg:grid-cols-12">
                        <!-- Canvas Interactive Chart Container -->
                        <div class="lg:col-span-5 flex justify-center">
                            <div class="relative h-64 w-64 sm:h-72 sm:w-72 flex items-center justify-center">
                                <canvas id="activity-chart" width="320" height="320" class="h-full w-full cursor-pointer transition-transform duration-300 hover:scale-[1.02]"></canvas>
                                <div id="chart-tooltip" class="pointer-events-none absolute z-20 hidden min-w-36 rounded-xl bg-slate-900/90 backdrop-blur-sm px-3.5 py-2 text-xs text-white shadow-xl transition-all border border-white/10"></div>
                            </div>
                        </div>

                        <!-- Legend List -->
                        <div class="lg:col-span-7 grid gap-3 sm:grid-cols-2">
                            <?php foreach ($chartItems as$chartItem): ?>
                                <div class="group flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/50 p-3.5 transition-all duration-200 hover:border-slate-200 hover:bg-white hover:shadow-sm" data-chart-label="<?= e($chartItem['label']) ?>">
                                    <span class="mt-1.5 h-3 w-3 shrink-0 rounded-full shadow-sm" style="background-color: <?= e($chartItem['color']) ?>"></span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-slate-700 truncate"><?= e($chartItem['label']) ?></span>
                                            <span class="rounded-md bg-white border border-slate-200/60 px-2 py-0.5 text-xs font-extrabold text-slate-900 shadow-2xs"><?= e($chartItem['value']) ?></span>
                                        </div>
                                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500"><?= e($chartItem['description']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>

                <!-- Section Content Management Quick Cards -->
                <div class="grid gap-6 lg:grid-cols-2">
                    <!-- Published News -->
                    <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="h-2.5 w-2.5 rounded-full bg-emerald-500"></div>
                                    <h2 class="text-base font-bold text-slate-900">Berita Published</h2>
                                </div>
                                <span class="rounded-full bg-emerald-50 border border-emerald-200/60 px-3 py-1 text-xs font-bold text-emerald-700">Active</span>
                            </div>
                            <div class="mt-4 space-y-2.5">
                                <?php if (!$publishedNews): ?>
                                    <div class="py-8 text-center text-slate-400">
                                        <svg class="mx-auto h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                        <p class="text-xs">Belum ada berita yang dipublikasikan.</p>
                                    </div>
                                <?php endif; ?>
                                <?php foreach ($publishedNews as$news): ?>
                                    <a href="<?= e(appUrl('admin/berita/edit.php?id=' . (int) $news['id'])) ?>" class="group flex items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50/40 p-3.5 transition-all duration-200 hover:border-emerald-300 hover:bg-emerald-50/30">
                                        <span class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 truncate"><?= e($news['judul']) ?></span>
                                        <span class="inline-flex shrink-0 items-center gap-1 text-[11px] font-bold text-emerald-600 opacity-80 group-hover:opacity-100">
                                            Edit
                                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php if ($publishedNews): ?>
                            <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                                <a href="<?= e(appUrl('admin/berita/index.php')) ?>" class="text-xs font-bold text-slate-500 hover:text-[#fa3939] transition-colors">Kelola Semua Berita &rarr;</a>
                            </div>
                        <?php endif; ?>
                    </section>

                    <!-- Draft News -->
                    <section class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="h-2.5 w-2.5 rounded-full bg-amber-500"></div>
                                    <h2 class="text-base font-bold text-slate-900">Draft Berita</h2>
                                </div>
                                <span class="rounded-full bg-amber-50 border border-amber-200/60 px-3 py-1 text-xs font-bold text-amber-700">Review</span>
                            </div>
                            <div class="mt-4 space-y-2.5">
                                <?php if (!$draftNews): ?>
                                    <div class="py-8 text-center text-slate-400">
                                        <svg class="mx-auto h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <p class="text-xs">Tidak ada draf berita tersimpan.</p>
                                    </div>
                                <?php endif; ?>
                                <?php foreach ($draftNews as$news): ?>
                                    <a href="<?= e(appUrl('admin/berita/edit.php?id=' . (int) $news['id'])) ?>" class="group flex items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50/40 p-3.5 transition-all duration-200 hover:border-amber-300 hover:bg-amber-50/30">
                                        <span class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 truncate"><?= e($news['judul']) ?></span>
                                        <span class="inline-flex shrink-0 items-center gap-1 text-[11px] font-bold text-amber-600 opacity-80 group-hover:opacity-100">
                                            Lanjut Edit
                                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php if ($draftNews): ?>
                            <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                                <a href="<?= e(appUrl('admin/berita/index.php')) ?>" class="text-xs font-bold text-slate-500 hover:text-[#fa3939] transition-colors">Lihat Draf Selengkapnya &rarr;</a>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>

            </main>
        </div>
    </div>

    <!-- Chart Script -->
    <script>
        (() => {
            const canvas = document.getElementById('activity-chart');
            const tooltip = document.getElementById('chart-tooltip');
            if (!canvas || !tooltip) return;

            const context = canvas.getContext('2d');
            const data = <?= $chartData ?>;
            const total = data.reduce((sum, item) => sum + Number(item.value), 0);
            const center = canvas.width / 2;
            const radius = 135;
            const holeRadius = 85;
            let segments = [];

            const draw = () => {
                context.clearRect(0, 0, canvas.width, canvas.height);
                segments = [];
                let startAngle = -Math.PI / 2;

                if (total === 0) {
                    context.beginPath();
                    context.arc(center, center, radius, 0, Math.PI * 2);
                    context.strokeStyle = '#f1f5f9';
                    context.lineWidth = radius - holeRadius;
                    context.stroke();
                } else {
                    data.forEach((item) => {
                        const angle = (Number(item.value) / total) * Math.PI * 2;
                        const endAngle = startAngle + angle;
                        context.beginPath();
                        context.arc(center, center, radius, startAngle, endAngle);
                        context.strokeStyle = item.color;
                        context.lineWidth = radius - holeRadius;
                        context.stroke();
                        segments.push({ item, start: startAngle, end: endAngle });
                        startAngle = endAngle;
                    });
                }

                // Inner Counter Typography
                context.fillStyle = '#0f172a';
                context.textAlign = 'center';
                context.font = '800 32px "Plus Jakarta Sans", sans-serif';
                context.fillText(total.toLocaleString(), center, center + 2);
                context.font = '600 11px "Plus Jakarta Sans", sans-serif';
                context.fillStyle = '#94a3b8';
                context.fillText('TOTAL DATA', center, center + 24);
            };

            const showTooltip = (event, segment) => {
                const rect = canvas.getBoundingClientRect();
                tooltip.style.left = `${event.clientX - rect.left + 12}px`;
                tooltip.style.top = `${event.clientY - rect.top - 12}px`;
                tooltip.innerHTML = `<span class="text-[10px] text-slate-400 block uppercase font-bold tracking-wider">${segment.item.label}</span><strong class="text-sm font-bold text-white">${segment.item.value}</strong> <span class="text-xs text-slate-300">items</span>`;
                tooltip.classList.remove('hidden');
            };

            canvas.addEventListener('mousemove', (event) => {
                const rect = canvas.getBoundingClientRect();
                const x = (event.clientX - rect.left) * (canvas.width / rect.width) - center;
                const y = (event.clientY - rect.top) * (canvas.height / rect.height) - center;
                const distance = Math.sqrt((x * x) + (y * y));
                if (distance < holeRadius || distance > radius + 12 || total === 0) {
                    tooltip.classList.add('hidden');
                    return;
                }

                let angle = Math.atan2(y, x);
                if (angle < -Math.PI / 2) angle += Math.PI * 2;
                const segment = segments.find((part) => angle >= part.start && angle <= part.end);
                if (segment) showTooltip(event, segment);
            });

            canvas.addEventListener('mouseleave', () => tooltip.classList.add('hidden'));
            draw();
        })();
    </script>
</body>
</html>