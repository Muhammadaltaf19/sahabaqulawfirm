<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - Sahabaqu Law Firm</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		:root {
			--primary: #10B981;
			--primary-dark: #059669;
			--primary-cta: #34D399;
			--accent: #F59E0B;
			--shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}
		.sidebar-icon {
			transition: all 0.3s ease;
		}
		.sidebar-icon:hover {
			transform: scale(1.1);
		}
		.menu-item {
			transition: all 0.3s ease;
		}
		.menu-item.active {
			background-color: rgba(255, 255, 255, 0.15);
		}
		.menu-item:hover {
			background-color: rgba(255, 255, 255, 0.1);
			transform: translateX(4px);
		}
		.card-hover {
			transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
		}
		.card-hover:hover {
			transform: translateY(-4px);
			box-shadow: var(--shadow);
		}
		.glow-effect {
			box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
		}
		.glow-effect:hover {
			box-shadow: 0 0 30px rgba(16, 185, 129, 0.5);
		}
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
	</style>
</head>
<body class="antialiased bg-gray-50">
	<div class="flex h-screen overflow-hidden">
		<!-- Sidebar Kiri (Dark Emerald) -->
		<aside class="w-64 bg-gradient-to-b from-emerald-800 via-emerald-700 to-emerald-900 flex flex-col shadow-xl">
			<!-- Logo & User Profile -->
			<div class="p-6 border-b border-emerald-700">
				<div class="flex flex-col items-center mb-4">
					<div class="w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold text-xl mb-3 shadow-lg">
						SL
					</div>
				</div>
				<div class="flex flex-col items-center">
					<div class="w-16 h-16 rounded-full bg-gray-300 mb-3 overflow-hidden ring-2 ring-white/20">
						<?php if(auth()->user()): ?>
							<div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white text-2xl font-bold">
								<?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

							</div>
						<?php else: ?>
							<div class="w-full h-full bg-gray-400"></div>
						<?php endif; ?>
					</div>
					<h3 class="text-white font-bold text-base mb-1"><?php echo e(auth()->user()->name ?? 'Admin'); ?></h3>
					<span class="px-3 py-1 bg-emerald-600/80 text-white text-xs rounded-full font-semibold shadow-md">Admin Level</span>
				</div>
			</div>

			<!-- Navigation Menu -->
			<nav class="flex-1 p-4 space-y-2 overflow-y-auto">
				<a href="<?php echo e(route('admin.dashboard')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
					</svg>
					<span class="font-medium">Dashboard</span>
				</a>

				<a href="<?php echo e(route('admin.berita.index')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.berita.*') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
					</svg>
					<span class="font-medium">Berita</span>
				</a>

				<a href="<?php echo e(route('admin.bidang-praktik.index')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.bidang-praktik.*') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
					</svg>
					<span class="font-medium">Bidang Praktik</span>
				</a>

				<a href="<?php echo e(route('admin.tim.index')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.tim.*') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
					</svg>
					<span class="font-medium">Tim</span>
				</a>

				<a href="<?php echo e(route('admin.layanan.index')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.layanan.*') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
					</svg>
					<span class="font-medium">Layanan</span>
				</a>

				<a href="<?php echo e(route('admin.pengaturan.index')); ?>" class="menu-item flex items-center gap-3 px-4 py-3 text-white rounded-lg <?php echo e(request()->routeIs('admin.pengaturan.*') ? 'active' : ''); ?>">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
					</svg>
					<span class="font-medium">Pengaturan</span>
				</a>
			</nav>

			<!-- Help/Contact Section -->
			<div class="p-4 border-t border-emerald-700">
				<p class="text-emerald-200 text-xs mb-2">Halaman Utama</p>
				<a href="<?php echo e(route('home')); ?>" class="text-white underline text-sm hover:text-emerald-200 transition-colors">LIhat Halaman Web</a>
			</div>
		</aside>

		<!-- Main Content Area -->
		<div class="flex-1 flex flex-col overflow-hidden">
			<!-- Header -->
			<header class="bg-white shadow-md px-8 py-4 flex items-center justify-between">
				<div>
					<h1 class="text-2xl font-bold text-gray-900"><?php echo $__env->yieldContent('header', 'Dashboard'); ?></h1>
					<p class="text-sm text-gray-600 mt-1">Selamat datang di panel administrasi</p>
				</div>
				<div class="flex items-center gap-4">
					<!-- Search -->
					<div class="relative">
						<input
							type="text"
							placeholder="Cari..."
							class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-64 transition-all"
						>
						<svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
						</svg>
					</div>

					<!-- Notifications -->
					<button class="relative p-2 text-gray-400 hover:text-emerald-600 transition-colors">
						<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
						</svg>
						<span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
					</button>

					<!-- Logout -->
					<a href="<?php echo e(route('admin.logout')); ?>" class="px-4 py-2 text-gray-600 hover:text-emerald-600 transition-colors font-medium">
						<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
						</svg>
						Keluar
					</a>
				</div>
			</header>

			<!-- Main Content -->
			<main class="flex-1 overflow-y-auto bg-gray-50 p-8">
				<?php if(session('success')): ?>
					<div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-lg shadow-sm">
						<div class="flex items-center">
							<svg class="w-5 h-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
							</svg>
							<span class="text-sm font-medium text-emerald-800"><?php echo e(session('success')); ?></span>
						</div>
					</div>
				<?php endif; ?>

				<?php if(session('error')): ?>
					<div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-sm">
						<div class="flex items-center">
							<svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
							</svg>
							<span class="text-sm font-medium text-red-800"><?php echo e(session('error')); ?></span>
						</div>
					</div>
				<?php endif; ?>

				<?php if($errors->any()): ?>
					<div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-sm">
						<div class="flex items-center mb-2">
							<svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
							</svg>
							<span class="text-sm font-semibold text-red-800">Error</span>
						</div>
						<ul class="text-sm text-red-700 ml-7 space-y-1">
							<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li>• <?php echo e($error); ?></li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php echo $__env->yieldContent('content'); ?>
			</main>
		</div>
	</div>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\layout.blade.php ENDPATH**/ ?>