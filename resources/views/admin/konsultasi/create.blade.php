@extends('admin.layout')

@section('title', 'Tambah Konsultasi')
@section('header', 'Tambah Konsultasi Baru')

@section('content')
<div class="max-w-4xl">
	<form action="{{ route('admin.konsultasi.store') }}" method="POST" class="space-y-6">
		@csrf

		<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
			<!-- Nama -->
			<div>
				<label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama *</label>
				<input 
					type="text" 
					id="nama" 
					name="nama" 
					value="{{ old('nama') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan nama"
				>
				@error('nama')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Email -->
			<div>
				<label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
				<input 
					type="email" 
					id="email" 
					name="email" 
					value="{{ old('email') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="email@example.com"
				>
				@error('email')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Telepon -->
			<div>
				<label for="telepon" class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
				<input 
					type="text" 
					id="telepon" 
					name="telepon" 
					value="{{ old('telepon') }}"
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="08xxxxxxxxxx"
				>
			</div>

			<!-- Perihal -->
			<div>
				<label for="perihal" class="block text-sm font-semibold text-gray-700 mb-2">Perihal *</label>
				<input 
					type="text" 
					id="perihal" 
					name="perihal" 
					value="{{ old('perihal') }}"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan perihal konsultasi"
				>
				@error('perihal')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>

			<!-- Pesan -->
			<div>
				<label for="pesan" class="block text-sm font-semibold text-gray-700 mb-2">Pesan *</label>
				<textarea 
					id="pesan" 
					name="pesan" 
					rows="6"
					required 
					class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
					placeholder="Masukkan pesan konsultasi"
				>{{ old('pesan') }}</textarea>
				@error('pesan')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
			</div>
		</div>

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4">
			<a href="{{ route('admin.konsultasi.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Batal
			</a>
			<button type="submit" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Simpan Konsultasi
			</button>
		</div>
	</form>
</div>
@endsection

