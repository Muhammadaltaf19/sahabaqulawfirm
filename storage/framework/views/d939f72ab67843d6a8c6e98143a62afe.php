

<?php $__env->startSection('title', 'Tambah Anggota Tim'); ?>
<?php $__env->startSection('header', 'Tambah Anggota Tim Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.tim.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
		<?php echo csrf_field(); ?>

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="<?php echo e(old('nama')); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: Ahmad Sahabaqu"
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

			<div class="grid grid-cols-2 gap-4">
				<!-- Gelar -->
				<div>
					<label for="gelar" class="block text-sm font-semibold text-gray-700 mb-2">Gelar</label>
					<input 
						type="text" 
						id="gelar" 
						name="gelar" 
						value="<?php echo e(old('gelar')); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="Contoh: S.H., M.H."
					>
				</div>

				<!-- Posisi -->
				<div>
					<label for="posisi" class="block text-sm font-semibold text-gray-700 mb-2">Posisi</label>
					<input 
						type="text" 
						id="posisi" 
						name="posisi" 
						value="<?php echo e(old('posisi')); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="Contoh: Managing Partner"
					>
				</div>
			</div>

			<!-- Bio -->
			<div>
				<label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">Biografi</label>
				<textarea 
					id="bio" 
					name="bio" 
					rows="4"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Deskripsi tentang anggota tim"
				><?php echo e(old('bio')); ?></textarea>
			</div>

			<!-- Foto -->
			<div>
				<label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">Foto</label>
				<input 
					type="file" 
					id="foto" 
					name="foto" 
					accept="image/*"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
				<p class="mt-1 text-xs text-gray-500">Format: JPEG, PNG, JPG, GIF (Maks: 2MB)</p>
			</div>

			<!-- Keahlian -->
			<div>
				<label for="keahlian" class="block text-sm font-semibold text-gray-700 mb-2">Keahlian</label>
				<div id="keahlian-container" class="space-y-2">
					<?php if(old('keahlian')): ?>
						<?php $__currentLoopData = old('keahlian'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $keahlian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div class="flex gap-2">
							<input 
								type="text" 
								name="keahlian[]" 
								value="<?php echo e($keahlian); ?>"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
								placeholder="Contoh: Hukum Bisnis"
							>
							<button type="button" class="remove-keahlian px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
				</div>
				<button type="button" id="add-keahlian" class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 font-semibold">
					+ Tambah Keahlian
				</button>
			</div>

			<div class="grid grid-cols-2 gap-4">
				<!-- Pengalaman -->
				<div>
					<label for="pengalaman" class="block text-sm font-semibold text-gray-700 mb-2">Pengalaman</label>
					<input 
						type="text" 
						id="pengalaman" 
						name="pengalaman" 
						value="<?php echo e(old('pengalaman')); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="Contoh: 10+ tahun"
					>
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
				<!-- Harga Mulai -->
				<div>
					<label for="harga_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Harga Mulai (Rp)</label>
					<input 
						type="number" 
						id="harga_mulai" 
						name="harga_mulai" 
						value="<?php echo e(old('harga_mulai')); ?>"
						step="0.01"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="500000"
					>
				</div>

				<!-- Warna Gradient -->
				<div>
					<label for="warna_gradient" class="block text-sm font-semibold text-gray-700 mb-2">Warna Gradient</label>
					<input 
						type="text" 
						id="warna_gradient" 
						name="warna_gradient" 
						value="<?php echo e(old('warna_gradient', 'from-emerald-500 to-teal-600')); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="from-emerald-500 to-teal-600"
					>
				</div>
			</div>

			<!-- Topik Hukum -->
			<div>
				<label for="topik_hukum" class="block text-sm font-semibold text-gray-700 mb-2">Topik Hukum</label>
				<div id="topik-container" class="space-y-2">
					<?php if(old('topik_hukum')): ?>
						<?php $__currentLoopData = old('topik_hukum'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $topik): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
						<div class="flex gap-2">
							<input 
								type="text" 
								name="topik_hukum[]" 
								value="<?php echo e($topik); ?>"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
								placeholder="Contoh: hukum-bisnis"
							>
							<button type="button" class="remove-topik px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
				</div>
				<button type="button" id="add-topik" class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 font-semibold">
					+ Tambah Topik
				</button>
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

				<!-- Online -->
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="online" 
						name="online" 
						value="1"
						<?php echo e(old('online') ? 'checked' : ''); ?>

						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="online" class="ml-2 text-sm font-semibold text-gray-700">Online</label>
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

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Simpan Anggota Tim
			</button>
			<a href="<?php echo e(route('admin.tim.index')); ?>" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>

<script>
	// Add Keahlian
	document.getElementById('add-keahlian').addEventListener('click', function() {
		const container = document.getElementById('keahlian-container');
		const div = document.createElement('div');
		div.className = 'flex gap-2';
		div.innerHTML = `
			<input 
				type="text" 
				name="keahlian[]" 
				class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
				placeholder="Contoh: Hukum Bisnis"
			>
			<button type="button" class="remove-keahlian px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
		`;
		container.appendChild(div);
	});

	// Add Topik
	document.getElementById('add-topik').addEventListener('click', function() {
		const container = document.getElementById('topik-container');
		const div = document.createElement('div');
		div.className = 'flex gap-2';
		div.innerHTML = `
			<input 
				type="text" 
				name="topik_hukum[]" 
				class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
				placeholder="Contoh: hukum-bisnis"
			>
			<button type="button" class="remove-topik px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
		`;
		container.appendChild(div);
	});

	// Remove handlers
	document.addEventListener('click', function(e) {
		if (e.target.classList.contains('remove-keahlian') || e.target.classList.contains('remove-topik')) {
			e.target.closest('div').remove();
		}
	});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\tim\create.blade.php ENDPATH**/ ?>