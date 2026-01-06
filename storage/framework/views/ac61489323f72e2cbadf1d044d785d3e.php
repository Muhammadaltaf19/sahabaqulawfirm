

<?php $__env->startSection('title', 'Tambah Layanan'); ?>
<?php $__env->startSection('header', 'Tambah Layanan Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.layanan.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
		<?php echo csrf_field(); ?>

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Judul -->
			<div>
				<label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Judul Layanan *</label>
				<input 
					type="text" 
					id="judul" 
					name="judul" 
					value="<?php echo e(old('judul')); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: Konsultasi, Pendampingan Hukum"
				>
				<?php $__errorArgs = ['judul'];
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

			<!-- Deskripsi -->
			<div>
				<label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
				<textarea 
					id="deskripsi" 
					name="deskripsi" 
					rows="4"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Deskripsi layanan"
				><?php echo e(old('deskripsi')); ?></textarea>
			</div>

			<!-- Kategori -->
			<div>
				<label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
				<input 
					type="text" 
					id="kategori" 
					name="kategori" 
					value="<?php echo e(old('kategori')); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: HUKUM PIDANA, PERKAWINAN, UTANG PIUTANG"
				>
				<?php $__errorArgs = ['kategori'];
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

			<div class="grid grid-cols-2 gap-4">
				<!-- Tim -->
				<div>
					<label for="tim_id" class="block text-sm font-semibold text-gray-700 mb-2">Tim</label>
					<select 
						id="tim_id" 
						name="tim_id" 
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
						<option value="">Pilih Tim (Opsional)</option>
						<?php $__currentLoopData = $tims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<option value="<?php echo e($tim->id); ?>" <?php echo e(old('tim_id') == $tim->id ? 'selected' : ''); ?>>
								<?php echo e($tim->nama); ?><?php echo e($tim->gelar ? ', ' . $tim->gelar : ''); ?>

							</option>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</select>
				</div>

				<!-- Bidang Praktik -->
				<div>
					<label for="bidang_praktik_id" class="block text-sm font-semibold text-gray-700 mb-2">Bidang Praktik</label>
					<select 
						id="bidang_praktik_id" 
						name="bidang_praktik_id" 
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
						<option value="">Pilih Bidang Praktik (Opsional)</option>
						<?php $__currentLoopData = $bidangPraktiks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<option value="<?php echo e($bidang->id); ?>" <?php echo e(old('bidang_praktik_id') == $bidang->id ? 'selected' : ''); ?>>
								<?php echo e($bidang->nama); ?>

							</option>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</select>
				</div>
			</div>

			<!-- Gambar -->
			<div>
				<label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">Gambar</label>
				<input 
					type="file" 
					id="gambar" 
					name="gambar" 
					accept="image/*"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
				<p class="mt-1 text-xs text-gray-500">Format: JPEG, PNG, JPG, GIF (Maks: 2MB)</p>
			</div>

			<div class="grid grid-cols-2 gap-4">
				<!-- Harga Mulai -->
				<div>
					<label for="harga_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Harga Mulai (Rp) *</label>
					<input 
						type="number" 
						id="harga_mulai" 
						name="harga_mulai" 
						value="<?php echo e(old('harga_mulai')); ?>"
						required 
						step="0.01"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="35000000"
					>
					<?php $__errorArgs = ['harga_mulai'];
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

				<!-- Total Klien -->
				<div>
					<label for="total_klien" class="block text-sm font-semibold text-gray-700 mb-2">Total Klien</label>
					<input 
						type="number" 
						id="total_klien" 
						name="total_klien" 
						value="<?php echo e(old('total_klien', 0)); ?>"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
			</div>

			<div class="grid grid-cols-2 gap-4">
				<!-- Rating -->
				<div>
					<label for="rating" class="block text-sm font-semibold text-gray-700 mb-2">Rating</label>
					<input 
						type="number" 
						id="rating" 
						name="rating" 
						value="<?php echo e(old('rating', 0)); ?>"
						step="0.1"
						min="0"
						max="5"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>

				<!-- Total Review -->
				<div>
					<label for="total_review" class="block text-sm font-semibold text-gray-700 mb-2">Total Review</label>
					<input 
						type="number" 
						id="total_review" 
						name="total_review" 
						value="<?php echo e(old('total_review', 0)); ?>"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
			</div>

			<div class="grid grid-cols-3 gap-4">
				<!-- Premium -->
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="premium" 
						name="premium" 
						value="1"
						<?php echo e(old('premium') ? 'checked' : ''); ?>

						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="premium" class="ml-2 text-sm font-semibold text-gray-700">Premium</label>
				</div>

				<!-- Aktif -->
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="aktif" 
						name="aktif" 
						value="1"
						<?php echo e(old('aktif', true) ? 'checked' : ''); ?>

						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="aktif" class="ml-2 text-sm font-semibold text-gray-700">Aktif</label>
				</div>

				<!-- Urutan -->
				<div>
					<label for="urutan" class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil</label>
					<input 
						type="number" 
						id="urutan" 
						name="urutan" 
						value="<?php echo e(old('urutan', 0)); ?>"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
			</div>
		</div>

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Simpan Layanan
			</button>
			<a href="<?php echo e(route('admin.layanan.index')); ?>" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\layanan\create.blade.php ENDPATH**/ ?>