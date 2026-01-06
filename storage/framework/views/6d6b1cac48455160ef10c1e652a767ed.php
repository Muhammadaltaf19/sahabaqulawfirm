<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Dashboard - Sahabaqu Law Firm</title>
	<meta name="description" content="Dashboard pengguna Sahabaqu Law Firm" />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(20px); }
			to { opacity: 1; transform: translateY(0); }
		}
		.animate-fade-in {
			animation: fadeIn 0.5s ease-out;
		}
		.card-hover {
			transition: all 0.3s ease;
		}
		.card-hover:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}
		.gradient-text {
			background: linear-gradient(135deg, #10B981, #059669);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
		}
	</style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-green-50 min-h-screen">

	<!-- Navigation -->
	<nav class="bg-white shadow-lg sticky top-0 z-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex justify-between items-center h-20">
				<!-- Logo -->
				<a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
					<div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-lg flex items-center justify-center shadow-lg">
						<span class="text-white font-bold text-xl">SL</span>
					</div>
					<div>
						<div class="text-xl font-bold text-gray-800">Sahabaqu</div>
						<div class="text-xs text-emerald-600">Law Firm</div>
					</div>
				</a>

				<!-- Navigation Links -->
				<div class="hidden md:flex items-center gap-8">
					<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
					<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
					<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-700">Konsultasi</a>

					<!-- User Dropdown -->
					<div class="relative group">
						<button class="flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition-all">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
							</svg>
							<span class="font-semibold"><?php echo e(auth()->user()->name); ?></span>
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
							</svg>
						</button>

						<!-- Dropdown Menu -->
						<div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
							<a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">Dashboard</a>
							<a href="<?php echo e(route('dashboard.profile')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-emerald-50 hover:text-emerald-700">Profil Saya</a>
							<hr class="my-2">
							<form method="POST" action="<?php echo e(route('logout')); ?>">
								<?php echo csrf_field(); ?>
								<button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">Logout</button>
							</form>
						</div>
					</div>
				</div>

				<!-- Mobile Menu Button -->
				<button class="md:hidden p-2 rounded-lg hover:bg-gray-100" onclick="toggleMobileMenu()">
					<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
					</svg>
				</button>
			</div>
		</div>

		<!-- Mobile Menu -->
		<div id="mobileMenu" class="hidden md:hidden border-t border-gray-200 py-4 px-4 space-y-2">
			<a href="<?php echo e(route('home')); ?>" class="block py-2">Beranda</a>
			<a href="<?php echo e(route('berita')); ?>" class="block py-2">Berita</a>
			<a href="<?php echo e(route('bidang-praktik')); ?>" class="block py-2">Bidang Praktik</a>
			<a href="<?php echo e(route('tim')); ?>" class="block py-2">Tim</a>
			<a href="<?php echo e(route('konsultasi')); ?>" class="block py-2">Konsultasi</a>
			<a href="<?php echo e(route('dashboard.profile')); ?>" class="block py-2 text-emerald-600">Profil Saya</a>
			<form method="POST" action="<?php echo e(route('logout')); ?>">
				<?php echo csrf_field(); ?>
				<button type="submit" class="w-full text-left py-2 text-red-600">Logout</button>
			</form>
		</div>
	</nav>

	<!-- Main Content -->
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

		<!-- Welcome Section -->
		<div class="mb-8 animate-fade-in">
			<h1 class="text-4xl font-bold mb-2">
				Selamat Datang, <span class="gradient-text"><?php echo e(auth()->user()->name); ?></span>! 👋
			</h1>
			<p class="text-gray-600 text-lg">Kelola akun dan layanan hukum Anda di sini</p>
		</div>

		<!-- Success Message -->
		<?php if(session('success')): ?>
		<div class="mb-8 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-lg animate-fade-in">
			<div class="flex items-center gap-2">
				<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
					<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
				</svg>
				<span class="font-semibold"><?php echo e(session('success')); ?></span>
			</div>
		</div>
		<?php endif; ?>

		<!-- Stats Cards -->
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
			<!-- Card 1: Profile -->
			<div class="bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in">
				<div class="flex items-center justify-between mb-4">
					<div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
						<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
						</svg>
					</div>
					<span class="text-emerald-600 text-sm font-semibold">Aktif</span>
				</div>
				<h3 class="text-lg font-semibold text-gray-800 mb-1">Profil Saya</h3>
				<p class="text-gray-600 text-sm mb-4">Kelola informasi pribadi Anda</p>
				<a href="<?php echo e(route('dashboard.profile')); ?>" class="text-emerald-600 font-semibold hover:text-emerald-700 text-sm flex items-center gap-1">
					Lihat Profil
					<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
					</svg>
				</a>
			</div>

			<!-- Card 2: Consultations -->
			<div class="bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in" style="animation-delay: 0.1s">
				<div class="flex items-center justify-between mb-4">
					<div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
						<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
						</svg>
					</div>
					<span class="text-2xl font-bold text-gray-800">0</span>
				</div>
				<h3 class="text-lg font-semibold text-gray-800 mb-1">Konsultasi</h3>
				<p class="text-gray-600 text-sm mb-4">Total konsultasi hukum Anda</p>
				<a href="<?php echo e(route('konsultasi')); ?>" class="text-blue-600 font-semibold hover:text-blue-700 text-sm flex items-center gap-1">
					Mulai Konsultasi
					<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
					</svg>
				</a>
			</div>

			<!-- Card 3: Documents -->
			<div class="bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in" style="animation-delay: 0.2s">
				<div class="flex items-center justify-between mb-4">
					<div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
						<svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
						</svg>
					</div>
					<span class="text-2xl font-bold text-gray-800">0</span>
				</div>
				<h3 class="text-lg font-semibold text-gray-800 mb-1">Dokumen</h3>
				<p class="text-gray-600 text-sm mb-4">Dokumen hukum Anda</p>
				<button class="text-amber-600 font-semibold hover:text-amber-700 text-sm flex items-center gap-1">
					Lihat Dokumen
					<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
					</svg>
				</button>
			</div>
		</div>

		<!-- Account Info -->
		<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-8 text-white animate-fade-in" style="animation-delay: 0.3s">
			<div class="flex flex-col md:flex-row items-center justify-between gap-6">
				<div>
					<h2 class="text-2xl font-bold mb-2">Informasi Akun</h2>
					<p class="text-emerald-100 mb-4">Kelola dan perbarui informasi pribadi Anda</p>
					<div class="space-y-2">
						<div class="flex items-center gap-2">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
							</svg>
							<span><?php echo e(auth()->user()->name); ?></span>
						</div>
						<div class="flex items-center gap-2">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
							</svg>
							<span><?php echo e(auth()->user()->email); ?></span>
						</div>
					</div>
				</div>
				<a href="<?php echo e(route('dashboard.profile')); ?>" class="px-8 py-3 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-gray-100 transition-all shadow-lg">
					Edit Profil
				</a>
			</div>
		</div>

	</div>

	<!-- Footer -->
	<footer class="bg-gray-800 text-white py-8 mt-12">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p>&copy; 2025 Sahabaqu Law Firm. All rights reserved.</p>
		</div>
	</footer>

	<script>
		function toggleMobileMenu() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		}
	</script>

</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\dashboard\index.blade.php ENDPATH**/ ?>