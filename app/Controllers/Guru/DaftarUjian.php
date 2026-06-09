<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\MGuruMapel;
use App\Models\MKelasUjian;
use App\Models\MSoal;
use App\Models\MUjian;

class DaftarUjian extends BaseController
{
  protected $r;
  protected $v;
  protected $u;
  protected $ku;
  protected $gm;
  protected $s;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->u = new MUjian();
    $this->ku = new MKelasUjian();
    $this->gm = new MGuruMapel();
    $this->s = new MSoal();
  }

  public function index()
  {
    $data = [
      'title' => 'Daftar Ujian',
    ];

    if (isMobile()) {
      return view('mobile/guru/daftar_ujian', $data);
    } else {
      return view('desktop/guru/daftar_ujian', $data);
    }
  }

  public function list_data()
  {
    $id_guru = dec(session()->get('id_guru'));

    $list_ujian = $this->u->select('
            ujian.*, 
            mata_pelajaran.nama_mapel, 
            GROUP_CONCAT(kelas.nama_kelas SEPARATOR ", ") as daftar_kelas
        ')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->where('guru_mapel.id_guru', $id_guru)
      ->groupBy('ujian.id_ujian')
      ->orderBy('ujian.created_at', 'DESC')
      ->findAll();

    $ujian_arr = [];

    foreach ($list_ujian as $u) {
      $jumlah_soal = $this->s->where('id_ujian', $u['id_ujian'])->countAllResults();
      $btn_edit = '<button type="button" onclick="edit(\'' . enc($u['id_ujian']) . '\')" class="btn btn-warning w-100">
                        Edit
                     </button>';

      if ($u['status'] == 'draft') {
        if ($jumlah_soal == 0) {
          $html_btn = '
                <button type="button" class="btn btn-secondary w-100" disabled title="Isi soal terlebih dahulu">
                    Ujian Kosong
                </button>' . $btn_edit;
        } else {
          $html_btn = '
                <button type="button" onclick="ubah_status(\'' . enc($u['id_ujian']) . '\', \'aktif\')" class="btn btn-success w-100">
                    Aktifkan Ujian
                </button>' . $btn_edit;
        }
        $color_badge = 'kuning';
      } elseif ($u['status'] == 'aktif') {
        $html_btn = '
            <button type="button" onclick="ubah_status(\'' . enc($u['id_ujian']) . '\', \'selesai\')" class="btn btn-danger w-100">
                Akhiri Ujian
            </button>';
        $color_badge = 'hijau';
      } else {
        $html_btn = '
            <button type="button" class="btn btn-primary w-100 disabled text-white">
                Ujian Selesai
            </button>';
        $color_badge = 'biru';
      }

      $ujian_arr[] = [
        'id_ujian'      => enc($u['id_ujian']),
        'judul'         => $u['judul'],
        'nama_mapel'    => $u['nama_mapel'],
        'daftar_kelas'  => $u['daftar_kelas'],
        'tipe_ujian'     => strtoupper($u['tipe_ujian']),
        'tahap_ujian'   => strtoupper($u['tahap_ujian']),
        'durasi'        => $u['durasi'],
        'jumlah_soal'   => $jumlah_soal,
        'tanggal_ujian' => tgl_indo($u['tanggal_ujian']),
        'jam_mulai'     => date('H:i', strtotime($u['jam_mulai'])),
        'jam_selesai'   => date('H:i', strtotime($u['jam_selesai'])),
        'status'        => $u['status'],
        'color_badge'   => $color_badge,
        'html_btn'      => $html_btn
      ];
    }

    return $this->response->setJSON($ujian_arr);
  }
  public function get_kelas_mapel()
  {
    $id_guru = dec(session()->get('id_guru'));
    $search  = $this->request->getPost('search');
    $selected = $this->request->getPost('selected');

    $daftar_pengampu = $this->gm->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->where('guru_mapel.id_guru', $id_guru)
      ->findAll();

    $semua_tingkat = [];
    foreach ($daftar_pengampu as $p) {
      $parts = explode(' ', $p['nama_kelas']);
      $tingkat = $parts[0];
      if (!in_array($tingkat, $semua_tingkat)) {
        $semua_tingkat[] = $tingkat;
      }
    }

    $builder = $this->gm
      ->select('guru_mapel.id_guru_mapel, guru_mapel.id_guru, mata_pelajaran.nama_mapel, kelas.nama_kelas')
      ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas');

    if (!empty($semua_tingkat)) {
      $builder->groupStart();
      foreach ($semua_tingkat as $index => $t) {
        if ($index === 0) {
          $builder->like('kelas.nama_kelas', $t . ' ', 'after');
        } else {
          $builder->orLike('kelas.nama_kelas', $t . ' ', 'after');
        }
      }
      $builder->groupEnd();
    }

    if (!empty($search)) {
      $builder->groupStart()
        ->like('mata_pelajaran.nama_mapel', $search)
        ->orLike('kelas.nama_kelas', $search)
        ->groupEnd();
    }

    if (!empty($selected)) {
      $decoded = array_map(fn($val) => dec($val), $selected);
      $builder->whereNotIn('guru_mapel.id_guru_mapel', $decoded);
    }

    $data = $builder->limit(20)->findAll();

    $result = [];
    foreach ($data as $row) {
      $label_diampu = ($row['id_guru'] == $id_guru) ? " (Diajar Anda)" : "";
      $result[] = [
        'id'   => enc($row['id_guru_mapel']),
        'text' => $row['nama_mapel'] . " - " . $row['nama_kelas'] . $label_diampu
      ];
    }

    return $this->response->setJSON($result);
  }

  function save()
  {
    $validasi = [
      'judul'         => 'required',
      'id_guru_mapel' => 'required',
      'tipe_ujian'    => 'required',
      'tahap_ujian'   => 'required',
      'tanggal_ujian' => 'required',
      'jam_mulai'     => 'required',
      'jam_selesai'   => 'required',
      'durasi'        => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if ($isV) {
      $arr_id_guru_mapel = $this->r->getPost('id_guru_mapel');

      $is_token = $this->r->getPost('is_token');
      $token = ($is_token == 1) ? $this->r->getPost('token') : null;

      $is_nilai = $this->r->getPost('is_nilai');
      $is_acak_soal = $this->r->getPost('is_acak_soal');
      $is_acak_jawaban = $this->r->getPost('is_acak_jawaban');

      $data_ujian = [
        'judul'           => $this->r->getPost('judul'),
        'tahap_ujian'     => $this->r->getPost('tahap_ujian'),
        'tipe_ujian'      => $this->r->getPost('tipe_ujian'),
        'tanggal_ujian'   => $this->r->getPost('tanggal_ujian'),
        'jam_mulai'       => $this->r->getPost('jam_mulai'),
        'jam_selesai'     => $this->r->getPost('jam_selesai'),
        'durasi'          => $this->r->getPost('durasi'),
        'token'           => $token,
        'tampilkan_nilai' => $is_nilai,
        'acak_soal'       => $is_acak_soal,
        'acak_jawaban'    => $is_acak_jawaban,
        'status'          => 'draft',
      ];

      $this->u->insert($data_ujian);
      $id_ujian_baru = $this->u->insertID();

      if (is_array($arr_id_guru_mapel)) {
        foreach ($arr_id_guru_mapel as $id_gm_enc) {
          $id_gm = dec($id_gm_enc);

          $gm_row = $this->gm->find($id_gm);

          if ($gm_row) {
            $data_kelas_ujian = [
              'id_guru_mapel' => $id_gm,
              'id_ujian' => $id_ujian_baru
            ];
            $this->ku->insert($data_kelas_ujian);
          }
        }
      }

      echo json_encode(['status' => TRUE, 'data' => $data_ujian]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  public function edit()
  {
    $id_ujian = dec($this->request->getPost('q'));

    $ujian = $this->u->find($id_ujian);

    if (!$ujian) {
      return $this->response->setJSON([
        'status' => FALSE,
        'message' => 'Data tidak ditemukan'
      ]);
    }

    $kelas_ujian = $this->ku
      ->select('
            kelas_ujian.id_guru_mapel,
            kelas.nama_kelas,
            mata_pelajaran.nama_mapel
        ')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
      ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
      ->where('kelas_ujian.id_ujian', $id_ujian)
      ->findAll();

    $result = [];
    foreach ($kelas_ujian as $k) {
      $result[] = [
        'id'   => enc($k['id_guru_mapel']),
        'text' => $k['nama_mapel'] . ' - ' . $k['nama_kelas']
      ];
    }

    return $this->response->setJSON([
      'status' => TRUE,
      'data' => [
        'id_ujian'        => enc($ujian['id_ujian']),
        'judul'           => $ujian['judul'],
        'tipe_ujian'      => $ujian['tipe_ujian'],
        'tahap_ujian'     => $ujian['tahap_ujian'],
        'tanggal_ujian'   => $ujian['tanggal_ujian'],
        'jam_mulai'       => $ujian['jam_mulai'],
        'jam_selesai'     => $ujian['jam_selesai'],
        'durasi'          => $ujian['durasi'],
        'token'           => $ujian['token'],
        'tampilkan_nilai' => (int)$ujian['tampilkan_nilai'],
        'acak_soal'       => (int)$ujian['acak_soal'],
        'acak_jawaban'    => (int)$ujian['acak_jawaban'],
        'kelas_ujian'     => $result,
        'status'          => $ujian['status']
      ]
    ]);
  }

  public function update()
  {
    $validasi = [
      'judul'         => 'required',
      'id_guru_mapel' => 'required',
      'tipe_ujian'    => 'required',
      'tahap_ujian'   => 'required',
      'tanggal_ujian' => 'required',
      'jam_mulai'     => 'required',
      'jam_selesai'   => 'required',
      'durasi'        => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if ($isV) {
      $id_ujian = dec($this->r->getGet('q'));
      $arr_id_guru_mapel = $this->r->getPost('id_guru_mapel');

      $ujian_lama = $this->u->find($id_ujian);
      if (!$ujian_lama) {
        return $this->response->setJSON(['status' => FALSE, 'message' => 'Data ujian tidak ditemukan']);
      }

      $is_token = $this->r->getPost('is_token');
      $token = ($is_token == 1) ? $this->r->getPost('token') : null;

      $is_nilai        = $this->r->getPost('is_nilai') ? 1 : 0;
      $is_acak_soal    = $this->r->getPost('is_acak_soal') ? 1 : 0;
      $is_acak_jawaban = $this->r->getPost('is_acak_jawaban') ? 1 : 0;

      $data_ujian = [
        'judul'           => $this->r->getPost('judul'),
        'tahap_ujian'     => $this->r->getPost('tahap_ujian'),
        'tipe_ujian'       => $this->r->getPost('tipe_ujian'),
        'tanggal_ujian'   => $this->r->getPost('tanggal_ujian'),
        'jam_mulai'       => $this->r->getPost('jam_mulai'),
        'jam_selesai'     => $this->r->getPost('jam_selesai'),
        'durasi'          => $this->r->getPost('durasi'),
        'token'           => $token,
        'tampilkan_nilai' => $is_nilai,
        'acak_soal'       => $is_acak_soal,
        'acak_jawaban'    => $is_acak_jawaban,
      ];

      $this->u->update($id_ujian, $data_ujian);

      $this->ku->where('id_ujian', $id_ujian)->delete();

      if (is_array($arr_id_guru_mapel)) {
        foreach ($arr_id_guru_mapel as $id_gm_enc) {
          $id_gm = dec($id_gm_enc);

          if ($id_gm) {
            $data_kelas_ujian = [
              'id_ujian'      => $id_ujian,
              'id_guru_mapel' => $id_gm
            ];
            $this->ku->insert($data_kelas_ujian);
          }
        }
      }

      return $this->response->setJSON(['status' => TRUE, 'message' => 'Data ujian berhasil diperbarui']);
    } else {
      return $this->response->setJSON(['status' => FALSE, 'errors' => $this->v->getErrors()]);
    }
  }

  function update_status()
  {
    $id_ujian = dec($this->r->getPost('q'));
    $status = $this->r->getPost('r');

    $this->u->update($id_ujian, [
      'status' => $status
    ]);

    echo json_encode(['status' => TRUE]);
  }
}
