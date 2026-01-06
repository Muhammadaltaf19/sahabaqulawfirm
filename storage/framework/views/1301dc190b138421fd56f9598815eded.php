<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Bidang Praktik - haloadvokat</title>
	<meta name="description" content="Layanan hukum profesional dalam berbagai bidang praktik hukum." />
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

		/* Icon animations */
		.practice-icon {
			transition: all 0.3s ease;
		}
		.practice-card:hover .practice-icon {
			transform: scale(1.1) rotate(5deg);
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

		/* Stats animation */
		.stats-item {
			transition: all 0.3s ease;
		}
		.stats-item:hover {
			transform: scale(1.05);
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
						<h1 class="text-lg font-semibold">haloadvokat</h1>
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

	<!-- HERO SECTION -->
	<section class="hero-grad text-white relative overflow-hidden py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center slide-in-left">
				<div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-medium mb-6">
					⚖️ Keahlian Hukum Profesional
				</div>
				<h1 class="text-4xl sm:text-5xl font-bold leading-tight mb-6">
					Bidang Praktik
					<span class="text-yellow-300 block">Hukum Kami</span>
				</h1>
				<p class="text-xl text-emerald-50 max-w-3xl mx-auto mb-8 leading-relaxed">
					Kami menyediakan layanan hukum komprehensif dengan keahlian mendalam di berbagai bidang praktik hukum untuk memenuhi kebutuhan klien korporasi dan individu.
				</p>
			</div>
		</div>
	</section>

	<!-- STATS SECTION -->
	<section class="py-16 bg-white">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
				<div class="stats-item fade-in">
					<div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo e($stats['kasus_ditangani'] ?? '500+'); ?></div>
					<div class="text-gray-600">Kasus Ditangani</div>
				</div>
				<div class="stats-item fade-in">
					<div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo e($stats['tingkat_keberhasilan'] ?? '95%'); ?></div>
					<div class="text-gray-600">Tingkat Keberhasilan</div>
				</div>
				<div class="stats-item fade-in">
					<div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo e($stats['bidang_keahlian'] ?? '15+'); ?></div>
					<div class="text-gray-600">Bidang Keahlian</div>
				</div>
				<div class="stats-item fade-in">
					<div class="text-3xl font-bold text-emerald-600 mb-2"><?php echo e($stats['tahun_pengalaman'] ?? '6+'); ?></div>
					<div class="text-gray-600">Tahun Pengalaman</div>
				</div>
			</div>
		</div>
	</section>

	<!-- MAIN PRACTICE AREAS -->
	<section class="py-16 bg-gray-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center mb-12 fade-in">
				<h2 class="text-3xl font-bold text-gray-900 mb-4">Bidang Keahlian Utama</h2>
				<p class="text-gray-600 max-w-2xl mx-auto">Layanan hukum profesional dengan keahlian mendalam dan pengalaman bertahun-tahun</p>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php $__empty_1 = true; $__currentLoopData = $bidangPraktiks ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
				<div class="practice-card bg-white rounded-xl shadow-lg p-8 fade-in">
					<div class="practice-icon w-16 h-16 bg-gradient-to-br <?php echo e($bidang->warna_gradient ?? 'from-blue-500 to-indigo-600'); ?> rounded-xl flex items-center justify-center text-white text-2xl mb-6">
						<?php echo e($bidang->icon ?? '⚖️'); ?>

					</div>
					<h3 class="text-xl font-bold text-gray-900 mb-4"><?php echo e($bidang->nama); ?></h3>
					<p class="text-gray-600 mb-6"><?php echo e(\Illuminate\Support\Str::limit($bidang->deskripsi, 140)); ?></p>
					<?php if($bidang->layanan && count($bidang->layanan) > 0): ?>
					<ul class="space-y-2 text-sm text-gray-600 mb-6">
						<?php $__currentLoopData = $bidang->layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<li class="flex items-center gap-2">
							<span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
							<?php echo e($layanan); ?>

						</li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
					<?php endif; ?>
					<a href="<?php echo e(route('bidang-praktik.detail', $bidang->id)); ?>" class="inline-flex items-center text-emerald-600 font-semibold hover:text-emerald-700">
						Lihat Detail →
					</a>
				</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
				<div class="col-span-full text-center py-12">
					<p class="text-gray-500">Belum ada bidang praktik yang tersedia.</p>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- PROCESS SECTION -->
	<section class="py-16 bg-white">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center mb-12 fade-in">
				<h2 class="text-3xl font-bold text-gray-900 mb-4">Proses Kerja Kami</h2>
				<p class="text-gray-600 max-w-2xl mx-auto">Metodologi yang terstruktur dan transparan untuk memberikan layanan hukum terbaik</p>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
				<div class="text-center fade-in">
					<div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl font-bold mx-auto mb-4">1</div>
					<h3 class="font-bold text-gray-900 mb-2">Konsultasi Awal</h3>
					<p class="text-gray-600 text-sm">Analisis mendalam terhadap kasus dan kebutuhan hukum klien</p>
				</div>
				<div class="text-center fade-in">
					<div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl font-bold mx-auto mb-4">2</div>
					<h3 class="font-bold text-gray-900 mb-2">Strategi Hukum</h3>
					<p class="text-gray-600 text-sm">Penyusunan strategi hukum yang tepat dan efektif</p>
				</div>
				<div class="text-center fade-in">
					<div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl font-bold mx-auto mb-4">3</div>
					<h3 class="font-bold text-gray-900 mb-2">Eksekusi</h3>
					<p class="text-gray-600 text-sm">Pelaksanaan strategi dengan monitoring berkala</p>
				</div>
				<div class="text-center fade-in">
					<div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl font-bold mx-auto mb-4">4</div>
					<h3 class="font-bold text-gray-900 mb-2">Evaluasi</h3>
					<p class="text-gray-600 text-sm">Evaluasi hasil dan follow-up berkelanjutan</p>
				</div>
			</div>
		</div>
	</section>

	<!-- CTA SECTION -->
	<section class="py-16 bg-emerald-600">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<div class="text-white fade-in">
				<h2 class="text-3xl font-bold mb-4">Butuh Bantuan Hukum?</h2>
				<p class="text-emerald-100 mb-8 max-w-2xl mx-auto">
					Tim ahli hukum kami siap membantu menyelesaikan masalah hukum Anda dengan solusi yang tepat dan efektif.
				</p>
				<div class="flex flex-col sm:flex-row gap-4 justify-center">
					<a href="<?php echo e(route('konsultasi')); ?>" class="px-8 py-3 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
						Konsultasi Sekarang
					</a>
					<a href="tel:+6221234567" class="px-8 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-emerald-600 transition-colors">
						Hubungi Sekarang
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12 mt-16">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
				<div>
					<div class="flex items-center gap-3 mb-4">
						<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
						<div>
							<h3 class="font-semibold">haloadvokat</h3>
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
				<p>&copy; 2024 haloadvokat. All rights reserved.</p>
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

		document.querySelectorAll('.practice-card, .stats-item, .fade-in').forEach(element => {
			observer.observe(element);
		});
	</script>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views/bidang-praktik.blade.php ENDPATH**/ ?>