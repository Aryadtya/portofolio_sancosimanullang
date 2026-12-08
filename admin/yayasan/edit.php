<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$foundation = fetchFoundationSettings();
$errors = [];
$decode = static function (string $value): array {
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : [];
};
$lines = static function (array $items, array $keys): string {
    return implode("\n", array_map(static function (array $item) use ($keys): string {
        return implode(' | ', array_map(static fn (string $key): string => trim((string) ($item[$key] ?? '')), $keys));
    }, $items));
};
$list = static function (string $value, int $parts): array {
    $result = [];
    foreach (preg_split('/\R/', trim($value)) ?: [] as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $pieces = array_map('trim', explode('|', $line));
        if (count($pieces) < $parts) continue;
        $result[] = $pieces;
    }
    return $result;
};

$values = $decode((string) $foundation['values_json']);
$programs = $decode((string) $foundation['programs_json']);
$legalAid = $decode((string) $foundation['legal_aid_json']);
$research = $decode((string) $foundation['research_json']);
$sustainability = $decode((string) $foundation['sustainability_json']);
$governance = $decode((string) $foundation['governance_json']);
$roadmap = $decode((string) $foundation['roadmap_json']);

$form = [
    'tagline' => $foundation['tagline'],
    'hero_statement' => $foundation['hero_statement'],
    'vision' => $foundation['vision'],
    'values' => $lines($values, ['letter', 'title', 'label', 'description']),
    'pillars' => implode("\n", $decode((string) $foundation['pillars_json'])),
    'programs' => $lines($programs, ['title', 'description']),
    'legal_aid' => $lines($legalAid, ['eyebrow', 'title', 'description']),
    'research' => $lines($research, ['title', 'description']),
    'sustainability' => $lines($sustainability, ['title', 'description']),
    'governance' => $lines($governance, ['title', 'description']),
    'roadmap' => $lines($roadmap, ['year', 'title', 'description']),
    'impact_beneficiaries' => $foundation['impact_beneficiaries'],
    'impact_provinces' => $foundation['impact_provinces'],
    'impact_partners' => $foundation['impact_partners'],
    'partnership_text' => $foundation['partnership_text'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = trim((string) ($_POST[$key] ?? $value));
    }

    $valuesRows = $list($form['values'], 4);
    $pillarRows = array_values(array_filter(array_map('trim', preg_split('/\R/', $form['pillars']) ?: [])));
    $programRows = $list($form['programs'], 2);
    $legalRows = $list($form['legal_aid'], 3);
    $researchRows = $list($form['research'], 2);
    $sustainabilityRows = $list($form['sustainability'], 2);
    $governanceRows = $list($form['governance'], 2);
    $roadmapRows = $list($form['roadmap'], 3);

    if ($form['tagline'] === '' || $form['hero_statement'] === '' || $form['vision'] === '') {
        $errors[] = 'Tagline, pernyataan utama, dan visi wajib diisi.';
    }
    if (!$valuesRows || !$pillarRows || !$programRows || !$roadmapRows) {
        $errors[] = 'Nilai, pilar, program, dan roadmap minimal harus memiliki satu baris data.';
    }

    if (!$errors && db()) {
        $payload = [
            ':tagline' => $form['tagline'], ':hero_statement' => $form['hero_statement'], ':vision' => $form['vision'],
            ':values_json' => json_encode(array_map(fn (array $row): array => ['letter' => $row[0], 'title' => $row[1], 'label' => $row[2], 'description' => $row[3]], $valuesRows), JSON_UNESCAPED_UNICODE),
            ':pillars_json' => json_encode($pillarRows, JSON_UNESCAPED_UNICODE),
            ':programs_json' => json_encode(array_map(fn (array $row): array => ['title' => $row[0], 'description' => $row[1]], $programRows), JSON_UNESCAPED_UNICODE),
            ':legal_aid_json' => json_encode(array_map(fn (array $row): array => ['eyebrow' => $row[0], 'title' => $row[1], 'description' => $row[2]], $legalRows), JSON_UNESCAPED_UNICODE),
            ':research_json' => json_encode(array_map(fn (array $row): array => ['title' => $row[0], 'description' => $row[1]], $researchRows), JSON_UNESCAPED_UNICODE),
            ':sustainability_json' => json_encode(array_map(fn (array $row): array => ['title' => $row[0], 'description' => $row[1]], $sustainabilityRows), JSON_UNESCAPED_UNICODE),
            ':governance_json' => json_encode(array_map(fn (array $row): array => ['title' => $row[0], 'description' => $row[1]], $governanceRows), JSON_UNESCAPED_UNICODE),
            ':roadmap_json' => json_encode(array_map(fn (array $row): array => ['year' => $row[0], 'title' => $row[1], 'description' => $row[2]], $roadmapRows), JSON_UNESCAPED_UNICODE),
            ':impact_beneficiaries' => $form['impact_beneficiaries'], ':impact_provinces' => $form['impact_provinces'], ':impact_partners' => $form['impact_partners'], ':partnership_text' => $form['partnership_text'],
        ];
        $db = db();
        if (!empty($foundation['id'])) {
            $payload[':id'] = (int) $foundation['id'];
            $stmt = $db->prepare('UPDATE foundation_settings SET tagline=:tagline, hero_statement=:hero_statement, vision=:vision, values_json=:values_json, pillars_json=:pillars_json, programs_json=:programs_json, legal_aid_json=:legal_aid_json, research_json=:research_json, sustainability_json=:sustainability_json, governance_json=:governance_json, roadmap_json=:roadmap_json, impact_beneficiaries=:impact_beneficiaries, impact_provinces=:impact_provinces, impact_partners=:impact_partners, partnership_text=:partnership_text, updated_at=NOW() WHERE id=:id');
        } else {
            $stmt = $db->prepare('INSERT INTO foundation_settings (tagline, hero_statement, vision, values_json, pillars_json, programs_json, legal_aid_json, research_json, sustainability_json, governance_json, roadmap_json, impact_beneficiaries, impact_provinces, impact_partners, partnership_text) VALUES (:tagline, :hero_statement, :vision, :values_json, :pillars_json, :programs_json, :legal_aid_json, :research_json, :sustainability_json, :governance_json, :roadmap_json, :impact_beneficiaries, :impact_provinces, :impact_partners, :partnership_text)');
        }
        $stmt->execute($payload);
        setFlash('success', 'Konten Yayasan berhasil diperbarui.');
        redirect('/admin/yayasan/edit.php');
    } elseif (!$errors) {
        $errors[] = 'Database belum tersedia.';
    }
}

$currentPage = 'yayasan';
$fields = [
    ['key' => 'values', 'label' => 'Nilai S-A-N-C-O', 'hint' => 'Format per baris: huruf | nama Inggris | label Indonesia | deskripsi'],
    ['key' => 'pillars', 'label' => '10 Pilar Program', 'hint' => 'Satu pilar per baris.'],
    ['key' => 'programs', 'label' => 'Program Unggulan', 'hint' => 'Format per baris: judul | deskripsi'],
    ['key' => 'legal_aid', 'label' => 'Ekosistem Bantuan Hukum', 'hint' => 'Format per baris: jenis entitas | judul | deskripsi'],
    ['key' => 'research', 'label' => 'Riset & Pemberdayaan', 'hint' => 'Format per baris: judul | deskripsi'],
    ['key' => 'sustainability', 'label' => 'Lingkungan, Kesehatan & Budaya', 'hint' => 'Format per baris: judul | deskripsi'],
    ['key' => 'governance', 'label' => 'Tata Kelola', 'hint' => 'Format per baris: organ/unit | keterangan'],
    ['key' => 'roadmap', 'label' => 'Roadmap 2026–2030', 'hint' => 'Format per baris: tahun | tahap | deskripsi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Yayasan - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
<div class="mx-auto max-w-7xl px-4 py-8 lg:px-6"><div class="flex flex-col gap-8 lg:flex-row">
    <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
    <main class="flex-1 space-y-6">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-800 p-6 text-white shadow-xl shadow-emerald-900/15 sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-100">Foundation Control Center</p>
            <h1 class="mt-3 text-3xl font-extrabold">Kelola Yayasan Sanco Simanullang</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-50">Atur isi halaman yayasan yang tampil kepada publik. Gunakan satu baris untuk satu kartu atau item program.</p>
        </div>
        <?php if ($errors): ?><div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-800"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form method="POST" class="space-y-6">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900/80 sm:p-8">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Identitas Utama</h2>
                <div class="mt-5 grid gap-5">
                    <label class="text-sm font-bold text-slate-700 dark:text-slate-200">Tagline<input name="tagline" value="<?= e($form['tagline']) ?>" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white"></label>
                    <label class="text-sm font-bold text-slate-700 dark:text-slate-200">Pernyataan Utama<textarea name="hero_statement" rows="2" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white"><?= e($form['hero_statement']) ?></textarea></label>
                    <label class="text-sm font-bold text-slate-700 dark:text-slate-200">Visi<textarea name="vision" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white"><?= e($form['vision']) ?></textarea></label>
                </div>
            </section>
            <section class="grid gap-6 lg:grid-cols-2">
                <?php foreach ($fields as $field): ?><label class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900/80"><span class="block text-sm font-extrabold text-slate-900 dark:text-white"><?= e($field['label']) ?></span><span class="mt-1 block text-xs font-medium text-slate-400"><?= e($field['hint']) ?></span><textarea name="<?= e($field['key']) ?>" rows="7" class="mt-4 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 dark:border-slate-600 dark:bg-slate-800 dark:text-white"><?= e($form[$field['key']]) ?></textarea></label><?php endforeach; ?>
            </section>
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900/80 sm:p-8">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Target Dampak & Kemitraan</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    <?php foreach ([['impact_beneficiaries', 'Penerima Manfaat'], ['impact_provinces', 'Provinsi'], ['impact_partners', 'Mitra Strategis']] as $impact): ?><label class="text-sm font-bold text-slate-700 dark:text-slate-200"><?= e($impact[1]) ?><input name="<?= e($impact[0]) ?>" value="<?= e($form[$impact[0]]) ?>" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-600 dark:bg-slate-800 dark:text-white"></label><?php endforeach; ?>
                </div>
                <label class="mt-5 block text-sm font-bold text-slate-700 dark:text-slate-200">Narasi Kemitraan<textarea name="partnership_text" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm dark:border-slate-600 dark:bg-slate-800 dark:text-white"><?= e($form['partnership_text']) ?></textarea></label>
            </section>
            <button class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-700 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">Simpan Konten Yayasan</button>
        </form>
    </main>
</div></div>
</body></html>
