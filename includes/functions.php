<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/sanitize.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function appBaseUrl(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/';
    $base = preg_replace('#/(?:public|admin|includes|components|config|database)(?:/.*)?$#', '', $scriptName);

    if ($base === '' || $base === '/') {
        return '';
    }

    return rtrim($base, '/');
}

function appUrl(string $path = ''): string
{
    $base = appBaseUrl();
    $path = '/' . ltrim((string) $path, '/');
    return $base . $path;
}

function mediaUrl(?string $source, string $fallback = ''): string
{
    $source = trim((string) $source);
    if ($source === '') {
        $source = $fallback;
    }

    if (preg_match('#^https?://#i', $source) === 1) {
        return $source;
    }

    return appUrl($source);
}

function resolveImageUrl(string $source): string
{
    $source = trim($source);
    if ($source === '' || !filter_var($source, FILTER_VALIDATE_URL)) {
        return $source;
    }

    $scheme = strtolower((string) parse_url($source, PHP_URL_SCHEME));
    if (!in_array($scheme, ['http', 'https'], true)) {
        return $source;
    }

    $path = strtolower((string) parse_url($source, PHP_URL_PATH));
    if (preg_match('/\.(jpe?g|png|gif|webp)(?:$|\?)/i', $path) === 1) {
        return $source;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 5,
            'follow_location' => 1,
            'max_redirects' => 3,
            'header' => "User-Agent: PortofolioHub/1.0\r\nAccept: text/html\r\n",
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $html = @file_get_contents($source, false, $context, 0, 1024 * 1024);
    if (!is_string($html) || $html === '') {
        return $source;
    }

    if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $matches) !== 1) {
        preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $matches);
    }

    if (empty($matches[1])) {
        return $source;
    }

    $imageUrl = html_entity_decode(trim($matches[1]), ENT_QUOTES, 'UTF-8');
    if (str_starts_with($imageUrl, '//')) {
        return $scheme . ':' . $imageUrl;
    }

    if (str_starts_with($imageUrl, '/')) {
        $origin = $scheme . '://' . parse_url($source, PHP_URL_HOST);
        return rtrim((string) $origin, '/') . $imageUrl;
    }

    if (preg_match('#^https?://#i', $imageUrl) === 1) {
        return $imageUrl;
    }

    $directory = rtrim(str_replace('\\', '/', dirname((string) parse_url($source, PHP_URL_PATH))), '/');
    return $scheme . '://' . parse_url($source, PHP_URL_HOST) . $directory . '/' . ltrim($imageUrl, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . appUrl($path));
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function storeCertificateUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => '', 'error' => ''];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => '', 'error' => 'Upload dokumen sertifikat gagal.'];
    }

    if ((int) ($file['size'] ?? 0) > 10 * 1024 * 1024) {
        return ['path' => '', 'error' => 'Ukuran dokumen maksimal 10 MB.'];
    }

    $allowedTypes = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedTypes[$mimeType])) {
        return ['path' => '', 'error' => 'Format dokumen harus PDF, JPG, PNG, atau WEBP.'];
    }

    $directory = __DIR__ . '/../assets/uploads/sertifikat';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        return ['path' => '', 'error' => 'Folder penyimpanan dokumen tidak dapat dibuat.'];
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
    if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $fileName)) {
        return ['path' => '', 'error' => 'Dokumen tidak dapat disimpan.'];
    }

    return ['path' => appUrl('assets/uploads/sertifikat/' . $fileName), 'error' => ''];
}

function storeGalleryUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['path' => '', 'error' => 'File gambar galeri wajib dipilih.'];
    }

    if ((int) ($file['size'] ?? 0) > 8 * 1024 * 1024) {
        return ['path' => '', 'error' => 'Ukuran gambar maksimal 8 MB.'];
    }

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return ['path' => '', 'error' => 'Format harus JPG, PNG, WEBP, atau GIF.'];
    }

    $directory = __DIR__ . '/../assets/uploads/galeri';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        return ['path' => '', 'error' => 'Folder galeri tidak dapat dibuat.'];
    }

    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $name)) {
        return ['path' => '', 'error' => 'Gambar gagal disimpan.'];
    }

    return ['path' => appUrl('assets/uploads/galeri/' . $name), 'error' => ''];
}

function fetchGallery(int $limit = 0): array
{
    $db = db();
    if (!$db) return [];
    try {
        $sql = 'SELECT * FROM galeri ORDER BY created_at DESC';
        if ($limit > 0) $sql .= ' LIMIT ' . (int) $limit;
        return $db->query($sql)->fetchAll();
    } catch (PDOException $exception) {
        return [];
    }
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9\s-]/', '', $value) ?? $value;
    $value = preg_replace('/\s+/', '-', $value) ?? $value;
    $value = preg_replace('/-+/', '-', $value) ?? $value;

    return trim($value, '-');
}

function requireAdminAuth(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect('/admin/login.php');
    }
}

function formatDate(?string $date): string
{
    if (!$date) {
        return 'Belum tersedia';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return 'Belum tersedia';
    }

    return date('d M Y', $timestamp);
}

function generateNewsSummary(string $content, int $limit = 180): string
{
    $plainText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($content), ENT_QUOTES, 'UTF-8')) ?? '');
    if ($plainText === '') {
        return '';
    }

    return mb_strlen($plainText, 'UTF-8') > $limit
        ? mb_substr($plainText, 0, $limit, 'UTF-8') . '...'
        : $plainText;
}

function validateBeritaInput(array $data): array
{
    $errors = [];
    $cleaned = [];

    $cleaned['kategori_id'] = sanitize_int($data['kategori_id'] ?? 0);
    $cleaned['judul'] = sanitize_text($data['judul'] ?? '', false);
    $cleaned['konten'] = trim((string) ($data['konten'] ?? ''));
    $cleaned['ringkasan'] = generateNewsSummary($cleaned['konten']);
    $cleaned['status'] = in_array(($data['status'] ?? 'draft'), ['draft', 'publish'], true) ? ($data['status'] ?? 'draft') : 'draft';

    if ($cleaned['judul'] === '') {
        $errors[] = 'Judul berita wajib diisi.';
    }

    if ($cleaned['status'] === 'publish' && mb_strlen(strip_tags($cleaned['konten']), 'UTF-8') < 50) {
        $errors[] = 'Konten berita minimal 50 karakter untuk dipublish.';
    }

    if ($cleaned['kategori_id'] <= 0) {
        $errors[] = 'Kategori berita wajib dipilih.';
    }

    return ['errors' => $errors, 'data' => $cleaned];
}

function validatePublikasiInput(array $data): array
{
    $errors = [];
    $cleaned = [];

    $cleaned['judul'] = sanitize_text($data['judul'] ?? '', false);
    $cleaned['penulis'] = sanitize_text($data['penulis'] ?? '', false);
    $cleaned['tahun'] = sanitize_int($data['tahun'] ?? date('Y'));
    $cleaned['jenis'] = in_array(($data['jenis'] ?? 'jurnal'), ['eksternal', 'jurnal'], true) ? ($data['jenis'] ?? 'jurnal') : 'jurnal';
    $cleaned['deskripsi'] = sanitize_text($data['deskripsi'] ?? '', false);
    $cleaned['link_eksternal'] = sanitize_url($data['link_eksternal'] ?? '');
    $cleaned['thumbnail_url'] = sanitize_url($data['thumbnail_url'] ?? '');

    if ($cleaned['judul'] === '') {
        $errors[] = 'Judul publikasi wajib diisi.';
    }

    if ($cleaned['link_eksternal'] === '') {
        $errors[] = 'Link eksternal wajib diisi.';
    }

    if ($cleaned['tahun'] < 1900 || $cleaned['tahun'] > (int) date('Y') + 5) {
        $errors[] = 'Tahun publikasi tidak valid.';
    }

    return ['errors' => $errors, 'data' => $cleaned];
}

function validateKontakForm(array $data): array
{
    $errors = [];
    $cleaned = [];

    $cleaned['nama'] = sanitize_text($data['nama'] ?? '', false);
    $cleaned['email'] = sanitize_email($data['email'] ?? '');
    $cleaned['subjek'] = sanitize_text($data['subjek'] ?? '', false);
    $cleaned['pesan'] = sanitize_text($data['pesan'] ?? '', false);

    if ($cleaned['nama'] === '') {
        $errors[] = 'Nama wajib diisi.';
    }

    if (!filter_var($cleaned['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if ($cleaned['subjek'] === '') {
        $errors[] = 'Subjek wajib diisi.';
    }

    if (mb_strlen($cleaned['pesan'], 'UTF-8') < 10) {
        $errors[] = 'Pesan minimal 10 karakter.';
    }

    return ['errors' => $errors, 'data' => $cleaned];
}

function validateLoginInput(array $data): array
{
    $errors = [];
    $cleaned = [
        'email' => sanitize_email($data['email'] ?? ''),
        'password' => (string) ($data['password'] ?? ''),
    ];

    if ($cleaned['email'] === '') {
        $errors[] = 'Email wajib diisi.';
    }

    if (strlen($cleaned['password']) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    return ['errors' => $errors, 'data' => $cleaned];
}

function socialPlatforms(): array
{
    return [
        'instagram' => ['label' => 'Instagram', 'icon' => 'simple-icons:instagram', 'color' => '#e1306c'],
        'facebook' => ['label' => 'Facebook', 'icon' => 'simple-icons:facebook', 'color' => '#1877f2'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'simple-icons:youtube', 'color' => '#ff0000'],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'simple-icons:tiktok', 'color' => '#ffffff'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'simple-icons:linkedin', 'color' => '#0a66c2'],
        'x' => ['label' => 'X / Twitter', 'icon' => 'simple-icons:x', 'color' => '#ffffff'],
        'github' => ['label' => 'GitHub', 'icon' => 'simple-icons:github', 'color' => '#ffffff'],
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'simple-icons:whatsapp', 'color' => '#25d366'],
        'telegram' => ['label' => 'Telegram', 'icon' => 'simple-icons:telegram', 'color' => '#229ed9'],
        'threads' => ['label' => 'Threads', 'icon' => 'simple-icons:threads', 'color' => '#ffffff'],
        'discord' => ['label' => 'Discord', 'icon' => 'simple-icons:discord', 'color' => '#5865f2'],
        'pinterest' => ['label' => 'Pinterest', 'icon' => 'simple-icons:pinterest', 'color' => '#bd081c'],
        'spotify' => ['label' => 'Spotify', 'icon' => 'simple-icons:spotify', 'color' => '#1db954'],
        'medium' => ['label' => 'Medium', 'icon' => 'simple-icons:medium', 'color' => '#111111'],
        'behance' => ['label' => 'Behance', 'icon' => 'simple-icons:behance', 'color' => '#1769ff'],
        'dribbble' => ['label' => 'Dribbble', 'icon' => 'simple-icons:dribbble', 'color' => '#ea4c89'],
    ];
}

function defaultSocialLinks(): array
{
    $links = [];
    foreach (socialPlatforms() as $key => $platform) {
        $links[$key] = '';
    }

    return $links;
}

function fetchHomeSettings(): array
{
    $db = db();
    if (!$db) {
        return [
            'judul_utama' => 'PortofolioHub',
            'tagline' => 'Portfolio & Publishing Platform',
            'ringkasan' => 'Website portofolio, publikasi, dan berita personal yang modern dan elegan.',
            'foto_profile' => '',
        ];
    }

    $stmt = $db->query('SELECT * FROM home_settings ORDER BY id DESC LIMIT 1');
    $row = $stmt ? $stmt->fetch() : null;

    return $row ?: [
        'judul_utama' => 'PortofolioHub',
        'tagline' => 'Portfolio & Publishing Platform',
        'ringkasan' => 'Website portofolio, publikasi, dan berita personal yang modern dan elegan.',
        'foto_profile' => '',
    ];
}

function foundationDefaults(): array
{
    return [
        'tagline' => 'Empowering People, Transforming Communities',
        'hero_statement' => 'Membangun manusia, memberdayakan masyarakat.',
        'vision' => 'Menjadi lembaga nirlaba terpercaya dan berdaya saing dalam membangun manusia, meningkatkan kualitas pendidikan, memberdayakan masyarakat, memperkuat akses keadilan, serta menghasilkan inovasi bermanfaat berkelanjutan.',
        'values_json' => json_encode([
            ['letter' => 'S', 'title' => 'Service', 'label' => 'Pengabdian Utama', 'description' => 'Mengutamakan pelayanan tulus masyarakat.'],
            ['letter' => 'A', 'title' => 'Accountability', 'label' => 'Akuntabel & Transparan', 'description' => 'Bertanggung jawab penuh atas tata kelola.'],
            ['letter' => 'N', 'title' => 'Noble Character', 'label' => 'Karakter Mulia', 'description' => 'Menjunjung tinggi moral dan integritas.'],
            ['letter' => 'C', 'title' => 'Competence', 'label' => 'Kompetensi Unggul', 'description' => 'Mengedepankan profesionalisme tinggi.'],
            ['letter' => 'O', 'title' => 'Opportunity', 'label' => 'Peluang Inklusif', 'description' => 'Membuka kesempatan dan akses luas.'],
        ], JSON_UNESCAPED_UNICODE),
        'pillars_json' => json_encode(['Education', 'Human Capital', 'Social Care', 'Community', 'Research', 'Youth Leadership', 'Legal Aid', 'Environment', 'Health & Culture', 'Professional Services'], JSON_UNESCAPED_UNICODE),
        'programs_json' => json_encode([
            ['title' => 'Sanco Scholarship', 'description' => 'Beasiswa pendidikan formal dan literasi digital berkesinambungan.'],
            ['title' => 'Human Capital Academy', 'description' => 'Pelatihan kepemimpinan, sertifikasi, dan pengembangan karir profesional.'],
            ['title' => 'Sanco Care', 'description' => 'Bantuan sosial kemanusiaan dan respon cepat kebencanaan.'],
        ], JSON_UNESCAPED_UNICODE),
        'legal_aid_json' => json_encode([
            ['eyebrow' => 'Nirlaba / Yayasan', 'title' => 'Sanco Legal Aid & Justice Center', 'description' => 'Penyuluhan, bantuan hukum gratis, dan akses keadilan warga miskin.'],
            ['eyebrow' => 'Entitas Profesional Terpisah', 'title' => 'Sanco Law Firm*', 'description' => 'Jasa hukum komersial, litigasi, corporate legal, dan arbitrase profesional.'],
        ], JSON_UNESCAPED_UNICODE),
        'research_json' => json_encode([
            ['title' => 'Sanco Research Institute', 'description' => 'Kajian kebijakan publik, survei pembangunan daerah, dan riset ekonomi.'],
            ['title' => 'Community Empowerment', 'description' => 'Pendampingan UMKM desa, koperasi, dan pengembangan ekonomi kreatif.'],
            ['title' => 'Sanco Young Leaders', 'description' => 'Inkubasi wirausaha muda dan jaringan kepemimpinan sosial nasional.'],
        ], JSON_UNESCAPED_UNICODE),
        'sustainability_json' => json_encode([
            ['title' => 'Sanco Green Community', 'description' => 'Program penghijauan, konservasi lingkungan, dan pengelolaan sampah desa.'],
            ['title' => 'Sanco Health & Culture', 'description' => 'Edukasi kesehatan sosial, preservasi seni kebudayaan, dan literasi sejarah.'],
        ], JSON_UNESCAPED_UNICODE),
        'governance_json' => json_encode([
            ['title' => 'Organ Pembina', 'description' => 'Dr. Ir. Sanco Simanullang'],
            ['title' => 'Organ Pengawas', 'description' => 'Tim Pengawas Independen'],
            ['title' => 'Organ Pengurus', 'description' => 'Ketua Umum & Direktur Eksekutif'],
            ['title' => 'Unit Pelaksana Kegiatan', 'description' => '10 unit program lintas pendidikan, sosial, riset, lingkungan, kesehatan, dan layanan profesional.'],
        ], JSON_UNESCAPED_UNICODE),
        'roadmap_json' => json_encode([
            ['year' => '2026', 'title' => 'Foundation Building', 'description' => 'Legalitas penuh, branding, dan beasiswa perdana.'],
            ['year' => '2027', 'title' => 'Development', 'description' => 'Peluncuran UMKM Center dan Legal Aid Center.'],
            ['year' => '2028', 'title' => 'Expansion', 'description' => 'Ekspansi kemitraan kampus, industri, dan CSR.'],
            ['year' => '2029', 'title' => 'National Impact', 'description' => 'Jaringan program skala nasional terintegrasi.'],
            ['year' => '2030', 'title' => 'Global Partnership', 'description' => 'Kolaborasi riset internasional dan beasiswa global.'],
        ], JSON_UNESCAPED_UNICODE),
        'impact_beneficiaries' => '10.000+',
        'impact_provinces' => '10',
        'impact_partners' => '100+',
        'partnership_text' => 'Yayasan Sanco Simanullang membuka ruang kolaborasi bersama Pemerintah, Perguruan Tinggi, Dunia Usaha, dan Komunitas.',
    ];
}

function fetchFoundationSettings(): array
{
    $defaults = foundationDefaults();
    $db = db();
    if (!$db) {
        return $defaults;
    }

    $stmt = $db->query('SELECT * FROM foundation_settings ORDER BY id DESC LIMIT 1');
    $row = $stmt ? $stmt->fetch() : null;
    return $row ? array_merge($defaults, $row) : $defaults;
}

function fetchContactInfo(): array
{
    $db = db();
    if (!$db) {
        return [
            'email' => 'hello@example.com',
            'telepon' => '+62 812-3456-7890',
            'alamat' => 'Jakarta, Indonesia',
            'link_sosial' => json_encode(defaultSocialLinks(), JSON_THROW_ON_ERROR),
        ];
    }

    $stmt = $db->query('SELECT * FROM kontak_info ORDER BY id DESC LIMIT 1');
    $row = $stmt ? $stmt->fetch() : null;

    return $row ?: [
        'email' => 'hello@example.com',
        'telepon' => '+62 812-3456-7890',
        'alamat' => 'Jakarta, Indonesia',
        'link_sosial' => json_encode(defaultSocialLinks(), JSON_THROW_ON_ERROR),
    ];
}

function fetchCategories(): array
{
    $db = db();
    if (!$db) {
        return [
            ['id' => 1, 'nama' => 'Umum', 'slug' => 'umum'],
            ['id' => 2, 'nama' => 'Teknologi', 'slug' => 'teknologi'],
        ];
    }

    $stmt = $db->query('SELECT * FROM kategori ORDER BY nama ASC');
    return $stmt ? $stmt->fetchAll() : [];
}

function fetchLatestBerita(int $limit = 3): array
{
    $db = db();
    if (!$db) {
        return [
            ['id' => 1, 'judul' => 'Artikel contoh 1', 'slug' => 'artikel-contoh-1', 'ringkasan' => 'Ringkasan artikel contoh.', 'thumbnail' => '/assets/uploads/berita/default.jpg', 'status' => 'publish', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'judul' => 'Artikel contoh 2', 'slug' => 'artikel-contoh-2', 'ringkasan' => 'Ringkasan artikel contoh.', 'thumbnail' => '/assets/uploads/berita/default.jpg', 'status' => 'publish', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'judul' => 'Artikel contoh 3', 'slug' => 'artikel-contoh-3', 'ringkasan' => 'Ringkasan artikel contoh.', 'thumbnail' => '/assets/uploads/berita/default.jpg', 'status' => 'publish', 'created_at' => date('Y-m-d H:i:s')],
        ];
    }

    $stmt = $db->prepare('SELECT * FROM berita WHERE status = :status ORDER BY created_at DESC LIMIT :limit');
    $stmt->bindValue(':status', 'publish');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function fetchLatestPublikasi(int $limit = 3): array
{
    $db = db();
    if (!$db) {
        return [
            ['id' => 1, 'judul' => 'Publikasi contoh 1', 'penulis' => 'Nama Penulis', 'tahun' => date('Y'), 'jenis' => 'jurnal', 'deskripsi' => 'Deskripsi publikasi contoh.'],
            ['id' => 2, 'judul' => 'Publikasi contoh 2', 'penulis' => 'Nama Penulis', 'tahun' => date('Y'), 'jenis' => 'konferensi', 'deskripsi' => 'Deskripsi publikasi contoh.'],
            ['id' => 3, 'judul' => 'Publikasi contoh 3', 'penulis' => 'Nama Penulis', 'tahun' => date('Y'), 'jenis' => 'buku', 'deskripsi' => 'Deskripsi publikasi contoh.'],
        ];
    }

    $stmt = $db->prepare('SELECT * FROM publikasi ORDER BY created_at DESC LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function fetchBiodata(): array
{
    $db = db();
    if (!$db) {
        return [
            'riwayat_pendidikan' => '["S1 Informatika - Universitas X"]',
            'pengalaman_kerja' => '["Software Engineer - Perusahaan Y"]',
            'keahlian' => '["PHP", "MySQL", "JavaScript", "Tailwind CSS"]',
        ];
    }

    $stmt = $db->query('SELECT * FROM biodata ORDER BY id DESC LIMIT 1');
    $row = $stmt ? $stmt->fetch() : null;

    return $row ?: [
        'riwayat_pendidikan' => '["S1 Informatika - Universitas X"]',
        'pengalaman_kerja' => '["Software Engineer - Perusahaan Y"]',
        'keahlian' => '["PHP", "MySQL", "JavaScript", "Tailwind CSS"]',
    ];
}

function parseJsonList(string $json): array
{
    if ($json === '') {
        return [];
    }

    try {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        return is_array($data) ? $data : [];
    } catch (Throwable $e) {
        return [];
    }
}
