

<?php $__env->startSection('title', $berita->judul); ?>
<?php $__env->startSection('header', 'Detail Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
		<!-- Header -->
		<div class="flex items-center justify-between pb-6 border-b border-gray-200">
			<div class="flex-1">
				<h1 class="text-2xl font-bold text-gray-900 mb-2"><?php echo e($berita->judul); ?></h1>
				<div class="flex items-center gap-4 text-sm text-gray-600">
					<span class="flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
						</svg>
						<?php echo e($berita->penulis ?? 'Admin'); ?>

					</span>
					<span class="flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
						</svg>
						<?php echo e($berita->created_at->format('d M Y')); ?>

					</span>
					<span class="flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
						</svg>
						<?php echo e(number_format($berita->dilihat)); ?> views
					</span>
				</div>
			</div>
			<div class="flex gap-2">
				<?php if($berita->published): ?>
					<span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full font-semibold">Published</span>
				<?php else: ?>
					<span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm rounded-full font-semibold">Draft</span>
				<?php endif; ?>
				<?php if($berita->kategori): ?>
					<span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-sm rounded-full font-semibold"><?php echo e(ucfirst($berita->kategori)); ?></span>
				<?php endif; ?>
			</div>
		</div>

		<!-- Gambar -->
		<?php if($berita->gambar): ?>
			<div>
				<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full h-64 object-cover rounded-lg">
			</div>
		<?php endif; ?>

		<!-- Konten -->
		<div class="prose max-w-none">
			<div class="text-gray-700 whitespace-pre-wrap"><?php echo e($berita->konten); ?></div>
		</div>

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
			<a href="<?php echo e(route('admin.berita.index')); ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Kembali
			</a>
			<a href="<?php echo e(route('admin.berita.edit', $berita)); ?>" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Edit Berita
			</a>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\berita\show.blade.php ENDPATH**/ ?>