

<?php $__env->startSection('title', 'Pengaturan Web'); ?>
<?php $__env->startSection('header', 'Pengaturan Web'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl">
	<form action="<?php echo e(route('admin.pengaturan.update')); ?>" method="POST" class="space-y-6">
		<?php echo csrf_field(); ?>
		<?php echo method_field('PUT'); ?>

		<!-- Statistik -->
		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<h2 class="text-xl font-bold text-gray-900 mb-4">Statistik Web</h2>
			
			<div class="grid grid-cols-2 gap-4">
				<div>
					<label for="stats_kasus_ditangani" class="block text-sm font-semibold text-gray-700 mb-2">Kasus Ditangani</label>
					<input 
						type="text" 
						id="stats_kasus_ditangani" 
						name="stats_kasus_ditangani" 
						value="<?php echo e(old('stats_kasus_ditangani', $stats['kasus_ditangani'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="500+"
					>
				</div>
				<div>
					<label for="stats_tingkat_keberhasilan" class="block text-sm font-semibold text-gray-700 mb-2">Tingkat Keberhasilan</label>
					<input 
						type="text" 
						id="stats_tingkat_keberhasilan" 
						name="stats_tingkat_keberhasilan" 
						value="<?php echo e(old('stats_tingkat_keberhasilan', $stats['tingkat_keberhasilan'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="95%"
					>
				</div>
				<div>
					<label for="stats_bidang_keahlian" class="block text-sm font-semibold text-gray-700 mb-2">Bidang Keahlian</label>
					<input 
						type="text" 
						id="stats_bidang_keahlian" 
						name="stats_bidang_keahlian" 
						value="<?php echo e(old('stats_bidang_keahlian', $stats['bidang_keahlian'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="15+"
					>
				</div>
				<div>
					<label for="stats_tahun_pengalaman" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Pengalaman</label>
					<input 
						type="text" 
						id="stats_tahun_pengalaman" 
						name="stats_tahun_pengalaman" 
						value="<?php echo e(old('stats_tahun_pengalaman', $stats['tahun_pengalaman'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="6+"
					>
				</div>
			</div>
		</div>

		<!-- Kontak -->
		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Kontak</h2>
			
			<div class="space-y-4">
				<div>
					<label for="kontak_alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
					<input 
						type="text" 
						id="kontak_alamat" 
						name="kontak_alamat" 
						value="<?php echo e(old('kontak_alamat', $kontak['alamat'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="Jakarta, Indonesia"
					>
				</div>
				<div>
					<label for="kontak_telepon" class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
					<input 
						type="text" 
						id="kontak_telepon" 
						name="kontak_telepon" 
						value="<?php echo e(old('kontak_telepon', $kontak['telepon'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="+62 21 1234 5678"
					>
				</div>
				<div>
					<label for="kontak_email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
					<input 
						type="email" 
						id="kontak_email" 
						name="kontak_email" 
						value="<?php echo e(old('kontak_email', $kontak['email'])); ?>"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="info@hukumfirma.com"
					>
				</div>
			</div>
		</div>

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Simpan Pengaturan
			</button>
			<a href="<?php echo e(route('admin.dashboard')); ?>" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\pengaturan\index.blade.php ENDPATH**/ ?>