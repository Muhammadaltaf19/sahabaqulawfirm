

<?php $__env->startSection('title', 'Detail Layanan'); ?>
<?php $__env->startSection('header', 'Detail Layanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6 mb-6">
		<div class="flex items-center justify-between mb-4">
			<div class="flex items-center gap-4">
				<?php if($layanan->gambar): ?>
					<img src="<?php echo e(Storage::url($layanan->gambar)); ?>" alt="<?php echo e($layanan->judul); ?>" class="w-32 h-24 rounded object-cover">
				<?php else: ?>
					<div class="w-32 h-24 rounded bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-4xl">
						⚖️
					</div>
				<?php endif; ?>
				<div>
					<h2 class="text-2xl font-bold text-gray-900"><?php echo e($layanan->judul); ?></h2>
					<p class="text-sm text-gray-500 mt-1">
						<span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs rounded font-semibold"><?php echo e($layanan->kategori); ?></span>
						<?php if($layanan->premium): ?>
							<span class="px-2 py-1 bg-emerald-600 text-white text-xs rounded font-semibold ml-2">Premium</span>
						<?php endif; ?>
					</p>
				</div>
			</div>
			<div class="flex gap-2">
				<a href="<?php echo e(route('admin.layanan.edit', $layanan)); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-semibold">
					Edit
				</a>
				<a href="<?php echo e(route('admin.layanan.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
					Kembali
				</a>
			</div>
		</div>

		<?php if($layanan->deskripsi): ?>
		<div>
			<label class="text-sm font-semibold text-gray-600">Deskripsi</label>
			<p class="text-gray-900 mt-2"><?php echo e($layanan->deskripsi); ?></p>
		</div>
		<?php endif; ?>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="text-sm font-semibold text-gray-600">Tim</label>
				<p class="text-gray-900"><?php echo e($layanan->tim ? $layanan->tim->nama : '-'); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Bidang Praktik</label>
				<p class="text-gray-900"><?php echo e($layanan->bidangPraktik ? $layanan->bidangPraktik->nama : '-'); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Harga Mulai</label>
				<p class="text-gray-900 font-semibold text-emerald-600">Rp <?php echo e(number_format($layanan->harga_mulai, 0, ',', '.')); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Total Klien</label>
				<p class="text-gray-900"><?php echo e($layanan->total_klien); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Rating</label>
				<p class="text-gray-900"><?php echo e(number_format($layanan->rating, 1)); ?> / 5.0</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Total Review</label>
				<p class="text-gray-900"><?php echo e($layanan->total_review); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Urutan</label>
				<p class="text-gray-900"><?php echo e($layanan->urutan); ?></p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Status</label>
				<p>
					<?php if($layanan->aktif): ?>
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					<?php else: ?>
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					<?php endif; ?>
				</p>
			</div>
		</div>
	</div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\layanan\show.blade.php ENDPATH**/ ?>