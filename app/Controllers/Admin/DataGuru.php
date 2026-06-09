<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MGuru;
use App\Models\MGuruMapel;
use App\Models\MKelas;
use App\Models\MKelasMapel;
use App\Models\MMataPelajaran;
use App\Models\MTahunAjaran;
use App\Models\MUser;

class DataGuru extends BaseController
{
  protected $r;
  protected $v;
  protected $u;
  protected $g;
  protected $gm;
  protected $m;
  protected $k;
  protected $km;
  protected $t;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->u = new MUser();
    $this->g = new MGuru();
    $this->gm = new MGuruMapel();
    $this->m = new MMataPelajaran();
    $this->k = new MKelas();
    $this->km = new MKelasMapel();
    $this->t = new MTahunAjaran();
  }

  public function index()
  {
    $data = [
      'title' => 'Data Guru',
      'mapel' => $this->m->get()->getResult(),
      'tahun_ajaran' => $this->t->get()->getResult(),
    ];
    if (isMobile()) {
      return view('mobile/admin/data_guru', $data);
    } else {
      return view('desktop/admin/data_guru', $data);
    }
  }

  function list_data()
  {

    if ($this->r->getMethod(true) == 'POST') {
      $id_tahun_ajaran = dec($this->r->getPost('tahun_ajaran'));
      $lists = $this->g->getDatatables();
      $data = [];
      $no = $this->r->getPost("start");
      foreach ($lists as $p) {

        $btn = '
                <div class="btn-group btn-group-sm">
                    <a class="btn btn-red-table "  href="javascript:void(0)" onClick="delete_data(' . "'" . enc($p->id_guru) . "'" . ')">
                        <i class="bx bx-trash"></i>
                    </a>
                    <a class="btn btn-yellow-table"  href="javascript:void(0)" onClick="edit_data(' . "'" . enc($p->id_guru) . "'" . ')">
                        <i class="bx bxs-edit"></i></a>
                </div>
                ';

        if ($p->status == 'aktif') {
          $status = '<span class="badge-status-ajaran aktif">Aktif</span>';
        } else {
          $status = '<span class="badge-status-ajaran nonaktif">Tidak Aktif</span>';
        }


        $foto = (!empty($p->foto) && file_exists(FCPATH . $p->foto))
          ? $p->foto
          : 'assets/img/photo-empty.png';

        $mapel = $this->gm->select('guru_mapel.*, mata_pelajaran.nama_mapel, kelas.nama_kelas')
          ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
          ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
          ->where('id_guru', $p->id_guru)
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
                    <td class="text-center">' . $m->nama_kelas . '</td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a class="btn btn-red-table" href="javascript:void(0)" onClick="delete_guru_mapel(' . "'" . enc($m->id_guru_mapel) . "'" . ')">
                                <i class="bx bx-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
        }

        if (empty($mapel)) {
          $html_mapel = '<tr><td colspan="4" class="text-center">Belum ada mapel</td></tr>';
        }


        $no++;
        $row = [];
        $row[] = $no;
        $row[] = '<img src="' . base_url($foto) . '">';
        $row[] = '
        <div class="table-dalam w-100">
          <table>
            <tbody>
              <tr><td width="10%">NIP</td><td>:</td><td>' . $p->nip . '</td></tr>
              <tr><td>Nama</td><td>:</td><td>' . $p->nama . '</td></tr>
              <tr><td>Email</td><td>:</td><td>' . $p->email . '</td></tr>
            </tbody>
          </table>
        </div>';
        $row[] = '<div class="table-dalam-v2">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Mata Pelajaran</th>
                          <th>Kelas</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                            ' . $html_mapel . '
                      </tbody>
                    </table>
                    <div class="button-table-dalam-v2">
                      <a href="javascript:void(0)" class="btn-tambah-table-dalam-v2" onClick="tambah_guru_mapel(' . "'" . enc($p->id_guru) . "'" . ')">
                        <i class="bx bx-plus"></i>
                      </a>
                    </div>
                  </div>';
        $row[] = $status;
        $row[] = $btn;
        $data[] = $row;
      }
      $output = [
        "draw" => $this->r->getPost('draw'),
        "recordsTotal" => $this->g->countAll(),
        "recordsFiltered" => $this->g->countFiltered(),
        "data" => $data
      ];
      echo json_encode($output);
    }
  }

  function save()
  {
    $validasi = [
      'foto' => 'uploaded[foto]|is_image[foto]|max_size[foto,2048]',
      'nip' => 'required',
      'nama' => 'required',
      'email' => 'required',
      'status' => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if ($isV) {

      $file = $this->r->getFile('foto');
      $namaFile = $file->getRandomName();

      $file->move('upload/user', $namaFile);

      $path = 'upload/user/' . $namaFile;

      $user_id = $this->u->insert([
        'foto' => $path,
        'nama' => $this->r->getPost('nama'),
        'email' => $this->r->getPost('email'),
        'username' => enc($this->r->getPost('nip')),
        'password' => enc($this->r->getPost('nip')),
        'role' => 2,
      ]);

      $this->g->insert([
        'id_user' => $user_id,
        'nip' => $this->r->getPost('nip'),
        'status' => $this->r->getPost('status'),
      ]);

      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode([
        'status' => FALSE,
        'error' => $this->v->getErrors()
      ]);
    }
  }

  function update()
  {
    $id = $this->request->getGet('q');
    $id = dec($id);

    $validasi = [
      'foto' => 'if_exist|is_image[foto]|max_size[foto,2048]',
      'nip' => 'required',
      'nama' => 'required',
      'email' => 'required',
      'status' => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if ($isV) {
      $guru = $this->g->find($id);
      $user = $this->u->find($guru['id_user']);

      $data_user = [
        'nama' => $this->r->getPost('nama'),
        'email' => $this->r->getPost('email'),
        'username' => enc($this->r->getPost('nip')),
        'password' => enc($this->r->getPost('nip')),
        'role' => 2,
      ];

      $data_guru = [
        'nip' => $this->r->getPost('nip'),
        'status' => $this->r->getPost('status'),
      ];

      $file = $this->r->getFile('foto');

      if ($file && $file->isValid() && !$file->hasMoved()) {

        if (!empty($user['foto']) && file_exists(FCPATH . $user['foto'])) {
          unlink(FCPATH . $user['foto']);
        }

        $namaFile = $file->getRandomName();
        $file->move('upload/user', $namaFile);

        $data_user['foto'] = 'upload/user/' . $namaFile;
      }

      $this->u->update($guru['id_user'], $data_user);
      $this->g->update($id, $data_guru);

      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode([
        'status' => FALSE,
        'error' => $this->v->getErrors()
      ]);
    }
  }

  function edit()
  {
    $id = $this->request->getPost('q');

    $k = $this->g
      ->join('user u', 'u.id_user = guru.id_user')
      ->where('guru.id_guru', dec($id))
      ->get()
      ->getRow();

    $data = [
      'nip' => $k->nip,
      'nama' => $k->nama,
      'email' => $k->email,
      'status' => $k->status,
      'foto' => $k->foto,
    ];

    echo json_encode($data);
  }

  function delete()
  {
    $id = $this->request->getPost('q');
    $id = dec($id);
    $guru = $this->g->find($id);

    if ($guru) {
      $user = $this->u->find($guru['id_user']);
      if ($user && !empty($user['foto']) && file_exists(FCPATH . $user['foto'])) {
        unlink(FCPATH . $user['foto']);
      }

      $this->gm->where('id_guru', $id)->delete();

      $this->u->delete($guru['id_user']);
      $this->g->delete($id);
      $this->g->reset_id();

      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function get_kelas()
  {
    $id_mapel = dec($this->request->getPost('q'));

    $kelas_terpakai = $this->gm->select('id_kelas')->get()->getResultArray();
    $id_kelas_terpakai = array_column($kelas_terpakai, 'id_kelas');

    $query = $this->km
      ->select('kelas_mapel.id_kelas, kelas.nama_kelas')
      ->join('kelas', 'kelas.id_kelas = kelas_mapel.id_kelas')
      ->where('kelas_mapel.id_mata_pelajaran', $id_mapel);

    if (!empty($id_kelas_terpakai)) {
      $query->whereNotIn('kelas_mapel.id_kelas', $id_kelas_terpakai);
    }

    $ujian = $query->get()->getResult();

    foreach ($ujian as $key => $value) {
      $ujian[$key]->id_kelas = enc($value->id_kelas);
    }

    return $this->response->setJSON($ujian);
  }
  function save_guru_mapel()
  {
    $validasi = [
      'id_guru' => 'required',
      'id_mata_pelajaran' => 'required',
      'id_kelas' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $t = $this->t->where('status', 'aktif')->get()->getRow();

      $data = [
        'id_guru' => dec($this->r->getPost('id_guru')),
        'id_mata_pelajaran' => dec($this->r->getPost('id_mata_pelajaran')),
        'id_kelas' => dec($this->r->getPost('id_kelas')),
        'id_tahun_ajaran' => $t->id_tahun_ajaran,
      ];
      $this->gm->insert($data);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function delete_guru_mapel()
  {
    $id = $this->request->getPost('q');
    $this->gm->delete(dec($id));
    $this->gm->reset_id();
    echo json_encode(['status' => TRUE]);
  }
}
