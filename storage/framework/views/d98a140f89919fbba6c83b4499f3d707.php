<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Daftar - Sahabaqu Law Firm</title>
	<meta name="description" content="Buat akun baru di Sahabaqu Law Firm" />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		.gradient-bg {
			background: linear-gradient(135deg, rgba(16,185,129,0.95), rgba(5,150,105,0.95), rgba(34,197,94,0.9));
			background-size: 200% 200%;
			animation: gradientShift 8s ease infinite;
		}
		@keyframes gradientShift {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}
		.input-focus:focus {
			border-color: #10B981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
		}
		@keyframes slideInUp {
			from {
				opacity: 0;
				transform: translateY(30px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}
		.animate-slide-up {
			animation: slideInUp 0.6s ease-out;
		}
	</style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-green-50 min-h-screen">

	<!-- Simple Logo Header -->
	<div class="absolute top-8 left-8">
		<a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
			<div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-lg flex items-center justify-center shadow-lg">
				<span class="text-white font-bold text-xl">SL</span>
			</div>
			<div>
				<div class="text-xl font-bold text-gray-800">Sahabaqu</div>
				<div class="text-xs text-emerald-600">Law Firm</div>
			</div>
		</a>
	</div>

	<!-- Main Content -->
	<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
		<div class="max-w-md w-full">
			<!-- Register Card -->
			<div class="bg-white rounded-2xl shadow-2xl p-8 animate-slide-up">
				<!-- Header -->
				<div class="text-center mb-8">
					<div class="w-20 h-20 bg-gradient-to-br from-emerald-600 to-emerald-800 rounded-full flex items-center justify-center shadow-lg mx-auto mb-4">
						<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
						</svg>
					</div>
					<h2 class="text-3xl font-bold text-gray-800 mb-2">Buat Akun Baru</h2>
					<p class="text-gray-600">Bergabunglah dengan Sahabaqu Law Firm</p>
				</div>

				<!-- Error Messages -->
				<?php if($errors->any()): ?>
				<div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
					<ul class="list-disc list-inside text-sm">
						<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<li><?php echo e($error); ?></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>
				</div>
				<?php endif; ?>

				<!-- Register Form -->
				<form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-5">
					<?php echo csrf_field(); ?>

					<!-- Name -->
					<div>
						<label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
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
								value="<?php echo e(old('name')); ?>"
								required
								class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
								placeholder="John Doe"
							>
						</div>
					</div>

					<!-- Email -->
					<div>
						<label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
						<div class="relative">
							<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
								<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
								</svg>
							</div>
							<input
								type="email"
								name="email"
								id="email"
								value="<?php echo e(old('email')); ?>"
								required
								class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
								placeholder="nama@email.com"
							>
						</div>
					</div>

					<!-- Password -->
					<div>
						<label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
						<div class="relative">
							<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
								<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
								</svg>
							</div>
							<input
								type="password"
								name="password"
								id="password"
								required
								class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
								placeholder="Minimal 8 karakter"
							>
						</div>
						<p class="mt-1 text-xs text-gray-500">Password minimal 8 karakter</p>
					</div>

					<!-- Confirm Password -->
					<div>
						<label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
						<div class="relative">
							<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
								<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
								</svg>
							</div>
							<input
								type="password"
								name="password_confirmation"
								id="password_confirmation"
								required
								class="input-focus block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all"
								placeholder="Ketik ulang password"
							>
						</div>
					</div>

					<!-- Submit Button -->
					<button
						type="submit"
						class="w-full py-3 px-4 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-semibold rounded-lg hover:from-emerald-700 hover:to-emerald-800 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
					>
						Daftar Sekarang
					</button>
				</form>

				<!-- Login Link -->
				<div class="mt-6 text-center">
					<p class="text-gray-600">
						Sudah punya akun?
						<a href="<?php echo e(route('login')); ?>" class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
							Masuk
						</a>
					</p>
				</div>

				<!-- Back to Home -->
				<div class="mt-4 text-center">
					<a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-500 hover:text-emerald-600 transition-colors">
						← Kembali ke Beranda
					</a>
				</div>
			</div>

			<!-- Additional Info -->
			<div class="mt-8 text-center text-sm text-gray-600">
				<p>Dengan mendaftar, Anda menyetujui <span class="text-emerald-600">Syarat & Ketentuan</span> kami</p>
			</div>
		</div>
	</div>

</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\auth\register.blade.php ENDPATH**/ ?>