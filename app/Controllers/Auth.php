<?php

namespace App\Controllers;

use App\Models\MGuru;
use App\Models\MSiswa;
use App\Models\MUser;

class Auth extends BaseController
{
  protected $r;
  protected $v;
  protected $m;
  protected $g;
  protected $s;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->m = new MUser();
    $this->g = new MGuru();
    $this->s = new MSiswa();
  }

  public function login()
  {
    $data = [
      'title' => 'Login'
    ];
    if (isMobile()) {
      return view('mobile/login_mobile', $data);
    } else {
      return view('desktop/login', $data);
    }
  }

  public function do_login()
  {
    $this->v->setRules([
      'username' => 'required',
      'password' => 'required'
    ]);

    if (!$this->v->withRequest($this->r)->run()) {
      return $this->response->setJSON([
        'status' => false,
        'pesan' => 'Username atau Password tidak boleh kosong!',
        'judul' => 'GAGAL LOGIN',
      ]);
    }

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $this->m->where('username', enc($username))->get()->getRow();

    if ($user && enc($password) == $user->password) {

      if (!in_array($user->role, [1, 2])) {
        return $this->response->setJSON([
          'status' => false,
          'pesan' => 'Akses login tidak tersedia untuk akun ini!',
          'judul' => 'GAGAL LOGIN',
        ]);
      }

      $sessionData = [
        'id_user' => enc($user->id_user),
        'email' => $user->email,
        'nama' => $user->nama,
        'foto' => $user->foto,
        'role' => enc($user->role),
        'status_login' => true,
      ];

      if ($user->role == 1) {
        $url = 'admin/dashboard';
      } elseif ($user->role == 2) {
        $url = 'guru/dashboard';

        $g = $this->g->where('id_user', $user->id_user)->get()->getRow();
        if ($g) {
          $sessionData['id_guru'] = enc($g->id_guru);
        }
      }

      session()->set($sessionData);

      return $this->response->setJSON([
        'status' => true,
        'url' => $url
      ]);
    }

    return $this->response->setJSON([
      'status' => false,
      'pesan' => 'Username atau Password salah',
      'judul' => 'GAGAL LOGIN',
    ]);
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to(base_url('login'));
  }
}
