<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\ArchiveCategoryController;
use App\Http\Controllers\Admin\ArchiveController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\BookCategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\ClassroomController;
use App\Http\Controllers\Admin\CommitteeController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentTypeController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PpdbBatchController;
use App\Http\Controllers\Admin\PpdbTrackController;
use App\Http\Controllers\Admin\QuotaController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SelectionController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintPublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\PpdbPublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/** Daftarkan satu set rute CRUD standar untuk CrudController. */
function crud(string $path, string $controller, string $name, string $viewPerm, string $managePerm): void
{
    Route::middleware("can:{$viewPerm}")->group(function () use ($path, $controller, $name) {
        Route::get($path, [$controller, 'index'])->name("{$name}.index");
        Route::get("{$path}/export", [$controller, 'export'])->name("{$name}.export");
        Route::get("{$path}/template", [$controller, 'template'])->name("{$name}.template");
        Route::get("{$path}/{id}", [$controller, 'show'])->whereNumber('id')->name("{$name}.show");
    });
    Route::middleware("can:{$managePerm}")->group(function () use ($path, $controller, $name) {
        Route::get("{$path}/create", [$controller, 'create'])->name("{$name}.create");
        Route::get("{$path}/{id}/edit", [$controller, 'edit'])->whereNumber('id')->name("{$name}.edit");
        Route::post($path, [$controller, 'store'])->name("{$name}.store");
        Route::post("{$path}/import", [$controller, 'import'])->name("{$name}.import");
        Route::put("{$path}/{id}", [$controller, 'update'])->whereNumber('id')->name("{$name}.update");
        Route::delete("{$path}/{id}", [$controller, 'destroy'])->whereNumber('id')->name("{$name}.destroy");
    });
}

// =====================================================================  WEBSITE PUBLIK
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/profil/{slug}', [SiteController::class, 'page'])->name('page.show');
Route::get('/berita', [SiteController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [SiteController::class, 'newsShow'])->name('news.show');
Route::get('/agenda', [SiteController::class, 'agenda'])->name('agenda.public');
Route::get('/galeri', [SiteController::class, 'galleryIndex'])->name('gallery.index');
Route::get('/galeri/{id}', [SiteController::class, 'galleryShow'])->whereNumber('id')->name('gallery.show');
Route::get('/guru-staf', [SiteController::class, 'teachers'])->name('teachers.public');
Route::get('/fasilitas', [SiteController::class, 'facilities'])->name('facilities.public');
Route::get('/ekstrakurikuler', [SiteController::class, 'extracurriculars'])->name('extracurriculars.public');
Route::get('/prestasi', [SiteController::class, 'achievements'])->name('achievements.public');
Route::get('/alumni', [SiteController::class, 'alumni'])->name('alumni.public');
Route::get('/perpustakaan', [SiteController::class, 'library'])->name('library.public');
Route::get('/unduhan', [SiteController::class, 'downloads'])->name('downloads.public');
Route::get('/unduhan/{id}/berkas', [SiteController::class, 'downloadFile'])->whereNumber('id')->name('downloads.file');
Route::get('/kontak', [SiteController::class, 'contact'])->name('contact');
Route::get('/cari', [SiteController::class, 'search'])->name('search');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

Route::get('/ppdb', [PpdbPublicController::class, 'info'])->name('ppdb.info');
Route::get('/ppdb/daftar', [PpdbPublicController::class, 'registerForm'])->name('ppdb.register');
Route::post('/ppdb/daftar', [PpdbPublicController::class, 'register'])->middleware('throttle:10,1')->name('ppdb.register.store');
Route::get('/ppdb/hasil', [PpdbPublicController::class, 'resultForm'])->name('ppdb.result');
Route::post('/ppdb/hasil', [PpdbPublicController::class, 'resultCheck'])->middleware('throttle:15,1')->name('ppdb.result.check');

Route::get('/pengaduan', [ComplaintPublicController::class, 'form'])->name('complaint.form');
Route::post('/pengaduan', [ComplaintPublicController::class, 'store'])->middleware('throttle:5,1')->name('complaint.store');
Route::get('/pengaduan/lacak', [ComplaintPublicController::class, 'track'])->middleware('throttle:30,1')->name('complaint.track');

// =====================================================================  AUTENTIKASI
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profil-saya', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil-saya', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil-saya/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/{id}/buka', [NotificationController::class, 'open'])->whereNumber('id')->name('notifications.open');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::delete('/notifikasi/{id}', [NotificationController::class, 'destroy'])->whereNumber('id')->name('notifications.destroy');

    // =================================================================  PORTAL PENDAFTAR
    Route::middleware('applicant')->prefix('pendaftar')->name('portal.')->group(function () {
        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::get('/formulir', [PortalController::class, 'form'])->name('form');
        Route::post('/formulir', [PortalController::class, 'save'])->name('form.save');
        Route::post('/kirim', [PortalController::class, 'submit'])->name('submit');
        Route::post('/mundur', [PortalController::class, 'withdraw'])->name('withdraw');
        Route::get('/dokumen', [PortalController::class, 'documents'])->name('documents');
        Route::post('/dokumen/{type}', [PortalController::class, 'uploadDocument'])->whereNumber('type')->name('documents.upload');
        Route::delete('/dokumen/{doc}', [PortalController::class, 'deleteDocument'])->whereNumber('doc')->name('documents.delete');
        Route::get('/dokumen/{doc}/lihat', [PortalController::class, 'viewDocument'])->whereNumber('doc')->name('documents.view');
        Route::get('/pembayaran', [PortalController::class, 'payments'])->name('payments');
        Route::post('/pembayaran/{payment}/bukti', [PortalController::class, 'proof'])->whereNumber('payment')->name('payments.proof');
        Route::get('/pembayaran/{payment}/bukti', [PortalController::class, 'proofFile'])->whereNumber('payment')->name('payments.proof.view');
        Route::get('/pembayaran/{payment}/kuitansi', [PortalController::class, 'receipt'])->whereNumber('payment')->name('payments.receipt');
        Route::get('/cetak', [PortalController::class, 'printIndex'])->name('print');
        Route::get('/cetak/bukti', [PortalController::class, 'printForm'])->name('print.form');
        Route::get('/cetak/kartu', [PortalController::class, 'printCard'])->name('print.card');
        Route::get('/cetak/surat', [PortalController::class, 'printLetter'])->name('print.letter');
    });

    // =================================================================  PANEL ADMIN (STAF)
    Route::middleware('staff')->prefix('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/pencarian', [SearchController::class, 'index'])->name('admin.search');

        // ---- PPDB
        Route::middleware('can:ppdb.view')->group(function () {
            Route::get('/ppdb/pendaftar', [ApplicantController::class, 'index'])->name('applicants.index');
            Route::get('/ppdb/pendaftar/ekspor', [ApplicantController::class, 'export'])->name('applicants.export');
            Route::get('/ppdb/pendaftar/{id}', [ApplicantController::class, 'show'])->whereNumber('id')->name('applicants.show');
            Route::get('/ppdb/pendaftar/{id}/cetak', [ApplicantController::class, 'print'])->whereNumber('id')->name('applicants.print');
            Route::get('/ppdb/dokumen/{doc}', [ApplicantController::class, 'viewDocument'])->whereNumber('doc')->name('applicants.document.view');
        });
        Route::middleware('can:ppdb.verify')->group(function () {
            Route::post('/ppdb/pendaftar/{id}/verifikasi', [ApplicantController::class, 'verify'])->whereNumber('id')->name('applicants.verify');
            Route::post('/ppdb/pendaftar/{id}/dokumen/{doc}', [ApplicantController::class, 'document'])->whereNumber(['id', 'doc'])->name('applicants.document');
            Route::put('/ppdb/pendaftar/{id}', [ApplicantController::class, 'update'])->whereNumber('id')->name('applicants.update');
        });
        Route::middleware('can:ppdb.select')->group(function () {
            Route::post('/ppdb/pendaftar/{id}/nilai', [ApplicantController::class, 'score'])->whereNumber('id')->name('applicants.score');
            Route::post('/ppdb/pendaftar/{id}/keputusan', [ApplicantController::class, 'decide'])->whereNumber('id')->name('applicants.decide');
            Route::get('/ppdb/seleksi', [SelectionController::class, 'index'])->name('selection.index');
            Route::post('/ppdb/seleksi/jalankan', [SelectionController::class, 'run'])->name('selection.run');
            Route::post('/ppdb/seleksi/reset', [SelectionController::class, 'reset'])->name('selection.reset');
        });
        Route::post('/ppdb/seleksi/umumkan/{batch}', [SelectionController::class, 'announce'])->whereNumber('batch')->middleware('can:ppdb.announce')->name('selection.announce');
        Route::post('/ppdb/pendaftar/{id}/daftar-ulang', [ApplicantController::class, 'enroll'])->whereNumber('id')->middleware('can:ppdb.enroll')->name('applicants.enroll');
        Route::delete('/ppdb/pendaftar/{id}', [ApplicantController::class, 'destroy'])->whereNumber('id')->middleware('can:ppdb.settings')->name('applicants.destroy');

        crud('/ppdb/gelombang', PpdbBatchController::class, 'batches', 'ppdb.view', 'ppdb.settings');
        crud('/ppdb/jalur', PpdbTrackController::class, 'tracks', 'ppdb.view', 'ppdb.settings');
        crud('/ppdb/syarat-dokumen', DocumentTypeController::class, 'document-types', 'ppdb.view', 'ppdb.settings');
        Route::get('/ppdb/kuota', [QuotaController::class, 'index'])->middleware('can:ppdb.view')->name('quotas.index');
        Route::post('/ppdb/kuota', [QuotaController::class, 'save'])->middleware('can:ppdb.settings')->name('quotas.save');
        crud('/ppdb/panitia', CommitteeController::class, 'committees', 'committee.manage', 'committee.manage');
        Route::middleware('can:committee.manage')->group(function () {
            Route::post('/ppdb/panitia/{id}/anggota', [CommitteeController::class, 'addMember'])->whereNumber('id')->name('committees.members.add');
            Route::put('/ppdb/panitia/{id}/anggota/{member}', [CommitteeController::class, 'updateMember'])->whereNumber(['id', 'member'])->name('committees.members.update');
            Route::delete('/ppdb/panitia/{id}/anggota/{member}', [CommitteeController::class, 'removeMember'])->whereNumber(['id', 'member'])->name('committees.members.remove');
        });

        // ---- Keuangan
        Route::middleware('can:payments.view')->group(function () {
            Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
            Route::get('/pembayaran/{id}', [PaymentController::class, 'show'])->whereNumber('id')->name('payments.show');
            Route::get('/pembayaran/{id}/bukti', [PaymentController::class, 'proof'])->whereNumber('id')->name('payments.proof');
            Route::get('/pembayaran/{id}/kuitansi', [PaymentController::class, 'receipt'])->whereNumber('id')->name('payments.receipt');
        });
        Route::post('/pembayaran', [PaymentController::class, 'store'])->middleware('can:payments.manage')->name('payments.store');
        Route::post('/pembayaran/{id}/batalkan', [PaymentController::class, 'cancel'])->whereNumber('id')->middleware('can:payments.manage')->name('payments.cancel');
        Route::middleware('can:payments.verify')->group(function () {
            Route::post('/pembayaran/{id}/sahkan', [PaymentController::class, 'verify'])->whereNumber('id')->name('payments.verify');
            Route::post('/pembayaran/{id}/tolak', [PaymentController::class, 'reject'])->whereNumber('id')->name('payments.reject');
            Route::post('/pembayaran/{id}/tunai', [PaymentController::class, 'cash'])->whereNumber('id')->name('payments.cash');
        });
        crud('/jenis-pembayaran', PaymentTypeController::class, 'payment-types', 'payments.manage', 'payments.manage');
        crud('/rekening-bank', BankAccountController::class, 'bank-accounts', 'payments.manage', 'payments.manage');

        // ---- Akademik
        crud('/tahun-ajaran', AcademicYearController::class, 'years', 'academic.view', 'academic.manage');
        crud('/jurusan', MajorController::class, 'majors', 'academic.view', 'academic.manage');
        crud('/siswa', StudentController::class, 'students', 'students.view', 'students.manage');
        crud('/guru', TeacherController::class, 'teachers', 'teachers.view', 'teachers.manage');
        crud('/kelas', ClassroomController::class, 'classrooms', 'classes.view', 'classes.manage');
        Route::post('/kelas/{id}/naik', [ClassroomController::class, 'promote'])->whereNumber('id')->middleware('can:classes.manage')->name('classrooms.promote');
        Route::post('/kelas/{id}/lulus', [ClassroomController::class, 'graduate'])->whereNumber('id')->middleware('can:classes.manage')->name('classrooms.graduate');
        crud('/alumni', AlumniController::class, 'alumni', 'alumni.view', 'alumni.manage');

        // ---- Konten website
        crud('/halaman', PageController::class, 'pages', 'pages.manage', 'pages.manage');
        crud('/berita', PostController::class, 'posts', 'posts.manage', 'posts.manage');
        crud('/kategori-berita', PostCategoryController::class, 'post-categories', 'posts.manage', 'posts.manage');
        crud('/slider', SliderController::class, 'sliders', 'media.manage', 'media.manage');
        crud('/galeri', GalleryController::class, 'galleries', 'media.manage', 'media.manage');
        Route::middleware('can:media.manage')->group(function () {
            Route::post('/galeri/{id}/foto', [GalleryController::class, 'addPhotos'])->whereNumber('id')->name('galleries.photos.add');
            Route::put('/galeri/{id}/foto/{photo}', [GalleryController::class, 'updatePhoto'])->whereNumber(['id', 'photo'])->name('galleries.photos.update');
            Route::delete('/galeri/{id}/foto/{photo}', [GalleryController::class, 'removePhoto'])->whereNumber(['id', 'photo'])->name('galleries.photos.remove');
        });
        crud('/fasilitas', FacilityController::class, 'facilities', 'media.manage', 'media.manage');
        crud('/ekstrakurikuler', ExtracurricularController::class, 'extracurriculars', 'media.manage', 'media.manage');
        crud('/prestasi', AchievementController::class, 'achievements', 'media.manage', 'media.manage');
        Route::get('/seo', [SeoController::class, 'index'])->middleware('can:seo.manage')->name('seo.index');
        Route::put('/seo', [SeoController::class, 'update'])->middleware('can:seo.manage')->name('seo.update');
        crud('/pengalihan-url', RedirectController::class, 'redirects', 'seo.manage', 'seo.manage');

        // ---- Layanan sekolah
        crud('/agenda', EventController::class, 'events', 'events.manage', 'events.manage');
        crud('/pusat-unduhan', DownloadController::class, 'downloads', 'downloads.manage', 'downloads.manage');
        Route::middleware('can:complaints.view')->group(function () {
            Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
            Route::get('/pengaduan/{id}', [ComplaintController::class, 'show'])->whereNumber('id')->name('complaints.show');
            Route::get('/pengaduan/{id}/lampiran', [ComplaintController::class, 'attachment'])->whereNumber('id')->name('complaints.attachment');
        });
        Route::middleware('can:complaints.manage')->group(function () {
            Route::post('/pengaduan/{id}/tanggapi', [ComplaintController::class, 'reply'])->whereNumber('id')->name('complaints.reply');
            Route::put('/pengaduan/{id}', [ComplaintController::class, 'update'])->whereNumber('id')->name('complaints.update');
            Route::delete('/pengaduan/{id}', [ComplaintController::class, 'destroy'])->whereNumber('id')->name('complaints.destroy');
        });
        crud('/arsip', ArchiveController::class, 'archives', 'archives.view', 'archives.manage');
        Route::get('/arsip/{id}/berkas', [ArchiveController::class, 'file'])->whereNumber('id')->middleware('can:archives.view')->name('archives.file');
        crud('/kategori-arsip', ArchiveCategoryController::class, 'archive-categories', 'archives.view', 'archives.manage');

        // ---- Perpustakaan
        crud('/buku', BookController::class, 'books', 'library.view', 'library.manage');
        crud('/kategori-buku', BookCategoryController::class, 'book-categories', 'library.view', 'library.manage');
        Route::get('/peminjaman', [LoanController::class, 'index'])->middleware('can:library.view')->name('loans.index');
        Route::middleware('can:library.manage')->group(function () {
            Route::post('/peminjaman', [LoanController::class, 'store'])->name('loans.store');
            Route::post('/peminjaman/{id}/kembali', [LoanController::class, 'giveBack'])->whereNumber('id')->name('loans.return');
            Route::post('/peminjaman/{id}/hilang', [LoanController::class, 'lost'])->whereNumber('id')->name('loans.lost');
            Route::post('/peminjaman/{id}/perpanjang', [LoanController::class, 'renew'])->whereNumber('id')->name('loans.renew');
            Route::post('/peminjaman/{id}/denda', [LoanController::class, 'payFine'])->whereNumber('id')->name('loans.fine');
            Route::delete('/peminjaman/{id}', [LoanController::class, 'destroy'])->whereNumber('id')->name('loans.destroy');
        });

        // ---- Dokumen resmi
        Route::middleware('can:documents.issue')->group(function () {
            Route::get('/dokumen', [DocumentController::class, 'index'])->name('documents.index');
            Route::post('/dokumen', [DocumentController::class, 'issue'])->name('documents.issue');
            Route::get('/dokumen/{id}/cetak', [DocumentController::class, 'print'])->whereNumber('id')->name('documents.print');
            Route::get('/dokumen/kartu-siswa/{student}', [DocumentController::class, 'studentCard'])->whereNumber('student')->name('documents.student-card');
            Route::get('/dokumen/kartu-kelas', [DocumentController::class, 'classCards'])->name('documents.class-cards');
        });

        // ---- Laporan
        Route::middleware('can:reports.view')->group(function () {
            Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/laporan/{report}', [ReportController::class, 'show'])->name('reports.show');
        });

        // ---- Administrasi
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->middleware('can:logs.view')->name('logs.index');
        Route::get('/kirim-pengumuman', [NotificationController::class, 'broadcastForm'])->middleware('can:notifications.broadcast')->name('notifications.broadcast');
        Route::post('/kirim-pengumuman', [NotificationController::class, 'broadcast'])->middleware('can:notifications.broadcast')->name('notifications.broadcast.send');
        Route::middleware('can:users.manage')->group(function () {
            Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
            Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
            Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });
        Route::middleware('can:settings.manage')->group(function () {
            Route::get('/pengaturan', [SettingController::class, 'edit'])->name('settings');
            Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});

Route::fallback([SiteController::class, 'fallback']);
