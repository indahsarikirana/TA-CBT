<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\MJawabanEsai;
use App\Models\MJawabanPG;
use App\Models\MJawabanSiswa;
use App\Models\MKelas;
use App\Models\MKelasUjian;
use App\Models\MNilai;
use App\Models\MPenilaianEsaiOtomatis;
use App\Models\MPilihanJawaban;
use App\Models\MSiswa;
use App\Models\MTahunAjaran;
use App\Models\MUjian;

class JawabanSiswa extends BaseController
{
  protected $r;
  protected $v;
  protected $n;
  protected $pe;
  protected $s;
  protected $js;
  protected $jpg;
  protected $jes;
  protected $u;
  protected $k;
  protected $pj;
  protected $t;
  protected $ku;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->k = new MKelas();
    $this->n = new MNilai();
    $this->pe = new MPenilaianEsaiOtomatis();
    $this->s = new MSiswa();
    $this->js = new MJawabanSiswa();
    $this->jpg = new MJawabanPG();
    $this->jes = new MJawabanEsai();
    $this->u = new MUjian();
    $this->pj = new MPilihanJawaban();
    $this->t = new MTahunAjaran();
    $this->ku = new MKelasUjian();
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
      'title' => 'Jawaban Siswa',
      'tahun_ajaran' => $tahun_ajaran,
      'kelas' => $kelas
    ];


    if (isMobile()) {
      return view('mobile/guru/jawaban_siswa', $data);
    } else {
      return view('desktop/guru/jawaban_siswa', $data);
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

  function get_ujian()
  {
    $id_kelas = dec($this->request->getPost('q'));
    $id_guru  = dec(session()->get('id_guru'));


    $ujian = $this->u
      ->select('ujian.id_ujian, ujian.judul, ujian.tipe_ujian')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->where('ujian.status', 'selesai')
      ->where('guru_mapel.id_kelas', $id_kelas)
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

        if ($p->nilai_final == floor($p->nilai_final)) {
          $nilai_format = number_format($p->nilai_final, 0, ',', '.');
        } else {
          $nilai_format = number_format($p->nilai_final, 2, ',', '.');
        }

        if ($p->nilai_final < 75) {
          $nilai = '<span class="text-red">' . $nilai_format . '/100</span>';
        } else {
          $nilai = '<span class="text-green">' . $nilai_format . '/100</span>';
        }

        $btn = '
          <div class="btn-group btn-group-sm">
              <a class="btn btn-blue-table" href="javascript:void(0)" 
                onClick="detail_data(' . "'" . enc($p->id_ujian) . "', '" . $p->tipe_ujian . "', '" . enc($s->id_siswa) . "'" . ')">
                  <i class="bx bxs-show"></i>
              </a>
          </div>
        ';

        if ($p->status_validasi == 'belum') {
          $status_validasi = '<span class="status-validasi status-belum">Menunggu Validasi</span>';
        } elseif ($p->status_validasi == 'otomatis') {
          $status_validasi = '<span class="status-validasi status-otomatis">Otomatis</span>';
        } elseif ($p->status_validasi == 'disetujui') {
          $status_validasi = '<span class="status-validasi status-disetujui">Disetujui Guru</span>';
        } elseif ($p->status_validasi == 'direvisi') {
          $status_validasi = '<span class="status-validasi status-direvisi">Direvisi Guru</span>';
        } else {
          $status_validasi = '<span class="status-validasi">-</span>';
        }

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = ucwords($s->nama);
        $row[] = $t['waktu_selesai'];
        $row[] = $nilai;
        $row[] = $status_validasi;
        $row[] = $btn;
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

  public function detail()
  {
    $id_ujian   = dec($this->request->getPost('q'));
    $tipe_ujian = $this->request->getPost('y');
    $id_siswa   = dec($this->request->getPost('s'));

    $s = $this->s
      ->where('id_siswa', $id_siswa)
      ->select('id_siswa, nama')
      ->join('user', 'user.id_user = siswa.id_user')
      ->get()->getRow();

    $ujian = $this->u->where('id_ujian', $id_ujian)->get()->getRow();

    $siswa = $this->s
      ->select('id_kelas')
      ->where('id_siswa', $id_siswa)
      ->get()->getRow();

    $kelas = $this->k
      ->where('id_kelas', $siswa->id_kelas)
      ->get()->getRow();

    $total_nilai = $this->n
      ->where('id_ujian', $id_ujian)
      ->where('id_siswa', $id_siswa)
      ->get()->getRow();

    $data_pg = [];
    $data_esai = [];
    $nilai_pg = 0;
    $nilai_aes = 0;

    if ($tipe_ujian == 'pg' || $tipe_ujian == 'campuran') {

      $jawaban_pg = $this->js
        ->select('
                jawaban_siswa.id_jawaban,
                jawaban_siswa.id_soal,
                soal.pertanyaan,
                soal.bobot,
                jawaban_pg.id_pilihan_jawaban as id_pilihan_terpilih
            ')
        ->join('soal', 'soal.id_soal = jawaban_siswa.id_soal')
        ->join('jawaban_pg', 'jawaban_siswa.id_jawaban = jawaban_pg.id_jawaban')
        ->where('jawaban_siswa.id_ujian', $id_ujian)
        ->where('jawaban_siswa.id_siswa', $id_siswa)
        ->get()->getResult();

      foreach ($jawaban_pg as $j) {

        $j->opsi_jawaban = $this->pj
          ->where('id_soal', $j->id_soal)
          ->get()->getResult();

        $data_pg[] = $j;
      }

      $nilai_pg = isset($total_nilai->nilai_pg)
        ? (
          floor($total_nilai->nilai_pg) == $total_nilai->nilai_pg
          ? number_format($total_nilai->nilai_pg, 0, ',', '.')
          : number_format($total_nilai->nilai_pg, 2, ',', '.')
        )
        : 0;
    }

    if ($tipe_ujian == 'esai' || $tipe_ujian == 'campuran') {

      $data_esai = $this->js
        ->select('
                jawaban_siswa.*,
                soal.pertanyaan,
                soal.rubrik,
                soal.bobot,
                jawaban_esai.jawaban_teks,
                penilaian_esai_otomatis.skor_aes,
                penilaian_esai_otomatis.nilai_manual
            ')
        ->join('soal', 'soal.id_soal = jawaban_siswa.id_soal')
        ->join('jawaban_esai', 'jawaban_siswa.id_jawaban = jawaban_esai.id_jawaban')
        ->join(
          'penilaian_esai_otomatis',
          'jawaban_esai.id_jawaban = penilaian_esai_otomatis.id_jawaban',
          'left'
        )
        ->where('jawaban_siswa.id_ujian', $id_ujian)
        ->where('jawaban_siswa.id_siswa', $id_siswa)
        ->get()->getResult();

      foreach ($data_esai as $item) {
        $item->nilai_tampil = $item->nilai_manual !== null
          ? $item->nilai_manual
          : $item->skor_aes;
      }

      $nilai_aes = isset($total_nilai->nilai_aes)
        ? (
          floor($total_nilai->nilai_aes) == $total_nilai->nilai_aes
          ? number_format($total_nilai->nilai_aes, 0, ',', '.')
          : number_format($total_nilai->nilai_aes, 2, ',', '.')
        )
        : 0;
    }

    $is_campuran = ($tipe_ujian == 'campuran') ? 1 : 0;

    echo json_encode([
      'id_siswa'         => enc($s->id_siswa),
      'id_ujian'         => enc($ujian->id_ujian),
      'nama_siswa'       => $s->nama ?? '-',
      'judul_ujian'      => $ujian->judul ?? '-',
      'kelas_ujian'      => $kelas->nama_kelas ?? '-',
      'status_validasi'  => $total_nilai->status_validasi ?? 'belum',
      'nilai_pg'        => $nilai_pg,
      'nilai_aes'        => $nilai_aes,
      'catatan'        => $total_nilai->catatan,
      'is_campuran'      => $is_campuran,
      'total_skor'       => isset($total_nilai->nilai_final)
        ? (
          floor($total_nilai->nilai_final) == $total_nilai->nilai_final
          ? number_format($total_nilai->nilai_final, 0, ',', '.')
          : number_format($total_nilai->nilai_final, 2, ',', '.')
        )
        : 0,
      'data_pg'          => $data_pg,
      'data_esai'        => $data_esai
    ]);
  }

  public function validasi()
  {

    $id_ujian   = dec($this->request->getPost('id_ujian'));
    $id_siswa   = dec($this->request->getPost('id_siswa'));
    $is_setuju  = $this->request->getPost('is_setuju');
    $nilai_manual = $this->request->getPost('nilai_manual');
    $total_nilai = $this->request->getPost('total_nilai');
    $catatan_guru = trim($this->request->getPost('catatan_guru'));
    $catatan_guru = ($catatan_guru === '') ? null : $catatan_guru;

    if ($is_setuju == 1) {
      $jawaban_esai = $this->js
        ->select('jawaban_siswa.id_jawaban')
        ->join('jawaban_esai', 'jawaban_esai.id_jawaban = jawaban_siswa.id_jawaban')
        ->where('jawaban_siswa.id_ujian', $id_ujian)
        ->where('jawaban_siswa.id_siswa', $id_siswa)
        ->get()->getResult();

      foreach ($jawaban_esai as $jawaban) {
        $this->pe
          ->where('id_jawaban', $jawaban->id_jawaban)
          ->set([
            'nilai_manual' => null,
            'updated_at'   => date('Y-m-d H:i:s')
          ])
          ->update();
      }

      $this->n
        ->where('id_ujian', $id_ujian)
        ->where('id_siswa', $id_siswa)
        ->set([
          'status_validasi' => 'disetujui',
          'catatan'         => null
        ])
        ->update();
    } else {
      if (!empty($nilai_manual)) {
        foreach ($nilai_manual as $id_soal => $nilai) {
          $jawaban = $this->js
            ->where('id_ujian', $id_ujian)
            ->where('id_siswa', $id_siswa)
            ->where('id_soal', $id_soal)
            ->first();

          if ($jawaban) {
            $cek = $this->pe
              ->where('id_jawaban', $jawaban['id_jawaban'])
              ->first();

            $data = [
              'id_jawaban'   => $jawaban['id_jawaban'],
              'nilai_manual' => $nilai,
              'updated_at'   => date('Y-m-d H:i:s')
            ];

            if ($cek) {
              $this->pe->update($cek['id_penilaian'], $data);
            } else {
              $data['created_at'] = date('Y-m-d H:i:s');
              $this->pe->insert($data);
            }
          }
        }
      }

      $this->n
        ->where('id_ujian', $id_ujian)
        ->where('id_siswa', $id_siswa)
        ->set([
          'status_validasi' => 'direvisi',
          'nilai_final' => $total_nilai,
          'catatan' => $catatan_guru
        ])
        ->update();
    }

    return $this->response->setJSON([
      'status' => true,
      'message' => 'Validasi berhasil disimpan'
    ]);
  }
}
