<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MKelas;
use App\Models\MSiswa;
use App\Models\MUser;

class DataSiswa extends BaseController
{
  protected $r;
  protected $v;
  protected $s;
  protected $k;
  protected $u;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->s = new MSiswa();
    $this->u = new MUser();
    $this->k = new MKelas();
  }

  public function index()
  {
    $data = [
      'title' => 'Data Siswa',
      'kelas' => $this->k->get()->getResult(),
      'angkatan' => $this->s
        ->select('tahun_masuk')
        ->groupBy('tahun_masuk')
        ->orderBy('tahun_masuk', 'DESC')
        ->get()
        ->getResult()
    ];
    if (isMobile()) {
      return view('mobile/admin/data_siswa', $data);
    } else {
      return view('desktop/admin/data_siswa', $data);
    }
  }

  function list_data()
  {

    if ($this->r->getMethod(true) == 'POST') {
      $lists = $this->s->getDatatables();
      $data = [];
      $no = $this->r->getPost("start");
      foreach ($lists as $p) {

        $btn = '
                <div class="btn-group btn-group-sm">
                    <a class="btn btn-red-table "  href="javascript:void(0)" onClick="delete_data(' . "'" . enc($p->id_siswa) . "'" . ')">
                        <i class="bx bx-trash"></i>
                    </a>
                    <a class="btn btn-yellow-table"  href="javascript:void(0)" onClick="edit_data(' . "'" . enc($p->id_siswa) . "'" . ')">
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

        $k = $this->k->where('id_kelas', $p->id_kelas)->get()->getRow();

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = '<img src="' . base_url($foto) . '">';
        $row[] = '
        <div class="table-dalam w-100">
          <table>
            <tbody>
              <tr><td>Nama</td><td>:</td><td>' . $p->nama . '</td></tr>
              <tr><td width="10%">Username</td><td>:</td><td>' . dec($p->username) . '</td></tr>
              <tr><td>Email</td><td>:</td><td>' . $p->email . '</td></tr>
            </tbody>
          </table>
        </div>';
        $row[] = $k->nama_kelas;
        $row[] = $p->tahun_masuk;
        $row[] = $status;
        $row[] = $btn;
        $data[] = $row;
      }
      $output = [
        "draw" => $this->r->getPost('draw'),
        "recordsTotal" => $this->s->countAll(),
        "recordsFiltered" => $this->s->countFiltered(),
        "data" => $data
      ];
      echo json_encode($output);
    }
  }

  function save()
  {
    $validasi = [
      'foto' => 'uploaded[foto]|is_image[foto]|max_size[foto,2048]',
      'nama' => 'required',
      'username' => 'required',
      'email' => 'required',
      'password' => 'required',
      'id_kelas' => 'required',
      'tahun_masuk' => 'required',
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
        'username' => enc($this->r->getPost('username')),
        'password' => enc($this->r->getPost('password')),
        'role' => 3,
      ]);

      $this->s->insert([
        'id_user' => $user_id,
        'id_kelas' => dec($this->r->getPost('id_kelas')),
        'tahun_masuk' => $this->r->getPost('tahun_masuk'),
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
      'nama' => 'required',
      'username' => 'required',
      'email' => 'required',
      'password' => 'required',
      'id_kelas' => 'required',
      'tahun_masuk' => 'required',
      'status' => 'required',
    ];

    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();

    if ($isV) {
      $siswa = $this->s->find($id);
      $user = $this->u->find($siswa['id_user']);

      $data_user = [
        'nama' => $this->r->getPost('nama'),
        'email' => $this->r->getPost('email'),
        'username' => enc($this->r->getPost('username')),
        'password' => enc($this->r->getPost('password')),
        'role' => 3,
      ];

      $data_siswa = [
        'id_kelas' => dec($this->r->getPost('id_kelas')),
        'tahun_masuk' => $this->r->getPost('tahun_masuk'),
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

      $this->u->update($siswa['id_user'], $data_user);
      $this->s->update($id, $data_siswa);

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

    $k = $this->s
      ->join('user u', 'u.id_user = siswa.id_user')
      ->where('siswa.id_siswa', dec($id))
      ->get()
      ->getRow();

    $data = [
      'nama' => $k->nama,
      'username' => dec($k->username),
      'password' => dec($k->password),
      'email' => $k->email,
      'id_kelas' => enc($k->id_kelas),
      'tahun_masuk' => $k->tahun_masuk,
      'status' => $k->status,
      'foto' => $k->foto,
    ];

    echo json_encode($data);
  }

  function delete()
  {
    $id = $this->request->getPost('q');
    $id = dec($id);
    $siswa = $this->s->find($id);

    if ($siswa) {
      $user = $this->u->find($siswa['id_user']);
      if ($user && !empty($user['foto']) && file_exists(FCPATH . $user['foto'])) {
        unlink(FCPATH . $user['foto']);
      }

      $this->u->delete($siswa['id_user']);
      $this->s->delete($id);
      $this->s->reset_id();

      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }
}
