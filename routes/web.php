<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public pages
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/berita', [App\Http\Controllers\BeritaController::class, 'index'])->name('berita');

Route::get('/berita/{slug}', [App\Http\Controllers\BeritaDetailController::class, 'show'])->name('berita.detail');

Route::get('/bidang-praktik', function () {
    $bidangPraktiks = \App\Models\BidangPraktik::aktif()->get();
    $stats = [
        'kasus_ditangani' => \App\Models\Pengaturan::getValue('stats_kasus_ditangani', '500+'),
        'tingkat_keberhasilan' => \App\Models\Pengaturan::getValue('stats_tingkat_keberhasilan', '95%'),
        'bidang_keahlian' => \App\Models\Pengaturan::getValue('stats_bidang_keahlian', '15+'),
        'tahun_pengalaman' => \App\Models\Pengaturan::getValue('stats_tahun_pengalaman', '6+'),
    ];
    return view('bidang-praktik', compact('bidangPraktiks', 'stats'));
})->name('bidang-praktik');

Route::get('/bidang-praktik/{id}', [App\Http\Controllers\BidangPraktikDetailController::class, 'show'])->name('bidang-praktik.detail');

Route::get('/tentang-kami', function () {
    $hero = [
        'title' => 'Tentang Kami',
        'subtitle' => 'Mitra hukum terpercaya yang tumbuh bersama kebutuhan regulasi Indonesia.',
        'image' => \App\Models\Pengaturan::getValue('tentang_gambar', 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1200&q=80'),
        'button' => [
            'label' => 'English Version',
            'link' => '#about-en',
        ],
    ];

    $paragraphsId = [
        'Dua dekade lalu, tidak mudah bagi masyarakat umum untuk menemukan konten yang berkaitan dengan masalah hukum. Bahkan pada masa awal internet, haloadvokat hadir untuk menerjemahkan laporan dan analisis hukum ke format yang mudah dipahami.',
        'Kini kami menjadi rumah bagi praktisi litigasi, penasihat korporasi, analis kebijakan, dan kreator konten edukatif. Kami mendampingi korporasi, startup, hingga individu dalam memahami regulasi, mencegah sengketa, dan menyelesaikan perkara dengan pendekatan human-centered.',
        'Lewat portal hukum dan studio Insight, kami menggabungkan riset, teknologi, dan pengalaman lapangan untuk memberikan rekomendasi yang aplikatif bagi kebutuhan bisnis maupun sosial.',
    ];

    $areaPraktik = [
        'Litigasi bisnis, pidana khusus, dan penyelesaian sengketa.',
        'Pendampingan korporasi: merger & acquisition, investasi, dan tata kelola.',
        'Hukum keluarga, perwalian, serta mediasi lintas yurisdiksi.',
        'Advisory kebijakan publik, penyusunan SOP kepatuhan, dan audit regulasi.',
        'Produksi konten hukum digital: newsletter, webinar, podcast, dan kelas daring.',
    ];

    $subsidiariesId = [
        [
            'title' => 'RegInsight',
            'desc' => 'Divisi riset regulasi yang menyediakan dashboard dan briefing berkala.',
        ],
        [
            'title' => 'LegalXpress',
            'desc' => 'Marketplace konsultasi hukum daring dengan advokat terkurasi.',
        ],
    ];

    $awardsId = [
        'Legal Insight Awards 2022 – Emerging haloadvokat.',
        'AMS Awards 2023 – Best Digital Legal Transformation.',
        'Partner resmi program literasi hukum nasional 2024.',
    ];

    $paragraphsEn = [
        'Two decades ago it was difficult for the public to access reliable legal knowledge. haloadvokat began by translating complex legal reports into practical insights that clients could immediately implement.',
        'Today we operate as a multidisciplinary practice: litigators, corporate advisors, policy analysts, and content strategists working side-by-side. This structure allows us to deliver case strategies as well as public-facing education.',
        'Our Insight Studio collaborates with regulators, business associations, and universities to co-create data-driven playbooks, mock drills, and regulatory sandboxes for clients.',
    ];

    $focusEn = [
        'Litigation & dispute resolution powered by scenario planning.',
        'Investment and corporate advisory with compliance blueprints.',
        'Legal knowledge products: workshops, microsites, and LMS-based training.',
        'Policy collaboration to accelerate evidence-based regulations.',
    ];

    $subsidiariesEn = [
        [
            'title' => 'RegInsight',
            'desc' => 'Research service delivering curated regulatory dashboards.',
        ],
        [
            'title' => 'LegalXpress',
            'desc' => 'Online consultation marketplace with vetted legal experts.',
        ],
    ];

    $awardsEn = [
        'Recognized as “Top Emerging Firm” by Legal Insight, 2022.',
        'Winner of AMS Awards 2023 for digital innovation.',
        'Official partner of Indonesia Legal Literacy Movement, 2024.',
    ];

    return view('tentang-kami', compact(
        'hero',
        'paragraphsId',
        'areaPraktik',
        'subsidiariesId',
        'awardsId',
        'paragraphsEn',
        'focusEn',
        'subsidiariesEn',
        'awardsEn'
    ));
})->name('tentang-kami');

Route::get('/tim', function () {
    $tims = \App\Models\Tim::aktif()->get();
    return view('tim', compact('tims'));
})->name('tim');

Route::get('/konsultasi', [App\Http\Controllers\KonsultasiController::class, 'index'])->name('konsultasi');
Route::post('/konsultasi', [App\Http\Controllers\KonsultasiController::class, 'store'])->name('konsultasi.store');
Route::get('/konsultasi/{id}', [App\Http\Controllers\KonsultasiDetailController::class, 'show'])->name('konsultasi.detail');
Route::get('/layanan/{id}', [App\Http\Controllers\LayananDetailController::class, 'show'])->name('layanan.detail');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// User Dashboard Routes - Hanya untuk user biasa (bukan admin)
Route::middleware(['auth', App\Http\Middleware\UserMiddleware::class])->prefix('dashboard')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/profile', [DashboardController::class, 'profile'])->name('.profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('.profile.update');
});

// Admin Routes
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login']);
});

// Admin Logout - menggunakan GET untuk menghindari 419 error
Route::get('/admin/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('admin.logout')->middleware(['auth', App\Http\Middleware\AdminMiddleware::class]);


// Admin Dashboard Routes
Route::middleware(['auth', App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Berita Routes
    Route::resource('berita', App\Http\Controllers\Admin\BeritaController::class)->parameters([
        'berita' => 'berita:id'
    ]);
    
    
    // Bidang Praktik Routes
    Route::resource('bidang-praktik', App\Http\Controllers\Admin\BidangPraktikController::class)->parameters([
        'bidang-praktik' => 'bidangPraktik'
    ]);
    
    // Tim Routes
    Route::resource('tim', App\Http\Controllers\Admin\TimController::class);
    
    // Layanan Routes
    Route::resource('layanan', App\Http\Controllers\Admin\LayananController::class);
    
    // Pengaturan Routes
    Route::get('/pengaturan', [App\Http\Controllers\Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [App\Http\Controllers\Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
});

