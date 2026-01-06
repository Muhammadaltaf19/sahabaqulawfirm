@extends('admin.layout')

@section('title', 'Detail Anggota Tim')
@section('header', 'Detail Anggota Tim')

@section('content')
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6 mb-6">
		<div class="flex items-center justify-between mb-4">
			<div class="flex items-center gap-4">
				@if($tim->foto)
					<img src="{{ Storage::url($tim->foto) }}" alt="{{ $tim->nama }}" class="w-20 h-20 rounded-full object-cover">
				@else
					<div class="w-20 h-20 rounded-full bg-gradient-to-br {{ $tim->warna_gradient ?? 'from-emerald-500 to-teal-600' }} flex items-center justify-center text-white font-bold text-xl">
						{{ strtoupper(substr($tim->nama, 0, 2)) }}
					</div>
				@endif
				<div>
					<h2 class="text-2xl font-bold text-gray-900">{{ $tim->nama }}</h2>
					@if($tim->gelar)
						<p class="text-gray-600">{{ $tim->gelar }}</p>
					@endif
					@if($tim->posisi)
						<p class="text-sm text-gray-500">{{ $tim->posisi }}</p>
					@endif
				</div>
			</div>
			<div class="flex gap-2">
				<a href="{{ route('admin.tim.edit', $tim) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-semibold">
					Edit
				</a>
				<a href="{{ route('admin.tim.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
					Kembali
				</a>
			</div>
		</div>

		@if($tim->bio)
		<div>
			<label class="text-sm font-semibold text-gray-600">Biografi</label>
			<p class="text-gray-900 mt-2">{{ $tim->bio }}</p>
		</div>
		@endif

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="text-sm font-semibold text-gray-600">Pengalaman</label>
				<p class="text-gray-900">{{ $tim->pengalaman ?? '-' }}</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Total Klien</label>
				<p class="text-gray-900">{{ $tim->total_klien }}</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Harga Mulai</label>
				<p class="text-gray-900">Rp {{ number_format($tim->harga_mulai ?? 0, 0, ',', '.') }}</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Status</label>
				<p>
					@if($tim->aktif)
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					@else
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					@endif
				</p>
			</div>
		</div>

		@if($tim->keahlian && count($tim->keahlian) > 0)
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Keahlian</label>
			<div class="flex flex-wrap gap-2">
				@foreach($tim->keahlian as $keahlian)
					<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-sm rounded-full font-semibold">{{ $keahlian }}</span>
				@endforeach
			</div>
		</div>
		@endif

		@if($tim->topik_hukum && count($tim->topik_hukum) > 0)
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Topik Hukum</label>
			<div class="flex flex-wrap gap-2">
				@foreach($tim->topik_hukum as $topik)
					<span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">{{ $topik }}</span>
				@endforeach
			</div>
		</div>
		@endif
	</div>
</div>
@endsection

