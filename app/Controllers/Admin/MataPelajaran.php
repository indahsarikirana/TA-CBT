<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MMataPelajaran;

class MataPelajaran extends BaseController
{
  protected $r;
  protected $v;
  protected $s;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->s = new MMataPelajaran();
  }

  public function index()
  {
    $data = [
      'title' => 'Mata Pelajaran',
    ];
    if (isMobile()) {
      return view('mobile/admin/mata_pelajaran', $data);
    } else {
      return view('desktop/admin/mata_pelajaran', $data);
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
                    <a class="btn btn-red-table "  href="javascript:void(0)" onClick="delete_data(' . "'" . enc($p->id_mata_pelajaran) . "'" . ')">
                        <i class="bx bx-trash"></i>
                    </a>
                    <a class="btn btn-yellow-table"  href="javascript:void(0)" onClick="edit_data(' . "'" . enc($p->id_mata_pelajaran) . "'" . ')">
                        <i class="bx bxs-edit"></i></a>
                </div>
                ';

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = ucwords($p->nama_mapel);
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
      'nama_mapel' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $data = [
        'nama_mapel' => $this->r->getPost('nama_mapel'),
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
      'nama_mapel' => 'required',
    ];
    $this->v->setRules($validasi);
    $isV = $this->v->withRequest($this->r)->run();
    if ($isV) {
      $this->s->update(dec($id), [
        'nama_mapel' => $this->r->getPost('nama_mapel'),
      ]);
      echo json_encode(['status' => TRUE]);
    } else {
      echo json_encode(['status' => FALSE]);
    }
  }

  function edit()
  {
    $id = $this->request->getPost('q');
    $k = $this->s->where('id_mata_pelajaran', dec($id))->get()->getRow();
    $data = [
      'nama_mapel' => $k->nama_mapel,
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
