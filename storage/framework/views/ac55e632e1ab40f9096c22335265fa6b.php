

<?php $__env->startSection('title', 'Detail Anggota Tim'); ?>
<?php $__env->startSection('header', 'Detail Anggota Tim'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6 mb-6">
		<div class="flex items-center justify-between mb-4">
			<div class="flex items-center gap-4">
				<?php if($tim->foto): ?>
					<img src="<?php echo e(Storage::url($tim->foto)); ?>" alt="<?php echo e($tim->nama); ?>" class="w-20 h-20 rounded-full object-cover">
				<?php else: ?>
					<div class="w-20 h-20 rounded-full bg-gradient-to-br <?php echo e($tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> flex items-center justify-center text-white font-bold text-xl">
						<?php echo e(strtoupper(substr($tim->nama, 0, 2))); ?>

					</div>
				<?php endif; ?>
				<div>
					<h2 class="text-2xl font-bold text-gray-900"><?php echo e($tim->nama); ?></h2>
					<?php if($tim->gelar): ?>
						<p class="text-gray-600"><?php echo e($tim->gelar); ?></p>
					<?php endif; ?>
					<?php if($tim->posisi): ?>
						<p class="text-sm text-gray-500"><?php echo e($tim->posisi); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="flex gap-2">
				<a href="<?php echo e(route('admin.tim.edit', $tim)); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-semibold">
					Edit
				</a>
				<a href="<?php echo e(route('admin.tim.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
					Kembali
				</a>
			</div>
		</div>

		<?php if($tim->bio): ?>
		<div>
			<label class="text-sm font-semibold text-gray-600">Biografi</label>
			<p class="text-gray-900 mt-2"><?php echo e($tim->bio); ?></p>
		</div>
		<?php endif; ?>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="text-sm font-semibold text-gray-600">Pengalaman</label>
				<p class="text-gray-900"><?php echo e($tim->pengalaman ?? '-'); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Total Klien</label>
				<p class="text-gray-900"><?php echo e($tim->total_klien); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Harga Mulai</label>
				<p class="text-gray-900">Rp <?php echo e(number_format($tim->harga_mulai ?? 0, 0, ',', '.')); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Status</label>
				<p>
					<?php if($tim->aktif): ?>
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					<?php else: ?>
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					<?php endif; ?>
				</p>
			</div>
		</div>

		<?php if($tim->keahlian && count($tim->keahlian) > 0): ?>
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Keahlian</label>
			<div class="flex flex-wrap gap-2">
				<?php $__currentLoopData = $tim->keahlian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keahlian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-sm rounded-full font-semibold"><?php echo e($keahlian); ?></span>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if($tim->topik_hukum && count($tim->topik_hukum) > 0): ?>
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Topik Hukum</label>
			<div class="flex flex-wrap gap-2">
				<?php $__currentLoopData = $tim->topik_hukum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topik): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full"><?php echo e($topik); ?></span>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\tim\show.blade.php ENDPATH**/ ?>