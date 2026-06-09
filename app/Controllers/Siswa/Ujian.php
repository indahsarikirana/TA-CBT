<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\MGuruMapel;
use App\Models\MJawabanEsai;
use App\Models\MJawabanPG;
use App\Models\MJawabanSiswa;
use App\Models\MKelasUjian;
use App\Models\MNilai;
use App\Models\MPenilaianEsaiOtomatis;
use App\Models\MPilihanJawaban;
use App\Models\MSoal;
use App\Models\MUjian;

class Ujian extends BaseController
{
  protected $r;
  protected $v;
  protected $u;
  protected $ku;
  protected $gm;
  protected $s;
  protected $pj;
  protected $js;
  protected $jpg;
  protected $jes;
  protected $aes;
  protected $n;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->u = new MUjian();
    $this->ku = new MKelasUjian();
    $this->gm = new MGuruMapel();
    $this->s = new MSoal();
    $this->pj = new MPilihanJawaban();
    $this->js = new MJawabanSiswa();
    $this->jpg = new MJawabanPG();
    $this->jes = new MJawabanEsai();
    $this->aes = new MPenilaianEsaiOtomatis();
    $this->n = new MNilai();
  }

  public function kerjakan()
  {
    $id_ujian = dec($this->r->getGet('q'));
    $id_siswa = dec(session()->get('id_siswa'));

    $ujian = $this->u->find($id_ujian);
    if (!$ujian) {
      return redirect()->back()->with('error', 'Ujian tidak ditemukan.');
    }

    $waktu_mulai_sekarang = date('Y-m-d H:i:s');
    $waktu_selesai_jadwal = $ujian['tanggal_ujian'] . ' ' . $ujian['jam_selesai'];

    if (strtotime($waktu_mulai_sekarang) > strtotime($waktu_selesai_jadwal)) {
      session()->setFlashdata('error', 'Waktu ujian telah habis, silakan login kembali.');

      session()->remove([
        'id_user',
        'email',
        'nama',
        'foto',
        'role',
        'id_siswa',
        'id_kelas',
        'id_ujian',
        'status_login'
      ]);

      return redirect()->to('siswa');
    }

    $soal = $this->s->where('id_ujian', $id_ujian)->findAll();

    $cek_nilai = $this->n->where(['id_siswa' => $id_siswa, 'id_ujian' => $id_ujian])->first();
    if ($cek_nilai) {
      session()->setFlashdata('error', 'Ujian sudah selesai, silakan login kembali.');
      session()->remove([
        'id_user',
        'email',
        'nama',
        'foto',
        'role',
        'id_siswa',
        'id_kelas',
        'id_ujian',
        'status_login'
      ]);

      return redirect()->to('siswa');
    }

    $cek_progress = $this->js->where(['id_siswa' => $id_siswa, 'id_ujian' => $id_ujian])->first();

    if (!$cek_progress) {
      foreach ($soal as $s) {
        $this->js->insert([
          'id_siswa'      => $id_siswa,
          'id_soal'       => $s['id_soal'],
          'id_ujian'      => $id_ujian,
          'waktu_mulai'   => $waktu_mulai_sekarang,
          'waktu_selesai' => $waktu_selesai_jadwal,
          'status'        => 'mulai',
          'waktu_kirim'   => null
        ]);
      }
    }

    if ($ujian['acak_soal'] == 1) {
      shuffle($soal);
    }

    $pilihan = [];
    if ($ujian['tipe_ujian'] != 'esai') {
      $pilihan_raw = $this->pj->whereIn('id_soal', array_column($soal, 'id_soal'))->findAll();

      foreach ($pilihan_raw as $p) {
        $pilihan[$p['id_soal']][] = $p;
      }

      if ($ujian['acak_jawaban'] == 1) {
        foreach ($pilihan as $id_soal => &$sub_pilihan) {
          shuffle($sub_pilihan);
        }
        unset($sub_pilihan);
      }
    }

    $list_jawaban = $this->js->where(['id_siswa' => $id_siswa, 'id_ujian' => $id_ujian])->findAll();

    $jawaban_user = [];
    foreach ($list_jawaban as $j) {
      $detail_pg = null;
      $detail_esai = null;

      if ($ujian['tipe_ujian'] == 'pg' || $ujian['tipe_ujian'] == 'campuran') {
        $detail_pg = $this->jpg->where('id_jawaban', $j['id_jawaban'])->first();
      }

      if ($ujian['tipe_ujian'] == 'esai' || $ujian['tipe_ujian'] == 'campuran') {
        $detail_esai = $this->jes->where('id_jawaban', $j['id_jawaban'])->first();
      }

      $jawaban_user[$j['id_soal']] = [
        'id_jawaban'   => $j['id_jawaban'],
        'id_pilihan'   => $detail_pg ? $detail_pg['id_pilihan_jawaban'] : null,
        'jawaban_teks' => $detail_esai ? $detail_esai['jawaban_teks'] : null,
      ];
    }

    $mapTahap = [
      'uh'      => 'Ulangan Harian',
      'uts'     => 'Ujian Tengah Semester',
      'uas'     => 'Ujian Akhir Semester',
      'tryout'  => 'Tryout'
    ];

    $tahap_ujian = $mapTahap[$ujian['tahap_ujian']] ?? 'Tidak diketahui';

    $data = [
      'title'         => 'Ujian: ' . $ujian['judul'],
      'judul'         => $ujian['judul'],
      'ujian'         => $ujian,
      'tahap_ujian'    => $tahap_ujian,
      'tipe_ujian'    => $ujian['tipe_ujian'],
      'soal'          => $soal,
      'pilihan'       => $pilihan,
      'jawaban_user'  => $jawaban_user,
      'waktu_selesai' => $waktu_selesai_jadwal
    ];


    if (isMobile()) {
      return view('mobile/siswa/ujian', $data);
    } else {
      return view('desktop/siswa/ujian', $data);
    }
  }

  public function simpan_jawaban_pg()
  {
    $id_jawaban = dec($this->request->getPost('id_jawaban'));
    $id_pilihan = dec($this->request->getPost('id_pilihan'));

    $data_pg = [
      'id_jawaban'          => $id_jawaban,
      'id_pilihan_jawaban'  => $id_pilihan
    ];
    $simpan = $this->jpg->replace($data_pg);

    if ($simpan) {
      $this->js->update($id_jawaban, [
        'waktu_kirim' => date('Y-m-d H:i:s')
      ]);

      return $this->response->setJSON(['status' => true]);
    }

    return $this->response->setJSON(['status' => false]);
  }

  public function simpan_jawaban_esai()
  {
    $id_jawaban = dec($this->request->getPost('id_jawaban'));
    $teks_jawaban = $this->request->getPost('jawaban');

    if (!$id_jawaban) {
      return $this->response->setJSON(['status' => false]);
    }

    $data_esai = [
      'id_jawaban'   => $id_jawaban,
      'jawaban_teks' => $teks_jawaban
    ];

    $simpan = $this->jes->replace($data_esai);

    if ($simpan) {
      $this->js->update($id_jawaban, [
        'waktu_kirim' => date('Y-m-d H:i:s')
      ]);

      return $this->response->setJSON(['status' => true]);
    }

    return $this->response->setJSON(['status' => false]);
  }

  public function submit_ujian()
  {
    $id_ujian = dec($this->request->getPost('id_ujian'));
    $id_siswa = dec(session()->get('id_siswa'));
    $tipe_ujian = $this->request->getPost('tipe_ujian');

    $list_soal = $this->s->where('id_ujian', $id_ujian)->findAll();
    $list_jawaban = $this->js->where([
      'id_siswa' => $id_siswa,
      'id_ujian' => $id_ujian
    ])->findAll();

    $map_jawaban = [];
    foreach ($list_jawaban as $j) {
      $map_jawaban[$j['id_soal']] = $j;
    }

    $total_skor_pg = 0;
    $total_skor_aes = 0;

    if (empty($list_jawaban)) {
      $data_nilai = [
        'id_siswa'    => $id_siswa,
        'id_ujian'    => $id_ujian,
        'nilai_pg'    => 0,
        'nilai_aes'   => 0,
        'nilai_final' => 0,
      ];

      $cek_nilai = $this->n->where([
        'id_siswa' => $id_siswa,
        'id_ujian' => $id_ujian
      ])->get()->getRow();

      if ($cek_nilai) {
        $this->n->set($data_nilai)
          ->where('id_nilai', $cek_nilai->id_nilai)
          ->update();
      } else {
        $this->n->insert($data_nilai);
      }

      $this->js->where([
        'id_siswa' => $id_siswa,
        'id_ujian' => $id_ujian
      ])->set(['status' => 'selesai'])->update();

      return $this->response->setJSON([
        'status' => true,
        'url' => base_url('siswa/ujian/preview-nilai?q=' . enc($id_ujian))
      ]);
    }

    foreach ($list_soal as $soal) {
      $jawaban = $map_jawaban[$soal['id_soal']] ?? null;

      if ($jawaban) {
        if ($soal['tipe_soal'] == 'pg') {
          $detail_pg = $this->jpg->where('id_jawaban', $jawaban['id_jawaban'])->first();
          $kunci = $this->pj->where([
            'id_soal' => $soal['id_soal'],
            'is_benar' => 1
          ])->first();

          if ($detail_pg && $kunci && $detail_pg['id_pilihan_jawaban'] == $kunci['id_pilihan_jawaban']) {
            $total_skor_pg += $soal['bobot'];
          }
        } else {
          $detail_esai = $this->jes->where('id_jawaban', $jawaban['id_jawaban'])->first();

          if (
            $detail_esai &&
            !empty($soal['rubrik']) &&
            !empty($detail_esai['jawaban_teks'])
          ) {

            $skor_kemiripan = $this->hitung_aes_indobert(
              $soal['pertanyaan'],
              $soal['rubrik'],
              $detail_esai['jawaban_teks']
            );

            $skor_maksimal_aes = 10;

            $rasio = $skor_kemiripan / $skor_maksimal_aes;

            $skor_final_esai = round(min($rasio * $soal['bobot'], $soal['bobot']), 2);

            $total_skor_aes += $skor_final_esai;

            $this->aes->replace([
              'id_jawaban' => $jawaban['id_jawaban'],
              'skor_aes'   => $skor_final_esai,
            ]);
          }
        }
      }
    }

    $data_nilai = [
      'id_siswa' => $id_siswa,
      'id_ujian' => $id_ujian,
    ];

    if ($tipe_ujian == 'pg') {
      $data_nilai['nilai_pg'] = $total_skor_pg;
      $data_nilai['nilai_final'] = $total_skor_pg;
      $data_nilai['status_validasi'] = 'otomatis';
    } elseif ($tipe_ujian == 'esai') {
      $data_nilai['nilai_aes'] = $total_skor_aes;
      $data_nilai['nilai_final'] = $total_skor_aes;
      $data_nilai['status_validasi'] = 'belum';
    } else {
      $data_nilai['nilai_pg'] = $total_skor_pg;
      $data_nilai['nilai_aes'] = $total_skor_aes;
      $data_nilai['nilai_final'] = $total_skor_pg + $total_skor_aes;
      $data_nilai['status_validasi'] = 'belum';
    }

    $cek_nilai = $this->n->where([
      'id_siswa' => $id_siswa,
      'id_ujian' => $id_ujian
    ])->get()->getRow();

    if ($cek_nilai) {
      $this->n->set($data_nilai)
        ->where('id_nilai', $cek_nilai->id_nilai)
        ->update();
    } else {
      $this->n->insert($data_nilai);
    }

    $this->js->where([
      'id_siswa' => $id_siswa,
      'id_ujian' => $id_ujian
    ])->set(['status' => 'selesai'])->update();

    return $this->response->setJSON([
      'status' => true,
      'url' => base_url('siswa/ujian/preview-nilai?q=' . enc($id_ujian))
    ]);
  }

  private function hitung_aes_indobert($pertanyaan, $kunci_jawaban, $jawaban_siswa)
  {
    $url = "http://127.0.0.1:8000/predict";

    $data = [
      'soal'          => $pertanyaan,
      'jawaban_kunci' => $kunci_jawaban,
      'jawaban_siswa' => $jawaban_siswa
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) {
      log_message('error', 'AES API Gagal. HTTP Code: ' . $httpCode);
      return 0;
    }

    $result = json_decode($response, true);

    return $result['skor_final'] ?? 0;
  }

  public function preview_nilai()
  {
    $id_ujian = dec($this->r->getGet('q'));
    $id_siswa = dec(session()->get('id_siswa'));

    $ujian = $this->u->find($id_ujian);
    if (!$ujian) {
      return redirect()->back()->with('error', 'Ujian tidak ditemukan.');
    }

    $n = $this->n->where(['id_siswa' => $id_siswa, 'id_ujian' => $id_ujian])->first();

    $data = [
      'title'           => 'Preview Nilai',
      'tampilkan_nilai' => (int)$ujian['tampilkan_nilai'],
      'nilai'           => null
    ];

    if ($ujian['tampilkan_nilai'] == 1 && $n) {
      $data['nilai'] = $n['nilai_final'];
    }

    if (isMobile()) {
      return view('mobile/siswa/preview_nilai', $data);
    } else {
      return view('desktop/siswa/preview_nilai', $data);
    }
  }
}
