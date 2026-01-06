

<?php $__env->startSection('title', 'Tim'); ?>
<?php $__env->startSection('header', 'Tim'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-6">
	<h2 class="text-xl font-bold text-gray-900">Daftar Anggota Tim</h2>
	<a href="<?php echo e(route('admin.tim.create')); ?>" class="interactive-btn px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
		+ Tambah Anggota Tim
	</a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
	<table class="w-full">
		<thead class="bg-gray-50 border-b border-gray-200">
			<tr>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Foto</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Posisi</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Keahlian</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
				<th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
			</tr>
		</thead>
		<tbody class="divide-y divide-gray-200">
			<?php $__empty_1 = true; $__currentLoopData = $tims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<tr class="hover:bg-emerald-50 transition-colors card-hover">
				<td class="px-6 py-4">
					<?php if($tim->foto): ?>
						<img src="<?php echo e(Storage::url($tim->foto)); ?>" alt="<?php echo e($tim->nama); ?>" class="w-12 h-12 rounded-full object-cover">
					<?php else: ?>
						<div class="w-12 h-12 rounded-full bg-gradient-to-br <?php echo e($tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> flex items-center justify-center text-white font-bold">
							<?php echo e(strtoupper(substr($tim->nama, 0, 2))); ?>

						</div>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4">
					<div class="font-semibold text-gray-900"><?php echo e($tim->nama); ?></div>
					<?php if($tim->gelar): ?>
						<div class="text-xs text-gray-500"><?php echo e($tim->gelar); ?></div>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4 text-sm text-gray-600"><?php echo e($tim->posisi ?? '-'); ?></td>
				<td class="px-6 py-4">
					<?php if($tim->keahlian && count($tim->keahlian) > 0): ?>
						<div class="flex flex-wrap gap-1">
							<?php $__currentLoopData = array_slice($tim->keahlian, 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keahlian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-xs rounded"><?php echo e($keahlian); ?></span>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
							<?php if(count($tim->keahlian) > 2): ?>
								<span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">+<?php echo e(count($tim->keahlian) - 2); ?></span>
							<?php endif; ?>
						</div>
					<?php else: ?>
						<span class="text-gray-400">-</span>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4">
					<?php if($tim->aktif): ?>
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					<?php else: ?>
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4 text-right">
					<div class="flex items-center justify-end gap-2">
						<a href="<?php echo e(route('admin.tim.show', $tim)); ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
							</svg>
						</a>
						<a href="<?php echo e(route('admin.tim.edit', $tim)); ?>" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
							</svg>
						</a>
						<form action="<?php echo e(route('admin.tim.destroy', $tim)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus anggota tim ini?');">
							<?php echo csrf_field(); ?>
							<?php echo method_field('DELETE'); ?>
							<button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
								<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
								</svg>
							</button>
						</form>
					</div>
				</td>
			</tr>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
			<tr>
				<td colspan="6" class="px-6 py-12 text-center text-gray-500">
					<p class="mb-2">Belum ada anggota tim</p>
					<a href="<?php echo e(route('admin.tim.create')); ?>" class="text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Tambah anggota tim pertama</a>
				</td>
			</tr>
			<?php endif; ?>
		</tbody>
	</table>

	<?php if($tims->hasPages()): ?>
	<div class="px-6 py-4 border-t border-gray-200">
		<?php echo e($tims->links()); ?>

	</div>
	<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\tim\index.blade.php ENDPATH**/ ?>