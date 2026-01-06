<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo e($berita->judul); ?> - Berita Hukum - Sahabaqu Law Firm</title>
	<meta name="description" content="<?php echo e(Str::limit(strip_tags($berita->konten), 160)); ?>" />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		/* Enhanced custom styles */
		.hero-grad {
			background: linear-gradient(135deg, rgba(16,185,129,0.95), rgba(5,150,105,0.95), rgba(34,197,94,0.9));
			background-size: 200% 200%;
			animation: gradientShift 8s ease infinite;
		}
		@keyframes gradientShift {
			0% { background-position: 0% 50%; }
			50% { background-position: 100% 50%; }
			100% { background-position: 0% 50%; }
		}
		:root {
			--primary: #10B981;
			--primary-dark: #059669;
			--primary-cta: #34D399;
			--accent: #F59E0B;
			--shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}

		/* News card enhancements */
		.news-card {
			position: relative;
			overflow: hidden;
			transition: all 0.3s ease;
		}
		.news-card::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: linear-gradient(45deg, transparent 30%, rgba(16, 185, 129, 0.1) 50%, transparent 70%);
			transform: translateX(-100%);
			transition: transform 0.6s;
		}
		.news-card:hover::before {
			transform: translateX(100%);
		}
		.news-card:hover {
			transform: translateY(-8px);
			box-shadow: var(--shadow);
		}

		/* Interactive animations */
		.fade-in {
			opacity: 0;
			transform: translateY(30px);
			animation: fadeInUp 0.8s ease forwards;
		}
		@keyframes fadeInUp {
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}
		.slide-in-left {
			opacity: 0;
			transform: translateX(-50px);
			animation: slideInLeft 0.8s ease forwards;
		}
		@keyframes slideInLeft {
			to {
				opacity: 1;
				transform: translateX(0);
			}
		}

		/* Article content styling */
		.article-content {
			line-height: 1.8;
		}
		.article-content p {
			margin-bottom: 1.5rem;
		}
		.article-content h2 {
			font-size: 1.5rem;
			font-weight: bold;
			margin-top: 2rem;
			margin-bottom: 1rem;
			color: #059669;
		}
		.article-content h3 {
			font-size: 1.25rem;
			font-weight: bold;
			margin-top: 1.5rem;
			margin-bottom: 0.75rem;
			color: #10B981;
		}
		.article-content ul, .article-content ol {
			margin-left: 1.5rem;
			margin-bottom: 1.5rem;
		}
		.article-content li {
			margin-bottom: 0.5rem;
		}
		.article-content img {
			max-width: 100%;
			height: auto;
			border-radius: 0.5rem;
			margin: 1.5rem 0;
		}
		.article-content blockquote {
			border-left: 4px solid #10B981;
			padding-left: 1rem;
			margin: 1.5rem 0;
			font-style: italic;
			color: #6B7280;
		}
	</style>
</head>
<body class="antialiased text-gray-800 bg-gray-50">
	<!-- HEADER -->
	<header class="bg-white shadow-md">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex justify-between items-center py-4">
				<a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
					<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
					<div>
						<h1 class="text-lg font-semibold">sahabamedsos</h1>
						<p class="text-xs text-gray-500">Portal Informasi Hukum + Profil Firma</p>
					</div>
				</a>

			<nav class="hidden md:flex items-center gap-6 text-sm">
				<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
				<a href="<?php echo e(route('berita')); ?>" class="text-emerald-700 font-semibold">Berita</a>
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-700">Konsultasi</a>

			<?php if(auth()->guard()->check()): ?>
				<?php if(auth()->user()->is_admin): ?>
					<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
					<a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Admin Dashboard</a>
					<form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="inline">
						<?php echo csrf_field(); ?>
						<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
					</form>
				<?php else: ?>
					<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
					<a href="<?php echo e(route('dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Dashboard</a>
					<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
						<?php echo csrf_field(); ?>
						<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
					</form>
				<?php endif; ?>
			<?php else: ?>
				<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Login</a>
				<a href="<?php echo e(route('admin.login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Login Admin</a>
			<?php endif; ?>
			</nav>

				<div class="md:hidden">
					<button id="btnMenu" aria-label="buka menu" class="p-2 rounded-md ring-1 ring-gray-200">☰</button>
				</div>
			</div>
		</div>
		<!-- Mobile Menu -->
		<div id="mobileMenu" class="md:hidden hidden border-t bg-white">
		<div class="px-4 py-3 grid grid-cols-1 gap-2 text-sm">
			<a href="<?php echo e(route('home')); ?>" class="py-2">Beranda</a>
			<a href="<?php echo e(route('berita')); ?>" class="py-2 text-emerald-600 font-semibold">Berita</a>
			<a href="<?php echo e(route('bidang-praktik')); ?>" class="py-2">Bidang Praktik</a>
			<a href="<?php echo e(route('tim')); ?>" class="py-2">Tim</a>
			<a href="<?php echo e(route('konsultasi')); ?>" class="py-2 text-emerald-600">Konsultasi</a>

		<?php if(auth()->guard()->check()): ?>
			<?php if(auth()->user()->is_admin): ?>
				<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
				<a href="<?php echo e(route('admin.dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Admin Dashboard</a>
				<form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="inline">
					<?php echo csrf_field(); ?>
					<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
				</form>
			<?php else: ?>
				<span class="py-2 text-emerald-600 font-semibold"><?php echo e(auth()->user()->name); ?></span>
				<a href="<?php echo e(route('dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Dashboard</a>
				<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
					<?php echo csrf_field(); ?>
					<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
				</form>
			<?php endif; ?>
		<?php else: ?>
			<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all font-semibold inline-block">Login</a>
			<a href="<?php echo e(route('admin.login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all font-semibold inline-block">Login Admin</a>
		<?php endif; ?>
		</div>
		</div>
	</header>

	<!-- BREADCRUMB -->
	<section class="bg-gray-100 py-4">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<nav class="flex items-center gap-2 text-sm text-gray-600">
				<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
				<span>/</span>
				<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
				<span>/</span>
				<span class="text-gray-900"><?php echo e(Str::limit($berita->judul, 50)); ?></span>
			</nav>
		</div>
	</section>

	<!-- ARTICLE CONTENT -->
	<main class="py-12">
		<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
			<article class="bg-white rounded-xl shadow-lg overflow-hidden fade-in">
				<!-- Featured Image -->
				<?php if($berita->gambar): ?>
					<div class="h-96 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
						<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full h-full object-cover">
						<div class="absolute inset-0 bg-black/20"></div>
					</div>
				<?php else: ?>
					<div class="h-96 bg-gradient-to-br from-emerald-500 to-teal-600 relative">
						<div class="absolute inset-0 bg-black/20"></div>
					</div>
				<?php endif; ?>

				<!-- Article Header -->
				<div class="p-8">
					<div class="mb-4">
						<?php if($berita->kategori): ?>
							<span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 text-sm font-semibold rounded-full mb-4">
								<?php echo e(strtoupper(str_replace('_', ' ', $berita->kategori))); ?>

							</span>
						<?php endif; ?>
					</div>

					<h1 class="text-4xl font-bold text-gray-900 mb-6 leading-tight"><?php echo e($berita->judul); ?></h1>

					<div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-8 pb-6 border-b border-gray-200">
						<div class="flex items-center gap-2">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
							</svg>
							<span class="font-medium"><?php echo e($berita->penulis ?? 'Tim Legal'); ?></span>
						</div>
						<div class="flex items-center gap-2">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
							</svg>
							<span><?php echo e($berita->created_at->format('d F Y')); ?></span>
						</div>
						<div class="flex items-center gap-2">
							<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
							</svg>
							<span><?php echo e(number_format($berita->dilihat ?? 0)); ?> dilihat</span>
						</div>
					</div>

					<!-- Article Content -->
					<div class="article-content prose prose-lg max-w-none text-gray-700">
						<?php echo $berita->konten; ?>

					</div>

					<!-- Share Buttons -->
					<div class="mt-12 pt-8 border-t border-gray-200">
						<div class="flex items-center gap-4">
							<span class="text-gray-600 font-medium">Bagikan:</span>
							<div class="flex gap-3">
								<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->fullUrl())); ?>" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
									<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
										<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
									</svg>
								</a>
								<a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(request()->fullUrl())); ?>&text=<?php echo e(urlencode($berita->judul)); ?>" target="_blank" class="w-10 h-10 bg-sky-500 text-white rounded-full flex items-center justify-center hover:bg-sky-600 transition-colors">
									<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
										<path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
									</svg>
								</a>
								<a href="https://wa.me/?text=<?php echo e(urlencode($berita->judul . ' ' . request()->fullUrl())); ?>" target="_blank" class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition-colors">
									<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
										<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
									</svg>
								</a>
							</div>
						</div>
					</div>
				</div>
			</article>

			<!-- Related Articles -->
			<?php if($relatedBeritas->count() > 0): ?>
			<section class="mt-16 fade-in">
				<h2 class="text-3xl font-bold text-gray-900 mb-8">Artikel Terkait</h2>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					<?php $__currentLoopData = $relatedBeritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<article class="news-card bg-white rounded-xl shadow-lg overflow-hidden">
						<?php if($related->gambar): ?>
							<a href="<?php echo e(route('berita.detail', $related->slug)); ?>">
								<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
									<img src="<?php echo e(asset('storage/' . $related->gambar)); ?>" alt="<?php echo e($related->judul); ?>" class="w-full h-full object-cover">
								</div>
							</a>
						<?php else: ?>
							<a href="<?php echo e(route('berita.detail', $related->slug)); ?>">
								<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600"></div>
							</a>
						<?php endif; ?>
						<div class="p-6">
							<?php if($related->kategori): ?>
								<span class="inline-block px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded mb-3">
									<?php echo e(strtoupper(str_replace('_', ' ', $related->kategori))); ?>

								</span>
							<?php endif; ?>
							<h3 class="font-bold text-gray-900 mb-3 line-clamp-2">
								<a href="<?php echo e(route('berita.detail', $related->slug)); ?>" class="hover:text-emerald-700">
									<?php echo e($related->judul); ?>

								</a>
							</h3>
							<p class="text-gray-600 text-sm mb-4 line-clamp-2"><?php echo e(Str::limit(strip_tags($related->konten), 100)); ?></p>
							<div class="flex items-center justify-between">
								<div class="text-xs text-gray-500"><?php echo e($related->created_at->format('d M Y')); ?></div>
								<a href="<?php echo e(route('berita.detail', $related->slug)); ?>" class="text-emerald-600 font-semibold hover:text-emerald-700">Baca →</a>
							</div>
						</div>
					</article>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
			</section>
			<?php endif; ?>

			<!-- Back to News -->
			<div class="mt-12 text-center">
				<a href="<?php echo e(route('berita')); ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
					<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
					</svg>
					Kembali ke Berita
				</a>
			</div>
		</div>
	</main>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12 mt-12">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
				<div>
					<div class="flex items-center gap-3 mb-4">
						<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
						<div>
							<h3 class="font-semibold">sahabamedsos</h3>
							<p class="text-xs text-gray-400">Portal Hukum Terpercaya</p>
						</div>
					</div>
					<p class="text-gray-400 text-sm">Solusi hukum terpercaya untuk kebutuhan bisnis dan pribadi Anda.</p>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Layanan</h4>
					<ul class="space-y-2 text-sm text-gray-400">
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Bisnis</a></li>
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Pidana</a></li>
						<li><a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-white">Hukum Keluarga</a></li>
						<li><a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-white">Konsultasi</a></li>
					</ul>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Informasi</h4>
					<ul class="space-y-2 text-sm text-gray-400">
						<li><a href="<?php echo e(route('berita')); ?>" class="hover:text-white">Berita</a></li>
						<li><a href="<?php echo e(route('tim')); ?>" class="hover:text-white">Tim Kami</a></li>
						<li><a href="#" class="hover:text-white">Karir</a></li>
						<li><a href="<?php echo e(route('home')); ?>#kontak" class="hover:text-white">Kontak</a></li>
					</ul>
				</div>
				<div>
					<h4 class="font-semibold mb-4">Kontak</h4>
					<div class="space-y-2 text-sm text-gray-400">
						<?php
							$alamat = \App\Models\Pengaturan::getValue('kontak_alamat', 'Jl. Sudirman No. 123, Jakarta Pusat, Indonesia 10220');
							$telepon = \App\Models\Pengaturan::getValue('kontak_telepon', '+62 21 1234 5678');
							$email = \App\Models\Pengaturan::getValue('kontak_email', 'info@hukumfirma.com');
						?>
						<p>📍 <?php echo e($alamat); ?></p>
						<p>📞 <?php echo e($telepon); ?></p>
						<p>✉️ <?php echo e($email); ?></p>
					</div>
				</div>
			</div>
			<div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
				<p>&copy; 2024 sahabamedsos. All rights reserved.</p>
			</div>
		</div>
	</footer>

	<script>
		// Mobile menu toggle
		document.getElementById('btnMenu').addEventListener('click', function() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		});

		// Animation on scroll
		const observerOptions = {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		};

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					entry.target.style.animationDelay = Math.random() * 0.3 + 's';
					entry.target.classList.add('fade-in');
				}
			});
		}, observerOptions);

		document.querySelectorAll('.fade-in').forEach(element => {
			observer.observe(element);
		});
	</script>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\berita-detail.blade.php ENDPATH**/ ?>