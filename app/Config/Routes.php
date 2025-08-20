<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Page::home');
$routes->get('/home', 'Page::home');
$routes->get('/tentang', 'Page::tentang');
$routes->get('/kontak', 'Page::kontak');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerPost');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginPost');
$routes->get('keluar', 'Auth::logout');

// Rute untuk Forgot Password
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password/send-reset-link', 'Auth::sendResetLink');

// Rute untuk Reset Password (Token akan menjadi parameter URL)
$routes->get('reset-password/(:any)', 'Auth::resetPassword/$1');
$routes->post('reset-password/update', 'Auth::updatePassword');

// Rute Pengguna (Page Controller)
$routes->get('/lokasi', 'Page::lokasi');
$routes->post('/simpan-lokasi', 'Page::simpanData');
$routes->post('update-lokasi/(:num)', 'Page::updateData/$1');
$routes->get('/getlokasiData/(:num)', 'Page::getlokasiData/$1');
// Routes for Berita Acara
// Routes for Berita Acara
$routes->get('/acaraBerita', 'Page::acaraBerita'); // Rute untuk menampilkan halaman
$routes->post('/acaraberita/simpan', 'Page::simpanAcaraBerita'); // Rute untuk menyimpan data baru
$routes->post('/acaraberita/update/(:num)', 'Page::updateAcaraBerita/$1'); // Rute untuk memperbarui data
$routes->post('/admin/updateStatusAcara/(:num)', 'Page::updateStatusAcara/$1'); 
// API Routes untuk Acara Berita dan Lokasi
$routes->get('api/lokasi-approved', 'Page::getApprovedLokasiData'); // API untuk dropdown lokasi
$routes->get('api/acaraberita', 'Page::getAcaraBeritaApi');
$routes->get('api/acaraberita/(:num)', 'Page::getAcaraDataById/$1');
// Rute untuk Penanaman
$routes->get('/penanaman', 'Page::penanaman'); // Rute untuk menampilkan halaman penanaman
$routes->post('/penanaman/simpan', 'Page::simpanPenanaman'); // Rute untuk menyimpan data baru
$routes->put('penanaman/update/(:num)', 'Page::updatePenanaman/$1');
// API Routes untuk Penanaman (opsional, tergantung kebutuhan AJAX Anda di frontend)
$routes->get('api/penanaman', 'Page::getPenanamanApi'); // Jika Anda butuh API untuk daftar semua penanaman
$routes->get('api/penanaman/(:num)', 'Page::getPenanamanDataById/$1'); // API untuk mendapatkan data penanaman berdasarkan ID
// Routes untuk Pemeliharaan P1
$routes->get('pemeliharaan1', 'Page::pemeliharaan1', ['filter' => 'auth']); // Menampilkan daftar data pemeliharaan P1
$routes->post('pemeliharaan1/simpan', 'Page::simpanPemeliharaan1', ['filter' => 'auth']); // Menyimpan data baru
$routes->put('pemeliharaan1/update/(:num)', 'Page::updatePemeliharaan1/$1', ['filter' => 'auth']); // Memperbarui data
$routes->get('api/pemeliharaan1/(:num)', 'Page::getPemeliharaan1DataById/$1'); // Mengambil data pemeliharaan P1 berdasarkan ID
$routes->get('pemeliharaan2', 'Page::index'); // Mengarahkan ke method index untuk tampilan utama
$routes->post('pemeliharaan2/save', 'Page::save'); // Mengarahkan ke method save untuk menyimpan data baru
$routes->post('pemeliharaan2/update/(:num)', 'Page::update/$1'); // Mengarahkan ke method update untuk memperbarui data
$routes->get('penilaian', 'Page::penilaian'); // Menampilkan daftar data penilaian
$routes->post('simpanPenilaian', 'Page::simpanPenilaian', ['filter' => 'auth']); // Menyimpan data baru
$routes->post('updatePenilaian/(:num)', 'Page::updatePenilaian/$1', ['filter' => 'auth']); // Memperbarui data
$routes->get('getPenilaianData/(:num)', 'Page::getPenilaianData/$1', ['filter' => 'auth']); // Mengambil data penilaian berdasarkan ID

// Rute Profil Pengguna (UserController)
$routes->get('profile', 'UserController::profile', ['filter' => 'auth']);
$routes->post('updateProfile', 'UserController::updateProfile', ['filter' => 'auth']);

// Rute Admin Dashboard (AdminController)
$routes->get('/dashboard', 'AdminController::dashboard');
$routes->get('/admin/dashboard-stats', 'AdminController::dashboardStats');
$routes->get('usulanlokasi', 'AdminController::daftar'); // Halaman daftar pengajuan untuk admin
$routes->get('detail/(:num)', 'AdminController::detail/$1'); // Detail pengajuan untuk admin
$routes->post('process-submission/(:num)', 'AdminController::processSubmission/$1');
$routes->get('hasilpenilaian', 'AdminController::hasilPenilaian');
$routes->post('admin/verifikasiPenilaian/(:num)', 'AdminController::verifikasiPenilaian/$1');
$routes->get('admin/getPenilaianById/(:num)', 'AdminController::getPenilaianById/$1');

$routes->get('admin/downloadPdf/(:num)', 'AdminController::downloadPdf/$1');
$routes->get('admin/generateRekapWithColumns', 'AdminController::generateRekapWithColumns');
$routes->get('admin/generateRekapPdfWithColumns', 'AdminController::generateRekapPdfWithColumns');
$routes->get('/ditolak', 'AdminController::ditolak');

// Rute Profil Admin (AdminController)
$routes->get('profiladmin', 'AdminController::profiladmin');
$routes->post('updateProfileadmin', 'AdminController::updateProfileadmin');

// Rute Manajemen Pengguna (UserController)
$routes->get('/user', 'UserController::index');
$routes->post('user/add', 'UserController::store');
$routes->get('api/user/(:num)', 'UserController::edit/$1');
$routes->post('user/update/(:num)', 'UserController::update/$1');
$routes->delete('user/delete/(:num)', 'UserController::delete/$1');

// Rute Pimpinan (PimpinanController) 
$routes->get('disetujui_pimpinan', 'PimpinanController::disetujui_pimpinan'); 
$routes->get('profil_pimpinan', 'PimpinanController::profil_pimpinan', ['filter' => 'auth']); 
$routes->post('updateProfilePimpinan', 'PimpinanController::updateProfilePimpinan', ['filter' => 
'auth']); 
$routes->get('pimpinan/downloadPdf/(:num)', 'PimpinanController::downloadPdf/$1'); 
$routes->get('pimpinan/generateRekapWithColumns', 
'PimpinanController::generateRekapWithColumns', ['filter' => 'auth']); 
$routes->get('pimpinan/generateRekapPdfWithColumns', 
'PimpinanController::generateRekapPdfWithColumns', ['filter' => 'auth']); 
$routes->get('/lokasipim', 'PimpinanController::lokasiPimpinan'); 
$routes->post('/simpan-lokasipim', 'PimpinanController::simpanDataPimpinan'); 
$routes->post('update-lokasipim/(:num)', 'PimpinanController::updateDataPimpinan/$1'); 
$routes->get('/getlokasiDataPim/(:num)', 'PimpinanController::getlokasiDataPimpinan/$1'); 


// Rute-rute Pimpinan
$routes->get('acaraberitapim/getdetailacara/(:num)', 'PimpinanController::getDetailAcara/$1'); 
 
$routes->get('/acaraberitapim', 'PimpinanController::acaraBeritaPimpinan'); 
$routes->post('/pimpinan/simpanDataAcara', 'PimpinanController::simpanDataAcara'); 
$routes->get('/api/acaraberita/(:num)', 'PimpinanController::previewAcaraBerita/$1');  
$routes->post('/pimpinan/verifikasi', 'PimpinanController::verifikasi');  
$routes->group('pimpinan', ['filter' => 'auth'], function($routes){ 
 
    $routes->get('acara/getVerificationData/(:num)', 
'PimpinanController::getAcaraDataForVerificationPimpinan/$1');  
    }); 
$routes->post('/acaraberitapim/simpan', 'PimpinanController::simpanDataAcara'); 
$routes->get('pimpinan/previewAcaraBerita/(:num)', 'PimpinanController::previewAcaraBerita/$1');
$routes->get('api/acaraberitapim/(:num)', 'ApiController::getAcaraBeritaPimDetail/$1');  
$routes->post('admin/acaraberita/update', 'AdminController::updateAcaraBerita');  
$routes->post('/acara/simpan', 'PimpinanController::simpanDataAcara');

// Menampilkan halaman utama untuk data penanaman pimpinan
$routes->get('penanaman_pimpinan', 'PimpinanController::penanaman_pimpinan');
$routes->get('/pimpinan/getAllPenanamanPimpinan', 'PimpinanController::getAllPenanamanPimpinan');
$routes->post('pimpinan/penanaman/simpan', 'PimpinanController::simpanDataPenanaman');
$routes->post('/pimpinan/verifikasiPenanaman', 'PimpinanController::verifikasiPenanaman');
$routes->get('pimpinan/penanaman/(:num)', 'PimpinanController::getPenanaman/$1');


$routes->get('pemeliharaan1pimpinan', 'PimpinanController::pemeliharaan1Pimpinan');
$routes->post('pimpinan/pemeliharaan1/simpan', 'PimpinanController::simpanDataPemeliharaan1');
$routes->get('pimpinan/pemeliharaan1/data', 'PimpinanController::getAllPemeliharaan1Pimpinan');
$routes->get('pimpinan/pemeliharaan1/(:num)', 'PimpinanController::getPemeliharaan1/$1');
$routes->post('pimpinan/pemeliharaan1/verifikasi', 'PimpinanController::verifikasiPemeliharaan1');

// Pimpinan Routes for Pemeliharaan P2
$routes->get('pemeliharaan2pimpinan', 'PimpinanController::pemeliharaan2Pimpinan');
$routes->post('/pimpinan/simpanDataPemeliharaan2', 'PimpinanController::simpanDataPemeliharaan2');
$routes->get('pimpinan/pemeliharaan2/data', 'PimpinanController::getAllPemeliharaan2Pimpinan');
$routes->get('pimpinan/getPemeliharaan2/(:num)', 'PimpinanController::getPemeliharaan2/$1');
$routes->post('pimpinan/pemeliharaan2/verifikasi', 'PimpinanController::verifikasiPemeliharaan2');

// Rute untuk halaman Penilaian (Pimpinan)
$routes->get('penilaianpimpinan', 'PimpinanController::penilaianPimpinan');
$routes->get('pimpinan/getPenilaian/(:num)', 'PimpinanController::getPenilaianById/$1');
$routes->post('pimpinan/simpanDataPenilaian', 'PimpinanController::simpanDataPenilaian');

$routes->post('admin/acaraberita/update', 'AdminController::updateAcaraBerita');

// Rute Umum dan API
$routes->post('acara/simpan', 'PimpinanController::simpanDataAcara');
$routes->get('data-penanaman', 'PimpinanController::dataPenanaman');
$routes->post('data-penanaman', 'PimpinanController::simpanPenanaman');
$routes->post('updatePenanaman', 'PimpinanController::simpanPenanaman');
$routes->get('acara-berita', 'PimpinanController::getAllAcaraBerita');
$routes->get('acara-berita/(:num)', 'PimpinanController::getAcaraBerita/$1');
$routes->get('api/acaraberita/(:num)', 'PimpinanController::previewAcaraBerita/$1');

$routes->get('laporan', 'LaporanPimpinanController::index') ;
$routes->get('laporan/generate', 'LaporanPimpinanController::generate') ;
$routes->get('laporanadmin', 'LaporanAdminController::index') ;
$routes->get('laporanadmin/generate', 'LaporanAdminController::generate');