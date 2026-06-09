<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MTahunAjaran;

class TahunAjaran extends BaseController
{
  protected $r;
  protected $v;
  protected $s;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->s = new MTahunAjaran();
  }

  public function index()
  {
    $data = [
      'title' => 'Tahun Ajaran',
    ];
    if (isMobile()) {
      return view('mobile/admin/tahun_ajaran', $data);
    } else {
      return view('desktop/admin/tahun_ajaran', $data);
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
                    <a class="btn btn-red-table "  href="javascript:void(0)" onClick="delete_data(' . "'" . enc($p->id_tahun_ajaran) . "'" . ')">
                        <i class="bx bx-trash"></i>
                    </a>
                    <a class="btn btn-yellow-table"  href="javascript:void(0)" onClick="edit_data(' . "'" . enc($p->id_tahun_ajaran) . "'" . ')">
                        <i class="bx bxs-edit"></i></a>
                </div>
                ';

        if ($p->status == 'aktif') {
          $status = '<span class="badge-status-ajaran aktif">Aktif</span>';
        } else {
          $status = '<span class="badge-status-ajaran nonaktif">Tidak Aktif</span>';
        }
        $no++;
        $row = [];
        $row[] = $no;
        $row[] = $p->tahun_mulai . ' / ' . $p->tahun_selesai;
        $row[] = ucfirst($p->semester);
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
      'tahun_mulai' => 'required',
      'tahun_selesai' => 'required',
      'semester' => 'required',
      'status' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $status = $this->r->getPost('status');

      if ($status === 'aktif') {
        $this->s->where('status', 'aktif')->set(['status' => 'nonaktif'])->update();
      }

      $data = [
        'tahun_mulai' => $this->r->getPost('tahun_mulai'),
        'tahun_selesai' => $this->r->getPost('tahun_selesai'),
        'semester' => $this->r->getPost('semester'),
        'status' => $this->r->getPost('status'),
      ];
      $this->s->insert($data);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function update()
  {
    $id = $this->request->getGet('q');
    $validasi = [
      'tahun_mulai' => 'required',
      'tahun_selesai' => 'required',
      'semester' => 'required',
      'status' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $status = $this->r->getPost('status');

      if ($status === 'aktif') {
        $this->s->where('status', 'aktif')->set(['status' => 'nonaktif'])->update();
      }

      $this->s->update(dec($id), [
        'tahun_mulai' => $this->r->getPost('tahun_mulai'),
        'tahun_selesai' => $this->r->getPost('tahun_selesai'),
        'semester' => $this->r->getPost('semester'),
        'status' => $this->r->getPost('status'),
      ]);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function edit()
  {
    $id = $this->request->getPost('q');
    $k = $this->s->where('id_tahun_ajaran', dec($id))->get()->getRow();
    $data = [
      'tahun_mulai' => $k->tahun_mulai,
      'tahun_selesai' => $k->tahun_selesai,
      'semester' => $k->semester,
      'status' => $k->status,
    ];
    echo json_encode($data);
  }

  function delete()
  {
    $id = $this->request->getPost('q');
    $this->s->delete(dec($id));
    $this->s->reset_id();
    echo json_encode(['status' => TRUE]);
  }
}
