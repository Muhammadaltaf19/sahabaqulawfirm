

<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('header', 'Good morning, ' . auth()->user()->name); ?>

<?php $__env->startSection('content'); ?>
<!-- Top Row - Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
	<!-- Earnings Card (Emerald) -->
	<div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover glow-effect">
		<svg class="w-8 h-8 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
		</svg>
		<p class="text-emerald-100 text-sm mb-2">Pendapatan</p>
		<p class="text-3xl font-bold mb-1">Rp <?php echo e(number_format($totalKonsultasi * 500000, 0, ',', '.')); ?></p>
		<p class="text-emerald-100 text-xs">+ 10% dari bulan lalu</p>
	</div>

	<!-- Users Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-blue-600"><?php echo e($totalUsers > 0 ? ceil(($totalUsers / ($totalUsers + 10)) * 100) : 0); ?></span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Rank</p>
		<p class="text-gray-400 text-xs">Top 30%</p>
	</div>

	<!-- Berita Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-emerald-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-emerald-600"><?php echo e($totalBerita); ?></span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Berita</p>
		<p class="text-gray-400 text-xs"><?php echo e($totalBerita); ?> total</p>
		<div class="flex gap-2 mt-2">
			<span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">Published</span>
			<span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Draft</span>
		</div>
	</div>

	<!-- Tim Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-teal-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-teal-600"><?php echo e($totalKonsultasi); ?></span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Tim</p>
		<p class="text-gray-400 text-xs"><?php echo e($konsultasiBaru); ?> aktif</p>
	</div>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
	<!-- Your Berita (Left 2 columns) -->
	<div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-6">
			<h2 class="text-lg font-bold text-gray-900">Berita Terbaru</h2>
			<a href="<?php echo e(route('admin.berita.index')); ?>" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Lihat semua →</a>
		</div>
		
		<div class="space-y-4">
			<?php $__empty_1 = true; $__currentLoopData = $recentBerita->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-emerald-50 hover:border-emerald-200 transition-all card-hover">
				<div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-semibold text-sm shadow-md">
					<?php echo e(strtoupper(substr($berita->judul, 0, 1))); ?>

				</div>
				<div class="flex-1">
					<h3 class="font-semibold text-gray-900"><?php echo e(\Illuminate\Support\Str::limit($berita->judul, 40)); ?></h3>
					<p class="text-sm text-gray-500"><?php echo e(ucfirst($berita->kategori ?? 'Uncategorized')); ?> • <?php echo e($berita->created_at->diffForHumans()); ?></p>
				</div>
				<div class="text-right">
					<?php if($berita->published): ?>
						<span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs rounded-full font-semibold">Published</span>
					<?php else: ?>
						<span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full font-semibold">Draft</span>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
			<div class="text-center py-8 text-gray-500">
				<p>Belum ada berita</p>
				<a href="<?php echo e(route('admin.berita.create')); ?>" class="text-emerald-600 hover:text-emerald-700 mt-2 inline-block font-semibold">Buat berita pertama</a>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Tim Terbaru -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-6">
			<h2 class="text-lg font-bold text-gray-900">Tim Terbaru</h2>
			<a href="<?php echo e(route('admin.tim.index')); ?>" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Lihat semua →</a>
		</div>
		<div class="space-y-4">
			<?php $__empty_1 = true; $__currentLoopData = $recentTim ?? collect()->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<div class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-emerald-50 hover:border-emerald-200 transition-all">
				<div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-semibold text-xs shadow-md">
					<?php echo e(strtoupper(substr($tim->nama, 0, 1))); ?>

				</div>
				<div class="flex-1 min-w-0">
					<p class="font-semibold text-gray-900 text-sm truncate"><?php echo e($tim->nama); ?><?php echo e($tim->gelar ? ', ' . $tim->gelar : ''); ?></p>
					<p class="text-xs text-gray-500 truncate"><?php echo e($tim->posisi ?? 'Advokat'); ?></p>
					<div class="flex items-center justify-between mt-2">
						<?php if($tim->aktif): ?>
							<span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">Aktif</span>
						<?php else: ?>
							<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Tidak Aktif</span>
						<?php endif; ?>
						<span class="text-xs text-gray-500"><?php echo e($tim->created_at->diffForHumans()); ?></span>
					</div>
				</div>
			</div>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
			<div class="text-center py-4 text-gray-500 text-sm">
				<p>Belum ada tim</p>
				<a href="<?php echo e(route('admin.tim.create')); ?>" class="text-emerald-600 hover:text-emerald-700 mt-2 inline-block font-semibold text-xs">Buat tim pertama</a>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- Engage Section -->
<div class="mt-6 bg-gradient-to-br from-emerald-600 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover glow-effect">
	<div class="flex items-center justify-between">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
				<span class="text-2xl font-bold">⚖️</span>
			</div>
			<div>
				<h3 class="font-bold text-lg mb-1">Kelola Website Anda</h3>
				<p class="text-emerald-100 text-sm">Kelola konten dan pengaturan website</p>
			</div>
		</div>
		<a href="<?php echo e(route('admin.pengaturan.index')); ?>" class="px-6 py-3 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-emerald-50 transition-colors interactive-btn shadow-lg">
			Pengaturan
		</a>
	</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>