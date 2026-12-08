<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth_check.php';

$id = sanitize_int($_GET['id'] ?? 0);
$db = db();
$item = null;
if ($db) {
    $stmt = $db->prepare('SELECT * FROM sertifikat WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
}
if (!$item) redirect('/admin/sertifikat/index.php');

$errors = [];
$existingLink = (string) ($item['link_dokumen'] ?? '');
$defaultDocumentSource = str_contains($existingLink, '/assets/uploads/sertifikat/') ? 'upload' : 'link';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize_text($_POST['nama'] ?? '');
    $penerbit = sanitize_text($_POST['penerbit'] ?? '');
    $tanggal = trim((string) ($_POST['tanggal_terbit'] ?? ''));
    $nomor = sanitize_text($_POST['nomor_sertifikat'] ?? '');
    $link = $existingLink;
    $catatan = sanitize_text($_POST['catatan'] ?? '');
    $documentSource = (string) ($_POST['dokumen_source'] ?? $defaultDocumentSource);
    $removeDocument = isset($_POST['hapus_dokumen']) && $_POST['hapus_dokumen'] === '1';

    if ($removeDocument) {
        $link = '';
    } elseif ($documentSource === 'upload' && isset($_FILES['dokumen_upload']) && (int) ($_FILES['dokumen_upload']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = storeCertificateUpload($_FILES['dokumen_upload'] ?? []);
        if ($upload['error'] !== '') $errors[] = $upload['error'];
        if ($upload['path'] !== '') $link = $upload['path'];
    } elseif ($documentSource === 'link') {
        $newLink = sanitize_url($_POST['link_dokumen'] ?? '');
        if ($newLink !== '') $link = $newLink;
    }

    if ($nama === '') $errors[] = 'Nama sertifikat wajib diisi.';
    if ($penerbit === '') $errors[] = 'Penerbit sertifikat wajib diisi.';
    if ($tanggal !== '' && !DateTime::createFromFormat('Y-m-d', $tanggal)) $errors[] = 'Format tanggal tidak valid.';

    if (!$errors) {
        $stmt = $db->prepare('UPDATE sertifikat SET nama = :nama, penerbit = :penerbit, tanggal_terbit = :tanggal_terbit, nomor_sertifikat = :nomor_sertifikat, link_dokumen = :link_dokumen, catatan = :catatan WHERE id = :id');
        $stmt->execute([
            ':nama' => $nama,
            ':penerbit' => $penerbit,
            ':tanggal_terbit' => $tanggal !== '' ? $tanggal : null,
            ':nomor_sertifikat' => $nomor,
            ':link_dokumen' => $link,
            ':catatan' => $catatan,
            ':id' => $id,
        ]);
        setFlash('success', 'Sertifikat berhasil diperbarui.');
        redirect('/admin/sertifikat/index.php');
    }
}
$currentPage = 'sertifikat';
$values = $_POST ?: $item;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Sertifikat</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-100"><div class="mx-auto max-w-7xl px-4 py-8"><div class="flex flex-col gap-6 lg:flex-row">
<?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>
<main class="flex-1 rounded-2xl bg-white p-6 shadow-sm"><h1 class="text-2xl font-bold text-slate-900">Edit Sertifikat</h1>
<?php if ($errors): ?><div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
<div><label class="mb-1 block text-sm font-medium text-slate-700">Nama Sertifikat</label><input type="text" name="nama" value="<?= e($values['nama'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
<div><label class="mb-1 block text-sm font-medium text-slate-700">Penerbit</label><input type="text" name="penerbit" value="<?= e($values['penerbit'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3" required></div>
<div class="grid gap-4 md:grid-cols-2"><div><label class="mb-1 block text-sm font-medium text-slate-700">Tanggal Terbit</label><input type="date" name="tanggal_terbit" value="<?= e($values['tanggal_terbit'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3"></div><div><label class="mb-1 block text-sm font-medium text-slate-700">Nomor Sertifikat</label><input type="text" name="nomor_sertifikat" value="<?= e($values['nomor_sertifikat'] ?? '') ?>" class="w-full rounded-xl border border-slate-300 px-4 py-3"></div></div>
<div>
<label class="mb-1 block text-sm font-medium text-slate-700">Dokumen Sertifikat</label>
<button type="button" id="document-source-button" class="w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-4 text-left text-sm font-semibold text-slate-700 hover:border-[#fa3939]">Pilih Link Dokumen atau Upload</button>
<input type="hidden" id="dokumen_source" name="dokumen_source" value="<?= e($_POST['dokumen_source'] ?? $defaultDocumentSource) ?>">
<div id="document-source-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"><div class="flex items-center justify-between"><h2 class="text-lg font-bold text-slate-900">Pilih Sumber Dokumen</h2><button type="button" id="document-source-close" class="text-2xl text-slate-400">&times;</button></div><div class="mt-5 grid gap-3 sm:grid-cols-2"><button type="button" data-source="link" class="source-option rounded-xl border border-slate-200 p-4 text-left hover:border-[#fa3939]"><strong>Link Dokumen</strong><span class="mt-1 block text-xs text-slate-500">Gunakan URL dokumen online</span></button><button type="button" data-source="upload" class="source-option rounded-xl border border-slate-200 p-4 text-left hover:border-[#fa3939]"><strong>Upload File</strong><span class="mt-1 block text-xs text-slate-500">Pilih file dari komputer</span></button></div></div></div>
<div id="link-document-field" class="mt-3"><input type="url" name="link_dokumen" value="<?= e($_POST['link_dokumen'] ?? (($defaultDocumentSource === 'link') ? $existingLink : '')) ?>" placeholder="https://..." class="w-full rounded-xl border border-slate-300 px-4 py-3"></div>
<div id="upload-document-field" class="mt-3 hidden">
    <?php if ($existingLink !== ''): ?><p class="mb-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-500">Dokumen saat ini tetap digunakan jika Anda tidak memilih file baru.</p><?php endif; ?>
    <input type="file" name="dokumen_upload" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
    <p class="mt-1 text-xs text-slate-500">PDF, JPG, PNG, WEBP maksimal 10 MB.</p>
</div>
<label class="mt-3 flex items-center gap-2 text-xs font-semibold text-rose-600"><input type="checkbox" name="hapus_dokumen" value="1" class="h-4 w-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500"> Hapus dokumen lama</label>
</div>
<div><label class="mb-1 block text-sm font-medium text-slate-700">Catatan</label><textarea name="catatan" rows="5" class="w-full rounded-xl border border-slate-300 px-4 py-3"><?= e($values['catatan'] ?? '') ?></textarea></div>
<button type="submit" class="rounded-lg bg-[#fa3939] px-5 py-3 font-semibold text-white">Update Sertifikat</button>
</form></main></div></div>
<script>
    const sourceModal = document.getElementById('document-source-modal');
    const sourceButton = document.getElementById('document-source-button');
    const sourceInput = document.getElementById('dokumen_source');
    const linkField = document.getElementById('link-document-field');
    const uploadField = document.getElementById('upload-document-field');
    const setSource = (source) => { sourceInput.value = source; sourceModal.classList.add('hidden'); sourceModal.classList.remove('flex'); linkField.classList.toggle('hidden', source !== 'link'); uploadField.classList.toggle('hidden', source !== 'upload'); sourceButton.textContent = source === 'upload' ? 'Sumber: Upload File' : 'Sumber: Link Dokumen'; };
    sourceButton.addEventListener('click', () => { sourceModal.classList.remove('hidden'); sourceModal.classList.add('flex'); });
    document.getElementById('document-source-close').addEventListener('click', () => { sourceModal.classList.add('hidden'); sourceModal.classList.remove('flex'); });
    document.querySelectorAll('.source-option').forEach((option) => option.addEventListener('click', () => setSource(option.dataset.source)));
    setSource(sourceInput.value);
</script>
</body></html>
