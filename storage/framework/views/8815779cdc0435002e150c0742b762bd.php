<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Berita Hukum - Sahabaqu Law Firm</title>
	<meta name="description" content="Berita dan artikel terkini seputar dunia hukum dan regulasi terbaru." />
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

	<!-- HERO SECTION -->
	<section class="hero-grad text-white relative overflow-hidden py-20">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center slide-in-left">
				<div class="inline-block px-4 py-2 bg-white/20 rounded-full text-sm font-medium mb-6">
					📰 Berita & Artikel Hukum Terkini
				</div>
				<h1 class="text-4xl sm:text-5xl font-bold leading-tight mb-6">
					Berita Hukum
					<span class="text-yellow-300 block">Terpercaya</span>
				</h1>
				<p class="text-xl text-emerald-50 max-w-3xl mx-auto mb-8 leading-relaxed">
					Dapatkan informasi terkini seputar perkembangan hukum, regulasi baru, dan analisis mendalam dari para ahli hukum berpengalaman.
				</p>
			</div>
		</div>
	</section>

	<!-- FEATURED NEWS -->
	<section class="py-16 bg-white">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center mb-12 fade-in">
				<h2 class="text-3xl font-bold text-gray-900 mb-4">Berita Utama</h2>
				<p class="text-gray-600 max-w-2xl mx-auto">Berita hukum terpenting dan terkini yang perlu Anda ketahui</p>
			</div>

			<?php if($featuredBerita || $secondaryBeritas->count() > 0): ?>
			<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
				<!-- Featured Article -->
				<?php if($featuredBerita): ?>
				<article class="news-card bg-white rounded-xl shadow-lg overflow-hidden fade-in">
					<a href="<?php echo e(route('berita.detail', $featuredBerita->slug)); ?>">
						<?php if($featuredBerita->gambar): ?>
							<div class="h-64 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
								<img src="<?php echo e(asset('storage/' . $featuredBerita->gambar)); ?>" alt="<?php echo e($featuredBerita->judul); ?>" class="w-full h-full object-cover">
								<div class="absolute inset-0 bg-black/20"></div>
								<div class="absolute bottom-4 left-4 right-4 text-white">
									<?php if($featuredBerita->kategori): ?>
										<span class="inline-block px-3 py-1 bg-red-500 text-xs font-semibold rounded-full mb-2"><?php echo e(strtoupper(str_replace('_', ' ', $featuredBerita->kategori))); ?></span>
									<?php endif; ?>
									<h3 class="text-xl font-bold mb-2"><?php echo e($featuredBerita->judul); ?></h3>
								</div>
							</div>
						<?php else: ?>
							<div class="h-64 bg-gradient-to-br from-emerald-500 to-teal-600 relative">
								<div class="absolute inset-0 bg-black/20"></div>
								<div class="absolute bottom-4 left-4 right-4 text-white">
									<?php if($featuredBerita->kategori): ?>
										<span class="inline-block px-3 py-1 bg-red-500 text-xs font-semibold rounded-full mb-2"><?php echo e(strtoupper(str_replace('_', ' ', $featuredBerita->kategori))); ?></span>
									<?php endif; ?>
									<h3 class="text-xl font-bold mb-2"><?php echo e($featuredBerita->judul); ?></h3>
								</div>
							</div>
						<?php endif; ?>
					</a>
					<div class="p-6">
						<p class="text-gray-600 mb-4"><?php echo e(Str::limit(strip_tags($featuredBerita->konten), 150)); ?></p>
						<div class="flex items-center justify-between">
							<div class="flex items-center gap-2 text-sm text-gray-500">
								<span>📅 <?php echo e($featuredBerita->created_at->format('d F Y')); ?></span>
								<span>•</span>
								<span>👤 <?php echo e($featuredBerita->penulis ?? 'Tim Legal'); ?></span>
							</div>
							<a href="<?php echo e(route('berita.detail', $featuredBerita->slug)); ?>" class="text-emerald-600 font-semibold hover:text-emerald-700">Baca Selengkapnya →</a>
						</div>
					</div>
				</article>
				<?php endif; ?>

				<!-- Secondary Articles -->
				<?php if($secondaryBeritas->count() > 0): ?>
				<div class="space-y-6">
					<?php $__currentLoopData = $secondaryBeritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<article class="news-card bg-white rounded-xl shadow-lg p-6 fade-in">
						<div class="flex gap-4">
							<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="w-20 h-20 rounded-lg flex-shrink-0 overflow-hidden">
								<?php if($berita->gambar): ?>
									<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full h-full object-cover">
								<?php else: ?>
									<div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600"></div>
								<?php endif; ?>
							</a>
							<div class="flex-1">
								<?php if($berita->kategori): ?>
									<span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mb-2"><?php echo e(strtoupper(str_replace('_', ' ', $berita->kategori))); ?></span>
								<?php endif; ?>
								<h3 class="font-bold text-gray-900 mb-2">
									<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="hover:text-emerald-700"><?php echo e($berita->judul); ?></a>
								</h3>
								<p class="text-gray-600 text-sm mb-2"><?php echo e(Str::limit(strip_tags($berita->konten), 100)); ?></p>
								<div class="text-xs text-gray-500"><?php echo e($berita->created_at->format('d M Y')); ?></div>
							</div>
						</div>
					</article>
					<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
				</div>
				<?php endif; ?>
			</div>
			<?php else: ?>
			<div class="text-center py-12">
				<p class="text-gray-600">Belum ada berita yang dipublikasikan.</p>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- ALL NEWS -->
	<section class="py-16 bg-gray-50">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center mb-12 fade-in">
				<h2 class="text-3xl font-bold text-gray-900 mb-4">Semua Berita</h2>
				<p class="text-gray-600 max-w-2xl mx-auto">Jelajahi koleksi lengkap artikel dan berita hukum kami</p>
			</div>

			<!-- Filter Categories -->
			<div class="flex flex-wrap justify-center gap-4 mb-12 fade-in">
				<button class="px-4 py-2 bg-emerald-600 text-white rounded-full text-sm font-semibold">Semua</button>
				<button class="px-4 py-2 bg-white text-gray-700 rounded-full text-sm hover:bg-gray-100">Hukum Bisnis</button>
				<button class="px-4 py-2 bg-white text-gray-700 rounded-full text-sm hover:bg-gray-100">Hukum Pidana</button>
				<button class="px-4 py-2 bg-white text-gray-700 rounded-full text-sm hover:bg-gray-100">Hukum Keluarga</button>
				<button class="px-4 py-2 bg-white text-gray-700 rounded-full text-sm hover:bg-gray-100">Regulasi</button>
			</div>

			<!-- News Grid -->
			<?php if($allBeritas->count() > 0): ?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php $__currentLoopData = $allBeritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<article class="news-card bg-white rounded-xl shadow-lg overflow-hidden fade-in">
					<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>">
						<?php if($berita->gambar): ?>
							<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
								<img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full h-full object-cover">
							</div>
						<?php else: ?>
							<div class="h-48 bg-gradient-to-br from-emerald-500 to-teal-600"></div>
						<?php endif; ?>
					</a>
					<div class="p-6">
						<?php if($berita->kategori): ?>
							<span class="inline-block px-2 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded mb-3"><?php echo e(strtoupper(str_replace('_', ' ', $berita->kategori))); ?></span>
						<?php endif; ?>
						<h3 class="font-bold text-gray-900 mb-3">
							<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="hover:text-emerald-700"><?php echo e($berita->judul); ?></a>
						</h3>
						<p class="text-gray-600 text-sm mb-4"><?php echo e(Str::limit(strip_tags($berita->konten), 100)); ?></p>
						<div class="flex items-center justify-between">
							<div class="text-xs text-gray-500"><?php echo e($berita->created_at->format('d M Y')); ?></div>
							<a href="<?php echo e(route('berita.detail', $berita->slug)); ?>" class="text-emerald-600 font-semibold hover:text-emerald-700">Baca →</a>
						</div>
					</div>
				</article>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>

			<!-- Pagination -->
			<?php if($allBeritas->hasPages()): ?>
			<div class="mt-12 flex justify-center">
				<?php echo e($allBeritas->links()); ?>

			</div>
			<?php endif; ?>
			<?php else: ?>
			<div class="text-center py-12">
				<p class="text-gray-600">Belum ada berita yang dipublikasikan.</p>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- NEWSLETTER -->
	<section class="py-16 bg-emerald-600">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="text-center text-white fade-in">
				<h2 class="text-3xl font-bold mb-4">Berlangganan Newsletter</h2>
				<p class="text-emerald-100 mb-8 max-w-2xl mx-auto">Dapatkan update berita hukum terbaru langsung di inbox Anda</p>
				<div class="max-w-md mx-auto flex gap-4">
					<input type="email" placeholder="Masukkan email Anda" class="flex-1 px-4 py-3 rounded-lg text-gray-900">
					<button class="px-6 py-3 bg-white text-emerald-600 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
						Berlangganan
					</button>
				</div>
			</div>
		</div>
	</section>

	<!-- FOOTER -->
	<footer class="bg-gray-900 text-white py-12">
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

		// Smooth scrolling for anchor links
		document.querySelectorAll('a[href^="#"]').forEach(anchor => {
			anchor.addEventListener('click', function (e) {
				e.preventDefault();
				const target = document.querySelector(this.getAttribute('href'));
				if (target) {
					target.scrollIntoView({
						behavior: 'smooth',
						block: 'start'
					});
				}
			});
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

		document.querySelectorAll('.news-card').forEach(card => {
			observer.observe(card);
		});
	</script>
</body>
</html>
<?php /**PATH C:\laragon\www\sahabaqulawfirm\resources\views\berita.blade.php ENDPATH**/ ?>