<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
$items = fetchGallery();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
	<div class="mb-10 text-center">
		<p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#fa3939]">Dokumentasi</p>
		<h1 class="mt-3 text-4xl font-bold text-slate-900">Galeri</h1>
		<p class="mx-auto mt-3 max-w-xl text-slate-500">Kumpulan foto dan dokumentasi perjalanan Sanco Simanullang.</p>
	</div>
	<?php if (!$items): ?>
		<p class="text-center text-slate-500">Belum ada dokumentasi.</p>
	<?php else: ?>
		<div class="columns-1 gap-5 sm:columns-2 lg:columns-3">
			<?php foreach ($items as $item): ?>
				<figure class="group mb-5 break-inside-avoid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
					<button type="button" class="gallery-open block w-full cursor-zoom-in text-left" data-image="<?= e(mediaUrl($item['file_path'])) ?>" data-title="<?= e($item['judul']) ?>">
						<img src="<?= e(mediaUrl($item['file_path'])) ?>" alt="<?= e($item['judul']) ?>" class="block h-auto w-full transition duration-500 group-hover:scale-[1.03]" loading="lazy">
					</button>
					<figcaption class="p-4">
						<h2 class="font-bold text-slate-900"><?= e($item['judul']) ?></h2>
						<?php if ($item['deskripsi']): ?><p class="mt-2 text-sm leading-6 text-slate-500"><?= e($item['deskripsi']) ?></p><?php endif; ?>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</main>
<div id="gallery-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/85 p-4" role="dialog" aria-modal="true">
	<button id="gallery-close" type="button" class="absolute right-5 top-5 text-3xl text-white" aria-label="Tutup">&times;</button>
	<figure class="max-h-[90vh] max-w-5xl text-center"><img id="gallery-lightbox-image" src="" alt="" class="max-h-[78vh] max-w-full rounded-xl object-contain"><figcaption id="gallery-lightbox-title" class="mt-3 text-sm font-semibold text-white"></figcaption></figure>
</div>
<script>
	(() => {
		const lightbox = document.getElementById('gallery-lightbox');
		const image = document.getElementById('gallery-lightbox-image');
		const title = document.getElementById('gallery-lightbox-title');
		const close = () => { lightbox.classList.add('hidden'); lightbox.classList.remove('flex'); };
		document.querySelectorAll('.gallery-open').forEach((button) => button.addEventListener('click', () => { image.src = button.dataset.image; image.alt = button.dataset.title; title.textContent = button.dataset.title; lightbox.classList.remove('hidden'); lightbox.classList.add('flex'); }));
		document.getElementById('gallery-close').addEventListener('click', close);
		lightbox.addEventListener('click', (event) => { if (event.target === lightbox) close(); });
		document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
	})();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
