<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Tim Kami - Sahabaqu Law Firm</title>
	<meta name="description" content="Tim ahli hukum berpengalaman dan profesional yang siap membantu kebutuhan hukum Anda." />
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

		/* Profile image effects */
		.profile-img {
			transition: all 0.3s ease;
		}
		.team-card:hover .profile-img {
			transform: scale(1.05);
		}

		/* Social icons */
		.social-icon {
			transition: all 0.3s ease;
		}
		.social-icon:hover {
			transform: translateY(-2px);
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

		/* Expertise tags */
		.expertise-tag {
			transition: all 0.2s ease;
		}
		.expertise-tag:hover {
			transform: scale(1.05);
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
						<h1 class="text-lg font-semibold">sahabamedsos</h1>
						<p class="text-xs text-gray-500">Portal Informasi Hukum + Profil Firma</p>
					</div>
				</a>

				<nav class="hidden md:flex items-center gap-6 text-sm">
					<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
					<a href="<?php echo e(route('tim')); ?>" class="text-emerald-700 font-semibold">Tim</a>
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
				<a href="<?php echo e(route('tim')); ?>" class="py-2 text-emerald-600 font-semibold">Tim</a>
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
					🔍 Cari Mitra Advokat
				</div>
				<h1 class="text-4xl sm:text-5xl font-bold leading-tight mb-6">
					Temukan Ahli Hukum
					<span class="text-yellow-300 block">Terpercaya</span>
				</h1>
				<p class="text-xl text-emerald-50 max-w-3xl mx-auto mb-8 leading-relaxed">
					Temukan ahli hukum terpercaya sesuai kebutuhan Anda dengan berbagai keahlian dan pengalaman.
				</p>

				<!-- Search Bar -->
				<div class="max-w-4xl mx-auto">
					<form id="lawyerSearchForm" class="relative">
						<input
							id="lawyerSearchInput"
							type="text"
							placeholder="Cari berdasarkan nama, keahlian, atau bidang hukum..."
							class="w-full rounded-lg px-6 py-4 text-lg border border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 pr-32 transition-colors shadow-sm"
						/>
						<button
							type="submit"
							class="absolute right-2 top-1/2 -translate-y-1/2 px-6 py-3 bg-emerald-600 text-white text-sm font-semibold rounded-md hover:bg-emerald-700 transition-colors flex items-center gap-2"
						>
							🔍 Cari
						</button>
					</form>
				</div>
			</div>
		</div>

		<!-- Floating decorations -->
		<div class="pointer-events-none absolute -right-20 -top-20 w-96 h-96 rounded-full bg-white/5 blur-3xl float-animation"></div>
		<div class="pointer-events-none absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-yellow-300/10 blur-3xl float-reverse"></div>
		<div class="pointer-events-none absolute top-1/2 left-1/4 w-32 h-32 rounded-full bg-white/5 blur-2xl pulse-animation"></div>
	</section>

	<!-- MAIN CONTENT -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mb-16">
		<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
			<!-- Filter Sidebar -->
			<aside class="lg:col-span-1">
				<div class="bg-white p-6 rounded-xl shadow-lg sticky top-6">
					<h3 class="font-bold text-lg text-gray-900 mb-4">Filter</h3>

					<!-- Clear All -->
					<button id="clearAllFilters" class="text-emerald-600 hover:text-emerald-700 font-medium text-sm mb-6">
						Hapus semua
					</button>

					<!-- Legal Topics -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Topik Hukum</h4>
						<div class="space-y-2">
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="lawyer-topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="hukum-bisnis">
								<span class="text-sm text-gray-700">Hukum Bisnis</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="lawyer-topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="hukum-pidana">
								<span class="text-sm text-gray-700">Hukum Pidana</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="lawyer-topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="hukum-keluarga">
								<span class="text-sm text-gray-700">Hukum Keluarga</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="lawyer-topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="hukum-perburuhan">
								<span class="text-sm text-gray-700">Hukum Perburuhan</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="lawyer-topic-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="hukum-properti">
								<span class="text-sm text-gray-700">Hukum Properti</span>
							</label>
						</div>
						<button class="text-emerald-600 hover:text-emerald-700 font-medium text-sm mt-2">
							Lihat semua
						</button>
			</div>

					<!-- Experience Duration -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Lama Pengalaman</h4>
						<div class="space-y-2">
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="experience-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="1-3">
								<span class="text-sm text-gray-700">1-3 tahun</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="experience-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="3-5">
								<span class="text-sm text-gray-700">3-5 tahun</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="experience-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="5-10">
								<span class="text-sm text-gray-700">5-10 tahun</span>
							</label>
							<label class="flex items-center gap-3 cursor-pointer">
								<input type="checkbox" class="experience-filter w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" value="10+">
								<span class="text-sm text-gray-700">Lebih dari 10 tahun</span>
							</label>
						</div>
							</div>

					<!-- Price Range -->
					<div class="mb-6">
						<h4 class="font-semibold text-gray-900 mb-3">Range Harga</h4>
						<div class="space-y-3">
							<div>
								<label class="block text-xs text-gray-600 mb-1">Minimal</label>
								<input type="number" id="minPrice" placeholder="0" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:border-emerald-500 focus:ring-1 focus:ring-emerald-200">
							</div>
							<div>
								<label class="block text-xs text-gray-600 mb-1">Maksimal</label>
								<input type="number" id="maxPrice" placeholder="10000000" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:border-emerald-500 focus:ring-1 focus:ring-emerald-200">
							</div>
						</div>
					</div>
				</div>
			</aside>

			<!-- Lawyers List -->
			<section class="lg:col-span-3">
				<!-- Results Header -->
				<div class="flex items-center justify-between mb-6">
					<div>
						<h2 class="text-2xl font-bold text-gray-900">Tim Ahli Hukum Kami</h2>
						<p class="text-gray-600">Menampilkan <span id="lawyerCount" class="text-emerald-600 font-semibold"><?php echo e(count($tims ?? [])); ?></span> Mitra</p>
					</div>
				</div>

				<!-- Lawyers Grid -->
				<div id="lawyersGrid" class="space-y-6">
					<?php $__empty_1 = true; $__currentLoopData = $tims ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
					<div class="lawyer-card bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300"
						 data-name="<?php echo e($tim->nama); ?>"
						 data-topics="<?php echo e(implode(',', $tim->topik_hukum ?? [])); ?>"
						 data-experience="<?php echo e($tim->pengalaman ?? ''); ?>"
						 data-price="<?php echo e($tim->harga_mulai ?? 0); ?>"
						 data-online="<?php echo e($tim->online ? 'true' : 'false'); ?>">
						<div class="flex items-start gap-4">
							<div class="relative">
								<?php if($tim->foto): ?>
									<img src="<?php echo e(asset('storage/' . $tim->foto)); ?>" alt="<?php echo e($tim->nama); ?>" class="w-20 h-20 rounded-full object-cover">
								<?php else: ?>
									<div class="w-20 h-20 bg-gradient-to-br <?php echo e($tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> rounded-full flex items-center justify-center text-white text-2xl font-bold">
										<?php echo e(strtoupper(substr($tim->nama, 0, 2))); ?>

							</div>
								<?php endif; ?>
								<?php if($tim->premium): ?>
								<div class="absolute -bottom-1 -left-1 px-2 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full">
									Premium
								</div>
								<?php endif; ?>
							</div>
							<div class="flex-1">
								<h3 class="text-xl font-bold text-gray-900 mb-1"><?php echo e($tim->nama); ?><?php echo e($tim->gelar ? ', ' . $tim->gelar : ''); ?></h3>
								<?php if($tim->posisi): ?>
								<p class="text-sm text-gray-600 mb-3"><?php echo e($tim->posisi); ?></p>
								<?php endif; ?>
								<?php if($tim->keahlian && count($tim->keahlian) > 0): ?>
								<div class="flex flex-wrap gap-1 mb-3">
									<?php $__currentLoopData = array_slice($tim->keahlian, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keahlian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
									<span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full"><?php echo e($keahlian); ?></span>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
								</div>
								<?php endif; ?>
								<div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
									<?php if($tim->pengalaman): ?>
									<span class="flex items-center gap-1">
										<span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
										<?php echo e($tim->pengalaman); ?>

									</span>
									<?php endif; ?>
									<span class="flex items-center gap-1">
										<span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
										<?php echo e($tim->total_klien); ?> Klien
									</span>
								</div>
								<?php if($tim->harga_mulai): ?>
								<div class="text-sm text-gray-600 mb-3">
									<span class="font-semibold text-emerald-600">Mulai Dari Rp <?php echo e(number_format($tim->harga_mulai, 0, ',', '.')); ?></span>
								</div>
								<?php endif; ?>
							</div>
							<div class="flex flex-col gap-3">
								<a href="<?php echo e(route('konsultasi.detail', $tim->id)); ?>" class="px-6 py-3 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors text-center">
										Chat Sekarang
									</a>
								<a href="<?php echo e(route('konsultasi.detail', $tim->id)); ?>" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors text-center">
									Lihat Profil
								</a>
							</div>
						</div>
					</div>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
					<div class="text-center py-12">
						<p class="text-gray-500">Belum ada anggota tim yang tersedia.</p>
					</div>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</main>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12">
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

		// Lawyer search and filter functionality
		const lawyerCards = document.querySelectorAll('.lawyer-card');
		const lawyerCountElement = document.getElementById('lawyerCount');
		const searchInput = document.getElementById('lawyerSearchInput');
		const topicFilters = document.querySelectorAll('.lawyer-topic-filter');
		const experienceFilters = document.querySelectorAll('.experience-filter');
		const minPriceInput = document.getElementById('minPrice');
		const maxPriceInput = document.getElementById('maxPrice');
		const clearAllFiltersBtn = document.getElementById('clearAllFilters');

		function updateLawyerCount() {
			const visibleCards = document.querySelectorAll('.lawyer-card:not([style*="display: none"])');
			if (lawyerCountElement) {
			lawyerCountElement.textContent = visibleCards.length;
			}
		}

		function filterLawyers() {
			const searchTerm = (searchInput?.value || '').toLowerCase();
			const selectedTopics = Array.from(topicFilters).filter(f => f.checked).map(f => f.value);
			const selectedExperiences = Array.from(experienceFilters).filter(f => f.checked).map(f => f.value);
			const minPrice = parseFloat(minPriceInput?.value) || 0;
			const maxPrice = parseFloat(maxPriceInput?.value) || Infinity;

			lawyerCards.forEach(card => {
				const name = (card.dataset.name || '').toLowerCase();
				const topics = (card.dataset.topics || '').split(',');
				const experience = card.dataset.experience || '';
				const price = parseFloat(card.dataset.price) || 0;

				let show = true;

				if (searchTerm && !name.includes(searchTerm)) {
					show = false;
				}

				if (selectedTopics.length > 0) {
					const hasMatchingTopic = selectedTopics.some(topic => topics.includes(topic));
					if (!hasMatchingTopic) {
						show = false;
					}
				}

				if (selectedExperiences.length > 0 && !selectedExperiences.includes(experience)) {
					show = false;
				}

				if (price < minPrice || price > maxPrice) {
					show = false;
				}

				card.style.display = show ? '' : 'none';
			});

			updateLawyerCount();
		}

		if (searchInput) searchInput.addEventListener('input', filterLawyers);
		topicFilters.forEach(filter => filter.addEventListener('change', filterLawyers));
		experienceFilters.forEach(filter => filter.addEventListener('change', filterLawyers));
		if (minPriceInput) minPriceInput.addEventListener('input', filterLawyers);
		if (maxPriceInput) maxPriceInput.addEventListener('input', filterLawyers);

		if (clearAllFiltersBtn) {
		clearAllFiltersBtn.addEventListener('click', () => {
				if (searchInput) searchInput.value = '';
			topicFilters.forEach(f => f.checked = false);
			experienceFilters.forEach(f => f.checked = false);
				if (minPriceInput) minPriceInput.value = '';
				if (maxPriceInput) maxPriceInput.value = '';
			filterLawyers();
		});
		}

		const lawyerSearchForm = document.getElementById('lawyerSearchForm');
		if (lawyerSearchForm) {
			lawyerSearchForm.addEventListener('submit', function(e) {
			e.preventDefault();
			filterLawyers();
		});
		}

		updateLawyerCount();
	</script>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\tim.blade.php ENDPATH**/ ?>