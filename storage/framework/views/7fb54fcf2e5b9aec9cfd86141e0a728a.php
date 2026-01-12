<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo e($layanan->judul); ?> - Detail Layanan - haloadvokat</title>
	<meta name="description" content="Detail layanan <?php echo e($layanan->judul); ?>. Lihat informasi lengkap dan pilih paket yang sesuai untuk kebutuhan Anda." />
	<script src="https://cdn.tailwindcss.com"></script>
	<style>
		:root {
			--primary: #10B981;
			--primary-dark: #059669;
			--shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
		}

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

		.star-rating {
			color: #F59E0B;
		}

		.star-rating .star {
			cursor: pointer;
			transition: transform 0.2s;
		}

		.star-rating .star:hover {
			transform: scale(1.2);
		}

		.star-rating .star.active {
			color: #F59E0B;
		}

		.star-rating .star.inactive {
			color: #D1D5DB;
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
						<h1 class="text-lg font-semibold">haloadvokat</h1>
						<p class="text-xs text-gray-500">Portal Informasi Hukum + Profil Firma</p>
					</div>
				</a>

				<nav class="hidden md:flex items-center gap-6 text-sm">
					<a href="<?php echo e(route('home')); ?>" class="hover:text-emerald-700">Beranda</a>
					<a href="<?php echo e(route('berita')); ?>" class="hover:text-emerald-700">Berita</a>
					<a href="<?php echo e(route('bidang-praktik')); ?>" class="hover:text-emerald-700">Bidang Praktik</a>
					<a href="<?php echo e(route('tim')); ?>" class="hover:text-emerald-700">Tim</a>
					<a href="<?php echo e(route('konsultasi')); ?>" class="hover:text-emerald-700">Konsultasi</a>

					<?php if(auth()->guard()->check()): ?>
						<?php if(auth()->user()->is_admin): ?>
							<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
							<a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Admin Dashboard</a>
							<a href="<?php echo e(route('admin.logout')); ?>" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</a>
						<?php else: ?>
							<span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-semibold"><?php echo e(auth()->user()->name); ?></span>
							<a href="<?php echo e(route('dashboard')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Dashboard</a>
							<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
								<?php echo csrf_field(); ?>
								<button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Logout</button>
							</form>
						<?php endif; ?>
					<?php else: ?>
						<a href="<?php echo e(route('login')); ?>" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all">Masuk</a>
						<a href="<?php echo e(route('register')); ?>" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all">Daftar</a>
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
				<a href="<?php echo e(route('berita')); ?>" class="py-2">Berita</a>
				<a href="<?php echo e(route('bidang-praktik')); ?>" class="py-2">Bidang Praktik</a>
				<a href="<?php echo e(route('tim')); ?>" class="py-2">Tim</a>
				<a href="<?php echo e(route('konsultasi')); ?>" class="py-2">Konsultasi</a>
				<?php if(auth()->guard()->check()): ?>
					<?php if(auth()->user()->is_admin): ?>
						<a href="<?php echo e(route('admin.dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Admin Dashboard</a>
						<a href="<?php echo e(route('admin.logout')); ?>" class="py-2 text-red-600 font-semibold">Logout</a>
					<?php else: ?>
						<a href="<?php echo e(route('dashboard')); ?>" class="py-2 text-emerald-600 font-semibold">Dashboard</a>
						<form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
							<?php echo csrf_field(); ?>
							<button type="submit" class="py-2 text-red-600 font-semibold">Logout</button>
						</form>
					<?php endif; ?>
				<?php else: ?>
					<a href="<?php echo e(route('login')); ?>" class="py-2 text-emerald-600 font-semibold">Masuk</a>
					<a href="<?php echo e(route('register')); ?>" class="py-2 text-emerald-600 font-semibold">Daftar</a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<!-- MAIN CONTENT -->
	<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
			<!-- Left Section - Main Content -->
			<section class="lg:col-span-2 space-y-8">
				<!-- Headline -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h1 class="text-3xl font-bold text-gray-900 mb-4"><?php echo e($layanan->judul); ?></h1>
					<?php if($layanan->kategori): ?>
						<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-sm font-semibold rounded-full"><?php echo e($layanan->kategori); ?></span>
					<?php endif; ?>
				</div>

				<!-- Main Image -->
				<div class="bg-white rounded-xl shadow-lg overflow-hidden fade-in">
					<?php if($layanan->gambar): ?>
						<img src="<?php echo e(asset('storage/' . $layanan->gambar)); ?>" alt="<?php echo e($layanan->judul); ?>" class="w-full h-96 object-cover">
					<?php else: ?>
						<div class="w-full h-96 bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-6xl">
							⚖️
						</div>
					<?php endif; ?>
				</div>

				<!-- Lawyer Profile -->
				<?php if($layanan->tim): ?>
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<div class="flex items-start gap-4">
						<!-- Profile Picture -->
						<?php if($layanan->tim->foto): ?>
							<img src="<?php echo e(asset('storage/' . $layanan->tim->foto)); ?>" alt="<?php echo e($layanan->tim->nama); ?>" class="w-16 h-16 rounded-full object-cover">
						<?php else: ?>
							<div class="w-16 h-16 rounded-full bg-gradient-to-br <?php echo e($layanan->tim->warna_gradient ?? 'from-emerald-500 to-teal-600'); ?> flex items-center justify-center text-white font-bold">
								<?php echo e(strtoupper(substr($layanan->tim->nama, 0, 2))); ?>

							</div>
						<?php endif; ?>
						<!-- Name & Stats -->
						<div class="flex-1">
							<h3 class="text-xl font-bold text-gray-900 mb-2">
								<?php echo e($layanan->tim->nama); ?><?php echo e($layanan->tim->gelar ? ', ' . $layanan->tim->gelar : ''); ?>

							</h3>
							<div class="flex items-center gap-4 text-sm text-gray-600 mb-2">
								<span class="flex items-center gap-1">
									👥 <?php echo e($layanan->total_klien); ?> klien
								</span>
								<span class="flex items-center gap-1">
									⭐ <?php echo e(number_format($layanan->rating, 1)); ?> (<?php echo e($layanan->total_review); ?> reviews)
								</span>
							</div>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<!-- Service Description -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4">Deskripsi Layanan</h2>
					<p class="text-gray-700 leading-relaxed">
						<?php echo e($layanan->deskripsi ?? 'Tagih Utang Jadi Lebih Gampang!'); ?>

					</p>
				</div>

				<!-- Rating Feature -->
				<div class="bg-white rounded-xl shadow-lg p-8 fade-in">
					<h2 class="text-2xl font-bold text-gray-900 mb-4">Rating & Review</h2>

					<!-- Current Rating Display -->
					<div class="mb-6 pb-6 border-b border-gray-200">
						<div class="flex items-center gap-4 mb-4">
							<div class="text-4xl font-bold text-gray-900"><?php echo e(number_format($layanan->rating, 1)); ?></div>
							<div>
								<div class="flex items-center gap-1 mb-2">
									<?php for($i = 1; $i <= 5; $i++): ?>
										<?php if($i <= floor($layanan->rating)): ?>
											<svg class="w-6 h-6 text-yellow-400 fill-current" viewBox="0 0 20 20">
												<path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
											</svg>
										<?php elseif($i - 0.5 <= $layanan->rating): ?>
											<svg class="w-6 h-6 text-yellow-400 fill-current" viewBox="0 0 20 20">
												<path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
											</svg>
										<?php else: ?>
											<svg class="w-6 h-6 text-gray-300 fill-current" viewBox="0 0 20 20">
												<path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
											</svg>
										<?php endif; ?>
									<?php endfor; ?>
								</div>
								<p class="text-sm text-gray-600"><?php echo e($layanan->total_review); ?> reviews</p>
							</div>
						</div>
					</div>

					<!-- Rating Form -->
					<?php if(auth()->guard()->check()): ?>
					<form id="ratingForm" class="space-y-4">
						<?php echo csrf_field(); ?>
						<input type="hidden" name="layanan_id" value="<?php echo e($layanan->id); ?>">

						<div>
							<label class="block text-sm font-semibold text-gray-700 mb-2">Beri Rating</label>
							<div class="star-rating flex items-center gap-2" id="starRating">
								<?php for($i = 1; $i <= 5; $i++): ?>
									<svg class="star w-8 h-8 text-gray-300 fill-current cursor-pointer hover:text-yellow-400 transition-colors" data-rating="<?php echo e($i); ?>" viewBox="0 0 20 20">
										<path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
									</svg>
								<?php endfor; ?>
							</div>
							<input type="hidden" name="rating" id="ratingValue" value="0">
						</div>

						<div>
							<label for="review_comment" class="block text-sm font-semibold text-gray-700 mb-2">Komentar (Opsional)</label>
							<textarea
								id="review_comment"
								name="comment"
								rows="3"
								class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
								placeholder="Bagikan pengalaman Anda..."
							></textarea>
						</div>

						<button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition-colors">
							Kirim Review
						</button>
					</form>
					<?php else: ?>
					<div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
						<p class="text-sm text-gray-600 mb-2">Anda harus login untuk memberikan rating dan review.</p>
						<a href="<?php echo e(route('login')); ?>" class="inline-block px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition-colors">
							Login
						</a>
					</div>
					<?php endif; ?>
				</div>
			</section>

			<!-- Right Section - Package Details -->
			<section class="lg:col-span-1">
				<div class="bg-white rounded-xl shadow-lg p-6 sticky top-6 border-t-4 border-emerald-600 fade-in">
					<!-- Package Type -->
					<div class="flex justify-end mb-4">
						<span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full">
							<?php echo e($layanan->premium ? 'Premium' : 'Basic'); ?>

						</span>
					</div>

					<!-- Service Title -->
					<h2 class="text-2xl font-bold text-gray-900 mb-4"><?php echo e($layanan->judul); ?></h2>

					<!-- Price -->
					<div class="mb-6">
						<div class="text-3xl font-bold text-emerald-600 mb-2">Rp <?php echo e(number_format($layanan->harga_mulai, 0, ',', '.')); ?></div>
					</div>

					<!-- Description (sinkron dengan Deskripsi Layanan utama) -->
					<p class="text-gray-700 mb-6">
						<?php echo e(Str::limit(strip_tags($layanan->deskripsi ?? 'Solusi tepat untuk menyelesaikan piutang dengan langkah hukum formal.'), 160)); ?>

					</p>

					<!-- Features List -->
					<ul class="space-y-3 mb-6">
						<li class="flex items-start gap-2">
							<svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
							</svg>
							<span class="text-sm text-gray-700">Template Somasi Standar sesuai KUHPer</span>
						</li>
						<li class="flex items-start gap-2">
							<svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
							</svg>
							<span class="text-sm text-gray-700">Form isian terpandu yang mudah</span>
						</li>
						<li class="flex items-start gap-2">
							<svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
							</svg>
							<span class="text-sm text-gray-700">Hasil dalam format PDF & DOCX</span>
						</li>
						<li class="flex items-start gap-2">
							<svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
							</svg>
							<span class="text-sm text-gray-700">Dapat digunakan untuk 1 kasus</span>
						</li>
						<li class="flex items-start gap-2">
							<svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
							</svg>
							<span class="text-sm text-gray-700">Diberikan untuk somasi 1, somasi 2 dan somasi 3</span>
						</li>
					</ul>

					<a href="#" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium mb-6 inline-block">Lihat lebih</a>

					<!-- Package Details -->
					<div class="border-t border-gray-200 pt-4 mb-6 space-y-2">
						<div class="flex justify-between text-sm">
							<span class="text-gray-600">Harga</span>
							<span class="font-semibold text-gray-900">Per Document</span>
						</div>
						<div class="flex justify-between text-sm">
							<span class="text-gray-600">Durasi Pengerjaan</span>
							<span class="font-semibold text-gray-900">3 Hari</span>
						</div>
						<div class="flex justify-between text-sm">
							<span class="text-gray-600">Durasi Pengerjaan</span>
							<span class="font-semibold text-gray-900">2 Kali</span>
						</div>
					</div>

					<!-- Action Buttons -->
					<div class="space-y-3">
						<?php if(auth()->guard()->check()): ?>
							<a href="<?php echo e(route('konsultasi')); ?>" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-center block">
								Pilih Paket
							</a>
							<?php if($layanan->tim): ?>
								<a href="<?php echo e(route('konsultasi.detail', $layanan->tim_id)); ?>" class="w-full border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-colors text-center block flex items-center justify-center gap-2">
									<span>Hubungi Advokat</span>
									<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
									</svg>
								</a>
							<?php endif; ?>
						<?php else: ?>
							<a href="<?php echo e(route('login')); ?>" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-center block">
								Login untuk Pilih Paket
							</a>
						<?php endif; ?>
					</div>
				</div>
			</section>
		</div>
	</main>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12 mt-16">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
				<div>
					<div class="flex items-center gap-3 mb-4">
						<div class="h-10 w-10 rounded-md bg-gradient-to-br from-emerald-600 to-lime-500 flex items-center justify-center text-white font-bold">HL</div>
						<div>
							<h3 class="font-semibold">haloadvokat</h3>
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
				<p>&copy; 2024 haloadvokat. All rights reserved.</p>
			</div>
		</div>
	</footer>

	<script>
		// Mobile menu toggle
		document.getElementById('btnMenu')?.addEventListener('click', function() {
			const menu = document.getElementById('mobileMenu');
			menu.classList.toggle('hidden');
		});

		// Star Rating Functionality
		const stars = document.querySelectorAll('.star-rating .star');
		const ratingValue = document.getElementById('ratingValue');
		let selectedRating = 0;

		stars.forEach((star, index) => {
			star.addEventListener('click', function() {
				selectedRating = index + 1;
				ratingValue.value = selectedRating;
				updateStars();
			});

			star.addEventListener('mouseenter', function() {
				const hoverRating = index + 1;
				stars.forEach((s, i) => {
					if (i < hoverRating) {
						s.classList.add('text-yellow-400');
						s.classList.remove('text-gray-300');
					} else {
						s.classList.add('text-gray-300');
						s.classList.remove('text-yellow-400');
					}
				});
			});
		});

		document.querySelector('.star-rating')?.addEventListener('mouseleave', function() {
			updateStars();
		});

		function updateStars() {
			stars.forEach((star, index) => {
				if (index < selectedRating) {
					star.classList.add('text-yellow-400');
					star.classList.remove('text-gray-300');
				} else {
					star.classList.add('text-gray-300');
					star.classList.remove('text-yellow-400');
				}
			});
		}

		// Rating Form Submit
		document.getElementById('ratingForm')?.addEventListener('submit', function(e) {
			e.preventDefault();

			const formData = new FormData(this);
			if (!formData.get('rating') || formData.get('rating') === '0') {
				alert('Silakan pilih rating terlebih dahulu');
				return;
			}

			// Here you can add AJAX call to save rating
			// For now, just show an alert
			alert('Terima kasih! Rating Anda telah dikirim.');
			this.reset();
			selectedRating = 0;
			updateStars();
		});
	</script>
</body>
</html>

<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views/layanan-detail.blade.php ENDPATH**/ ?>