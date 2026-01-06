

<?php $__env->startSection('title', 'Edit Berita'); ?>
<?php $__env->startSection('header', 'Edit Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.berita.update', $berita)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
		<?php echo csrf_field(); ?>
		<?php echo method_field('PUT'); ?>

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Judul -->
			<div>
				<label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Judul Berita *</label>
				<input 
					type="text" 
					id="judul" 
					name="judul" 
					value="<?php echo e(old('judul', $berita->judul)); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan judul berita"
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

			<!-- Kategori -->
			<div>
				<label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
				<select 
					id="kategori" 
					name="kategori"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
					<option value="">Pilih Kategori</option>
					<option value="putusan" <?php echo e(old('kategori', $berita->kategori) == 'putusan' ? 'selected' : ''); ?>>Putusan</option>
					<option value="regulasi" <?php echo e(old('kategori', $berita->kategori) == 'regulasi' ? 'selected' : ''); ?>>Regulasi</option>
					<option value="analisis" <?php echo e(old('kategori', $berita->kategori) == 'analisis' ? 'selected' : ''); ?>>Analisis</option>
					<option value="opini" <?php echo e(old('kategori', $berita->kategori) == 'opini' ? 'selected' : ''); ?>>Opini</option>
				</select>
			</div>

			<!-- Konten -->
			<div>
				<label for="konten" class="block text-sm font-semibold text-gray-700 mb-2">Konten *</label>
				<textarea 
					id="konten" 
					name="konten" 
					rows="10"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan konten berita"
				><?php echo e(old('konten', $berita->konten)); ?></textarea>
				<?php $__errorArgs = ['konten'];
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

			<!-- Penulis -->
			<div>
				<label for="penulis" class="block text-sm font-semibold text-gray-700 mb-2">Penulis</label>
				<input 
					type="text" 
					id="penulis" 
					name="penulis" 
					value="<?php echo e(old('penulis', $berita->penulis)); ?>"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Nama penulis"
				>
			</div>

			<!-- Gambar -->
			<div>
				<label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">Gambar</label>
				<?php if($berita->gambar): ?>
					<div class="mb-2">
						<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-32 h-32 object-cover rounded-lg">
					</div>
				<?php endif; ?>
				<input 
					type="file" 
					id="gambar" 
					name="gambar" 
					accept="image/*"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
				<p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, GIF. Max: 2MB</p>
				<?php $__errorArgs = ['gambar'];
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

			<!-- Published -->
			<div class="flex items-center">
				<input 
					type="checkbox" 
					id="published" 
					name="published" 
					value="1"
					<?php echo e(old('published', $berita->published) ? 'checked' : ''); ?>

					class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
				>
				<label for="published" class="ml-2 text-sm font-medium text-gray-700">Publish</label>
			</div>
		</div>

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4">
			<a href="<?php echo e(route('admin.berita.index')); ?>" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Batal
			</a>
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Update Berita
			</button>
		</div>
	</form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\berita\edit.blade.php ENDPATH**/ ?>