<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MGuru;
use App\Models\MGuruMapel;
use App\Models\MJurusan;
use App\Models\MKelas;
use App\Models\MKelasMapel;
use App\Models\MMataPelajaran;
use App\Models\MSiswa;
use App\Models\MTahunAjaran;

class DataKelas extends BaseController
{
  protected $r;
  protected $v;
  protected $k;
  protected $km;
  protected $j;
  protected $g;
  protected $m;
  protected $t;
  protected $s;
  protected $gm;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->k = new MKelas();
    $this->km = new MKelasMapel();
    $this->j = new MJurusan();
    $this->g = new MGuru();
    $this->m = new MMataPelajaran();
    $this->t = new MTahunAjaran();
    $this->s = new MSiswa();
    $this->gm = new MGuruMapel();
  }

  public function index()
  {
    $data = [
      'title' => 'Data Kelas',
      'jurusan' => $this->j->get()->getResult(),
      'mapel' => $this->m->get()->getResult(),
      'tahun_ajaran' => $this->t->get()->getResult()
    ];
    if (isMobile()) {
      return view('mobile/admin/data_kelas', $data);
    } else {
      return view('desktop/admin/data_kelas', $data);
    }
  }

  function list_data()
  {

    if ($this->r->getMethod(true) == 'POST') {
      $id_tahun_ajaran = dec($this->r->getPost('tahun_ajaran'));
      $lists = $this->k->getDatatables();
      $data = [];
      $no = $this->r->getPost("start");
      foreach ($lists as $p) {

        $btn = '
                <div class="btn-group btn-group-sm">
                    <a class="btn btn-red-table "  href="javascript:void(0)" onClick="delete_data(' . "'" . enc($p->id_kelas) . "'" . ')">
                        <i class="bx bx-trash"></i>
                    </a>
                    <a class="btn btn-yellow-table"  href="javascript:void(0)" onClick="edit_data(' . "'" . enc($p->id_kelas) . "'" . ')">
                        <i class="bx bxs-edit"></i></a>
                </div>
                ';

        $wali = $this->g->select('u.nama')
          ->join('user u', 'u.id_user = guru.id_user', 'LEFT')
          ->where('guru.id_guru', $p->id_wali)
          ->get()
          ->getRow();

        $mapel = $this->km->select('kelas_mapel.*, mata_pelajaran.nama_mapel')
          ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = kelas_mapel.id_mata_pelajaran')
          ->where('id_kelas', $p->id_kelas)
          ->where('id_tahun_ajaran', $id_tahun_ajaran)
          ->get()
          ->getResult();

        $html_mapel = '';
        $no_mapel = 1;
        foreach ($mapel as $m) {
          $html_mapel .= '
                <tr>
                    <td class="text-center">' . $no_mapel++ . '</td>
                    <td>' . $m->nama_mapel . '</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a class="btn btn-red-table" href="javascript:void(0)" 
                              onClick="delete_mapel(' . "'" . enc($m->id_kelas_mapel) . "', '" . enc($m->id_kelas) . "'" . ')">
                                <i class="bx bx-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
        }

        if (empty($mapel)) {
          $html_mapel = '<tr><td colspan="3" class="text-center">Belum ada mapel</td></tr>';
        }

        $total_siswa = $this->s->where('id_kelas', $p->id_kelas)->countAllResults();

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = $p->nama_kelas;
        $row[] = ucwords($wali->nama);
        $row[] = $total_siswa;
        $row[] = '<div class="table-dalam-v2">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Mata Pelajaran</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                            ' . $html_mapel . '
                      </tbody>
                    </table>
                    <div class="button-table-dalam-v2">
                      <a href="javascript:void(0)" class="btn-tambah-table-dalam-v2" onClick="tambah_mapel(' . "'" . enc($p->id_kelas) . "'" . ')">
                        <i class="bx bx-plus"></i>
                      </a>
                    </div>
                  </div>';
        $row[] = $btn;
        $data[] = $row;
      }
      $output = [
        "draw" => $this->r->getPost('draw'),
        "recordsTotal" => $this->k->countAll(),
        "recordsFiltered" => $this->k->countFiltered(),
        "data" => $data
      ];
      echo json_encode($output);
    }
  }

  public function get_guru()
  {
    $wali_aktif = $this->k->select('id_wali')
      ->where('id_wali !=', null)
      ->findAll();

    $id_guru_wali = array_column($wali_aktif, 'id_wali');

    $query = $this->g->select('guru.id_guru, guru.id_user, user.nama, guru.nip')
      ->join('user', 'user.id_user = guru.id_user');

    if (!empty($id_guru_wali)) {
      $query->whereNotIn('guru.id_guru', $id_guru_wali);
    }

    $data_guru = $query->findAll();

    foreach ($data_guru as &$g) {
      $g['id_guru'] = enc($g['id_guru']);
      if (isset($g['id_user'])) {
        $g['id_user'] = enc($g['id_user']);
      }
    }

    return $this->response->setJSON($data_guru);
  }

  function save()
  {
    $validasi = [
      'nama_kelas' => 'required',
      'id_jurusan' => 'required',
      'id_wali' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $data = [
        'nama_kelas' => $this->r->getPost('nama_kelas'),
        'id_jurusan' => dec($this->r->getPost('id_jurusan')),
        'id_wali' => dec($this->r->getPost('id_wali')),
      ];
      $this->k->insert($data);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function update()
  {
    $id = $this->request->getGet('q');
    $validasi = [
      'nama_kelas' => 'required',
      'id_jurusan' => 'required',
      'id_wali' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $this->k->update(dec($id), [
        'nama_kelas' => $this->r->getPost('nama_kelas'),
        'id_jurusan' => dec($this->r->getPost('id_jurusan')),
        'id_wali' => dec($this->r->getPost('id_wali')),
      ]);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function edit()
  {
    $id = $this->request->getPost('q');
    $k = $this->k->where('id_kelas', dec($id))->get()->getRow();
    $data = [
      'nama_kelas' => $k->nama_kelas,
      'id_jurusan' => enc($k->id_jurusan),
      'id_wali' => enc($k->id_wali),
    ];
    echo json_encode($data);
  }

  function delete()
  {
    $id = $this->request->getPost('q');
    $this->km->where('id_kelas', dec($id))->delete();
    $this->k->delete(dec($id));
    $this->k->reset_id();
    echo json_encode(['status' => TRUE]);
  }

  function get_mapel()
  {
    $id = dec($this->r->getPost('q'));

    $km = $this->km->where('id_kelas', $id)->findAll();
    $id_mapel_km = array_column($km, 'id_mata_pelajaran');

    $query = $this->m;

    if (!empty($id_mapel_km)) {
      $query = $query->whereNotIn('id_mata_pelajaran', $id_mapel_km);
    }

    $mapel = $query->findAll();

    foreach ($mapel as &$m) {
      $m['id_mata_pelajaran'] = enc($m['id_mata_pelajaran']);
    }

    return $this->response->setJSON($mapel);
  }

  function save_mapel()
  {
    $validasi = [
      'id_kelas' => 'required',
      'id_mata_pelajaran' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $t = $this->t->where('status', 'aktif')->get()->getRow();
      $data = [
        'id_kelas' => dec($this->r->getPost('id_kelas')),
        'id_mata_pelajaran' => dec($this->r->getPost('id_mata_pelajaran')),
        'id_tahun_ajaran' => $t->id_tahun_ajaran,
      ];
      $this->km->insert($data);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function delete_mapel()
  {
    $id_kelas_mapel = dec($this->request->getPost('q'));
    $id_kelas = dec($this->request->getPost('y'));

    $km = $this->km->select('id_mata_pelajaran')
      ->where('id_kelas_mapel', $id_kelas_mapel)
      ->get()
      ->getRow();

    if ($km) {
      $this->gm->where([
        'id_mata_pelajaran' => $km->id_mata_pelajaran,
        'id_kelas' => $id_kelas,
      ])->delete();
    }

    $this->km->delete($id_kelas_mapel);
    $this->km->reset_id();

    echo json_encode(['status' => TRUE]);
  }
}
