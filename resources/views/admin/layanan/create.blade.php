@extends('admin.layout')

@section('title', 'Tambah Layanan')
@section('header', 'Tambah Layanan Baru')

@section('content')
<div class="max-w-4xl">
	<form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
		@csrf

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Judul -->
			<div>
				<label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Judul Layanan *</label>
				<input 
					type="text" 
					id="judul" 
					name="judul" 
					value="{{ old('judul') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: Konsultasi, Pendampingan Hukum"
				>
				@error('judul')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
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
				>{{ old('deskripsi') }}</textarea>
			</div>

			<!-- Kategori -->
			<div>
				<label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
				<input 
					type="text" 
					id="kategori" 
					name="kategori" 
					value="{{ old('kategori') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Contoh: HUKUM PIDANA, PERKAWINAN, UTANG PIUTANG"
				>
				@error('kategori')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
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
						@foreach($tims as $tim)
							<option value="{{ $tim->id }}" {{ old('tim_id') == $tim->id ? 'selected' : '' }}>
								{{ $tim->nama }}{{ $tim->gelar ? ', ' . $tim->gelar : '' }}
							</option>
						@endforeach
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
						@foreach($bidangPraktiks as $bidang)
							<option value="{{ $bidang->id }}" {{ old('bidang_praktik_id') == $bidang->id ? 'selected' : '' }}>
								{{ $bidang->nama }}
							</option>
						@endforeach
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
						value="{{ old('harga_mulai') }}"
						required 
						step="0.01"
						min="0"
						class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
						placeholder="35000000"
					>
					@error('harga_mulai')
						<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
					@enderror
				</div>

				<!-- Total Klien -->
				<div>
					<label for="total_klien" class="block text-sm font-semibold text-gray-700 mb-2">Total Klien</label>
					<input 
						type="number" 
						id="total_klien" 
						name="total_klien" 
						value="{{ old('total_klien', 0) }}"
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
						value="{{ old('rating', 0) }}"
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
						value="{{ old('total_review', 0) }}"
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
						{{ old('premium') ? 'checked' : '' }}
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
						{{ old('aktif', true) ? 'checked' : '' }}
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
						value="{{ old('urutan', 0) }}"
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
			<a href="{{ route('admin.layanan.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
				Batal
			</a>
		</div>
	</form>
</div>
@endsection

