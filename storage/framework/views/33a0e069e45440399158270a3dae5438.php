<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Login Admin - Sahabaqu Law Firm</title>
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		body {
			background: linear-gradient(135deg, rgba(16,185,129,0.95), rgba(5,150,105,0.95), rgba(34,197,94,0.9));
			background-size: 200% 200%;
			animation: gradientShift 8s ease infinite;
		}
		@keyframes gradientShift {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}
	</style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-4">
	<div class="w-full max-w-md">
		<div class="bg-white rounded-2xl shadow-2xl p-8">
			<!-- Logo -->
			<div class="text-center mb-8">
				<div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-gradient-to-br from-emerald-600 to-lime-500 mb-4">
					<svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
					</svg>
				</div>
				<h1 class="text-2xl font-bold text-gray-900 mb-2">Panel Admin</h1>
				<p class="text-gray-600 text-sm">Masuk ke dashboard administrasi</p>
			</div>

			<!-- Error/Success Messages -->
			<?php if($errors->any()): ?>
				<div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
					<div class="flex items-center">
						<svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
						</svg>
						<span class="text-sm text-red-800"><?php echo e($errors->first()); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if(session('success')): ?>
				<div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
					<div class="flex items-center">
						<svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
						</svg>
						<span class="text-sm text-green-800"><?php echo e(session('success')); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<!-- Login Form -->
			<form action="<?php echo e(route('admin.login')); ?>" method="POST" class="space-y-6">
				<?php echo csrf_field(); ?>

				<div>
					<label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
					<input 
						type="email" 
						id="email" 
						name="email" 
						value="<?php echo e(old('email')); ?>"
						required 
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
						placeholder="admin@sahabaqu.com"
					>
				</div>

				<div>
					<label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
					<input 
						type="password" 
						id="password" 
						name="password" 
						required 
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
						placeholder="••••••••"
					>
				</div>

				<div class="flex items-center justify-between">
					<div class="flex items-center">
						<input 
							id="remember" 
							name="remember" 
							type="checkbox" 
							class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
						>
						<label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
					</div>
				</div>

				<button 
					type="submit" 
					class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 text-white py-3 rounded-lg font-semibold hover:from-emerald-700 hover:to-teal-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
				>
					Masuk
				</button>
			</form>

			<!-- Back to Home -->
			<div class="mt-6 text-center">
				<a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-600 hover:text-emerald-600 transition-colors">
					← Kembali ke halaman utama
				</a>
			</div>
		</div>
	</div>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\login.blade.php ENDPATH**/ ?>