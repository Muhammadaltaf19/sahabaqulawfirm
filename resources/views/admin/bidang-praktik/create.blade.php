@extends('admin.layout')

@section('title', 'Tambah Bidang Praktik')
@section('header', 'Tambah Bidang Praktik Baru')

@section('content')
<div class="max-w-4xl">
	<form action="{{ route('admin.bidang-praktik.store') }}" method="POST" class="space-y-6">
		@csrf

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Bidang Praktik *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="{{ old('nama') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: Hukum Bisnis"
				>
				@error('nama')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Icon -->
			<div>
				<label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Icon (Emoji)</label>
				<input 
					type="text" 
					id="icon" 
					name="icon" 
					value="{{ old('icon') }}"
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
				>{{ old('deskripsi') }}</textarea>
				@error('deskripsi')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Layanan -->
			<div>
				<label for="layanan" class="block text-sm font-semibold text-gray-700 mb-2">Layanan</label>
				<div id="layanan-container" class="space-y-2">
					@if(old('layanan'))
						@foreach(old('layanan') as $index => $layanan)
						<div class="flex gap-2">
							<input 
								type="text" 
								name="layanan[]" 
								value="{{ $layanan }}"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
								placeholder="Contoh: Pendirian & Perizinan Perusahaan"
							>
							<button type="button" class="remove-layanan px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						@endforeach
					@endif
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
					value="{{ old('warna_gradient', 'from-blue-500 to-indigo-600') }}"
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
					value="{{ old('urutan', 0) }}"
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
					{{ old('aktif', true) ? 'checked' : '' }}
					class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
				>
				<label for="aktif" class="ml-2 text-sm font-semibold text-gray-700">Aktif</label>
			</div>
		</div>

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Simpan Bidang Praktik
			</button>
			<a href="{{ route('admin.bidang-praktik.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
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
@endsection

