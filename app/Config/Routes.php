<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->group('', ['namespace' => 'App\Controllers'], function ($routes) {
  $routes->get('/', 'Auth::login');
  $routes->get('login', 'Auth::login');
  $routes->post('do-login', 'Auth::do_login');
  $routes->get('logout', 'Auth::logout');
});

$routes->get('/blocked-device', 'BlockedDevice::index');

// Admin--------------------------------------------------------------------------------------
$routes->group('', function ($routes) {
  $routes->group('admin/dashboard', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'Dashboard::index');
  });

  $routes->group('admin/data-siswa', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'DataSiswa::index');
    $routes->post('list-data', 'DataSiswa::list_data');
    $routes->post('save', 'DataSiswa::save');
    $routes->post('edit', 'DataSiswa::edit');
    $routes->post('update', 'DataSiswa::update');
    $routes->post('delete', 'DataSiswa::delete');
  });

  $routes->group('admin/data-guru', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'DataGuru::index');
    $routes->post('list-data', 'DataGuru::list_data');
    $routes->post('save', 'DataGuru::save');
    $routes->post('edit', 'DataGuru::edit');
    $routes->post('update', 'DataGuru::update');
    $routes->post('delete', 'DataGuru::delete');
    $routes->post('get-kelas', 'DataGuru::get_kelas');
    $routes->post('save-guru-mapel', 'DataGuru::save_guru_mapel');
    $routes->post('delete-guru-mapel', 'DataGuru::delete_guru_mapel');
  });

  $routes->group('admin/data-kelas', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'DataKelas::index');
    $routes->post('list-data', 'DataKelas::list_data');
    $routes->post('save', 'DataKelas::save');
    $routes->post('edit', 'DataKelas::edit');
    $routes->post('update', 'DataKelas::update');
    $routes->post('delete', 'DataKelas::delete');
    $routes->post('get-guru', 'DataKelas::get_guru');
    $routes->post('get-mapel', 'DataKelas::get_mapel');
    $routes->post('save-mapel', 'DataKelas::save_mapel');
    $routes->post('delete-mapel', 'DataKelas::delete_mapel');
  });

  $routes->group('admin/mata-pelajaran', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'MataPelajaran::index');
    $routes->post('list-data', 'MataPelajaran::list_data');
    $routes->post('save', 'MataPelajaran::save');
    $routes->post('edit', 'MataPelajaran::edit');
    $routes->post('update', 'MataPelajaran::update');
    $routes->post('delete', 'MataPelajaran::delete');
  });

  $routes->group('admin/jurusan', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'Jurusan::index');
    $routes->post('list-data', 'Jurusan::list_data');
    $routes->post('save', 'Jurusan::save');
    $routes->post('edit', 'Jurusan::edit');
    $routes->post('update', 'Jurusan::update');
    $routes->post('delete', 'Jurusan::delete');
  });

  $routes->group('admin/tahun-ajaran', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'TahunAjaran::index');
    $routes->post('list-data', 'TahunAjaran::list_data');
    $routes->post('save', 'TahunAjaran::save');
    $routes->post('edit', 'TahunAjaran::edit');
    $routes->post('update', 'TahunAjaran::update');
    $routes->post('delete', 'TahunAjaran::delete');
  });

  $routes->group('admin/monitoring-ujian', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'MonitoringUjian::index');
    $routes->post('list-data', 'MonitoringUjian::list_data');
  });

  $routes->group('admin/laporan', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'Laporan::index');
    $routes->post('get-kelas', 'Laporan::get_kelas');
    $routes->post('get-tahap', 'Laporan::get_tahap');
    $routes->post('get-ujian', 'Laporan::get_ujian');
    $routes->post('list-data', 'Laporan::list_data');
    $routes->get('export-pdf', 'Laporan::export_pdf');
  });

  $routes->group('admin/dataset', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('', 'Dataset::index');
    $routes->post('list-data', 'Dataset::list_data');
    $routes->get('export-excel', 'Dataset::export_excel');
    $routes->post('latih-model', 'Dataset::latih_model');
  });
});





// Guru --------------------------------------------------------------------------------------
$routes->group('', function ($routes) {
  $routes->group('guru/dashboard', ['namespace' => 'App\Controllers\Guru'], function ($routes) {
    $routes->get('', 'Dashboard::index');
  });

  $routes->group('guru/daftar-ujian', ['namespace' => 'App\Controllers\Guru'], function ($routes) {
    $routes->get('', 'DaftarUjian::index');
    $routes->post('list-data', 'DaftarUjian::list_data');
    $routes->post('save', 'DaftarUjian::save');
    $routes->post('edit', 'DaftarUjian::edit');
    $routes->post('update', 'DaftarUjian::update');
    $routes->post('delete', 'DaftarUjian::delete');
    $routes->post('get-kelas-mapel', 'DaftarUjian::get_kelas_mapel');
    $routes->post('update-status', 'DaftarUjian::update_status');
  });

  $routes->group('guru/susun-soal', ['namespace' => 'App\Controllers\Guru'], function ($routes) {
    $routes->get('', 'SusunSoal::index');
    $routes->post('list-data', 'SusunSoal::list_data');
    $routes->post('save', 'SusunSoal::save');
    $routes->post('edit', 'SusunSoal::edit');
    $routes->post('update', 'SusunSoal::update');
    $routes->post('delete', 'SusunSoal::delete');
  });

  $routes->group('guru/jawaban-siswa', ['namespace' => 'App\Controllers\Guru'], function ($routes) {
    $routes->get('', 'JawabanSiswa::index');
    $routes->post('get-kelas', 'JawabanSiswa::get_kelas');
    $routes->post('get-ujian', 'JawabanSiswa::get_ujian');
    $routes->post('list-data', 'JawabanSiswa::list_data');
    $routes->post('detail', 'JawabanSiswa::detail');
    $routes->post('validasi', 'JawabanSiswa::validasi');
  });

  $routes->group('guru/hasil-ujian', ['namespace' => 'App\Controllers\Guru'], function ($routes) {
    $routes->get('', 'HasilUjian::index');
    $routes->post('get-kelas', 'HasilUjian::get_kelas');
    $routes->post('get-tahap', 'HasilUjian::get_tahap');
    $routes->post('get-ujian', 'HasilUjian::get_ujian');
    $routes->post('list-data', 'HasilUjian::list_data');
    $routes->get('export-pdf', 'HasilUjian::export_pdf');
  });
});





// Siswa -------------------------------------------x------------------------------------------
$routes->group('', function ($routes) {
  $routes->group('siswa', ['namespace' => 'App\Controllers\Siswa'], function ($routes) {
    $routes->get('', 'Auth::login');
    $routes->post('cek-token', 'Auth::cek_token');
    $routes->post('do-login', 'Auth::do_login');
    $routes->get('logout', 'Auth::logout');
  });

  $routes->group('siswa/ujian', ['namespace' => 'App\Controllers\Siswa'], function ($routes) {
    $routes->get('kerjakan', 'Ujian::kerjakan');
    $routes->post('simpan-jawaban-pg', 'Ujian::simpan_jawaban_pg');
    $routes->post('simpan-jawaban-esai', 'Ujian::simpan_jawaban_esai');
    $routes->post('submit-ujian', 'Ujian::submit_ujian');
    $routes->get('preview-nilai', 'Ujian::preview_nilai');
  });
});
