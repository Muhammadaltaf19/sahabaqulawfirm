<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>haloadvokat</title>
	<meta name="description" content="Template gabungan portal hukum & profil firma hukum. HTML + Tailwind CSS (CDN)." />
	<!-- Tailwind Play CDN (suitable untuk prototyping). For production, build Tailwind properly. -->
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

		/* Enhanced slider dots */
		.slider-dot {
			width: 12px;
			height: 12px;
			transition: all 0.3s ease;
			transform: scale(0.8);
		}
		.slider-dot.active {
			background-color: var(--primary);
			transform: scale(1.2);
			box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
		}

		/* Floating animations */
		@keyframes float {
			0%, 100% { transform: translateY(0px); }
			50% { transform: translateY(-20px); }
		}
		@keyframes floatReverse {
			0%, 100% { transform: translateY(0px); }
			50% { transform: translateY(20px); }
		}
		.float-animation { animation: float 6s ease-in-out infinite; }
		.float-reverse { animation: floatReverse 8s ease-in-out infinite; }

		/* Card hover effects */
		.card-hover {
			transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
		}
		.card-hover:hover {
			transform: translateY(-8px) scale(1.02);
			box-shadow: var(--shadow);
		}

		/* Pulse animation */
		@keyframes pulse {
			0%, 100% { opacity: 1; }
			50% { opacity: 0.7; }
		}
		.pulse-animation { animation: pulse 2s ease-in-out infinite; }

		/* Slide in animations */
		@keyframes slideInLeft {
			from { transform: translateX(-100px); opacity: 0; }
			to { transform: translateX(0); opacity: 1; }
		}
		@keyframes slideInRight {
			from { transform: translateX(100px); opacity: 0; }
			to { transform: translateX(0); opacity: 1; }
		}
		@keyframes slideInUp {
			from { transform: translateY(50px); opacity: 0; }
			to { transform: translateY(0); opacity: 1; }
		}
		.slide-in-left { animation: slideInLeft 0.8s ease-out; }
		.slide-in-right { animation: slideInRight 0.8s ease-out; }
		.slide-in-up { animation: slideInUp 0.8s ease-out; }

		/* Glow effects */
		.glow-effect {
			box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
		}
		.glow-effect:hover {
			box-shadow: 0 0 30px rgba(16, 185, 129, 0.5);
		}

		/* Interactive elements */
		.interactive-btn {
			position: relative;
			overflow: hidden;
		}
		.interactive-btn::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
			transition: left 0.5s;
		}
		.interactive-btn:hover::before {
			left: 100%;
		}

		/* News card enhancements */
		.news-card {
			position: relative;
			overflow: hidden;
		}
		.news-card::before {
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
		.news-card:hover::before {
			transform: translateX(100%);
		}

		/* Stats counter animation */
		.counter {
			font-variant-numeric: tabular-nums;
		}

		/* Parallax effect */
		.parallax {
			transform: translateZ(0);
			will-change: transform;
		}

		/* Team card enhancements */
		.team-card {
			position: relative;
			overflow: hidden;
			transition: all 0.4s ease;
		}
		.team-card::before {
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
		.team-card:hover::before {
			transform: translateX(100%);
		}
		.team-card:hover {
			transform: translateY(-8px);
			box-shadow: var(--shadow);
		}

		/* Toko card enhancements */
		.toko-card {
			transition: all 0.4s ease;
		}
		.toko-card:hover {
			transform: translateY(-4px);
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
					<a href="<?php echo e(route('home')); ?>" class="text-emerald-700 font-semibold">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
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

	<!-- HERO (search + highlight) -->
	<section class="hero-grad text-white relative overflow-hidden min-h-screen flex items-center">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
				<div class="slide-in-left">
					<div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-medium mb-6 pulse-animation">
						🏆 Firma Hukum Terpercaya
					</div>
					<h1 class="text-5xl sm:text-6xl font-bold leading-tight mb-6">
						Solusi Hukum
						<span class="text-yellow-300 block">Terpercaya</span>
					</h1>
					<p class="text-xl text-emerald-50 max-w-2xl mb-8 leading-relaxed">
						Kami adalah firma hukum yang berfokus pada solusi strategis dan berintegritas untuk kebutuhan korporasi, litigasi, dan pidana. Kami mendampingi klien dari perencanaan, negosiasi, hingga penyelesaian sengketa dengan pendekatan yang human-centered dan berbasis data.
					</p>

					<div class="flex flex-wrap gap-4 mb-8">
						<a href="<?php echo e(route('konsultasi')); ?>" class="interactive-btn bg-white text-emerald-700 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 glow-effect">
							💬 Konsultasi Sekarang
						</a>
						<a href="<?php echo e(route('bidang-praktik')); ?>" class="interactive-btn bg-white/10 text-white px-8 py-4 rounded-lg font-semibold hover:bg-white/20 transition-all duration-300 border border-white/30">
							⚖️ Lihat Layanan
						</a>
					</div>

					<!-- Stats -->
					<div class="grid grid-cols-3 gap-6">
						<div class="text-center">
							<div class="text-3xl font-bold counter" data-target="<?php echo e(str_replace('+', '', $stats['kasus_ditangani'] ?? '500')); ?>">0</div>
							<div class="text-sm text-emerald-200">Kasus Ditangani</div>
						</div>
						<div class="text-center">
							<div class="text-3xl font-bold counter" data-target="<?php echo e(str_replace('%', '', $stats['tingkat_keberhasilan'] ?? '95')); ?>">0</div>
							<div class="text-sm text-emerald-200">% Keberhasilan</div>
						</div>
						<div class="text-center">
							<div class="text-3xl font-bold counter" data-target="<?php echo e(str_replace('+', '', $stats['bidang_keahlian'] ?? '15')); ?>">0</div>
							<div class="text-sm text-emerald-200">Bidang Keahlian</div>
						</div>
					</div>
				</div>

				<div class="slide-in-right">
					<div class="relative">
						<!-- Main highlight card -->
						<?php if($featuredBerita): ?>
						<div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20 card-hover">
							<div class="flex items-center gap-3 mb-4">
								<div class="w-3 h-3 bg-red-500 rounded-full pulse-animation"></div>
								<span class="text-sm font-medium">ARTIKEL TERBARU</span>
							</div>
							<h3 class="text-xl font-bold mb-3"><?php echo e($featuredBerita->judul); ?></h3>
							<p class="text-sm text-emerald-50/80 mb-4"><?php echo e(Str::limit(strip_tags($featuredBerita->konten), 120)); ?></p>
							<div class="flex items-center justify-between">
								<span class="text-xs text-emerald-200"><?php echo e($featuredBerita->created_at->format('d F Y')); ?></span>
								<a href="<?php echo e(route('berita.detail', $featuredBerita->slug)); ?>" class="text-sm font-medium hover:text-yellow-300 transition-colors">Baca Selengkapnya →</a>
							</div>
						</div>
						<?php else: ?>
						<div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20 card-hover">
							<div class="flex items-center gap-3 mb-4">
								<div class="w-3 h-3 bg-red-500 rounded-full pulse-animation"></div>
								<span class="text-sm font-medium">ARTIKEL TERBARU</span>
							</div>
							<h3 class="text-xl font-bold mb-3">Berita Hukum Terkini</h3>
							<p class="text-sm text-emerald-50/80 mb-4">Dapatkan informasi terkini seputar perkembangan hukum dan regulasi terbaru.</p>
							<div class="flex items-center justify-between">
								<span class="text-xs text-emerald-200">Terbaru</span>
								<a href="<?php echo e(route('berita')); ?>" class="text-sm font-medium hover:text-yellow-300 transition-colors">Lihat Semua →</a>
							</div>
						</div>
						<?php endif; ?>

						<!-- Floating cards -->
						<div class="absolute -top-4 -right-4 w-24 h-24 bg-yellow-400/20 rounded-full float-animation"></div>
						<div class="absolute -bottom-4 -left-4 w-16 h-16 bg-blue-400/20 rounded-full float-reverse"></div>
					</div>
				</div>
			</div>
		</div>

		<!-- Enhanced floating decorations -->
		<div class="pointer-events-none absolute -right-20 -top-20 w-96 h-96 rounded-full bg-white/5 blur-3xl float-animation"></div>
		<div class="pointer-events-none absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-yellow-300/10 blur-3xl float-reverse"></div>
		<div class="pointer-events-none absolute top-1/2 left-1/4 w-32 h-32 rounded-full bg-white/5 blur-2xl pulse-animation"></div>
	</section>

	<!-- MAIN CONTENT -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
		<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
			<!-- News column -->
			<section id="berita" class="lg:col-span-3">
				<div class="flex items-center justify-between mb-6">
					<div>
						<h2 class="text-3xl font-bold text-gray-900 mb-2">Berita Terbaru</h2>
						<p class="text-gray-600">Informasi hukum terkini dan terpercaya</p>
					</div>
					<a href="<?php echo e(route('berita')); ?>" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Lihat semua →</a>
				</div>

				<!-- Toolbar: Pencarian & Filter Kategori -->
				<div class="flex flex-col sm:flex-row gap-3 mb-6">
					<form id="searchForm" class="flex-1">
						<div class="relative">
							<input id="searchInput" type="text" placeholder="Cari berita hukum..." class="w-full rounded-lg px-4 py-3 border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 pr-24 transition-colors" />
							<button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-emerald-600 text-white text-sm rounded-md hover:bg-emerald-700 transition-colors">Cari</button>
						</div>
					</form>
					<div class="flex flex-wrap items-center gap-2">
						<button class="chip px-4 py-2 rounded-full bg-emerald-600 text-white text-sm font-semibold transition-all" data-filter="all">Semua</button>
						<button class="chip px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm hover:bg-emerald-100 hover:text-emerald-700 transition-all" data-filter="putusan">Putusan</button>
						<button class="chip px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm hover:bg-emerald-100 hover:text-emerald-700 transition-all" data-filter="regulasi">Regulasi</button>
						<button class="chip px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm hover:bg-emerald-100 hover:text-emerald-700 transition-all" data-filter="analisis">Analisis</button>
						<button class="chip px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm hover:bg-emerald-100 hover:text-emerald-700 transition-all" data-filter="opini">Opini</button>
					</div>
				</div>

				<div id="newsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
					<?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
						<article class="news-card bg-white rounded-xl shadow-lg overflow-hidden card-hover group" data-category="<?php echo e($berita->kategori ?? 'all'); ?>">
							<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>">
								<?php if($berita->gambar): ?>
									<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
										<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full h-full object-cover">
										<div class="absolute inset-0 bg-black/10"></div>
								<?php else: ?>
									<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600 relative">
										<div class="absolute inset-0 bg-black/10"></div>
								<?php endif; ?>
								<?php if($berita->kategori): ?>
									<div class="absolute top-4 left-4">
										<span class="px-3 py-1 bg-emerald-600 text-white text-xs font-medium rounded-full"><?php echo e(strtoupper(str_replace('_', ' ', $berita->kategori))); ?></span>
									</div>
								<?php endif; ?>
								</div>
							</a>
							<div class="p-6">
								<div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
									<span>📅 <?php echo e($berita->created_at->format('d F Y')); ?></span>
									<span>•</span>
									<span>👤 <?php echo e($berita->penulis ?? 'Tim Legal'); ?></span>
								</div>
								<h3 class="font-bold text-lg mb-3 group-hover:text-emerald-600 transition-colors">
									<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="hover:text-emerald-600"><?php echo e($berita->judul); ?></a>
								</h3>
								<p class="text-sm text-gray-600 mb-4 line-clamp-2"><?php echo e(Str::limit(strip_tags($berita->konten), 100)); ?></p>
								<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="inline-flex items-center text-emerald-600 font-medium hover:text-emerald-700 transition-colors">
									Baca selengkapnya
									<svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
									</svg>
								</a>
							</div>
						</article>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
						<div class="col-span-2 text-center py-12">
							<p class="text-gray-500">Belum ada berita yang dipublikasikan.</p>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Sidebar: categories + firm profile quick -->
			<aside class="space-y-6">
				<div class="bg-white p-4 rounded-xl shadow-lg">
					<h3 class="font-semibold text-gray-900 mb-3">Kategori Berita</h3>
					<ul class="space-y-2 text-sm">
						<li><a href="<?php echo e(route('berita')); ?>" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							<span class="w-2 h-2 bg-emerald-500 rounded-full"></span>Putusan
						</a></li>
						<li><a href="<?php echo e(route('berita')); ?>" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							<span class="w-2 h-2 bg-blue-500 rounded-full"></span>Regulasi
						</a></li>
						<li><a href="<?php echo e(route('berita')); ?>" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							<span class="w-2 h-2 bg-purple-500 rounded-full"></span>Analisis
						</a></li>
						<li><a href="<?php echo e(route('berita')); ?>" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							<span class="w-2 h-2 bg-orange-500 rounded-full"></span>Opini
						</a></li>
					</ul>
				</div>

				<div id="peraturan" class="bg-white p-4 rounded-xl shadow-lg">
					<h3 class="font-semibold text-gray-900 mb-3">Quick Links</h3>
					<ul class="space-y-2 text-sm">
						<li><a href="#" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							📜 Peraturan Nasional (JDIH)
						</a></li>
						<li><a href="#" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							⚖️ Putusan Mahkamah Agung
						</a></li>
						<li><a href="#" class="text-gray-600 hover:text-emerald-600 transition-colors flex items-center gap-2">
							🏛️ Mahkamah Konstitusi
						</a></li>
					</ul>
				</div>

				<div class="bg-gradient-to-br from-emerald-50 to-teal-50 p-6 rounded-xl shadow-lg border-2 border-emerald-200">
					<h3 class="font-semibold text-gray-900 mb-3">Profil Firma</h3>
					<p class="text-sm text-gray-700 mb-2"><strong class="text-emerald-700">haloadvokat</strong></p>
					<p class="text-sm text-gray-600 mb-4">Firma hukum profesional dengan keahlian di berbagai bidang hukum bisnis, litigasi, pidana, dan keluarga.</p>
					<a href="<?php echo e(route('tentang-kami')); ?>" class="inline-flex items-center text-sm text-emerald-600 hover:text-emerald-700 font-semibold">
						Tentang Kami →
					</a>
				</div>
			</aside>
		</div>

		<!-- Practice Areas -->
		<section id="praktik" class="mt-16 bg-gradient-to-br from-gray-50 to-emerald-50 p-8 rounded-2xl shadow-lg">
			<div class="flex items-center justify-between mb-8">
				<div>
					<h2 class="text-3xl font-bold text-gray-900 mb-2">Bidang Praktik Kami</h2>
					<p class="text-gray-600">Spesialisasi hukum yang komprehensif dengan tim ahli berpengalaman</p>
				</div>
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="interactive-btn bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all duration-300 glow-effect">
					Lihat Semua →
				</a>
			</div>
			<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
				<?php $__empty_1 = true; $__currentLoopData = $bidangPraktiks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 cursor-pointer card-hover" onclick="window.location.href='<?php echo e(route('bidang-praktik.detail', $bidang->id)); ?>'">
						<div class="w-12 h-12 bg-gradient-to-br <?php echo e($bidang->warna_gradient ?? 'from-blue-500 to-indigo-600'); ?> rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
							<span class="text-2xl"><?php echo e($bidang->icon ?? '⚖️'); ?></span>
						</div>
						<h4 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-emerald-600 transition-colors"><?php echo e($bidang->nama); ?></h4>
						<p class="text-gray-600 mb-4"><?php echo e(Str::limit($bidang->deskripsi, 80)); ?></p>
						<div class="flex items-center text-emerald-600 font-medium group-hover:text-emerald-700">
							<span class="text-sm">Lihat Detail</span>
							<svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
							</svg>
						</div>
					</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
					<div class="col-span-3 text-center py-12">
						<p class="text-gray-500">Belum ada bidang praktik yang tersedia.</p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Team Section -->
		<section id="tim" class="mt-16 bg-white p-8 rounded-2xl shadow-lg">
			<div class="flex items-center justify-between mb-8">
				<div>
					<h2 class="text-3xl font-bold text-gray-900 mb-2">Tim Ahli Hukum Kami</h2>
					<p class="text-gray-600">Tim profesional berpengalaman yang siap membantu kebutuhan hukum Anda</p>
				</div>
				<a href="<?php echo e(route('tim')); ?>" class="interactive-btn bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all duration-300 glow-effect">
					Lihat Semua →
				</a>
			</div>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
				<?php $__empty_1 = true; $__currentLoopData = $tims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<div class="team-card bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300">
						<div class="relative mb-4">
							<?php if($tim->foto): ?>
								<img src="<?php echo e(asset('storage/' . $tim->foto)); ?>" alt="<?php echo e($tim->nama); ?>" class="w-20 h-20 rounded-full object-cover mx-auto">
							<?php else: ?>
								<div class="w-20 h-20 bg-gradient-to-br <?php echo e($tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto">
									<?php echo e(strtoupper(substr($tim->nama, 0, 2))); ?>

								</div>
							<?php endif; ?>
							<?php if($tim->premium): ?>
								<div class="absolute -bottom-1 -left-1 px-2 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full">
									Premium
								</div>
							<?php endif; ?>
						</div>
						<h3 class="text-lg font-bold text-gray-900 mb-1 text-center"><?php echo e($tim->nama); ?><?php echo e($tim->gelar ? ', ' . $tim->gelar : ''); ?></h3>
						<p class="text-sm text-gray-600 mb-3 text-center"><?php echo e($tim->posisi ?? 'Advokat'); ?></p>
						<?php if($tim->keahlian && count($tim->keahlian) > 0): ?>
							<div class="flex flex-wrap gap-1 justify-center mb-3">
								<?php $__currentLoopData = array_slice($tim->keahlian, 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keahlian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full"><?php echo e($keahlian); ?></span>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							</div>
						<?php endif; ?>
						<div class="text-center">
							<span class="text-sm font-semibold text-emerald-600">Mulai Dari Rp <?php echo e(number_format($tim->harga_mulai ?? 0, 0, ',', '.')); ?></span>
						</div>
					</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
					<div class="col-span-4 text-center py-12">
						<p class="text-gray-500">Belum ada tim yang tersedia.</p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Konsultasi / Toko Hukum Section -->
		<section id="konsultasi" class="mt-16 bg-gradient-to-br from-gray-50 to-emerald-50 p-8 rounded-2xl shadow-lg">
			<div class="flex items-center justify-between mb-8">
				<div>
					<h2 class="text-3xl font-bold text-gray-900 mb-2">Toko Hukum</h2>
					<p class="text-gray-600">Temukan layanan hukum profesional dari advokat berpengalaman</p>
				</div>
				<a href="<?php echo e(route('konsultasi')); ?>" class="interactive-btn bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-all duration-300 glow-effect">
					Lihat Semua →
				</a>
			</div>
			<div class="space-y-6">
				<?php $__empty_1 = true; $__currentLoopData = $layanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<div class="toko-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300"
						 data-name="<?php echo e($layanan->tim->nama ?? ''); ?>"
						 data-topics="<?php echo e(strtolower($layanan->kategori ?? '')); ?>"
						 data-price="<?php echo e($layanan->harga_mulai ?? 0); ?>">
						<div class="flex">
							<!-- Image -->
							<div class="w-48 h-48 flex items-center justify-center flex-shrink-0 overflow-hidden">
								<?php if($layanan->gambar): ?>
									<img src="<?php echo e(asset('storage/' . $layanan->gambar)); ?>" alt="<?php echo e($layanan->judul); ?>" class="w-full h-full object-cover">
								<?php else: ?>
									<div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
										<div class="text-center text-gray-500">
											<div class="text-4xl mb-2">⚖️</div>
											<div class="text-sm font-semibold"><?php echo e($layanan->kategori ?? 'LAYANAN HUKUM'); ?></div>
										</div>
									</div>
								<?php endif; ?>
							</div>
							<!-- Content -->
							<div class="flex-1 p-6">
								<div class="flex items-start justify-between">
									<div class="flex-1">
										<div class="flex items-center gap-3 mb-3">
											<?php if($layanan->kategori): ?>
												<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full"><?php echo e(strtoupper($layanan->kategori)); ?></span>
											<?php endif; ?>
											<?php if($layanan->tim): ?>
												<div class="w-8 h-8 bg-gradient-to-br <?php echo e($layanan->tim->warna_gradient ?? 'from-blue-500 to-indigo-600'); ?> rounded-full flex items-center justify-center text-white text-sm font-bold">
													<?php echo e(strtoupper(substr($layanan->tim->nama, 0, 2))); ?>

												</div>
											<?php endif; ?>
										</div>
										<h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo e($layanan->judul); ?></h3>
										<?php if($layanan->tim): ?>
											<p class="text-sm font-semibold text-gray-700 mb-3"><?php echo e($layanan->tim->nama); ?><?php echo e($layanan->tim->gelar ? ', ' . $layanan->tim->gelar : ''); ?></p>
										<?php endif; ?>
										<?php if($layanan->deskripsi): ?>
											<p class="text-sm text-gray-600 mb-3"><?php echo e(Str::limit($layanan->deskripsi, 100)); ?></p>
										<?php endif; ?>
										<div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
											<span><?php echo e($layanan->total_klien ?? 0); ?> klien</span>
											<span class="flex items-center gap-1">
												⭐ <?php echo e(number_format($layanan->rating ?? 0, 1)); ?> (<?php echo e($layanan->total_review ?? 0); ?> reviews)
											</span>
										</div>
										<div class="text-sm text-emerald-600 font-semibold mb-4">
											Mulai dari: Rp <?php echo e(number_format($layanan->harga_mulai ?? 0, 0, ',', '.')); ?>

										</div>
									</div>
									<div class="ml-4">
										<a href="<?php echo e(route('layanan.detail', $layanan->id)); ?>" class="px-6 py-3 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors inline-block">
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

		<!-- Contact / Consultation -->
		<section id="kontak" class="mt-16 bg-gradient-to-br from-emerald-50 to-teal-50 p-8 rounded-2xl shadow-lg">
			<div class="text-center mb-8">
				<h2 class="text-3xl font-bold text-gray-900 mb-2">Hubungi Kami</h2>
				<p class="text-gray-600">Konsultasikan masalah hukum Anda dengan tim ahli kami. Hubungi kami melalui form di bawah atau kunjungi halaman <a href="<?php echo e(route('konsultasi')); ?>" class="text-emerald-600 hover:text-emerald-700 font-semibold underline">Konsultasi</a> untuk melihat layanan lengkap.</p>
			</div>
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
				<form class="space-y-4">
					<div>
						<label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
						<input type="text" placeholder="Masukkan nama lengkap" class="w-full rounded-lg px-4 py-3 border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-colors" />
					</div>
					<div>
						<label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
						<input type="email" placeholder="nama@email.com" class="w-full rounded-lg px-4 py-3 border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-colors" />
					</div>
					<div>
						<label class="block text-sm font-semibold text-gray-700 mb-2">Perihal</label>
						<input type="text" placeholder="Konsultasi Hukum Bisnis" class="w-full rounded-lg px-4 py-3 border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-colors" />
					</div>
					<div>
						<label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
						<textarea placeholder="Ceritakan masalah hukum Anda..." class="w-full rounded-lg px-4 py-3 border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-colors h-32"></textarea>
					</div>
					<button type="submit" class="w-full bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors shadow-lg hover:shadow-xl">
						Kirim Pesan
					</button>
				</form>

				<div class="space-y-6">
					<div class="bg-white p-6 rounded-xl shadow-lg">
						<div class="flex items-start gap-4">
							<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
								📍
							</div>
							<div>
								<h4 class="font-semibold text-gray-900 mb-1">Alamat Kantor</h4>
								<p class="text-sm text-gray-600"><?php echo e(\App\Models\Pengaturan::getValue('kontak_alamat', 'Jl. Sudirman No. 123, Jakarta Pusat, Indonesia 10220')); ?></p>
							</div>
						</div>
					</div>

					<div class="bg-white p-6 rounded-xl shadow-lg">
						<div class="flex items-start gap-4">
							<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
								📞
							</div>
							<div>
								<h4 class="font-semibold text-gray-900 mb-1">Telepon</h4>
								<p class="text-sm text-gray-600"><?php echo e(\App\Models\Pengaturan::getValue('kontak_telepon', '+62 21 1234 5678')); ?></p>
							</div>
						</div>
					</div>

					<div class="bg-white p-6 rounded-xl shadow-lg">
						<div class="flex items-start gap-4">
							<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 text-xl flex-shrink-0">
								✉️
							</div>
							<div>
								<h4 class="font-semibold text-gray-900 mb-1">Email</h4>
								<p class="text-sm text-gray-600"><?php echo e(\App\Models\Pengaturan::getValue('kontak_email', 'info@hukumfirma.com')); ?></p>
							</div>
						</div>
					</div>

					<div class="bg-white p-6 rounded-xl shadow-lg">
						<h4 class="font-semibold text-gray-900 mb-3">Jam Operasional</h4>
						<div class="space-y-2 text-sm text-gray-600">
							<p>Senin - Jumat: 08.00 - 17.00 WIB</p>
							<p>Sabtu: 09.00 - 14.00 WIB</p>
							<p>Minggu & Libur: Tutup</p>
						</div>
					</div>
				</div>
			</div>
		</section>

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
							$alamat = \App\Models\Pengaturan::getValue('kontak_alamat', 'Jakarta, Indonesia');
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

	<!-- Back to Top -->
	<button id="backToTop" class="hidden fixed bottom-6 right-6 p-3 rounded-full bg-emerald-600 text-white shadow-lg hover:bg-emerald-700 transition-colors">↑</button>

	<!-- Minimal JS for interactivity (menu, search filtering mock) -->
	<script>
		// Mobile menu simple toggle (expand nav if needed)
		document.getElementById('btnMenu')?.addEventListener('click', function () {
			document.getElementById('mobileMenu')?.classList.toggle('hidden');
		});

		// Simple client-side "search" that filters news cards by title text
		document.getElementById('searchForm').addEventListener('submit', function (e) {
			e.preventDefault();
			const q = document.getElementById('searchInput').value.toLowerCase().trim();
			const cards = Array.from(document.querySelectorAll('#newsGrid article'));
			if (!q) {
				cards.forEach(c => c.style.display = '');
				return;
			}
			cards.forEach(c => {
				const title = c.querySelector('h3')?.innerText.toLowerCase() || '';
				if (title.includes(q)) c.style.display = '';
				else c.style.display = 'none';
			});
		});

		// Chip filter by category
		Array.from(document.querySelectorAll('.chip')).forEach(chip => {
			chip.addEventListener('click', () => {
				const filter = chip.getAttribute('data-filter');
				// Update active state
				Array.from(document.querySelectorAll('.chip')).forEach(c => {
					c.classList.remove('bg-emerald-600', 'text-white', 'font-semibold');
					c.classList.add('bg-gray-100', 'text-gray-700');
				});
				chip.classList.remove('bg-gray-100', 'text-gray-700');
				chip.classList.add('bg-emerald-600', 'text-white', 'font-semibold');

				// Filter cards
				const cards = Array.from(document.querySelectorAll('#newsGrid article'));
				cards.forEach(card => {
					const cat = card.getAttribute('data-category');
					if (filter === 'all' || cat === filter) card.style.display = '';
					else card.style.display = 'none';
				});
			});
		});

		// Simple slider
		(function() {
			const slides = document.getElementById('slides');
			const dots = Array.from(document.querySelectorAll('#sliderDots .slider-dot'));
			let index = 0;
			let timer;
			function go(i) {
				index = (i + dots.length) % dots.length;
				slides.style.transform = `translateX(-${index * 100}%)`;
				dots.forEach((d, di) => { d.classList.toggle('active', di === index); });
			}
			dots.forEach(d => d.addEventListener('click', () => { go(parseInt(d.getAttribute('data-index'))); reset(); }));
			function next() { go(index + 1); }
			function reset() { clearInterval(timer); timer = setInterval(next, 5000); }
			go(0);
			reset();
		})();

		// FAQ accordion
		Array.from(document.querySelectorAll('.faq-toggle')).forEach(btn => {
			btn.addEventListener('click', () => {
				const content = btn.nextElementSibling;
				content.classList.toggle('hidden');
				btn.querySelector('span:last-child').textContent = content.classList.contains('hidden') ? '+' : '−';
			});
		});

		// Enhanced scroll reveal and animations
		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.classList.remove('opacity-0', 'translate-y-4');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.1 });
		Array.from(document.querySelectorAll('section, #newsGrid article, aside > div')).forEach(el => {
			el.classList.add('opacity-0', 'translate-y-4', 'transition', 'duration-700');
			observer.observe(el);
		});

		// Counter animation
		function animateCounters() {
			const counters = document.querySelectorAll('.counter');
			counters.forEach(counter => {
				const target = parseInt(counter.getAttribute('data-target'));
				const duration = 2000; // 2 seconds
				const increment = target / (duration / 16); // 60fps
				let current = 0;

				const timer = setInterval(() => {
					current += increment;
					if (current >= target) {
						current = target;
						clearInterval(timer);
					}
					counter.textContent = Math.floor(current);
				}, 16);
			});
		}

		// Trigger counter animation when stats section is visible
		const statsObserver = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					animateCounters();
					statsObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.5 });

		const statsSection = document.querySelector('.counter');
		if (statsSection) {
			statsObserver.observe(statsSection);
		}

		// Parallax effect for floating elements
		window.addEventListener('scroll', () => {
			const scrolled = window.pageYOffset;
			const parallaxElements = document.querySelectorAll('.parallax');

			parallaxElements.forEach(element => {
				const speed = element.dataset.speed || 0.5;
				element.style.transform = `translateY(${scrolled * speed}px)`;
			});
		});

		// Enhanced back-to-top button
		const back = document.getElementById('backToTop');
		window.addEventListener('scroll', () => {
			if (window.scrollY > 400) {
				back.classList.remove('hidden');
				back.classList.add('animate-bounce');
			} else {
				back.classList.add('hidden');
				back.classList.remove('animate-bounce');
			}
		});
		back.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

		// Add parallax class to floating decorations
		document.querySelectorAll('.float-animation, .float-reverse').forEach(el => {
			el.classList.add('parallax');
			el.dataset.speed = '0.3';
		});
	</script>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views/lawportal.blade.php ENDPATH**/ ?>