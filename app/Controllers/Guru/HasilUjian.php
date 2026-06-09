<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\MJawabanEsai;
use App\Models\MJawabanPG;
use App\Models\MJawabanSiswa;
use App\Models\MKelas;
use App\Models\MKelasUjian;
use App\Models\MNilai;
use App\Models\MSiswa;
use App\Models\MTahunAjaran;
use App\Models\MUjian;

class HasilUjian extends BaseController
{
  protected $r;
  protected $v;
  protected $n;
  protected $s;
  protected $js;
  protected $jpg;
  protected $jes;
  protected $u;
  protected $k;
  protected $ku;
  protected $t;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->k = new MKelas();
    $this->ku = new MKelasUjian();
    $this->n = new MNilai();
    $this->s = new MSiswa();
    $this->js = new MJawabanSiswa();
    $this->jpg = new MJawabanPG();
    $this->jes = new MJawabanEsai();
    $this->u = new MUjian();
    $this->t = new MTahunAjaran();
  }

  public function index()
  {
    $id_guru = dec(session()->get('id_guru'));
    $tahun_ajaran =  $this->t->get()->getResult();
    $kelas = $this->k
      ->join('guru_mapel', 'guru_mapel.id_kelas = kelas.id_kelas')
      ->where('guru_mapel.id_guru', $id_guru)
      ->groupBy('kelas.id_kelas')
      ->get()
      ->getResult();

    $data = [
      'title' => 'Hasil Ujian',
      'tahun_ajaran' => $tahun_ajaran,
      'kelas' => $kelas
    ];

    if (isMobile()) {
      return view('mobile/guru/hasil_ujian', $data);
    } else {
      return view('desktop/guru/hasil_ujian', $data);
    }
  }

  public function get_kelas()
  {
    $id_tahun_ajaran = dec($this->request->getPost('q'));
    $id_guru  = dec(session()->get('id_guru'));

    $kelas_ujian = $this->ku
      ->select('guru_mapel.id_kelas, kelas.nama_kelas')
      ->join('ujian', 'ujian.id_ujian = kelas_ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->where('guru_mapel.id_guru', $id_guru)
      ->where('guru_mapel.id_tahun_ajaran', $id_tahun_ajaran)
      ->where('ujian.status', 'selesai')
      ->groupBy('guru_mapel.id_kelas')
      ->get()
      ->getResult();

    $data_kelas = [];
    foreach ($kelas_ujian as $k) {
      $data_kelas[] = [
        'id_kelas' => enc($k->id_kelas),
        'label'    => $k->nama_kelas
      ];
    }

    return $this->response->setJSON($data_kelas);
  }

  public function get_tahap()
  {
    $id_kelas = dec($this->request->getPost('q'));
    $id_guru  = dec(session()->get('id_guru'));

    $ujian = $this->u
      ->select('ujian.tahap_ujian')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->where([
        'guru_mapel.id_kelas' => $id_kelas,
        'guru_mapel.id_guru'  => $id_guru,
        'ujian.status'        => 'selesai'
      ])
      ->groupBy('ujian.tahap_ujian')
      ->get()
      ->getResult();

    $data_tahap = [];
    foreach ($ujian as $u) {
      if ($u->tahap_ujian == 'tryout') {
        $tahap_label = ucfirst(strtolower($u->tahap_ujian));
      } else {
        $tahap_label = strtoupper($u->tahap_ujian);
      }

      $data_tahap[] = [
        'tahap' => $u->tahap_ujian,
        'label' => $tahap_label,
      ];
    }

    return $this->response->setJSON($data_tahap);
  }

  function get_ujian()
  {
    $id_kelas = dec($this->request->getPost('q'));
    $tahap    = $this->request->getPost('y');
    $id_guru  = dec(session()->get('id_guru'));

    $ujian = $this->u
      ->select('ujian.id_ujian, ujian.judul, ujian.tipe_ujian')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->where('guru_mapel.id_kelas', $id_kelas)
      ->where('ujian.tahap_ujian', $tahap)
      ->where('ujian.status', 'selesai')
      ->where('guru_mapel.id_guru', $id_guru)
      ->groupBy('ujian.id_ujian')
      ->get()
      ->getResult();

    foreach ($ujian as $key => $value) {
      $ujian[$key]->id_ujian = enc($value->id_ujian);
      $ujian[$key]->tipe_ujian = strtoupper($value->tipe_ujian);
    }

    echo json_encode($ujian);
  }

  function list_data()
  {
    if ($this->r->getMethod(true) == 'POST') {
      $id_guru = dec(session()->get('id_guru'));
      $id_ujian = dec($this->r->getPost("q"));
      $lists = $this->n->getDatatablesbyGuru($id_guru, $id_ujian);
      $data = [];
      $no = $this->r->getPost("start");
      foreach ($lists as $p) {


        $s = $this->s->where('id_siswa', $p->id_siswa)
          ->select('nama, id_siswa')->join('user', 'user.id_user = siswa.id_user')->get()->getRow();

        $t = $this->js
          ->where('id_ujian', $p->id_ujian)
          ->select('waktu_selesai')
          ->first();

        if ($p->nilai_final < 75) {
          $nilai = '<span class="text-red">' . $p->nilai_final . '/100</span>';
          $keterangan = 'Tidak Tuntas';
        } else {
          $nilai = '<span class="text-green">' . $p->nilai_final . '/100</span>';
          $keterangan = 'Tuntas';
        }

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = ucwords($s->nama);
        $row[] = $nilai;
        $row[] = $keterangan;
        $data[] = $row;
      }
      $output = [
        "draw" => $this->r->getPost('draw'),
        "recordsTotal" => $this->n->countAllbyGuru($id_guru, $id_ujian),
        "recordsFiltered" => $this->n->countFilteredbyGuru($id_guru, $id_ujian),
        "data" => $data
      ];
      echo json_encode($output);
    }
  }

  public function export_pdf()
  {
    $id_q = $this->r->getGet('q');
    if (!$id_q) return redirect()->back();

    $id_ujian = dec($id_q);

    $hasil_nilai = $this->n->select('nilai.*, user.nama')
      ->join('siswa', 'siswa.id_siswa = nilai.id_siswa')
      ->join('user', 'user.id_user = siswa.id_user')
      ->where('nilai.id_ujian', $id_ujian)
      ->get()
      ->getResult();

    $info_ujian = $this->u
      ->select('
            ujian.*, 
            mata_pelajaran.nama_mapel, 
            GROUP_CONCAT(kelas.nama_kelas SEPARATOR ", ") as nama_kelas
        ')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->where('ujian.id_ujian', $id_ujian)
      ->groupBy('ujian.id_ujian')
      ->get()
      ->getRow();

    $data = [
      'hasil' => $hasil_nilai,
      'info'  => $info_ujian
    ];

    $this->response->setContentType('application/pdf');
    return view('cetak/pdf/laporan_ujian', $data);
  }
}
