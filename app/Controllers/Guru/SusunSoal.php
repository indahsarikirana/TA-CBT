<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\MGuruMapel;
use App\Models\MKelasUjian;
use App\Models\MPilihanJawaban;
use App\Models\MSoal;
use App\Models\MUjian;

class SusunSoal extends BaseController
{
  protected $r;
  protected $v;
  protected $u;
  protected $ku;
  protected $gm;
  protected $s;
  protected $pj;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->u = new MUjian();
    $this->ku = new MKelasUjian();
    $this->gm = new MGuruMapel();
    $this->s = new MSoal();
    $this->pj = new MPilihanJawaban();
  }

  public function index()
  {
    $id_guru = dec(session()->get('id_guru'));

    $ujian_draft = $this->u->select('ujian.id_ujian, ujian.judul')
      ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->where('guru_mapel.id_guru', $id_guru)
      ->where('ujian.status', 'draft')
      ->groupBy('ujian.id_ujian')
      ->get()
      ->getResult();

    $data = [
      'title' => 'Susun Soal Ujian',
      'ujian' => $ujian_draft
    ];

    if (isMobile()) {
      return view('mobile/guru/susun_soal', $data);
    } else {
      return view('desktop/guru/susun_soal', $data);
    }
  }

  public function list_data()
  {
    $id_ujian = dec($this->request->getPost('q'));

    $ujian = $this->u->where('id_ujian', $id_ujian)->get()->getRow();

    $jml_soal = $this->s
      ->where('id_ujian', $id_ujian)
      ->countAllResults();


    $total_bobot = $this->s
      ->selectSum('bobot')
      ->where('id_ujian', $id_ujian)
      ->first()['bobot'] ?? 0;

    $durasi = $this->u
      ->where('id_ujian', $id_ujian)
      ->first()['durasi'] ?? 0;

    $tipe_ujian = $ujian->tipe_ujian;

    $data = [
      'status'      => true,
      'tipe_ujian'  => $tipe_ujian,
      'total_bobot' => $total_bobot,
      'durasi'      => $durasi
    ];

    if ($ujian->tipe_ujian == 'pg') {
      if ($jml_soal == 0) {
        $jml_soal = 1;
      }
      $data['jml_soal'] =  $jml_soal;
      $data['html'] = $this->render_list_pg($id_ujian);
    } else if ($ujian->tipe_ujian == 'esai') {
      if ($jml_soal == 0) {
        $jml_soal = 1;
      }
      $data['jml_soal'] =  $jml_soal;
      $data['html'] = $this->render_list_esai($id_ujian);
    } else {
      if ($jml_soal == 0) {
        $jml_soal = 2;
      }
      $data['jml_soal'] =  $jml_soal;
      $arr_html =  $this->render_list_campuran($id_ujian);
      $data['html_pg'] = $arr_html[0];
      $data['html_esai'] = $arr_html[1];
    }

    return $this->response->setJSON($data);
  }

  function render_list_pg($id_ujian)
  {
    $list_soal = $this->s
      ->where('id_ujian', $id_ujian)
      ->where('tipe_soal', 'pg')
      ->get()->getResult();

    $html = '';
    $no = 1;

    $col_class = isMobile() ? 'col-md-12' : 'col-md-6';
    foreach ($list_soal as $s) {
      $pilihan = $this->pj
        ->where('id_soal', $s->id_soal)
        ->orderBy('label', 'ASC')
        ->get()->getResult();

      $kunci = '';
      foreach ($pilihan as $p) {
        if ($p->is_benar == 1) {
          $kunci = strtoupper($p->label);
          break;
        }
      }

      $html .= '
        <div class="content-soal mb-3 item-soal">
          <input type="hidden" name="id_soal[]" value="' . enc($s->id_soal) . '">

          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal PG #<span class="no-urut">' . $no . '</span></h3>
            </div>

            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="number" class="form-control" name="bobot[]" value="' . $s->bobot . '">
              </div>

              <div class="btn-group">
                <button type="button" class="btn btn-red-table btn-hapus-soal">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal[]">' . $s->pertanyaan . '</textarea>
            </div>

            <div class="row">';

      $kiri = ['A', 'B'];
      $kanan = ['C', 'D'];

      $html .= '<div class="' . $col_class . '">';
      foreach ($pilihan as $p) {
        if (in_array(strtoupper($p->label), $kiri)) {
          $class = ($p->is_benar == 1) ? 'btn-pilihan-hijau' : 'btn-pilihan-abu';

          $html .= '
            <div class="isi-jawaban">
              <button type="button" class="btn ' . $class . ' btn-pilihan" data-label="' . strtoupper($p->label) . '">' . strtoupper($p->label) . '</button>
              <input type="text" class="form-control" name="pilihan_' . strtolower($p->label) . '[]" value="' . $p->isi_jawaban . '">
            </div>';
        }
      }
      $html .= '</div>';

      $html .= '<div class="' . $col_class . '">';
      foreach ($pilihan as $p) {
        if (in_array(strtoupper($p->label), $kanan)) {
          $class = ($p->is_benar == 1) ? 'btn-pilihan-hijau' : 'btn-pilihan-abu';

          $html .= '
            <div class="isi-jawaban">
              <button type="button" class="btn ' . $class . ' btn-pilihan" data-label="' . strtoupper($p->label) . '">' . strtoupper($p->label) . '</button>
              <input type="text" class="form-control" name="pilihan_' . strtolower($p->label) . '[]" value="' . $p->isi_jawaban . '">
            </div>';
        }
      }
      $html .= '</div>';

      $html .= '
            </div>
          </div>

          <div class="footer-susun-soal">
            <div class="isi-kunci-jawaban">
              <label>Kunci Jawaban</label>
              <select class="form-control select-kunci" name="kunci_jawaban[]">
                <option value="">Pilih</option>
                <option value="A" ' . ($kunci == 'A' ? 'selected' : '') . '>A</option>
                <option value="B" ' . ($kunci == 'B' ? 'selected' : '') . '>B</option>
                <option value="C" ' . ($kunci == 'C' ? 'selected' : '') . '>C</option>
                <option value="D" ' . ($kunci == 'D' ? 'selected' : '') . '>D</option>
              </select>
            </div>
          </div>
        </div>';

      $no++;
    }

    if (empty($list_soal)) {
      $html = '
        <div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal PG #<span class="no-urut">1</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="number" class="form-control" name="bobot[]">
              </div>
              <div class="btn-group">
                <button type="button" class="btn btn-red-table btn-hapus-soal">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal[]"></textarea>
            </div>
            <div class="row">
                  <div class="' . $col_class . '">
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="A">A</button>
                      <input type="text" class="form-control" name="pilihan_a[]">
                    </div>
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="B">B</button>
                      <input type="text" class="form-control" name="pilihan_b[]">
                    </div>
                  </div>
                  <div class="' . $col_class . '">
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="C">C</button>
                      <input type="text" class="form-control" name="pilihan_c[]">
                    </div>
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="D">D</button>
                      <input type="text" class="form-control" name="pilihan_d[]">
                    </div>
                  </div>
                </div>
          <div class="footer-susun-soal">
            <div class="isi-kunci-jawaban">
              <label>Kunci Jawaban</label>
              <select class="form-control select-kunci" name="kunci_jawaban[]">
                <option value="">Pilih</option>
                <option value="A">A</option> 
                <option value="B">B</option> 
                <option value="C">C</option> 
                <option value="D">D</option>
              </select>
            </div>
          </div>

        </div>';
    }

    return $html;
  }

  function render_list_esai($id_ujian)
  {
    $list_soal = $this->s
      ->where('id_ujian', $id_ujian)
      ->where('tipe_soal', 'esai')
      ->get()->getResult();

    $html = '';
    $no = 1;

    foreach ($list_soal as $s) {
      $html .= '
      <div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal Esai #<span class="no-urut">' . $no . '</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="text" class="form-control" name="bobot[]" value="' . $s->bobot . '">
              </div>
              <div class="btn-group">
                 <button type="button" class="btn btn-red-table btn-hapus-soal">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal[]">' . $s->pertanyaan . '</textarea>
            </div>
            <div class="isi-jawaban-esai">
              <label>Kunci Jawaban / Rubrik Penilaian</label>
              <textarea class="form-control" name="text_rubrik[]">' . $s->rubrik . '</textarea>
            </div>
          </div>
        </div>
     ';

      $no++;
    }

    if (empty($list_soal)) {
      $html = '
        <div class="content-soal mb-3 item-soal">
            <div class="header-susun-soal">
              <div class="left-header">
                <h3>Soal Esai #<span class="no-urut">1</span></h3>
              </div>
              <div class="right-header">
                <div class="isi-bobot">
                  <label>Bobot:</label>
                  <input type="text" class="form-control" name="bobot[]">
                </div>
                <div class="btn-group">
                   <button type="button" class="btn btn-red-table btn-hapus-soal">
                  <i class="bx bx-trash"></i>
                </button>
                </div>
              </div>
            </div>
            <div class="body-susun-soal">
              <div class="isi-soal">
                <label>Pertanyaan</label>
                <textarea class="form-control" name="text_soal[]"></textarea>
              </div>
              <div class="isi-jawaban-esai">
                <label>Kunci Jawaban / Rubrik Penilaian</label>
                <textarea class="form-control" name="text_rubrik[]"></textarea>
              </div>
            </div>
          </div>
          ';
    }

    return $html;
  }

  function render_list_campuran($id_ujian)
  {
    $list_soal_pg = $this->s
      ->where('id_ujian', $id_ujian)
      ->where('tipe_soal', 'pg')
      ->get()->getResult();

    $html_pg = '';
    $no_pg = 1;
    $col_class = isMobile() ? 'col-md-12' : 'col-md-6';

    foreach ($list_soal_pg as $s) {
      $pilihan = $this->pj
        ->where('id_soal', $s->id_soal)
        ->orderBy('label', 'ASC')
        ->get()->getResult();

      $kunci = '';
      foreach ($pilihan as $p) {
        if ($p->is_benar == 1) {
          $kunci = strtoupper($p->label);
          break;
        }
      }

      $html_pg .= '
          <div class="content-soal mb-3 item-soal">
            <div class="header-susun-soal">
              <div class="left-header">
                <h3>Soal PG #<span class="no-urut">' . $no_pg . '</span></h3>
              </div>

              <div class="right-header">
                <div class="isi-bobot">
                  <label>Bobot:</label>
                  <input type="number" class="form-control" name="bobot_pg[]" value="' . $s->bobot . '">
                </div>

                <div class="btn-group">
                  <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                  <i class="bx bx-trash"></i>
                </button>
                </div>
              </div>
            </div>

            <div class="body-susun-soal">
              <div class="isi-soal">
                <label>Pertanyaan</label>
                <textarea class="form-control" name="text_soal_pg[]">' . $s->pertanyaan . '</textarea>
              </div>

              <div class="row">';

      $kiri = ['A', 'B'];
      $kanan = ['C', 'D'];

      $html_pg .= '<div class="' . $col_class . '">';
      foreach ($pilihan as $p) {
        if (in_array(strtoupper($p->label), $kiri)) {
          $class = ($p->is_benar == 1) ? 'btn-pilihan-hijau' : 'btn-pilihan-abu';

          $html_pg .= '
              <div class="isi-jawaban">
                <button type="button" class="btn ' . $class . ' btn-pilihan" data-label="' . strtoupper($p->label) . '">' . strtoupper($p->label) . '</button>
                <input type="text" class="form-control" name="pilihan_' . strtolower($p->label) . '_pg[]" value="' . $p->isi_jawaban . '">
              </div>';
        }
      }
      $html_pg .= '</div>';

      $html_pg .= '<div class="' . $col_class . '">';
      foreach ($pilihan as $p) {
        if (in_array(strtoupper($p->label), $kanan)) {
          $class = ($p->is_benar == 1) ? 'btn-pilihan-hijau' : 'btn-pilihan-abu';

          $html_pg .= '
              <div class="isi-jawaban">
                <button type="button" class="btn ' . $class . ' btn-pilihan" data-label="' . strtoupper($p->label) . '">' . strtoupper($p->label) . '</button>
                <input type="text" class="form-control" name="pilihan_' . strtolower($p->label) . '_pg[]" value="' . $p->isi_jawaban . '">
              </div>';
        }
      }
      $html_pg .= '</div>';

      $html_pg .= '
              </div>
            </div>

            <div class="footer-susun-soal">
              <div class="isi-kunci-jawaban">
                <label>Kunci Jawaban</label>
                <select class="form-control select-kunci" name="kunci_jawaban_pg[]">
                  <option value="">Pilih</option>
                  <option value="A" ' . ($kunci == 'A' ? 'selected' : '') . '>A</option>
                  <option value="B" ' . ($kunci == 'B' ? 'selected' : '') . '>B</option>
                  <option value="C" ' . ($kunci == 'C' ? 'selected' : '') . '>C</option>
                  <option value="D" ' . ($kunci == 'D' ? 'selected' : '') . '>D</option>
                </select>
              </div>
            </div>
          </div>';

      $no_pg++;
    }

    if (empty($list_soal_pg)) {
      $html_pg = '
        <div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal PG #<span class="no-urut">1</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="number" class="form-control" name="bobot_pg[]">
              </div>
              <div class="btn-group">
                <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal_pg[]"></textarea>
            </div>
            <div class="row">
                  <div class="' . $col_class . '">
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="A">A</button>
                      <input type="text" class="form-control" name="pilihan_a_pg[]">
                    </div>
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="B">B</button>
                      <input type="text" class="form-control" name="pilihan_b_pg[]">
                    </div>
                  </div>
                  <div class="' . $col_class . '">
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="C">C</button>
                      <input type="text" class="form-control" name="pilihan_c_pg[]">
                    </div>
                    <div class="isi-jawaban">
                      <button type="button" class="btn btn-pilihan-abu btn-pilihan" data-label="D">D</button>
                      <input type="text" class="form-control" name="pilihan_d_pg[]">
                    </div>
                  </div>
                </div>
          <div class="footer-susun-soal">
            <div class="isi-kunci-jawaban">
              <label>Kunci Jawaban</label>
              <select class="form-control select-kunci" name="kunci_jawaban_pg[]">
                <option value="">Pilih</option>
                <option value="A">A</option> 
                <option value="B">B</option> 
                <option value="C">C</option> 
                <option value="D">D</option>
              </select>
            </div>
          </div>

        </div>';
    }

    $list_soal_esai = $this->s
      ->where('id_ujian', $id_ujian)
      ->where('tipe_soal', 'esai')
      ->get()->getResult();

    $html_esai = '';
    $no_esai = 1;

    foreach ($list_soal_esai as $s) {
      $html_esai .= '
      <div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal Esai #<span class="no-urut">' . $no_esai . '</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="text" class="form-control" name="bobot_esai[]" value="' . $s->bobot . '">
              </div>
              <div class="btn-group">
               <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal_esai[]">' . $s->pertanyaan . '</textarea>
            </div>
            <div class="isi-jawaban-esai">
              <label>Kunci Jawaban / Rubrik Penilaian</label>
              <textarea class="form-control" name="text_rubrik_esai[]">' . $s->rubrik . '</textarea>
            </div>
          </div>
        </div>
     ';

      $no_esai++;
    }

    if (empty($list_soal_esai)) {
      $html_esai = '
        <div class="content-soal mb-3 item-soal">
          <div class="header-susun-soal">
            <div class="left-header">
              <h3>Soal Esai #<span class="no-urut">1</span></h3>
            </div>
            <div class="right-header">
              <div class="isi-bobot">
                <label>Bobot:</label>
                <input type="text" class="form-control" name="bobot_esai[]">
              </div>
              <div class="btn-group">
                 <button type="button" class="btn btn-red-table btn-hapus-soal-campuran">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="body-susun-soal">
            <div class="isi-soal">
              <label>Pertanyaan</label>
              <textarea class="form-control" name="text_soal_esai[]"></textarea>
            </div>
            <div class="isi-jawaban-esai">
              <label>Kunci Jawaban / Rubrik Penilaian</label>
              <textarea class="form-control" name="text_rubrik_esai[]"></textarea>
            </div>
          </div>
        </div>
        ';
    }

    return [$html_pg, $html_esai];
  }

  public function save()
  {
    $tipe_ujian = $this->r->getPost('tipe_ujian');
    if ($tipe_ujian == 'pg') {
      $data =  $this->save_pg();
    } else if ($tipe_ujian == 'esai') {
      $data =  $this->save_esai();
    } else {
      $data =  $this->save_campuran();
    }
    return $this->response->setJSON([
      'status' => $data[0],
      'message' => $data[1]
    ]);
  }

  function save_pg()
  {
    $validasi = [
      'id_ujian'        => 'required',
      'bobot.*'         => 'required',
      'text_soal.*'     => 'required',
      'pilihan_a.*'     => 'required',
      'pilihan_b.*'     => 'required',
      'pilihan_c.*'     => 'required',
      'pilihan_d.*'     => 'required',
      'kunci_jawaban.*' => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if (!$isV) {
      return [
        false,
        'Mohon lengkapi semua kolom'
      ];
    }

    $id_ujian = dec($this->r->getPost('id_ujian'));

    $bobots = $this->r->getPost('bobot');
    $soals  = $this->r->getPost('text_soal');
    $kuncis = $this->r->getPost('kunci_jawaban');

    $pa = $this->r->getPost('pilihan_a');
    $pb = $this->r->getPost('pilihan_b');
    $pc = $this->r->getPost('pilihan_c');
    $pd = $this->r->getPost('pilihan_d');


    $this->pj->whereIn('id_soal', function ($builder) use ($id_ujian) {
      $builder->select('id_soal')
        ->from('soal')
        ->where('id_ujian', $id_ujian);
    })->delete();

    $this->pj->reset_id();

    $this->s->where('id_ujian', $id_ujian)->delete();

    $this->s->reset_id();

    foreach ($soals as $i => $val) {

      $dataSoal = [
        'id_ujian'      => $id_ujian,
        'pertanyaan'    => $soals[$i],
        'bobot'         => $bobots[$i],
        'tipe_soal'     => 'pg',
        'kunci_jawaban' => strtoupper($kuncis[$i]),
      ];

      $this->s->insert($dataSoal);
      $id_s = $this->s->insertID();

      $labels = [
        'A' => $pa[$i],
        'B' => $pb[$i],
        'C' => $pc[$i],
        'D' => $pd[$i]
      ];

      foreach ($labels as $label => $isi) {
        $this->pj->insert([
          'id_soal'     => $id_s,
          'label'       => $label,
          'isi_jawaban' => $isi,
          'is_benar'    => (strtoupper($kuncis[$i]) == $label) ? 1 : 0
        ]);
      }
    }

    return [
      true,
      'Soal berhasil disimpan'
    ];
  }

  function save_esai()
  {
    $validasi = [
      'id_ujian'        => 'required',
      'bobot.*'         => 'required',
      'text_soal.*'     => 'required',
      'text_rubrik.*'     => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if (!$isV) {
      return [
        false,
        'Mohon lengkapi semua kolom'
      ];
    }

    $id_ujian = dec($this->r->getPost('id_ujian'));

    $bobots = $this->r->getPost('bobot');
    $soals  = $this->r->getPost('text_soal');
    $rubriks = $this->r->getPost('text_rubrik');

    $this->s->where('id_ujian', $id_ujian)->delete();

    $this->s->reset_id();

    foreach ($soals as $i => $val) {

      $dataSoal = [
        'id_ujian'      => $id_ujian,
        'pertanyaan'    => $soals[$i],
        'bobot'         => $bobots[$i],
        'rubrik'        => $rubriks[$i],
        'tipe_soal'     => 'esai',
      ];

      $this->s->insert($dataSoal);
    }

    return [
      true,
      'Soal berhasil disimpan'
    ];
  }

  function save_campuran()
  {
    $validasi = [
      'id_ujian'        => 'required',
      'bobot_pg.*'         => 'required',
      'text_soal_pg.*'     => 'required',
      'pilihan_a_pg.*'     => 'required',
      'pilihan_b_pg.*'     => 'required',
      'pilihan_c_pg.*'     => 'required',
      'pilihan_d_pg.*'     => 'required',
      'kunci_jawaban_pg.*' => 'required',
      'bobot_esai.*'         => 'required',
      'text_soal_esai.*'     => 'required',
      'text_rubrik_esai.*'     => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if (!$isV) {
      return [
        false,
        'Mohon lengkapi semua kolom'
      ];
    }
    $id_ujian = dec($this->r->getPost('id_ujian'));

    // PG
    $bobots_pg = $this->r->getPost('bobot_pg');
    $soals_pg  = $this->r->getPost('text_soal_pg');
    $kuncis_pg = $this->r->getPost('kunci_jawaban_pg');

    $pa = $this->r->getPost('pilihan_a_pg');
    $pb = $this->r->getPost('pilihan_b_pg');
    $pc = $this->r->getPost('pilihan_c_pg');
    $pd = $this->r->getPost('pilihan_d_pg');


    $this->pj->whereIn('id_soal', function ($builder) use ($id_ujian) {
      $builder->select('id_soal')
        ->from('soal')
        ->where('id_ujian', $id_ujian);
    })->delete();

    $this->pj->reset_id();

    $this->s->where('id_ujian', $id_ujian)->delete();

    $this->s->reset_id();

    foreach ($soals_pg as $i => $val) {

      $dataSoal = [
        'id_ujian'      => $id_ujian,
        'pertanyaan'    => $soals_pg[$i],
        'bobot'         => $bobots_pg[$i],
        'tipe_soal'     => 'pg',
        'kunci_jawaban' => strtoupper($kuncis_pg[$i]),
      ];

      $this->s->insert($dataSoal);
      $id_s = $this->s->insertID();

      $labels = [
        'A' => $pa[$i],
        'B' => $pb[$i],
        'C' => $pc[$i],
        'D' => $pd[$i]
      ];

      foreach ($labels as $label => $isi) {
        $this->pj->insert([
          'id_soal'     => $id_s,
          'label'       => $label,
          'isi_jawaban' => $isi,
          'is_benar'    => (strtoupper($kuncis_pg[$i]) == $label) ? 1 : 0
        ]);
      }
    }

    // Esai
    $bobots_esai = $this->r->getPost('bobot_esai');
    $soals_esai  = $this->r->getPost('text_soal_esai');
    $rubriks_esai = $this->r->getPost('text_rubrik_esai');

    foreach ($soals_esai as $i => $val) {

      $dataSoal = [
        'id_ujian'      => $id_ujian,
        'pertanyaan'    => $soals_esai[$i],
        'bobot'         => $bobots_esai[$i],
        'rubrik'        => $rubriks_esai[$i],
        'tipe_soal'     => 'esai',
      ];

      $this->s->insert($dataSoal);
    }

    return [
      true,
      'Soal berhasil disimpan'
    ];
  }
}
