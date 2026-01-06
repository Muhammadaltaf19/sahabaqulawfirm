@extends('admin.layout')

@section('title', 'Detail Konsultasi')
@section('header', 'Detail Konsultasi')

@section('content')
<div class="max-w-4xl">
	<div class="bg-white rounded-xl shadow-lg p-6 space-y-6">
		<!-- Header -->
		<div class="flex items-center justify-between pb-6 border-b border-gray-200">
			<div class="flex-1">
				<h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $konsultasi->nama }}</h1>
				<div class="flex items-center gap-4 text-sm text-gray-600">
					<span class="flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
						</svg>
						{{ $konsultasi->email }}
					</span>
					@if($konsultasi->telepon)
						<span class="flex items-center gap-2">
							<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
							</svg>
							{{ $konsultasi->telepon }}
						</span>
					@endif
					<span class="flex items-center gap-2">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
						</svg>
						{{ $konsultasi->created_at->format('d M Y H:i') }}
					</span>
				</div>
			</div>
			<div>
				@if($konsultasi->status === 'baru')
					<span class="px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-full font-semibold">Baru</span>
				@elseif($konsultasi->status === 'diproses')
					<span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm rounded-full font-semibold">Diproses</span>
				@elseif($konsultasi->status === 'selesai')
					<span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full font-semibold">Selesai</span>
				@else
					<span class="px-3 py-1 bg-red-100 text-red-700 text-sm rounded-full font-semibold">Ditolak</span>
				@endif
			</div>
		</div>

		<!-- Perihal -->
		<div>
			<label class="block text-sm font-semibold text-gray-700 mb-2">Perihal</label>
			<div class="px-4 py-3 bg-gray-50 rounded-lg text-gray-900 font-medium">{{ $konsultasi->perihal }}</div>
		</div>

		<!-- Pesan -->
		<div>
			<label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
			<div class="px-4 py-3 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-wrap">{{ $konsultasi->pesan }}</div>
		</div>

		<!-- Balasan -->
		@if($konsultasi->balasan)
			<div>
				<label class="block text-sm font-semibold text-gray-700 mb-2">Balasan</label>
				<div class="px-4 py-3 bg-indigo-50 rounded-lg text-gray-700 whitespace-pre-wrap">{{ $konsultasi->balasan }}</div>
				@if($konsultasi->dibalas_at)
					<p class="mt-2 text-xs text-gray-500">Dibalas pada: {{ $konsultasi->dibalas_at->format('d M Y H:i') }}</p>
				@endif
			</div>
		@endif

		<!-- Actions -->
		<div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
			<a href="{{ route('admin.konsultasi.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-semibold">
				Kembali
			</a>
			<a href="{{ route('admin.konsultasi.edit', $konsultasi) }}" class="interactive-btn px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors font-semibold shadow-lg hover:shadow-xl glow-effect">
				Edit Konsultasi
			</a>
		</div>
	</div>
</div>
@endsection

