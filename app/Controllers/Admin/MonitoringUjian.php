<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MGuruMapel;
use App\Models\MJawabanSiswa;
use App\Models\MKelas;
use App\Models\MKelasUjian;
use App\Models\MNilai;
use App\Models\MSiswa;
use App\Models\MUjian;
use DateTime;

class MonitoringUjian extends BaseController
{
  protected $r;
  protected $v;
  protected $u;
  protected $k;
  protected $ku;
  protected $gm;
  protected $s;
  protected $n;
  protected $js;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->u = new MUjian();
    $this->k = new MKelas();
    $this->ku = new MKelasUjian();
    $this->gm = new MGuruMapel();
    $this->s = new MSiswa();
    $this->n = new MNilai();
    $this->js = new MJawabanSiswa();
  }

  public function index()
  {
    $data = [
      'title' => 'Monitoring Ujian',
    ];
    if (isMobile()) {
      return view('mobile/admin/monitoring_ujian', $data);
    } else {
      return view('desktop/admin/monitoring_ujian', $data);
    }
  }

  public function list_data()
  {
    $list_ujian = $this->u->select('ujian.*, mata_pelajaran.nama_mapel, kelas.nama_kelas, guru_mapel.id_kelas')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
      ->where('ujian.status', 'aktif')
      ->orderBy('ujian.created_at', 'DESC')
      ->findAll();

    $ujian_arr = [];

    foreach ($list_ujian as $u) {
      $id_ujian = $u['id_ujian'];
      $id_kelas = $u['id_kelas'];
      $nama_kelas = $u['nama_kelas'] ?? '-';

      $total_siswa = $this->s->where('id_kelas', $id_kelas)->where('status', 'aktif')->countAllResults();

      $total_selesai = $this->n->select('nilai.id_nilai')
        ->join('siswa', 'siswa.id_siswa = nilai.id_siswa')
        ->where('nilai.id_ujian', $id_ujian)
        ->where('siswa.id_kelas', $id_kelas)
        ->countAllResults();

      $siswa_merespon = $this->js->select('jawaban_siswa.id_siswa')
        ->join('siswa', 'siswa.id_siswa = jawaban_siswa.id_siswa')
        ->where('jawaban_siswa.id_ujian', $id_ujian)
        ->where('siswa.id_kelas', $id_kelas)
        ->groupBy('jawaban_siswa.id_siswa')
        ->countAllResults();

      $total_proses = max(0, $siswa_merespon - $total_selesai);
      $total_belum = max(0, $total_siswa - $siswa_merespon);

      $ujian_arr[] = [
        'id_ujian'      => enc($id_ujian),
        'judul'         => $u['judul'],
        'nama_mapel'    => $u['nama_mapel'],
        'nama_kelas'    => $nama_kelas,
        'status'        => $u['status'],
        'total_siswa'   => $total_siswa,
        'total_proses'  => $total_proses,
        'total_selesai' => $total_selesai,
        'total_belum'   => $total_belum,
        'jam_mulai'   => !empty($u['jam_mulai']) ? date('H:i', strtotime($u['jam_mulai'])) : '-',
        'jam_selesai' => !empty($u['jam_selesai']) ? date('H:i', strtotime($u['jam_selesai'])) : '-',
      ];
    }

    return $this->response->setJSON($ujian_arr);
  }
}
