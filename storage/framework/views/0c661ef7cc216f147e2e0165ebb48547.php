

<?php $__env->startSection('title', 'Tambah Bidang Praktik'); ?>
<?php $__env->startSection('header', 'Tambah Bidang Praktik Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.bidang-praktik.store')); ?>" method="POST" class="space-y-6">
		<?php echo csrf_field(); ?>

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Bidang Praktik *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="<?php echo e(old('nama')); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: Hukum Bisnis"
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

			<!-- Icon -->
			<div>
				<label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji)</label>
				<input 
					type="text" 
					id="icon" 
					name="icon" 
					value="<?php echo e(old('icon')); ?>"
					maxlength="10"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="🏢"
				>
				<p class="mt-1 text-xs text-gray-500">Gunakan emoji atau karakter unik</p>
			</div>

			<!-- Deskripsi -->
			<div>
				<label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
				<textarea 
					id="deskripsi" 
					name="deskripsi" 
					rows="4"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Deskripsi lengkap tentang bidang praktik ini"
				><?php echo e(old('deskripsi')); ?></textarea>
				<?php $__errorArgs = ['deskripsi'];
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

			<!-- Layanan -->
			<div>
				<label for="layanan" class="block text-sm font-semibold text-gray-700 mb-2">Layanan</label>
				<div id="layanan-container" class="space-y-2">
					<?php if(old('layanan')): ?>
						<?php $__currentLoopData = old('layanan'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div class="flex gap-2">
							<input 
								type="text" 
								name="layanan[]" 
								value="<?php echo e($layanan); ?>"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
								placeholder="Contoh: Pendirian & Perizinan Perusahaan"
							>
							<button type="button" class="remove-layanan px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
				</div>
				<button type="button" id="add-layanan" class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 font-semibold">
					+ Tambah Layanan
				</button>
			</div>

			<!-- Warna Gradient -->
			<div>
				<label for="warna_gradient" class="block text-sm font-semibold text-gray-700 mb-2">Warna Gradient (Tailwind CSS)</label>
				<input 
					type="text" 
					id="warna_gradient" 
					name="warna_gradient" 
					value="<?php echo e(old('warna_gradient', 'from-blue-500 to-indigo-600')); ?>"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="from-blue-500 to-indigo-600"
				>
				<p class="mt-1 text-xs text-gray-500">Contoh: from-blue-500 to-indigo-600</p>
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
		</div>

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Simpan Bidang Praktik
			</button>
			<a href="<?php echo e(route('admin.bidang-praktik.index')); ?>" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>

<script>
	document.getElementById('add-layanan').addEventListener('click', function() {
		const container = document.getElementById('layanan-container');
		const div = document.createElement('div');
		div.className = 'flex gap-2';
		div.innerHTML = `
			<input 
				type="text" 
				name="layanan[]" 
				class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
				placeholder="Contoh: Pendirian & Perizinan Perusahaan"
			>
			<button type="button" class="remove-layanan px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
		`;
		container.appendChild(div);
	});

	document.addEventListener('click', function(e) {
		if (e.target.classList.contains('remove-layanan')) {
			e.target.closest('div').remove();
		}
	});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\bidang-praktik\create.blade.php ENDPATH**/ ?>