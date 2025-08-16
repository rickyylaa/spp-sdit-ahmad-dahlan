<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/kepsek', [App\Http\Controllers\Admin\KepsekController::class, 'index'])->name('admin.kepsek');
    Route::post('/kepsek', [App\Http\Controllers\Admin\KepsekController::class, 'store'])->name('admin.tambahKepsek');
    Route::get('/kepsek/{kepsek}/edit', [App\Http\Controllers\Admin\KepsekController::class, 'edit'])->name('admin.editKepsek');
    Route::put('/kepsek/{kepsek}/update', [App\Http\Controllers\Admin\KepsekController::class, 'update'])->name('admin.updateKepsek');
    Route::delete('/kepsek/{id}/delete', [App\Http\Controllers\Admin\KepsekController::class, 'destroy'])->name('admin.hapusKepsek');

    Route::get('/operator', [App\Http\Controllers\Admin\OperatorController::class, 'index'])->name('admin.operator');
    Route::post('/operator', [App\Http\Controllers\Admin\OperatorController::class, 'store'])->name('admin.tambahOperator');
    Route::get('/operator/{operator}/edit', [App\Http\Controllers\Admin\OperatorController::class, 'edit'])->name('admin.editOperator');
    Route::put('/operator/{operator}/update', [App\Http\Controllers\Admin\OperatorController::class, 'update'])->name('admin.updateOperator');
    Route::delete('/operator/{id}/delete', [App\Http\Controllers\Admin\OperatorController::class, 'destroy'])->name('admin.hapusOperator');

    Route::get('/kelas', [App\Http\Controllers\Admin\KelasController::class, 'index'])->name('admin.kelas');
    Route::post('/kelas', [App\Http\Controllers\Admin\KelasController::class, 'store'])->name('admin.tambahKelas');
    Route::get('/kelas/{kelas}/edit', [App\Http\Controllers\Admin\KelasController::class, 'edit'])->name('admin.editKelas');
    Route::put('/kelas/{kelas}/update', [App\Http\Controllers\Admin\KelasController::class, 'update'])->name('admin.updateKelas');
    Route::delete('/kelas/{id}/delete', [App\Http\Controllers\Admin\KelasController::class, 'destroy'])->name('admin.hapusKelas');

    Route::get('/siswa', [App\Http\Controllers\Admin\SiswaController::class, 'index'])->name('admin.siswa');
    Route::post('/siswa', [App\Http\Controllers\Admin\SiswaController::class, 'store'])->name('admin.tambahSiswa');
    Route::get('/siswa/{siswa}/edit', [App\Http\Controllers\Admin\SiswaController::class, 'edit'])->name('admin.editSiswa');
    Route::put('/siswa/{siswa}/update', [App\Http\Controllers\Admin\SiswaController::class, 'update'])->name('admin.updateSiswa');
    Route::delete('/siswa/{id}/delete', [App\Http\Controllers\Admin\SiswaController::class, 'destroy'])->name('admin.hapusSiswa');

    Route::get('/wali', [App\Http\Controllers\Admin\WaliController::class, 'index'])->name('admin.wali');
    Route::post('/wali', [App\Http\Controllers\Admin\WaliController::class, 'store'])->name('admin.tambahWali');
    Route::get('/wali/{wali}/edit', [App\Http\Controllers\Admin\WaliController::class, 'edit'])->name('admin.editWali');
    Route::put('/wali/{wali}/update', [App\Http\Controllers\Admin\WaliController::class, 'update'])->name('admin.updateWali');
    Route::delete('/wali/{id}/delete', [App\Http\Controllers\Admin\WaliController::class, 'destroy'])->name('admin.hapusWali');

    Route::get('/pembayaran', [App\Http\Controllers\Admin\PembayaranController::class, 'index'])->name('admin.pembayaran');
    Route::put('/pembayaran/{id}/terima', [App\Http\Controllers\Admin\PembayaranController::class, 'terima'])->name('admin.terimaPembayaran');
    Route::get('/pembayaran/{pembayaran}/data', [App\Http\Controllers\Admin\PembayaranController::class, 'data'])->name('admin.dataPembayaran');
    Route::put('/pembayaran/{pembayaran}/tolak', [App\Http\Controllers\Admin\PembayaranController::class, 'tolak'])->name('admin.tolakPembayaran');
    Route::get('/tambah/pembayaran', [App\Http\Controllers\Admin\PembayaranController::class, 'tambah'])->name('admin.tambahPembayaran');
    Route::post('/tambah/pembayaran', [App\Http\Controllers\Admin\PembayaranController::class, 'store'])->name('admin.pembayaranStore');

    Route::get('/kwitansi/{kode_pembayaran}', [App\Http\Controllers\Admin\PembayaranController::class, 'kwitansi'])->name('admin.kwitansi');

    Route::get('/spp', [App\Http\Controllers\Admin\SppController::class, 'index'])->name('admin.spp');
    Route::post('/spp', [App\Http\Controllers\Admin\SppController::class, 'store'])->name('admin.tambahSpp');
    Route::get('/spp/{spp}/edit', [App\Http\Controllers\Admin\SppController::class, 'edit'])->name('admin.editSpp');
    Route::put('/spp/{spp}/update', [App\Http\Controllers\Admin\SppController::class, 'update'])->name('admin.updateSpp');
    Route::delete('/spp/{id}/delete', [App\Http\Controllers\Admin\SppController::class, 'destroy'])->name('admin.hapusSpp');

    Route::get('/tagihan', [App\Http\Controllers\Admin\TagihanController::class, 'index'])->name('admin.tagihan');
    Route::post('/tagihan/keseluruhan', [App\Http\Controllers\Admin\TagihanController::class, 'keseluruhan'])->name('admin.generate_tagihanKeseluruhan');
    Route::post('/tagihan/siswa-tertentu', [App\Http\Controllers\Admin\TagihanController::class, 'SiswaTertentu'])->name('admin.generate_tagihanSiswaTertentu');

    Route::get('/laporan/pembayaran', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/export', [\App\Http\Controllers\Admin\LaporanController::class, 'export'])->name('admin.laporanExport');
});

Route::prefix('kepsek')->middleware('auth', 'role:kepsek')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kepsek\DashboardController::class, 'index'])->name('kepsek.dashboard');
    Route::get('/laporan/pembayaran', [\App\Http\Controllers\Kepsek\LaporanController::class, 'index'])->name('kepsek.laporan');
    Route::get('/laporan/export', [\App\Http\Controllers\Kepsek\LaporanController::class, 'export'])->name('kepsek.laporanExport');
});

Route::prefix('operator')->middleware('auth', 'role:operator')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Operator\DashboardController::class, 'index'])->name('operator.dashboard');

    Route::get('/siswa', [App\Http\Controllers\Operator\SiswaController::class, 'index'])->name('operator.siswa');
    Route::get('/tagihan', [App\Http\Controllers\Operator\TagihanController::class, 'index'])->name('operator.tagihan');
    Route::post('/tagihan/keseluruhan', [App\Http\Controllers\Operator\TagihanController::class, 'keseluruhan'])->name('operator.generate_tagihanKeseluruhan');
    Route::post('/tagihan/siswa-tertentu', [App\Http\Controllers\Operator\TagihanController::class, 'SiswaTertentu'])->name('operator.generate_tagihanSiswaTertentu');

    Route::get('/pembayaran', [App\Http\Controllers\Operator\PembayaranController::class, 'index'])->name('operator.pembayaran');
    Route::put('/pembayaran/{id}/terima', [App\Http\Controllers\Operator\PembayaranController::class, 'terima'])->name('operator.terimaPembayaran');
    Route::get('/pembayaran/{pembayaran}/data', [App\Http\Controllers\Operator\PembayaranController::class, 'data'])->name('operator.dataPembayaran');
    Route::put('/pembayaran/{pembayaran}/tolak', [App\Http\Controllers\Operator\PembayaranController::class, 'tolak'])->name('operator.tolakPembayaran');
    Route::get('/tambah/pembayaran', [App\Http\Controllers\Operator\PembayaranController::class, 'tambah'])->name('operator.tambahPembayaran');
    Route::post('/tambah/pembayaran', [App\Http\Controllers\Operator\PembayaranController::class, 'store'])->name('operator.pembayaranStore');

    Route::get('/kwitansi/{kode_pembayaran}', [App\Http\Controllers\Operator\PembayaranController::class, 'kwitansi'])->name('operator.kwitansi');
});

Route::prefix('wali')->middleware('auth', 'role:wali')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Wali\DashboardController::class, 'index'])->name('wali.dashboard');
    Route::get('/kwitansi/{kode_pembayaran}', [App\Http\Controllers\Wali\DashboardController::class, 'kwitansi'])->name('wali.kwitansi');

    Route::get('/siswa', [App\Http\Controllers\Wali\SiswaController::class, 'index'])->name('wali.siswa');
    Route::get('/tagihan', [App\Http\Controllers\Wali\TagihanController::class, 'index'])->name('wali.tagihan');
    Route::get('/pembayaran', [App\Http\Controllers\Wali\PembayaranController::class, 'index'])->name('wali.pembayaran');
    Route::post('/pembayaran', [App\Http\Controllers\Wali\PembayaranController::class, 'store'])->name('wali.pembayaranStore');
});

Route::prefix('api')->group(function () {
    Route::get('/getTagihan/{siswaId}', [App\Http\Controllers\ApiController::class, 'getTagihan'])->name('getTagihan');
});

require __DIR__ . '/auth.php';
