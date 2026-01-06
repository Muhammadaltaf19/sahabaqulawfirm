

<?php $__env->startSection('title', 'Detail Bidang Praktik'); ?>
<?php $__env->startSection('header', 'Detail Bidang Praktik'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6 mb-6">
		<div class="flex items-center justify-between mb-4">
			<h2 class="text-2xl font-bold text-gray-900"><?php echo e($bidangPraktik->nama); ?></h2>
			<div class="flex gap-2">
				<a href="<?php echo e(route('admin.bidang-praktik.edit', $bidangPraktik)); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-semibold">
					Edit
				</a>
				<a href="<?php echo e(route('admin.bidang-praktik.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
					Kembali
				</a>
			</div>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="text-sm font-semibold text-gray-600">Icon</label>
				<p class="text-3xl"><?php echo e($bidangPraktik->icon ?? '-'); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Status</label>
				<p>
					<?php if($bidangPraktik->aktif): ?>
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					<?php else: ?>
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					<?php endif; ?>
				</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Urutan</label>
				<p class="text-gray-900"><?php echo e($bidangPraktik->urutan); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Warna Gradient</label>
				<p class="text-gray-900"><?php echo e($bidangPraktik->warna_gradient ?? '-'); ?></p>
			</div>
		</div>

		<div>
			<label class="text-sm font-semibold text-gray-600">Deskripsi</label>
			<p class="text-gray-900 mt-2"><?php echo e($bidangPraktik->deskripsi); ?></p>
		</div>

		<?php if($bidangPraktik->layanan && count($bidangPraktik->layanan) > 0): ?>
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Layanan</label>
			<ul class="space-y-2">
				<?php $__currentLoopData = $bidangPraktik->layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<li class="flex items-center gap-2">
					<span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
					<span class="text-gray-900"><?php echo e($layanan); ?></span>
				</li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</ul>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\bidang-praktik\show.blade.php ENDPATH**/ ?>