@extends('admin.layout')

@section('title', 'Detail Bidang Praktik')
@section('header', 'Detail Bidang Praktik')

@section('content')
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6 mb-6">
		<div class="flex items-center justify-between mb-4">
			<h2 class="text-2xl font-bold text-gray-900">{{ $bidangPraktik->nama }}</h2>
			<div class="flex gap-2">
				<a href="{{ route('admin.bidang-praktik.edit', $bidangPraktik) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-semibold">
					Edit
				</a>
				<a href="{{ route('admin.bidang-praktik.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold">
					Kembali
				</a>
			</div>
		</div>

		<div class="grid grid-cols-2 gap-4">
			<div>
				<label class="text-sm font-semibold text-gray-600">Icon</label>
				<p class="text-3xl">{{ $bidangPraktik->icon ?? '-' }}</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Status</label>
				<p>
					@if($bidangPraktik->aktif)
						<span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded font-semibold">Aktif</span>
					@else
						<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Nonaktif</span>
					@endif
				</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Urutan</label>
				<p class="text-gray-900">{{ $bidangPraktik->urutan }}</p>
			</div>
			<div>
				<label class="text-sm font-semibold text-gray-600">Warna Gradient</label>
				<p class="text-gray-900">{{ $bidangPraktik->warna_gradient ?? '-' }}</p>
			</div>
		</div>

		<div>
			<label class="text-sm font-semibold text-gray-600">Deskripsi</label>
			<p class="text-gray-900 mt-2">{{ $bidangPraktik->deskripsi }}</p>
		</div>

		@if($bidangPraktik->layanan && count($bidangPraktik->layanan) > 0)
		<div>
			<label class="text-sm font-semibold text-gray-600 mb-2 block">Layanan</label>
			<ul class="space-y-2">
				@foreach($bidangPraktik->layanan as $layanan)
				<li class="flex items-center gap-2">
					<span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
					<span class="text-gray-900">{{ $layanan }}</span>
				</li>
				@endforeach
			</ul>
		</div>
		@endif
	</div>
</div>
@endsection

