

<?php $__env->startSection('title', 'Konsultasi'); ?>
<?php $__env->startSection('header', 'Konsultasi'); ?>

<?php $__env->startSection('content'); ?>
<!-- Tabs -->
<div class="mb-6 border-b border-gray-200">
	<div class="flex space-x-4">
		<button onclick="showTab('daftar')" id="tab-daftar" class="tab-button px-6 py-3 border-b-2 border-emerald-600 text-emerald-600 font-semibold">
			Daftar Konsultasi
		</button>
		<button onclick="showTab('konten')" id="tab-konten" class="tab-button px-6 py-3 border-b-2 border-transparent text-gray-600 hover:text-emerald-600 font-semibold">
			Konten Halaman
		</button>
	</div>
</div>

<!-- Daftar Konsultasi Tab -->
<div id="content-daftar" class="tab-content">
	<div class="flex items-center justify-between mb-6">
		<h2 class="text-xl font-bold text-gray-900">Daftar Konsultasi</h2>
		<a href="<?php echo e(route('admin.konsultasi.create')); ?>" class="interactive-btn px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
			+ Tambah Konsultasi
		</a>
	</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
	<table class="w-full">
		<thead class="bg-gray-50 border-b border-gray-200">
			<tr>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Perihal</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
				<th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
				<th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
			</tr>
		</thead>
		<tbody class="divide-y divide-gray-200">
			<?php $__empty_1 = true; $__currentLoopData = $konsultasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $konsultasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<tr class="hover:bg-emerald-50 transition-colors card-hover">
				<td class="px-6 py-4">
					<div class="font-semibold text-gray-900"><?php echo e($konsultasi->nama); ?></div>
					<?php if($konsultasi->telepon): ?>
						<div class="text-xs text-gray-500"><?php echo e($konsultasi->telepon); ?></div>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4 text-sm text-gray-600"><?php echo e($konsultasi->email); ?></td>
				<td class="px-6 py-4">
					<div class="font-medium text-gray-900"><?php echo e(\Illuminate\Support\Str::limit($konsultasi->perihal, 30)); ?></div>
				</td>
				<td class="px-6 py-4">
					<?php if($konsultasi->status === 'baru'): ?>
						<span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded font-semibold">Baru</span>
					<?php elseif($konsultasi->status === 'diproses'): ?>
						<span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded font-semibold">Diproses</span>
					<?php elseif($konsultasi->status === 'selesai'): ?>
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Selesai</span>
					<?php else: ?>
						<span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded font-semibold">Ditolak</span>
					<?php endif; ?>
				</td>
				<td class="px-6 py-4 text-sm text-gray-600"><?php echo e($konsultasi->created_at->format('d M Y')); ?></td>
				<td class="px-6 py-4 text-right">
					<div class="flex items-center justify-end gap-2">
						<a href="<?php echo e(route('admin.konsultasi.show', $konsultasi)); ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
							</svg>
						</a>
						<a href="<?php echo e(route('admin.konsultasi.edit', $konsultasi)); ?>" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
							</svg>
						</a>
						<form action="<?php echo e(route('admin.konsultasi.destroy', $konsultasi)); ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus konsultasi ini?');">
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
					<p class="mb-2">Belum ada konsultasi</p>
					<a href="<?php echo e(route('admin.konsultasi.create')); ?>" class="text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Buat konsultasi pertama</a>
				</td>
			</tr>
			<?php endif; ?>
		</tbody>
	</table>

	<?php if($konsultasis->hasPages()): ?>
	<div class="px-6 py-4 border-t border-gray-200">
		<?php echo e($konsultasis->links()); ?>

	</div>
	<?php endif; ?>
</div>
</div>

<!-- Konten Halaman Tab -->
<div id="content-konten" class="tab-content hidden">
	<div class="mb-6">
		<h2 class="text-xl font-bold text-gray-900">Konten Halaman Konsultasi</h2>
		<p class="text-sm text-gray-600 mt-2">Kelola konten yang tampil pada halaman konsultasi publik</p>
	</div>

	<?php if(session('success')): ?>
	<div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-lg shadow-sm">
		<div class="flex items-center">
			<svg class="w-5 h-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
			</svg>
			<span class="text-sm font-medium text-emerald-800"><?php echo e(session('success')); ?></span>
		</div>
	</div>
	<?php endif; ?>

	<div class="bg-white rounded-xl shadow-lg p-6">
		<form action="<?php echo e(route('admin.konsultasi.konten.update')); ?>" method="POST" class="space-y-6">
			<?php echo csrf_field(); ?>
			<?php echo method_field('PUT'); ?>

			<!-- Hero Badge -->
			<div>
				<label for="hero_badge" class="block text-sm font-semibold text-gray-700 mb-2">Hero Badge *</label>
				<input 
					type="text" 
					id="hero_badge" 
					name="hero_badge" 
					value="<?php echo e(old('hero_badge', $konten['hero_badge'])); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="🏪 Toko Hukum Terpercaya"
				>
				<p class="mt-1 text-xs text-gray-500">Teks badge yang muncul di hero section</p>
			</div>

			<!-- Hero Title -->
			<div>
				<label for="hero_title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Hero *</label>
				<input 
					type="text" 
					id="hero_title" 
					name="hero_title" 
					value="<?php echo e(old('hero_title', $konten['hero_title'])); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Temukan Layanan Hukum"
				>
				<p class="mt-1 text-xs text-gray-500">Judul utama pada hero section</p>
			</div>

			<!-- Hero Subtitle -->
			<div>
				<label for="hero_subtitle" class="block text-sm font-semibold text-gray-700 mb-2">Subtitle Hero *</label>
				<input 
					type="text" 
					id="hero_subtitle" 
					name="hero_subtitle" 
					value="<?php echo e(old('hero_subtitle', $konten['hero_subtitle'])); ?>"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Profesional"
				>
				<p class="mt-1 text-xs text-gray-500">Subtitle yang muncul di bawah judul utama</p>
			</div>

			<!-- Hero Description -->
			<div>
				<label for="hero_description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Hero *</label>
				<textarea 
					id="hero_description" 
					name="hero_description" 
					rows="4"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Jelajahi berbagai layanan hukum dari advokat berpengalaman dengan berbagai keahlian dan spesialisasi."
				><?php echo e(old('hero_description', $konten['hero_description'])); ?></textarea>
				<p class="mt-1 text-xs text-gray-500">Deskripsi yang muncul di bawah subtitle</p>
			</div>

			<!-- Actions -->
			<div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
				<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
					Simpan Konten
				</button>
			</div>
		</form>
	</div>
</div>

<script>
	function showTab(tabName) {
		// Hide all tab contents
		document.querySelectorAll('.tab-content').forEach(content => {
			content.classList.add('hidden');
		});
		
		// Remove active class from all tabs
		document.querySelectorAll('.tab-button').forEach(button => {
			button.classList.remove('border-emerald-600', 'text-emerald-600');
			button.classList.add('border-transparent', 'text-gray-600');
		});
		
		// Show selected tab content
		document.getElementById('content-' + tabName).classList.remove('hidden');
		
		// Add active class to selected tab
		const activeTab = document.getElementById('tab-' + tabName);
		activeTab.classList.remove('border-transparent', 'text-gray-600');
		activeTab.classList.add('border-emerald-600', 'text-emerald-600');
	}
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\admin\konsultasi\index.blade.php ENDPATH**/ ?>