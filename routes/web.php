<?php

use App\Livewire\BookDirectory;
use App\Livewire\EventList;
use App\Livewire\EventRegister;
use App\Livewire\GrantDashboard;
use App\Livewire\HkiDetail;
use App\Livewire\HkiDirectory;
use App\Livewire\InformasiDetail;
use App\Livewire\InformasiPage;
use App\Livewire\JournalDirectory;
use App\Livewire\KknFlowDetail;
use App\Livewire\KknFlowDirectory;
use App\Livewire\KknGalleryDetail;
use App\Livewire\KknGalleryDirectory;
use App\Livewire\KknNewsDetail;
use App\Livewire\KknNewsDirectory;
use App\Livewire\LayananPage;
use App\Livewire\PartnershipDirectory;
use App\Livewire\ProductDetail;
use App\Livewire\ProductDirectory;
use App\Livewire\ProfilPage;
use App\Livewire\ResearcherList;
use App\Livewire\ResearchCenterDirectory;
use App\Http\Controllers\SiluarFileController;
use App\Livewire\ResearchCenterDetail;
use App\Livewire\Siluar\ActivateAccount as SiluarActivateAccount;
use App\Livewire\Siluar\Dashboard as SiluarDashboard;
use App\Livewire\Siluar\ForgotPassword as SiluarForgotPassword;
use App\Livewire\Siluar\Login as SiluarLogin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});
// Route Profil
Route::get('/profil', ProfilPage::class)->name('profil');

Route::get('/peneliti', ResearcherList::class)->name('peneliti.index');

Route::get('/informasi/{id}', InformasiDetail::class)->name('informasi.detail');
Route::get('/informasi', InformasiPage::class)->name('informasi.index');
Route::get('/layanan', LayananPage::class)->name('layanan');
Route::get('/kerjasama/direktori', PartnershipDirectory::class)->name('kerjasama.directory');
Route::get('/kerjasama/dokumen/{document}/preview', function (\Illuminate\Http\Request $request, \App\Models\PartnershipDocument $document) {
    if (! $request->hasValidRelativeSignature()) {
        abort(403);
    }

    if (! $document->file_path) {
        abort(404);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (! $disk->exists($document->file_path)) {
        abort(404);
    }

    return response()->file($disk->path($document->file_path), [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="dokumen-kerjasama.pdf"',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
    ]);
})->name('kerjasama.document.preview');

// Route untuk menampilkan daftar event (bisa ditaruh di Beranda)
Route::get('/event', EventList::class)->name('event.list');

// Route untuk form pendaftaran event
Route::get('/event/{eventId}/daftar', EventRegister::class)->name('event.register');

// Penelitian
Route::get('/penelitian/internal', GrantDashboard::class)->name('penelitian.internal')->defaults('kategoriKegiatan', 'Penelitian')->defaults('kategoriSumber', 'internal');
Route::get('/penelitian/eksternal', GrantDashboard::class)->name('penelitian.eksternal')->defaults('kategoriKegiatan', 'Penelitian')->defaults('kategoriSumber', 'eksternal_dn');
Route::get('/penelitian/internasional', GrantDashboard::class)->name('penelitian.internasional')->defaults('kategoriKegiatan', 'Penelitian')->defaults('kategoriSumber', 'internasional');

// Pusat Riset
Route::get('/pusat-riset', ResearchCenterDirectory::class)->name('pusat-riset.index');
Route::get('/pusat-riset/{slug}', ResearchCenterDetail::class)->name('pusat-riset.detail');

// Pengabdian
Route::get('/pengabdian/internal', GrantDashboard::class)->name('pengabdian.internal')->defaults('kategoriKegiatan', 'Pengabdian')->defaults('kategoriSumber', 'internal');
Route::get('/pengabdian/eksternal', GrantDashboard::class)->name('pengabdian.eksternal')->defaults('kategoriKegiatan', 'Pengabdian')->defaults('kategoriSumber', 'eksternal_dn');
Route::get('/pengabdian/internasional', GrantDashboard::class)->name('pengabdian.internasional')->defaults('kategoriKegiatan', 'Pengabdian')->defaults('kategoriSumber', 'internasional');

// Publikasi
Route::get('/publikasi/jurnal', JournalDirectory::class)->name('publikasi.jurnal');
// Halaman Daftar HKI
Route::get('/publikasi/hki', HkiDirectory::class)->name('publikasi.hki');
// Halaman Detail HKI
Route::get('/publikasi/hki/{id}', HkiDetail::class)->name('publikasi.hki.detail');
// Buku
Route::get('/publikasi/buku', BookDirectory::class)->name('publikasi.buku');
// produk (disembunyikan sementara)
// Route::get('/produk-jasa', ProductDirectory::class)->name('produk.directory');
// Route::get('/produk-jasa/{id}', ProductDetail::class)->name('produk.detail');
// KKN
Route::get('/kkn/alur', KknFlowDirectory::class)->name('kkn.alur');
Route::get('/kkn/alur/{id}', KknFlowDetail::class)->name('kkn.alur.detail');
Route::redirect('/kkn/skema', '/kkn/alur')->name('kkn.skema');
Route::get('/kkn/informasi', KknNewsDirectory::class)->name('kkn.informasi');
Route::get('/kkn/informasi/{id}', KknNewsDetail::class)->name('kkn.informasi.detail');
Route::get('/kkn/galeri', KknGalleryDirectory::class)->name('kkn.galeri');
Route::get('/kkn/galeri/{id}', KknGalleryDetail::class)->name('kkn.galeri.detail');

// SILUAR (Portal Dosen — wajib login NIDN + SIAKAD + OTP email saat aktivasi pertama)
Route::prefix('siluar')->name('siluar.')->group(function () {
    Route::get('/login', SiluarLogin::class)->name('login');
    Route::get('/aktivasi', SiluarActivateAccount::class)->name('activate');
    Route::get('/lupa-password', SiluarForgotPassword::class)->name('forgot-password');

    Route::middleware('siluar.dosen')->group(function () {
        Route::get('/', SiluarDashboard::class)->name('dashboard');
    });

    // Berkas privat SILUAR (akses hanya pemilik pengajuan, Admin SILUAR, atau Admin LPPM)
    Route::middleware('auth')->group(function () {
        Route::get('/berkas/{file}', [SiluarFileController::class, 'showSubmissionFile'])->name('file.download');
        Route::get('/pembayaran/{payment}/bukti', [SiluarFileController::class, 'showPaymentProof'])->name('payment.proof');
    });
});
// Route fallback untuk menyajikan file /storage/ jika symlink Windows tidak aktif
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/'.$path);
    if (! file_exists($filePath)) {
        abort(404);
    }

    return response()->file($filePath);
})->where('path', '.*')->name('storage.local');
