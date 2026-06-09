<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\MGuru;
use App\Models\MKelasUjian;
use App\Models\MSiswa;
use App\Models\MUjian;
use App\Models\MUser;

class Auth extends BaseController
{
  protected $r;
  protected $v;
  protected $m;
  protected $g;
  protected $s;
  protected $u;
  protected $ku;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->m = new MUser();
    $this->g = new MGuru();
    $this->s = new MSiswa();
    $this->u = new MUjian();
    $this->ku = new MKelasUjian();
  }

  public function login()
  {
    $data = [
      'title' => 'Login Siswa',
      'ujian' => $this->u->where('status', 'aktif')->get()->getResult()
    ];

    if (isMobile()) {
      return view('mobile/login_siswa_mobile', $data);
    } else {
      return view('desktop/login_siswa', $data);
    }
  }

  public function cek_token()
  {
    $id_ujian = dec($this->r->getPost('q'));

    $ujian = $this->u
      ->where('id_ujian', $id_ujian)
      ->get()
      ->getRow();

    if (!$ujian) {
      return $this->response->setJSON([
        'status' => false,
        'is_token' => false
      ]);
    }

    $is_token = !empty($ujian->token);

    return $this->response->setJSON([
      'status' => true,
      'is_token' => $is_token
    ]);
  }


  public function do_login()
  {
    $this->v->setRules([
      'id_ujian' => 'required',
      'username' => 'required',
      'password' => 'required'
    ]);

    if (!$this->v->withRequest($this->r)->run()) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Semua field wajib diisi!',
        'judul' => 'GAGAL LOGIN',
      ]);
    }

    $id_ujian = dec($this->request->getPost('id_ujian'));
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $token    = $this->request->getPost('token');

    $ujian = $this->u->where('id_ujian', $id_ujian)->get()->getRow();

    if (!$ujian) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Ujian tidak ditemukan!',
        'judul' => 'GAGAL',
      ]);
    }

    $user = $this->m->where('username', enc($username))->get()->getRow();

    if (!$user || enc($password) != $user->password) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Username atau Password salah',
        'judul' => 'GAGAL LOGIN',
      ]);
    }

    if ($user->role != 3) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Akses hanya untuk siswa!',
        'judul' => 'DITOLAK',
      ]);
    }

    if (!empty($ujian->token)) {
      if (!$token || $token != $ujian->token) {
        return $this->response->setJSON([
          'status' => false,
          'pesan' => 'Token tidak valid!',
          'judul' => 'GAGAL',
        ]);
      }
    }

    $s = $this->s->where('id_user', $user->id_user)->get()->getRow();

    if (!$s) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Data siswa tidak ditemukan!',
        'judul' => 'ERROR',
      ]);
    }

    $kelasUjian = $this->ku
      ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
      ->where('kelas_ujian.id_ujian', $id_ujian)
      ->where('guru_mapel.id_kelas', $s->id_kelas)
      ->get()
      ->getRow();

    if (!$kelasUjian) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Kelas Anda tidak terdaftar pada ujian ini!',
        'judul' => 'DITOLAK',
      ]);
    }

    $sessionData = [
      'id_user'      => enc($user->id_user),
      'email'        => $user->email,
      'nama'         => $user->nama,
      'foto'         => $user->foto,
      'role'         => enc($user->role),
      'id_siswa'     => enc($s->id_siswa),
      'id_kelas'     => enc($s->id_kelas),
      'id_ujian'     => enc($id_ujian),
      'status_login' => true,
    ];

    session()->set($sessionData);

    return $this->response->setJSON([
      'status' => true,
      'url' => 'siswa/ujian/kerjakan?q=' . enc($id_ujian)
    ]);
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to(base_url('siswa'));
  }
}
