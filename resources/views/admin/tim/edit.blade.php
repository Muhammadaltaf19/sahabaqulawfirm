@extends('admin.layout')

@section('title', 'Edit Anggota Tim')
@section('header', 'Edit Anggota Tim')

@section('content')
<div class="max-w-4xl">
	<form action="{{ route('admin.tim.update', $tim) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
		@csrf
		@method('PUT')

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="{{ old('nama', $tim->nama) }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
				@error('nama')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<div class="grid grid-cols-2 gap-4">
				<!-- Gelar -->
				<div>
					<label for="gelar" class="block text-sm font-semibold text-gray-700 mb-2">Gelar</label>
					<input 
						type="text" 
						id="gelar" 
						name="gelar" 
						value="{{ old('gelar', $tim->gelar) }}"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>

				<!-- Posisi -->
				<div>
					<label for="posisi" class="block text-sm font-semibold text-gray-700 mb-2">Posisi</label>
					<input 
						type="text" 
						id="posisi" 
						name="posisi" 
						value="{{ old('posisi', $tim->posisi) }}"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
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
				>{{ old('bio', $tim->bio) }}</textarea>
			</div>

			<!-- Foto -->
			<div>
				<label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">Foto</label>
				@if($tim->foto)
					<div class="mb-2">
						<img src="{{ Storage::url($tim->foto) }}" alt="{{ $tim->nama }}" class="w-20 h-20 rounded-full object-cover mb-2">
					</div>
				@endif
				<input 
					type="file" 
					id="foto" 
					name="foto" 
					accept="image/*"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
			</div>

			<!-- Keahlian -->
			<div>
				<label for="keahlian" class="block text-sm font-semibold text-gray-700 mb-2">Keahlian</label>
				<div id="keahlian-container" class="space-y-2">
					@php
						$keahlianData = old('keahlian', $tim->keahlian ?? []);
					@endphp
					@if(count($keahlianData) > 0)
						@foreach($keahlianData as $index => $keahlian)
						<div class="flex gap-2">
							<input 
								type="text" 
								name="keahlian[]" 
								value="{{ $keahlian }}"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
							>
							<button type="button" class="remove-keahlian px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						@endforeach
					@endif
				</div>
				<button type="button" id="add-keahlian" class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 font-semibold">
					+ Tambah Keahlian
				</button>
			</div>

			<div class="grid grid-cols-2 gap-4">
				<div>
					<label for="pengalaman" class="block text-sm font-semibold text-gray-700 mb-2">Pengalaman</label>
					<input 
						type="text" 
						id="pengalaman" 
						name="pengalaman" 
						value="{{ old('pengalaman', $tim->pengalaman) }}"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
				<div>
					<label for="total_klien" class="block text-sm font-semibold text-gray-700 mb-2">Total Klien</label>
					<input 
						type="number" 
						id="total_klien" 
						name="total_klien" 
						value="{{ old('total_klien', $tim->total_klien) }}"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
			</div>

			<div class="grid grid-cols-2 gap-4">
				<div>
					<label for="harga_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Harga Mulai (Rp)</label>
					<input 
						type="number" 
						id="harga_mulai" 
						name="harga_mulai" 
						value="{{ old('harga_mulai', $tim->harga_mulai) }}"
						step="0.01"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
				<div>
					<label for="warna_gradient" class="block text-sm font-semibold text-gray-700 mb-2">Warna Gradient</label>
					<input 
						type="text" 
						id="warna_gradient" 
						name="warna_gradient" 
						value="{{ old('warna_gradient', $tim->warna_gradient) }}"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					>
				</div>
			</div>

			<!-- Topik Hukum -->
			<div>
				<label for="topik_hukum" class="block text-sm font-semibold text-gray-700 mb-2">Topik Hukum</label>
				<div id="topik-container" class="space-y-2">
					@php
						$topikData = old('topik_hukum', $tim->topik_hukum ?? []);
					@endphp
					@if(count($topikData) > 0)
						@foreach($topikData as $index => $topik)
						<div class="flex gap-2">
							<input 
								type="text" 
								name="topik_hukum[]" 
								value="{{ $topik }}"
								class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
							>
							<button type="button" class="remove-topik px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
						</div>
						@endforeach
					@endif
				</div>
				<button type="button" id="add-topik" class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 font-semibold">
					+ Tambah Topik
				</button>
			</div>

			<div class="grid grid-cols-3 gap-4">
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="premium" 
						name="premium" 
						value="1"
						{{ old('premium', $tim->premium) ? 'checked' : '' }}
						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="premium" class="ml-2 text-sm font-semibold text-gray-700">Premium</label>
				</div>
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="online" 
						name="online" 
						value="1"
						{{ old('online', $tim->online) ? 'checked' : '' }}
						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="online" class="ml-2 text-sm font-semibold text-gray-700">Online</label>
				</div>
				<div class="flex items-center">
					<input 
						type="checkbox" 
						id="aktif" 
						name="aktif" 
						value="1"
						{{ old('aktif', $tim->aktif) ? 'checked' : '' }}
						class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
					>
					<label for="aktif" class="ml-2 text-sm font-semibold text-gray-700">Aktif</label>
				</div>
			</div>

			<div>
				<label for="urutan" class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil</label>
				<input 
					type="number" 
					id="urutan" 
					name="urutan" 
					value="{{ old('urutan', $tim->urutan) }}"
					min="0"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
			</div>
		</div>

		<div class="flex gap-4">
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg glow-effect">
				Perbarui Anggota Tim
			</button>
			<a href="{{ route('admin.tim.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>

<script>
	document.getElementById('add-keahlian').addEventListener('click', function() {
		const container = document.getElementById('keahlian-container');
		const div = document.createElement('div');
		div.className = 'flex gap-2';
		div.innerHTML = `
			<input 
				type="text" 
				name="keahlian[]" 
				class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
			>
			<button type="button" class="remove-keahlian px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
		`;
		container.appendChild(div);
	});

	document.getElementById('add-topik').addEventListener('click', function() {
		const container = document.getElementById('topik-container');
		const div = document.createElement('div');
		div.className = 'flex gap-2';
		div.innerHTML = `
			<input 
				type="text" 
				name="topik_hukum[]" 
				class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
			>
			<button type="button" class="remove-topik px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">Hapus</button>
		`;
		container.appendChild(div);
	});

	document.addEventListener('click', function(e) {
		if (e.target.classList.contains('remove-keahlian') || e.target.classList.contains('remove-topik')) {
			e.target.closest('div').remove();
		}
	});
</script>
@endsection

