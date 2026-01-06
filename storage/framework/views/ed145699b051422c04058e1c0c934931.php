<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo e($bidangPraktik->nama); ?> - Bidang Praktik - Sahabaqu Law Firm</title>
	<meta name="description" content="<?php echo e(Str::limit($bidangPraktik->deskripsi, 160)); ?>" />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		/* Enhanced custom styles */
		.hero-grad {
			background: linear-gradient(135deg, rgba(16,185,129,0.95), rgba(5,150,105,0.95), rgba(34,197,94,0.9));
			background-size: 200% 200%;
			animation: gradientShift 8s ease infinite;
		}
		@keyframes gradientShift {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}
		:root {
			--primary: #10B981;
			--primary-dark: #059669;
			--primary-cta: #34D399;
			--accent: #F59E0B;
			--shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}

		/* Practice card enhancements */
		.practice-card {
			position: relative;
			overflow: hidden;
			transition: all 0.4s ease;
		}
		.practice-card::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: linear-gradient(45deg, transparent 30%, rgba(16, 185, 129, 0.1) 50%, transparent 70%);
			transform: translateX(-100%);
			transition: transform 0.6s;
		}
		.practice-card:hover::before {
			transform: translateX(100%);
		}
		.practice-card:hover {
			transform: translateY(-12px);
			box-shadow: var(--shadow);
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
		.slide-in-left {
			opacity: 0;
			transform: translateX(-50px);
			animation: slideInLeft 0.8s ease forwards;
		}
		@keyframes slideInLeft {
			to {
				opacity: 1;
				transform: translateX(0);
			}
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
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="text-emerald-700 font-semibold">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-700">Konsultasi</a>

			<?php if(auth()->guard()->check()): ?>
				<?php if(auth()->user()->is_admin): ?>
					<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
					<a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Admin Dashboard</a>
					<form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="inline">
						<?php echo csrf_field(); ?>
						<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
					</form>
				<?php else: ?>
					<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
					<a href="<?php echo e(route('dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Dashboard</a>
					<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
						<?php echo csrf_field(); ?>
						<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
					</form>
				<?php endif; ?>
			<?php else: ?>
				<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Login</a>
				<a href="<?php echo e(route('admin.login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Login Admin</a>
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
			<a href="<?php echo e(route('bidang-praktik')); ?>" class="py-2 text-emerald-600 font-semibold">Bidang Praktik</a>
			<a href="<?php echo e(route('tim')); ?>" class="py-2">Tim</a>
			<a href="<?php echo e(route('konsultasi')); ?>" class="py-2 text-emerald-600">Konsultasi</a>

		<?php if(auth()->guard()->check()): ?>
			<?php if(auth()->user()->is_admin): ?>
				<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
				<a href="<?php echo e(route('admin.dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Admin Dashboard</a>
				<form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="inline">
					<?php echo csrf_field(); ?>
					<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
				</form>
			<?php else: ?>
				<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
				<a href="<?php echo e(route('dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Dashboard</a>
				<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
					<?php echo csrf_field(); ?>
					<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
				</form>
			<?php endif; ?>
		<?php else: ?>
			<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all font-semibold inline-block">Login</a>
			<a href="<?php echo e(route('admin.login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all font-semibold inline-block">Login Admin</a>
		<?php endif; ?>
		</div>
		</div>
	</header>

	<!-- BREADCRUMB -->
	<section class="bg-gray-100 py-4">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<nav class="flex items-center gap-2 text-sm text-gray-600">
				<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
				<span>/</span>
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
				<span>/</span>
				<span class="text-gray-900"><?php echo e($bidangPraktik->nama); ?></span>
			</nav>
		</div>
	</section>

	<!-- HERO SECTION -->
	<section class="bg-gradient-to-br <?php echo e($bidangPraktik->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> text-white relative overflow-hidden py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center slide-in-left">
				<div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-medium mb-6">
					<?php echo e($bidangPraktik->icon ?? '⚖️'); ?> Bidang Praktik Hukum
				</div>
				<h1 class="text-4xl sm:text-5xl font-bold leading-tight mb-6">
					<?php echo e($bidangPraktik->nama); ?>

				</h1>
				<p class="text-xl text-white/90 max-w-3xl mx-auto mb-8 leading-relaxed">
					Temukan rangkaian layanan dan keahlian kami dalam bidang <?php echo e($bidangPraktik->nama); ?> melalui penjelasan lengkap di bagian berikutnya.
				</p>
			</div>
		</div>
	</section>

	<!-- MAIN CONTENT -->
	<main class="py-12">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
				<!-- Main Content -->
				<div class="lg:col-span-2 space-y-8">
					<!-- Description Section -->
					<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
						<h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang Bidang Praktik</h2>
						<div class="prose prose-lg max-w-none text-gray-700">
							<p class="text-lg leading-relaxed mb-6">
								<?php echo e($bidangPraktik->deskripsi); ?>

							</p>
							<p class="text-gray-600 leading-relaxed">
								Kami memiliki pengalaman bertahun-tahun dalam menangani berbagai kasus di bidang <?php echo e($bidangPraktik->nama); ?>. Tim ahli hukum kami siap memberikan solusi hukum yang tepat dan efektif untuk kebutuhan Anda.
							</p>
						</div>
					</div>

					<!-- Services List -->
					<?php if($bidangPraktik->layanan && count($bidangPraktik->layanan) > 0): ?>
					<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
						<h2 class="text-3xl font-bold text-gray-900 mb-6">Layanan yang Tersedia</h2>
						<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
							<?php $__currentLoopData = $bidangPraktik->layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<div class="flex items-start gap-3 p-4 bg-gray-50 rounded-lg hover:bg-emerald-50 transition-colors">
								<div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold flex-shrink-0">
									✓
								</div>
								<div>
									<h3 class="font-semibold text-gray-900 mb-1"><?php echo e($layanan); ?></h3>
									<p class="text-sm text-gray-600">Layanan profesional dengan standar tinggi</p>
								</div>
							</div>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</div>
					</div>
					<?php endif; ?>

					<!-- Why Choose Us -->
					<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
						<h2 class="text-3xl font-bold text-gray-900 mb-6">Mengapa Memilih Kami?</h2>
						<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
							<div class="flex items-start gap-4">
								<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
									⭐
								</div>
								<div>
									<h3 class="font-bold text-gray-900 mb-2">Pengalaman Bertahun-tahun</h3>
									<p class="text-gray-600 text-sm">Tim ahli dengan pengalaman luas dalam menangani berbagai kasus hukum.</p>
								</div>
							</div>
							<div class="flex items-start gap-4">
								<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
									🎯
								</div>
								<div>
									<h3 class="font-bold text-gray-900 mb-2">Solusi Terbaik</h3>
									<p class="text-gray-600 text-sm">Kami memberikan solusi hukum yang tepat dan efektif untuk setiap kasus.</p>
								</div>
							</div>
							<div class="flex items-start gap-4">
								<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
									⚡
								</div>
								<div>
									<h3 class="font-bold text-gray-900 mb-2">Respon Cepat</h3>
									<p class="text-gray-600 text-sm">Tim kami siap merespon kebutuhan Anda dengan cepat dan profesional.</p>
								</div>
							</div>
							<div class="flex items-start gap-4">
								<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
									🔒
								</div>
								<div>
									<h3 class="font-bold text-gray-900 mb-2">Kerahasiaan Terjamin</h3>
									<p class="text-gray-600 text-sm">Kami menjaga kerahasiaan informasi klien dengan standar profesional tertinggi.</p>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Sidebar -->
				<div class="lg:col-span-1 space-y-6">
					<!-- CTA Card -->
					<div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-emerald-600 fade-in sticky top-6">
						<div class="text-center mb-6">
							<div class="w-20 h-20 bg-gradient-to-br <?php echo e($bidangPraktik->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> rounded-xl flex items-center justify-center text-white text-4xl mx-auto mb-4">
								<?php echo e($bidangPraktik->icon ?? '⚖️'); ?>

							</div>
							<h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo e($bidangPraktik->nama); ?></h3>
							<p class="text-gray-600 text-sm">Konsultasikan kebutuhan hukum Anda dengan tim ahli kami</p>
						</div>
						<div class="space-y-3">
							<a href="<?php echo e(route('konsultasi')); ?>" class="w-full bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors text-center block">
								Konsultasi Sekarang
							</a>
							<a href="tel:+6221234567" class="w-full border-2 border-emerald-600 text-emerald-600 px-6 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition-colors text-center block">
								Hubungi Kami
							</a>
						</div>
					</div>

					<!-- Related Bidang Praktik -->
					<?php if($relatedBidangPraktiks->count() > 0): ?>
					<div class="bg-white rounded-xl shadow-lg p-6 fade-in">
						<h3 class="text-xl font-bold text-gray-900 mb-4">Bidang Praktik Lainnya</h3>
						<div class="space-y-4">
							<?php $__currentLoopData = $relatedBidangPraktiks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<a href="<?php echo e(route('bidang-praktik.detail', $related->id)); ?>" class="block p-4 bg-gray-50 rounded-lg hover:bg-emerald-50 transition-colors">
								<div class="flex items-center gap-3">
									<div class="w-10 h-10 bg-gradient-to-br <?php echo e($related->warna_gradient ?? 'from-blue-500 to-indigo-600'); ?> rounded-lg flex items-center justify-center text-white text-lg flex-shrink-0">
										<?php echo e($related->icon ?? '⚖️'); ?>

									</div>
									<div class="flex-1">
										<h4 class="font-semibold text-gray-900"><?php echo e($related->nama); ?></h4>
										<p class="text-xs text-gray-600 line-clamp-2"><?php echo e(Str::limit($related->deskripsi, 60)); ?></p>
									</div>
								</div>
							</a>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</div>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- Back Button -->
			<div class="mt-12 text-center">
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
					</svg>
					Kembali ke Bidang Praktik
				</a>
			</div>
		</div>
	</main>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12 mt-12">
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
		document.getElementById('btnMenu').addEventListener('click', function() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		});

		// Animation on scroll
		const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.style.animationDelay = Math.random() * 0.3 + 's';
					entry.target.classList.add('fade-in');
				}
			});
		}, observerOptions);

		document.querySelectorAll('.fade-in').forEach(element => {
			observer.observe(element);
		});
	</script>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\bidang-praktik-detail.blade.php ENDPATH**/ ?>