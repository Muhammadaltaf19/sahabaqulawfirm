<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Konsultasi Hukum - haloadvokat</title>
	<meta name="description" content="Konsultasi hukum profesional dengan tim ahli berpengalaman. Dapatkan solusi hukum terbaik untuk kebutuhan Anda." />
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

		/* Form enhancements */
		.form-input {
			transition: all 0.3s ease;
		}
		.form-input:focus {
			transform: translateY(-2px);
			box-shadow: var(--shadow);
		}

		/* Service card enhancements */
		.service-card {
			position: relative;
			overflow: hidden;
			transition: all 0.4s ease;
		}
		.service-card::before {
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
		.service-card:hover::before {
			transform: translateX(100%);
		}
		.service-card:hover {
			transform: translateY(-8px);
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

		/* Contact method cards */
		.contact-card {
			transition: all 0.3s ease;
		}
		.contact-card:hover {
			transform: scale(1.05);
		}

		/* Step indicators */
		.step-indicator {
			transition: all 0.3s ease;
		}
		.step-indicator:hover {
			transform: scale(1.1);
		}

		/* Floating animations */
		.float-animation {
			animation: float 6s ease-in-out infinite;
		}
		.float-reverse {
			animation: floatReverse 8s ease-in-out infinite;
		}
		.pulse-animation {
			animation: pulse 4s ease-in-out infinite;
		}
		@keyframes float {
			0%, 100% { transform: translateY(0px) rotate(0deg); }
			50% { transform: translateY(-20px) rotate(5deg); }
		}
		@keyframes floatReverse {
			0%, 100% { transform: translateY(0px) rotate(0deg); }
			50% { transform: translateY(15px) rotate(-3deg); }
		}
		@keyframes pulse {
			0%, 100% { transform: scale(1); opacity: 0.7; }
			50% { transform: scale(1.1); opacity: 0.9; }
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
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>" class="text-emerald-700 font-semibold">Konsultasi</a>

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
			<a href="<?php echo e(route('bidang-praktik')); ?>" class="py-2">Bidang Praktik</a>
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
				<?php
					$hero_badge = \App\Models\Pengaturan::getValue('konsultasi_hero_badge', '🏪 Toko Hukum Terpercaya');
					$hero_title = \App\Models\Pengaturan::getValue('konsultasi_hero_title', 'Temukan Layanan Hukum');
					$hero_subtitle = \App\Models\Pengaturan::getValue('konsultasi_hero_subtitle', 'Profesional');
					$hero_description = \App\Models\Pengaturan::getValue('konsultasi_hero_description', 'Jelajahi berbagai layanan hukum dari advokat berpengalaman dengan berbagai keahlian dan spesialisasi.');
				?>
				<div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-medium mb-6">
					<?php echo e($hero_badge); ?>

				</div>
				<h1 class="text-4xl sm:text-5xl font-bold leading-tight mb-6">
					<?php echo e($hero_title); ?>

					<span class="text-yellow-300 block"><?php echo e($hero_subtitle); ?></span>
				</h1>
				<p class="text-xl text-emerald-50 max-w-3xl mx-auto mb-8 leading-relaxed">
					<?php echo e($hero_description); ?>

				</p>
			</div>
		</div>

		<!-- Floating decorations -->
		<div class="pointer-events-none absolute -right-20 -top-20 w-96 h-96 rounded-full bg-white/5 blur-3xl float-animation"></div>
		<div class="pointer-events-none absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-yellow-300/10 blur-3xl float-reverse"></div>
		<div class="pointer-events-none absolute top-1/2 left-1/4 w-32 h-32 rounded-full bg-white/5 blur-2xl pulse-animation"></div>
	</section>

	<!-- MAIN CONTENT -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
		<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
			<!-- Filter Sidebar -->
			<aside class="lg:col-span-1">
				<div class="bg-white p-6 rounded-xl shadow-lg sticky top-6 border border-gray-200">
					<div class="flex items-center justify-between mb-4">
						<h3 class="font-bold text-lg text-gray-900">Filter</h3>
						<button id="clearAllFilters" class="text-emerald-600 hover:text-emerald-700 font-medium text-sm">
						Hapus semua
					</button>
					</div>

					<!-- Topik Hukum -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Topik Hukum</h4>
						<div class="space-y-2">
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="akuntan">
								<span class="text-sm text-gray-700">Akuntan</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="arbitrase">
								<span class="text-sm text-gray-700">Arbitrase</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="asuransi">
								<span class="text-sm text-gray-700">Asuransi</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="bani">
								<span class="text-sm text-gray-700">BANI</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="bea-cukai">
								<span class="text-sm text-gray-700">Bea Cukai</span>
							</label>
						</div>
						<button class="text-emerald-600 hover:text-emerald-700 font-medium text-sm mt-2">
							Lihat semua
						</button>
					</div>

					<!-- Lokasi Advokat -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Lokasi Advokat</h4>
						<div class="space-y-2">
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="location-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="jakarta-pusat">
								<span class="text-sm text-gray-700">Jakarta Pusat</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="location-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="jakarta-utara">
								<span class="text-sm text-gray-700">Jakarta Utara</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="location-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="jakarta-barat">
								<span class="text-sm text-gray-700">Jakarta Barat</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="location-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="jakarta-timur">
								<span class="text-sm text-gray-700">Jakarta Timur</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="location-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="jakarta-selatan">
								<span class="text-sm text-gray-700">Jakarta Selatan</span>
							</label>
						</div>
						<button class="text-emerald-600 hover:text-emerald-700 font-medium text-sm mt-2">
							Lihat semua
						</button>
					</div>

					<!-- Range Harga -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Range Harga</h4>
						<div class="space-y-3">
							<div>
								<label class="block text-xs text-gray-600 mb-1">Terendah</label>
								<input type="number" id="minPrice" placeholder="Rp 50.000" value="50000" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:border-emerald-500 focus:ring-1 focus:ring-emerald-200">
							</div>
							<div>
								<label class="block text-xs text-gray-600 mb-1">Tertinggi</label>
								<input type="number" id="maxPrice" placeholder="Rp 50.000.000" value="50000000" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:border-emerald-500 focus:ring-1 focus:ring-emerald-200">
							</div>
						</div>
					</div>

					<!-- Rating -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Rating</h4>
						<div class="space-y-2">
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="rating-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="5">
								<span class="text-sm text-gray-700 flex items-center gap-1">
									⭐ Rating 5
								</span>
							</label>
						</div>
					</div>
				</div>
			</aside>

			<!-- Layanan List -->
			<section class="lg:col-span-3">
				<!-- Results Header -->
				<div class="mb-6">
					<p class="text-gray-600">Menampilkan <span id="layananCount" class="text-emerald-600 font-semibold"><?php echo e(count($layanans ?? [])); ?></span> Toko Hukum</p>
				</div>

				<!-- Layanan Grid -->
				<div id="layananGrid" class="space-y-6">
					<?php $__empty_1 = true; $__currentLoopData = $layanans ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<!-- Layanan Card -->
					<div class="layanan-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
						 data-kategori="<?php echo e(strtolower(str_replace(' ', '-', $layanan->kategori))); ?>"
						 data-topik="<?php echo e(strtolower($layanan->kategori)); ?>"
						 data-price="<?php echo e($layanan->harga_mulai ?? 0); ?>"
						 data-rating="<?php echo e($layanan->rating ?? 0); ?>">
						<div class="flex items-center border border-gray-200 rounded-xl">
							<!-- Image -->
							<div class="w-64 h-48 bg-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0 relative">
								<?php if($layanan->gambar): ?>
									<img src="<?php echo e(asset('storage/' . $layanan->gambar)); ?>" alt="<?php echo e($layanan->judul); ?>" class="w-full h-full object-cover">
										<?php else: ?>
									<div class="w-full h-full bg-gradient-to-br <?php echo e($layanan->bidangPraktik->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> flex items-center justify-center">
										<span class="text-6xl text-white opacity-50">⚖️</span>
									</div>
								<?php endif; ?>
								<?php if($layanan->premium): ?>
								<div class="absolute bottom-2 left-2 px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full flex items-center gap-1 shadow-md">
									<span>⭐</span>
									<span>Premium</span>
								</div>
								<?php endif; ?>
							</div>

							<!-- Content -->
							<div class="flex-1 p-6">
								<div class="flex items-center justify-between gap-6 h-full">
									<div class="flex-1">
										<div class="flex items-center gap-3 mb-3">
											<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full"><?php echo e($layanan->kategori); ?></span>
											<?php if($layanan->tim): ?>
											<div class="w-8 h-8 bg-gradient-to-br <?php echo e($layanan->tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> rounded-full flex items-center justify-center text-white text-xs font-bold">
												<?php echo e(strtoupper(substr($layanan->tim->nama, 0, 2))); ?>

											</div>
											<?php endif; ?>
										</div>

										<h3 class="text-xl font-bold text-gray-900 mb-2">
											<?php if($layanan->tim): ?>
												<?php echo e($layanan->tim->nama); ?><?php echo e($layanan->tim->gelar ? ', ' . $layanan->tim->gelar : ''); ?>

										<?php else: ?>
												<?php echo e($layanan->judul); ?>

											<?php endif; ?>
										</h3>
										<p class="text-sm font-semibold text-gray-700 mb-3"><?php echo e($layanan->judul); ?></p>

										<div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
											<span class="flex items-center gap-1">
												👥 <?php echo e($layanan->total_klien); ?> klien
											</span>
											<span class="flex items-center gap-1">
												⭐ <?php echo e(number_format($layanan->rating, 1)); ?> (<?php echo e($layanan->total_review); ?> reviews)
											</span>
										</div>

										<div class="text-sm text-emerald-600 font-semibold mb-4">
											Mulai dari: Rp <?php echo e(number_format($layanan->harga_mulai, 0, ',', '.')); ?>

										</div>
									</div>

									<div class="ml-4 flex-shrink-0 self-center">
										<a href="<?php echo e(route('layanan.detail', $layanan->id)); ?>" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors inline-block whitespace-nowrap">
												Lihat Layanan
											</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
					<div class="text-center py-12">
						<p class="text-gray-500">Belum ada layanan yang tersedia.</p>
					</div>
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
		document.getElementById('btnMenu')?.addEventListener('click', function() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		});

		// Layanan Filter Functionality
		const layananCards = document.querySelectorAll('.layanan-card');
		const layananCountElement = document.getElementById('layananCount');
		const topicFilters = document.querySelectorAll('.topic-filter');
		const locationFilters = document.querySelectorAll('.location-filter');
		const ratingFilters = document.querySelectorAll('.rating-filter');
		const minPriceInput = document.getElementById('minPrice');
		const maxPriceInput = document.getElementById('maxPrice');
		const clearAllFiltersBtn = document.getElementById('clearAllFilters');

		function updateLayananCount() {
			const visibleCards = document.querySelectorAll('.layanan-card:not([style*="display: none"])');
			if (layananCountElement) {
				layananCountElement.textContent = visibleCards.length;
			}
		}

		function filterLayanan() {
			const selectedTopics = Array.from(topicFilters).filter(f => f.checked).map(f => f.value);
			const selectedLocations = Array.from(locationFilters).filter(f => f.checked).map(f => f.value);
			const selectedRatings = Array.from(ratingFilters).filter(f => f.checked).map(f => f.value);
			const minPrice = parseFloat(minPriceInput?.value) || 0;
			const maxPrice = parseFloat(maxPriceInput?.value) || Infinity;

			layananCards.forEach(card => {
				const topik = card.dataset.topik || '';
				const kategori = card.dataset.kategori || '';
				const price = parseFloat(card.dataset.price) || 0;
				const rating = parseFloat(card.dataset.rating) || 0;

				let show = true;

				// Topic filter
				if (selectedTopics.length > 0) {
					const hasMatchingTopic = selectedTopics.some(topic =>
						topik.toLowerCase().includes(topic.toLowerCase()) ||
						kategori.toLowerCase().includes(topic.toLowerCase())
					);
					if (!hasMatchingTopic) {
						show = false;
					}
				}

				// Location filter (skip for now as we don't have location data)
				if (selectedLocations.length > 0) {
					// Location filter logic can be added when location data is available
				}

				// Rating filter
				if (selectedRatings.length > 0) {
					const minRating = Math.min(...selectedRatings.map(r => parseFloat(r)));
					if (rating < minRating) {
					show = false;
					}
				}

				// Price filter
				if (price < minPrice || price > maxPrice) {
					show = false;
				}

				card.style.display = show ? '' : 'none';
			});

			updateLayananCount();
		}

		// Event listeners
		topicFilters.forEach(filter => filter.addEventListener('change', filterLayanan));
		locationFilters.forEach(filter => filter.addEventListener('change', filterLayanan));
		ratingFilters.forEach(filter => filter.addEventListener('change', filterLayanan));
		if (minPriceInput) minPriceInput.addEventListener('input', filterLayanan);
		if (maxPriceInput) maxPriceInput.addEventListener('input', filterLayanan);

		// Clear all filters
		if (clearAllFiltersBtn) {
		clearAllFiltersBtn.addEventListener('click', () => {
			topicFilters.forEach(f => f.checked = false);
			locationFilters.forEach(f => f.checked = false);
				ratingFilters.forEach(f => f.checked = false);
				if (minPriceInput) minPriceInput.value = '50000';
				if (maxPriceInput) maxPriceInput.value = '50000000';
				filterLayanan();
		});
		}

		// Initialize count
		updateLayananCount();
	</script>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views/konsultasi.blade.php ENDPATH**/ ?>