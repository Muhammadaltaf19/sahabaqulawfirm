@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('header', 'Good morning, ' . auth()->user()->name)

@section('content')
<!-- Top Row - Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
	<!-- Earnings Card (Emerald) -->
	<div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover glow-effect">
		<svg class="w-8 h-8 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
			<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
		</svg>
		<p class="text-emerald-100 text-sm mb-2">Pendapatan</p>
		<p class="text-3xl font-bold mb-1">Rp {{ number_format($totalKonsultasi * 500000, 0, ',', '.') }}</p>
		<p class="text-emerald-100 text-xs">+ 10% dari bulan lalu</p>
	</div>

	<!-- Users Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-blue-600">{{ $totalUsers > 0 ? ceil(($totalUsers / ($totalUsers + 10)) * 100) : 0 }}</span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Rank</p>
		<p class="text-gray-400 text-xs">Top 30%</p>
	</div>

	<!-- Berita Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-emerald-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-emerald-600">{{ $totalBerita }}</span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Berita</p>
		<p class="text-gray-400 text-xs">{{ $totalBerita }} total</p>
		<div class="flex gap-2 mt-2">
			<span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">Published</span>
			<span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Draft</span>
		</div>
	</div>

	<!-- Tim Card -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-4">
			<div class="w-16 h-16 bg-teal-100 rounded-lg flex items-center justify-center">
				<span class="text-2xl font-bold text-teal-600">{{ $totalKonsultasi }}</span>
			</div>
		</div>
		<p class="text-gray-600 text-sm mb-1 font-semibold">Tim</p>
		<p class="text-gray-400 text-xs">{{ $konsultasiBaru }} aktif</p>
	</div>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
	<!-- Your Berita (Left 2 columns) -->
	<div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-6">
			<h2 class="text-lg font-bold text-gray-900">Berita Terbaru</h2>
			<a href="{{ route('admin.berita.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Lihat semua →</a>
		</div>
		
		<div class="space-y-4">
			@forelse($recentBerita->take(2) as $berita)
			<div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-emerald-50 hover:border-emerald-200 transition-all card-hover">
				<div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-semibold text-sm shadow-md">
					{{ strtoupper(substr($berita->judul, 0, 1)) }}
				</div>
				<div class="flex-1">
					<h3 class="font-semibold text-gray-900">{{ \Illuminate\Support\Str::limit($berita->judul, 40) }}</h3>
					<p class="text-sm text-gray-500">{{ ucfirst($berita->kategori ?? 'Uncategorized') }} • {{ $berita->created_at->diffForHumans() }}</p>
				</div>
				<div class="text-right">
					@if($berita->published)
						<span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs rounded-full font-semibold">Published</span>
					@else
						<span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full font-semibold">Draft</span>
					@endif
				</div>
			</div>
			@empty
			<div class="text-center py-8 text-gray-500">
				<p>Belum ada berita</p>
				<a href="{{ route('admin.berita.create') }}" class="text-emerald-600 hover:text-emerald-700 mt-2 inline-block font-semibold">Buat berita pertama</a>
			</div>
			@endforelse
		</div>
	</div>

	<!-- Tim Terbaru -->
	<div class="bg-white rounded-xl shadow-lg p-6 card-hover">
		<div class="flex items-center justify-between mb-6">
			<h2 class="text-lg font-bold text-gray-900">Tim Terbaru</h2>
			<a href="{{ route('admin.tim.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold transition-colors">Lihat semua →</a>
		</div>
		<div class="space-y-4">
			@forelse($recentTim ?? collect()->take(2) as $tim)
			<div class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-emerald-50 hover:border-emerald-200 transition-all">
				<div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-semibold text-xs shadow-md">
					{{ strtoupper(substr($tim->nama, 0, 1)) }}
				</div>
				<div class="flex-1 min-w-0">
					<p class="font-semibold text-gray-900 text-sm truncate">{{ $tim->nama }}{{ $tim->gelar ? ', ' . $tim->gelar : '' }}</p>
					<p class="text-xs text-gray-500 truncate">{{ $tim->posisi ?? 'Advokat' }}</p>
					<div class="flex items-center justify-between mt-2">
						@if($tim->aktif)
							<span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-xs rounded font-semibold">Aktif</span>
						@else
							<span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded font-semibold">Tidak Aktif</span>
						@endif
						<span class="text-xs text-gray-500">{{ $tim->created_at->diffForHumans() }}</span>
					</div>
				</div>
			</div>
			@empty
			<div class="text-center py-4 text-gray-500 text-sm">
				<p>Belum ada tim</p>
				<a href="{{ route('admin.tim.create') }}" class="text-emerald-600 hover:text-emerald-700 mt-2 inline-block font-semibold text-xs">Buat tim pertama</a>
			</div>
			@endforelse
		</div>
	</div>
</div>

<!-- Engage Section -->
<div class="mt-6 bg-gradient-to-br from-emerald-600 to-teal-600 rounded-xl shadow-lg p-6 text-white card-hover glow-effect">
	<div class="flex items-center justify-between">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm">
				<span class="text-2xl font-bold">⚖️</span>
			</div>
			<div>
				<h3 class="font-bold text-lg mb-1">Kelola Website Anda</h3>
				<p class="text-emerald-100 text-sm">Kelola konten dan pengaturan website</p>
			</div>
		</div>
		<a href="{{ route('admin.pengaturan.index') }}" class="px-6 py-3 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-emerald-50 transition-colors interactive-btn shadow-lg">
			Pengaturan
		</a>
	</div>
</div>
@endsection
