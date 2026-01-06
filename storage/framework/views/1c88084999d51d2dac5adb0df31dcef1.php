<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Tentang Kami | Sahabaqu Law Firm</title>
	<meta name="description" content="Profil lengkap Sahabaqu Law Firm: sejarah, layanan, nilai inti, serta ringkasan versi bahasa Inggris." />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		.section-card {
			box-shadow: 0 25px 45px -25px rgba(15,118,110,0.25);
		}
	</style>
</head>
<body class="antialiased bg-gray-100 text-gray-800">
	<header class="bg-white shadow-sm sticky top-0 z-30">
		<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex items-center justify-between py-4">
				<a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
					<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
					<div>
						<p class="text-sm font-semibold">Sahabaqu Law Firm</p>
						<p class="text-xs text-gray-500">Portal sahabamedsos</p>
					</div>
				</a>
				<nav class="hidden md:flex items-center gap-6 text-sm">
					<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-600">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-600">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-600">Bidang Praktik</a>
					<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-600">Tim</a>
					<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-600">Konsultasi</a>
					<span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Tentang Kami</span>
				</nav>
				<div class="md:hidden">
					<button id="btnMenu" class="p-2 rounded-md ring-1 ring-gray-200">☰</button>
				</div>
			</div>
		</div>
		<div id="mobileMenu" class="md:hidden hidden border-t bg-white">
			<div class="px-4 py-3 grid gap-2 text-sm">
				<a href="<?php echo e(route('home')); ?>">Beranda</a>
				<a href="<?php echo e(route('berita')); ?>">Berita</a>
				<a href="<?php echo e(route('bidang-praktik')); ?>">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>">Konsultasi</a>
				<span class="text-emerald-600 font-semibold">Tentang Kami</span>
			</div>
		</div>
	</header>

	<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
		<section class="bg-white rounded-2xl section-card overflow-hidden">
			<div class="flex flex-col gap-6 p-6">
				<div class="flex items-center justify-between gap-4">
					<div>
						<h1 class="text-3xl font-bold text-gray-900"><?php echo e($hero['title']); ?></h1>
						<p class="text-sm text-gray-500"><?php echo e($hero['subtitle']); ?></p>
					</div>
					<a href="<?php echo e($hero['button']['link']); ?>" class="text-sm px-4 py-2 border border-emerald-600 text-emerald-600 rounded-md hover:bg-emerald-50 transition">
						<?php echo e($hero['button']['label']); ?>

					</a>
				</div>
				<div class="rounded-xl overflow-hidden">
					<img src="<?php echo e($hero['image']); ?>" alt="Tentang Sahabaqu Law Firm" class="w-full object-cover max-h-[320px]">
				</div>
				<div class="space-y-4 text-sm leading-relaxed text-gray-700">
					<?php $__currentLoopData = $paragraphsId; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<p><?php echo e($paragraph); ?></p>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
				<div>
					<h2 class="text-lg font-semibold text-gray-900 mb-3">Area Praktik</h2>
					<ul class="list-disc pl-5 text-sm text-gray-700 space-y-2">
						<?php $__currentLoopData = $areaPraktik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<li><?php echo e($item); ?></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</div>
				<div class="grid md:grid-cols-2 gap-6">
					<div>
						<h3 class="text-lg font-semibold text-gray-900 mb-2">Anak Perusahaan</h3>
						<ul class="space-y-3 text-sm text-gray-700">
							<?php $__currentLoopData = $subsidiariesId; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subsidiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li>
									<p class="font-semibold text-gray-900"><?php echo e($subsidiary['title']); ?></p>
									<p><?php echo e($subsidiary['desc']); ?></p>
								</li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
					<div>
						<h3 class="text-lg font-semibold text-gray-900 mb-2">Penghargaan</h3>
						<ul class="list-disc pl-5 text-sm text-gray-700 space-y-2">
							<?php $__currentLoopData = $awardsId; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $award): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li><?php echo e($award); ?></li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
				</div>
			</div>
		</section>

		<section id="about-en" class="bg-white rounded-2xl section-card overflow-hidden">
			<div class="flex flex-col gap-6 p-6">
				<div>
					<h2 class="text-2xl font-bold text-gray-900">About Sahabaqu</h2>
					<p class="text-sm text-gray-500">English version overview</p>
				</div>
				<div class="space-y-4 text-sm leading-relaxed text-gray-700">
					<?php $__currentLoopData = $paragraphsEn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<p><?php echo e($paragraph); ?></p>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
				<div>
					<h3 class="text-lg font-semibold text-gray-900 mb-3">Key Focus</h3>
					<ul class="list-disc pl-5 text-sm text-gray-700 space-y-2">
						<?php $__currentLoopData = $focusEn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $focus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<li><?php echo e($focus); ?></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</div>
				<div class="grid md:grid-cols-2 gap-6">
					<div>
						<h3 class="text-lg font-semibold text-gray-900 mb-2">Subsidiaries</h3>
						<ul class="space-y-3 text-sm text-gray-700">
							<?php $__currentLoopData = $subsidiariesEn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subsidiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li>
									<p class="font-semibold text-gray-900"><?php echo e($subsidiary['title']); ?></p>
									<p><?php echo e($subsidiary['desc']); ?></p>
								</li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
					<div>
						<h3 class="text-lg font-semibold text-gray-900 mb-2">Achievements</h3>
						<ul class="list-disc pl-5 text-sm text-gray-700 space-y-2">
							<?php $__currentLoopData = $awardsEn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $award): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li><?php echo e($award); ?></li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="bg-gray-900 text-white py-10 mt-10">
		<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
				<div>
					<p class="font-semibold">Sahabaqu Law Firm</p>
					<p class="text-sm text-gray-400">Portal informasi hukum & konsultasi profesional.</p>
				</div>
				<div class="text-sm text-gray-400">
					<p>📍 <?php echo e(\App\Models\Pengaturan::getValue('kontak_alamat', 'Jakarta, Indonesia')); ?></p>
					<p>📞 <?php echo e(\App\Models\Pengaturan::getValue('kontak_telepon', '+62 21 1234 5678')); ?></p>
					<p>✉️ <?php echo e(\App\Models\Pengaturan::getValue('kontak_email', 'info@hukumfirma.com')); ?></p>
				</div>
			</div>
			<p class="text-center text-xs text-gray-500 mt-6">© <?php echo e(date('Y')); ?> Sahabaqu Law Firm. All rights reserved.</p>
		</div>
	</footer>

	<script>
		document.getElementById('btnMenu')?.addEventListener('click', function () {
			document.getElementById('mobileMenu')?.classList.toggle('hidden');
		});
	</script>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\tentang-kami.blade.php ENDPATH**/ ?>