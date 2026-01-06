<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo e($tim->nama); ?> - Detail Tim - Sahabaqu Law Firm</title>
	<meta name="description" content="Detail profil <?php echo e($tim->nama); ?>. Lihat pengalaman, keahlian, dan layanan yang ditawarkan." />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		/* Enhanced custom styles */
		:root {
			--primary: #10B981;
			--primary-dark: #059669;
			--shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}

		/* Interactive animations */
		.fade-in {
			opacity: 0;
			transform: translateY(30px);
			animation: fadeInUp 0.8s ease forwards;
		}
		@keyframes fadeInUp {
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		/* Package card */
		.package-card {
			transition: all 0.3s ease;
		}
		.package-card:hover {
			transform: translateY(-2px);
			box-shadow: var(--shadow);
		}
		.package-card.selected {
			border-color: #10B981;
			background-color: #f0fdf4;
		}

		.profile-img {
			transition: all 0.3s ease;
		}
		.profile-img:hover {
			transform: scale(1.02);
		}
	</style>
</head>
<body class="antialiased text-gray-800 bg-gray-50">
	<!-- HEADER -->
	<header class="bg-white shadow-md">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex justify-between items-center py-4">
				<a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
					<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
					<div>
						<h1 class="text-lg font-semibold">sahabamedsos</h1>
						<p class="text-xs text-gray-500">Portal Informasi Hukum + Profil Firma</p>
					</div>
				</a>

				<nav class="hidden md:flex items-center gap-6 text-sm">
					<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
					<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
					<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-700">Konsultasi</a>

					<?php if(auth()->guard()->check()): ?>
						<?php if(auth()->user()->is_admin): ?>
							<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
							<a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Admin Dashboard</a>
							<a href="<?php echo e(route('admin.logout')); ?>" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</a>
						<?php else: ?>
							<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
							<a href="<?php echo e(route('dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Dashboard</a>
							<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
								<?php echo csrf_field(); ?>
								<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
							</form>
						<?php endif; ?>
					<?php else: ?>
						<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Masuk</a>
						<a href="<?php echo e(route('register')); ?>" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Daftar</a>
					<?php endif; ?>
				</nav>

				<div class="md:hidden">
					<button id="btnMenu" aria-label="buka menu" class="p-2 rounded-md ring-1 ring-gray-200">☰</button>
				</div>
			</div>
		</div>
		<!-- Mobile Menu -->
		<div id="mobileMenu" class="md:hidden hidden border-t bg-white">
			<div class="px-4 py-3 grid grid-cols-1 gap-2 text-sm">
				<a href="<?php echo e(route('home')); ?>" class="py-2">Beranda</a>
				<a href="<?php echo e(route('berita')); ?>" class="py-2">Berita</a>
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="py-2">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>" class="py-2">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>" class="py-2">Konsultasi</a>
				<?php if(auth()->guard()->check()): ?>
					<?php if(auth()->user()->is_admin): ?>
						<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
						<a href="<?php echo e(route('admin.dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Admin Dashboard</a>
						<a href="<?php echo e(route('admin.logout')); ?>" class="py-2 text-red-600 font-semibold">Logout</a>
					<?php else: ?>
						<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
						<a href="<?php echo e(route('dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Dashboard</a>
						<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
							<?php echo csrf_field(); ?>
							<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
						</form>
					<?php endif; ?>
				<?php else: ?>
					<a href="<?php echo e(route('login')); ?>" class="py-2 text-emerald-600 font-semibold">Masuk</a>
					<a href="<?php echo e(route('register')); ?>" class="py-2 text-emerald-600 font-semibold">Daftar</a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<!-- MAIN CONTENT -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
			<!-- Left Section - Lawyer Profile -->
			<section class="lg:col-span-2 space-y-8">
				<!-- Basic Info -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<div class="flex items-start gap-6">
						<!-- Profile Image -->
						<div class="relative">
							<?php if($tim->foto): ?>
								<img src="<?php echo e(asset('storage/' . $tim->foto)); ?>" alt="<?php echo e($tim->nama); ?>" class="w-32 h-32 rounded-full object-cover profile-img">
							<?php else: ?>
								<div class="w-32 h-32 bg-gradient-to-br <?php echo e($tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> rounded-full flex items-center justify-center text-white text-4xl font-bold profile-img">
									<?php echo e(strtoupper(substr($tim->nama, 0, 2))); ?>

								</div>
							<?php endif; ?>
							<?php if($tim->premium): ?>
							<div class="absolute -bottom-2 -right-2 px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full">
								Premium
							</div>
							<?php endif; ?>
						</div>

						<!-- Name & Title -->
						<div class="flex-1">
							<h1 class="text-3xl font-bold text-gray-900 mb-2"><?php echo e($tim->nama); ?><?php echo e($tim->gelar ? ', ' . $tim->gelar : ''); ?></h1>
							<p class="text-lg text-gray-600 mb-4"><?php echo e($tim->posisi ?? 'Advokat'); ?></p>

							<!-- Statistics -->
							<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
								<?php if($tim->pengalaman): ?>
								<div class="bg-gray-50 rounded-lg p-4 text-center">
									<div class="text-2xl mb-2">📚</div>
									<div class="text-sm text-gray-600 mb-1">Pengalaman</div>
									<div class="text-sm font-semibold text-gray-900"><?php echo e($tim->pengalaman); ?></div>
								</div>
								<?php endif; ?>
								<div class="bg-gray-50 rounded-lg p-4 text-center">
									<div class="text-2xl mb-2">📍</div>
									<div class="text-sm text-gray-600 mb-1">Lokasi</div>
									<div class="text-sm font-semibold text-gray-900">Indonesia</div>
								</div>
								<div class="bg-gray-50 rounded-lg p-4 text-center">
									<div class="text-2xl mb-2">👥</div>
									<div class="text-sm text-gray-600 mb-1">Total Klien</div>
									<div class="text-sm font-semibold text-gray-900"><?php echo e($tim->total_klien); ?></div>
								</div>
								<div class="bg-gray-50 rounded-lg p-4 text-center">
									<div class="text-2xl mb-2">💬</div>
									<div class="text-sm text-gray-600 mb-1">Total Konsultasi</div>
									<div class="text-sm font-semibold text-gray-900"><?php echo e($tim->total_klien); ?></div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Area Praktik -->
				<?php if($tim->topik_hukum && count($tim->topik_hukum) > 0): ?>
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4">Area Praktik</h2>
					<div class="flex flex-wrap gap-2">
						<?php $__currentLoopData = $tim->topik_hukum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topik): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<span class="px-4 py-2 bg-emerald-100 text-emerald-800 text-sm font-semibold rounded-full"><?php echo e($topik); ?></span>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</div>
				</div>
				<?php endif; ?>

				<!-- Biografi -->
				<?php if($tim->bio): ?>
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4">Biografi</h2>
					<p class="text-gray-700 leading-relaxed whitespace-pre-line"><?php echo e($tim->bio); ?></p>
				</div>
				<?php endif; ?>

				<!-- Pendidikan -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
						<span>🎓</span>
						<span>Pendidikan</span>
					</h2>
					<div class="text-gray-700">
						<p class="font-medium">ILMU HUKUM UNIVERSITAS ATMA JAYA YOGYAKARTA</p>
					</div>
				</div>

				<!-- Sertifikasi -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
						<span>✓</span>
						<span>Sertifikasi</span>
					</h2>
					<div class="text-gray-700">
						<p class="font-medium">AKPI</p>
					</div>
				</div>

				<!-- Lisensi -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
						<span>✓</span>
						<span>Lisensi</span>
					</h2>
					<div class="text-gray-700">
						<p class="font-medium"><?php echo e(strtoupper($tim->nama)); ?>.jpg</p>
						<a href="#" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium mt-2 inline-block">Lihat lebih</a>
					</div>
				</div>
			</section>

			<!-- Right Section - Package Selection -->
			<section class="lg:col-span-1">
				<div class="bg-white rounded-xl shadow-lg p-6 sticky top-6 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-6">Pilih Paket</h2>

					<!-- Package Options -->
					<div class="space-y-4 mb-6">
						<?php
							$basePrice = $tim->harga_mulai ?? 100000;
							$packages = [
								['duration' => 30, 'price' => $basePrice, 'label' => '30 menit'],
								['duration' => 60, 'price' => $basePrice * 2, 'label' => '60 menit'],
								['duration' => 120, 'price' => $basePrice * 4, 'label' => '120 menit'],
							];
						?>

						<?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<label class="package-card block p-4 border-2 border-gray-200 rounded-lg cursor-pointer <?php echo e($index === 0 ? 'selected' : ''); ?>" data-price="<?php echo e($package['price']); ?>" data-duration="<?php echo e($package['duration']); ?>">
							<input type="radio" name="package" value="<?php echo e($package['price']); ?>" class="hidden package-radio" <?php echo e($index === 0 ? 'checked' : ''); ?>>
							<div class="flex items-center justify-between">
								<div class="flex items-center gap-3">
									<div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center <?php echo e($index === 0 ? 'border-emerald-600' : ''); ?>">
										<?php if($index === 0): ?>
										<div class="w-3 h-3 bg-emerald-600 rounded-full"></div>
										<?php endif; ?>
									</div>
									<div>
										<div class="font-semibold text-gray-900">Pesan Rp <?php echo e(number_format($package['price'], 0, ',', '.')); ?> / <?php echo e($package['label']); ?></div>
									</div>
								</div>
								<div class="text-emerald-600 font-bold">💬</div>
							</div>
						</label>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</div>

					<!-- Total -->
					<div class="flex items-center justify-between py-4 border-t border-gray-200 mb-4">
						<span class="text-lg font-semibold text-gray-900">Total</span>
						<span id="totalPrice" class="text-2xl font-bold text-emerald-600">Rp <?php echo e(number_format($packages[0]['price'], 0, ',', '.')); ?></span>
					</div>

					<!-- Voucher -->
					<button class="w-full mb-4 px-4 py-3 border-2 border-gray-200 rounded-lg text-gray-700 hover:border-emerald-600 hover:text-emerald-600 transition-colors font-medium flex items-center justify-center gap-2">
						<span>🏷️</span>
						<span>Pilih voucher</span>
					</button>

					<!-- Submit Button -->
					<?php if(auth()->guard()->check()): ?>
						<a href="<?php echo e(route('konsultasi')); ?>" id="nextButton" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-lg hover:shadow-xl text-center block">
							Konsultasi Sekarang
						</a>
					<?php else: ?>
						<a href="<?php echo e(route('login')); ?>" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-lg hover:shadow-xl text-center block">
							Login untuk Konsultasi
						</a>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</main>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12 mt-16">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
				<div>
					<div class="flex items-center gap-3 mb-4">
						<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
						<div>
							<h3 class="font-semibold">sahabamedsos</h3>
							<p class="text-xs text-gray-400">Portal Hukum Terpercaya</p>
						</div>
					</div>
					<p class="text-gray-400 text-sm">Solusi hukum terpercaya untuk kebutuhan bisnis dan pribadi Anda.</p>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Layanan</h4>
					<ul class="space-y-2 text-sm text-gray-400">
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Bisnis</a></li>
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Pidana</a></li>
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Keluarga</a></li>
						<li><a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-white">Konsultasi</a></li>
					</ul>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Informasi</h4>
					<ul class="space-y-2 text-sm text-gray-400">
						<li><a href="<?php echo e(route('berita')); ?>" class="hover:text-white">Berita</a></li>
						<li><a href="<?php echo e(route('tim')); ?>" class="hover:text-white">Tim Kami</a></li>
						<li><a href="#" class="hover:text-white">Karir</a></li>
						<li><a href="<?php echo e(route('home')); ?>#kontak" class="hover:text-white">Kontak</a></li>
					</ul>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Kontak</h4>
					<div class="space-y-2 text-sm text-gray-400">
						<?php
							$alamat = \App\Models\Pengaturan::getValue('kontak_alamat', 'Jl. Sudirman No. 123, Jakarta Pusat, Indonesia 10220');
							$telepon = \App\Models\Pengaturan::getValue('kontak_telepon', '+62 21 1234 5678');
							$email = \App\Models\Pengaturan::getValue('kontak_email', 'info@hukumfirma.com');
						?>
						<p>📍 <?php echo e($alamat); ?></p>
						<p>📞 <?php echo e($telepon); ?></p>
						<p>✉️ <?php echo e($email); ?></p>
					</div>
				</div>
			</div>
			<div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
				<p>&copy; 2024 sahabamedsos. All rights reserved.</p>
			</div>
		</div>
	</footer>

	<script>
		// Mobile menu toggle
		document.getElementById('btnMenu')?.addEventListener('click', function() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		});

		// Package selection
		const packageCards = document.querySelectorAll('.package-card');
		const packageRadios = document.querySelectorAll('.package-radio');
		const totalPriceElement = document.getElementById('totalPrice');

		packageCards.forEach((card, index) => {
			card.addEventListener('click', function() {
				// Remove selected class from all cards
				packageCards.forEach(c => c.classList.remove('selected'));
				// Remove checked from all radios
				packageRadios.forEach(r => r.checked = false);

				// Add selected class to clicked card
				card.classList.add('selected');
				const radio = card.querySelector('.package-radio');
				radio.checked = true;

				// Update radio button circle
				packageCards.forEach(c => {
					const circle = c.querySelector('.w-5.h-5');
					const dot = circle?.querySelector('.w-3');
					if (c === card) {
						circle?.classList.remove('border-gray-300');
						circle?.classList.add('border-emerald-600');
						if (!dot) {
							const newDot = document.createElement('div');
							newDot.className = 'w-3 h-3 bg-emerald-600 rounded-full';
							circle?.appendChild(newDot);
						}
					} else {
						circle?.classList.remove('border-emerald-600');
						circle?.classList.add('border-gray-300');
						const dot = circle?.querySelector('.w-3');
						if (dot) dot.remove();
					}
				});

				// Update total price
				const price = parseFloat(card.dataset.price);
				if (totalPriceElement) {
					totalPriceElement.textContent = 'Rp ' + price.toLocaleString('id-ID');
				}
			});
		});

		// Initialize first package as selected
		if (packageCards.length > 0) {
			const firstCard = packageCards[0];
			const firstRadio = firstCard.querySelector('.package-radio');
			if (firstRadio) {
				firstRadio.checked = true;
				firstCard.classList.add('selected');
			}
		}
	</script>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\tim-detail.blade.php ENDPATH**/ ?>