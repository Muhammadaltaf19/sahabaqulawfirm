<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Profil Saya - Sahabaqu Law Firm</title>
	<meta name="description" content="Kelola profil Anda di Sahabaqu Law Firm" />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(20px); }
			to { opacity: 1; transform: translateY(0); }
		}
		.animate-fade-in {
			animation: fadeIn 0.5s ease-out;
		}
		.input-focus:focus {
			border-color: #10B981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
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
							<a href="<?php echo e(route('dashboard.profile')); ?>" class="block px-4 py-2 text-emerald-700 bg-emerald-50 font-semibold">Profil Saya</a>
							<hr class="my-2">
							<form method="POST" action="<?php echo e(route('logout')); ?>">
								<?php echo csrf_field(); ?>
								<button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">Logout</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</nav>

	<!-- Main Content -->
	<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

		<!-- Back to Dashboard -->
		<div class="mb-6">
			<a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-semibold">
				<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
				</svg>
				Kembali ke Dashboard
			</a>
		</div>

		<!-- Page Header -->
		<div class="mb-8 animate-fade-in">
			<h1 class="text-4xl font-bold text-gray-800 mb-2">Profil Saya</h1>
			<p class="text-gray-600 text-lg">Kelola informasi pribadi dan keamanan akun Anda</p>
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

		<!-- Error Messages -->
		<?php if($errors->any()): ?>
		<div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg animate-fade-in">
			<div class="font-semibold mb-2">Terjadi kesalahan:</div>
			<ul class="list-disc list-inside text-sm">
				<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<li><?php echo e($error); ?></li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</ul>
		</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

			<!-- Sidebar - Profile Summary -->
			<div class="lg:col-span-1">
				<div class="bg-white rounded-xl shadow-lg p-6 animate-fade-in">
					<div class="text-center mb-6">
						<div class="w-24 h-24 bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-full flex items-center justify-center shadow-lg mx-auto mb-4">
							<span class="text-white font-bold text-3xl"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
						</div>
						<h3 class="text-xl font-bold text-gray-800 mb-1"><?php echo e(auth()->user()->name); ?></h3>
						<p class="text-gray-600 text-sm"><?php echo e(auth()->user()->email); ?></p>
					</div>

					<div class="border-t border-gray-200 pt-4 space-y-3">
						<div class="flex items-center justify-between text-sm">
							<span class="text-gray-600">Status Akun</span>
							<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full font-semibold">Aktif</span>
						</div>
						<div class="flex items-center justify-between text-sm">
							<span class="text-gray-600">Bergabung</span>
							<span class="font-semibold text-gray-800"><?php echo e(auth()->user()->created_at->format('d M Y')); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- Main Content - Edit Profile Form -->
			<div class="lg:col-span-2">
				<div class="bg-white rounded-xl shadow-lg p-8 animate-fade-in" style="animation-delay: 0.1s">
					<h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
						<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
						</svg>
						Edit Informasi Profil
					</h2>

					<form method="POST" action="<?php echo e(route('dashboard.profile.update')); ?>" class="space-y-6">
						<?php echo csrf_field(); ?>
						<?php echo method_field('PUT'); ?>

						<!-- Name -->
						<div>
							<label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
								Nama Lengkap
							</label>
							<div class="relative">
								<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
									<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
									</svg>
								</div>
								<input
									type="text"
									name="name"
									id="name"
									value="<?php echo e(old('name', auth()->user()->name)); ?>"
									required
									class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
									placeholder="Nama lengkap Anda"
								>
							</div>
						</div>

						<!-- Email -->
						<div>
							<label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
								Email
							</label>
							<div class="relative">
								<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
									<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
									</svg>
								</div>
								<input
									type="email"
									name="email"
									id="email"
									value="<?php echo e(old('email', auth()->user()->email)); ?>"
									required
									class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
									placeholder="email@example.com"
								>
							</div>
						</div>

						<!-- Submit Button -->
						<div class="flex items-center justify-between pt-4 border-t border-gray-200">
							<button
								type="button"
								onclick="window.location.href='<?php echo e(route('dashboard')); ?>'"
								class="px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all"
							>
								Batal
							</button>
							<button
								type="submit"
								class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-semibold rounded-lg hover:from-emerald-700 hover:to-emerald-800 transition-all duration-300 shadow-lg hover:shadow-xl"
							>
								Simpan Perubahan
							</button>
						</div>
					</form>
				</div>

				<!-- Account Actions -->
				<div class="bg-white rounded-xl shadow-lg p-8 mt-8 animate-fade-in" style="animation-delay: 0.2s">
					<h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
						<svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
						</svg>
						Aksi Akun
					</h2>

					<div class="space-y-4">
						<!-- Logout -->
						<div class="p-4 border border-gray-200 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition-all group">
							<div class="flex items-center justify-between">
								<div class="flex items-center gap-3">
									<div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-600 transition-all">
										<svg class="w-5 h-5 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
											<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
										</svg>
									</div>
									<div>
										<h4 class="font-semibold text-gray-800">Keluar dari Akun</h4>
										<p class="text-sm text-gray-600">Logout dari sesi ini</p>
									</div>
								</div>
								<form method="POST" action="<?php echo e(route('logout')); ?>">
									<?php echo csrf_field(); ?>
									<button type="submit" class="px-4 py-2 text-emerald-600 font-semibold hover:text-emerald-700">
										Logout
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>

	<!-- Footer -->
	<footer class="bg-gray-800 text-white py-8 mt-12">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
			<p>&copy; 2025 Sahabaqu Law Firm. All rights reserved.</p>
		</div>
	</footer>

</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\dashboard\profile.blade.php ENDPATH**/ ?>