

<?php $__env->startSection('title', 'Edit Konsultasi'); ?>
<?php $__env->startSection('header', 'Edit Konsultasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.konsultasi.update', $konsultasi)); ?>" method="POST" class="space-y-6">
		<?php echo csrf_field(); ?>
		<?php echo method_field('PUT'); ?>

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="<?php echo e(old('nama', $konsultasi->nama)); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan nama"
				>
				<?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>

			<!-- Email -->
			<div>
				<label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
				<input 
					type="email" 
					id="email" 
					name="email" 
					value="<?php echo e(old('email', $konsultasi->email)); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="email@example.com"
				>
				<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>

			<!-- Telepon -->
			<div>
				<label for="telepon" class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
				<input 
					type="text" 
					id="telepon" 
					name="telepon" 
					value="<?php echo e(old('telepon', $konsultasi->telepon)); ?>"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="08xxxxxxxxxx"
				>
			</div>

			<!-- Perihal -->
			<div>
				<label for="perihal" class="block text-sm font-semibold text-gray-700 mb-2">Perihal *</label>
				<input 
					type="text" 
					id="perihal" 
					name="perihal" 
					value="<?php echo e(old('perihal', $konsultasi->perihal)); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan perihal konsultasi"
				>
				<?php $__errorArgs = ['perihal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>

			<!-- Pesan -->
			<div>
				<label for="pesan" class="block text-sm font-semibold text-gray-700 mb-2">Pesan *</label>
				<textarea 
					id="pesan" 
					name="pesan" 
					rows="6"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan pesan konsultasi"
				><?php echo e(old('pesan', $konsultasi->pesan)); ?></textarea>
				<?php $__errorArgs = ['pesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>

			<!-- Status -->
			<div>
				<label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status *</label>
				<select 
					id="status" 
					name="status"
					required
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
					<option value="baru" <?php echo e(old('status', $konsultasi->status) == 'baru' ? 'selected' : ''); ?>>Baru</option>
					<option value="diproses" <?php echo e(old('status', $konsultasi->status) == 'diproses' ? 'selected' : ''); ?>>Diproses</option>
					<option value="selesai" <?php echo e(old('status', $konsultasi->status) == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
					<option value="ditolak" <?php echo e(old('status', $konsultasi->status) == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
				</select>
				<?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>

			<!-- Balasan -->
			<div>
				<label for="balasan" class="block text-sm font-semibold text-gray-700 mb-2">Balasan</label>
				<textarea 
					id="balasan" 
					name="balasan" 
					rows="4"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan balasan untuk konsultasi ini"
				><?php echo e(old('balasan', $konsultasi->balasan)); ?></textarea>
				<?php $__errorArgs = ['balasan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
					<p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
				<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
			</div>
		</div>

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4">
			<a href="<?php echo e(route('admin.konsultasi.index')); ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Batal
			</a>
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Update Konsultasi
			</button>
		</div>
	</form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\konsultasi\edit.blade.php ENDPATH**/ ?>