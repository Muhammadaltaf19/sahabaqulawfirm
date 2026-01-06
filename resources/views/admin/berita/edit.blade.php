@extends('admin.layout')

@section('title', 'Edit Berita')
@section('header', 'Edit Berita')

@section('content')
<div class="max-w-4xl">
	<form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
		@csrf
		@method('PUT')

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Judul -->
			<div>
				<label for="judul" class="block text-sm font-semibold text-gray-700 mb-2">Judul Berita *</label>
				<input 
					type="text" 
					id="judul" 
					name="judul" 
					value="{{ old('judul', $berita->judul) }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan judul berita"
				>
				@error('judul')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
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
					<option value="putusan" {{ old('kategori', $berita->kategori) == 'putusan' ? 'selected' : '' }}>Putusan</option>
					<option value="regulasi" {{ old('kategori', $berita->kategori) == 'regulasi' ? 'selected' : '' }}>Regulasi</option>
					<option value="analisis" {{ old('kategori', $berita->kategori) == 'analisis' ? 'selected' : '' }}>Analisis</option>
					<option value="opini" {{ old('kategori', $berita->kategori) == 'opini' ? 'selected' : '' }}>Opini</option>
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
				>{{ old('konten', $berita->konten) }}</textarea>
				@error('konten')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Penulis -->
			<div>
				<label for="penulis" class="block text-sm font-semibold text-gray-700 mb-2">Penulis</label>
				<input 
					type="text" 
					id="penulis" 
					name="penulis" 
					value="{{ old('penulis', $berita->penulis) }}"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Nama penulis"
				>
			</div>

			<!-- Gambar -->
			<div>
				<label for="gambar" class="block text-sm font-semibold text-gray-700 mb-2">Gambar</label>
				@if($berita->gambar)
					<div class="mb-2">
						<img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-32 h-32 object-cover rounded-lg">
					</div>
				@endif
				<input 
					type="file" 
					id="gambar" 
					name="gambar" 
					accept="image/*"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
				>
				<p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, GIF. Max: 2MB</p>
				@error('gambar')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Published -->
			<div class="flex items-center">
				<input 
					type="checkbox" 
					id="published" 
					name="published" 
					value="1"
					{{ old('published', $berita->published) ? 'checked' : '' }}
					class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500"
				>
				<label for="published" class="ml-2 text-sm font-medium text-gray-700">Publish</label>
			</div>
		</div>

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4">
			<a href="{{ route('admin.berita.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Batal
			</a>
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Update Berita
			</button>
		</div>
	</form>
</div>
@endsection

