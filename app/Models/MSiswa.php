<?php

namespace App\Models;

use CodeIgniter\Model;

class MSiswa extends Model
{
  protected $table            = 'siswa';
  protected $primaryKey       = 'id_siswa';
  protected $allowedFields = [
    'id_siswa',
    'id_user',
    'id_kelas',
    'tahun_masuk',
    'status'
  ];

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $column_search = ['a.id_siswa', 'a.nis', 'b.nama'];
  protected $column_order = ['id_siswa'];
  protected $order = ['id_siswa' => 'DESC'];
  protected $request;
  protected $db;
  protected $dt;
  protected $r;

  public function __construct()
  {
    parent::__construct();
    $this->db = db_connect();
    $db = $this->db->table($this->table . ' a');
    $this->dt = $db;
    $this->r = service('request');
  }

  private function getDatatablesQuery()
  {
    $this->dt->join('user b', 'a.id_user = b.id_user');

    $tahun    = $this->r->getPost('tahun') ?? '-1';
    $id_kelas = $this->r->getPost('id_kelas') ?? '-1';

    if ($tahun != '-1') {
      $this->dt->where('a.tahun_masuk', $tahun);
    }

    if ($id_kelas != '-1') {
      $this->dt->where('a.id_kelas', dec($id_kelas));
    }

    $i = 0;
    foreach ($this->column_search as $item) {
      if ($_POST['search']['value']) {
        if ($i === 0) {
          $this->dt->groupStart();
          $this->dt->like($item, $_POST['search']['value']);
        } else {
          $this->dt->orLike($item, $_POST['search']['value']);
        }
        if (count($this->column_search) - 1 == $i)
          $this->dt->groupEnd();
      }
      $i++;
    }

    if (isset($_POST['order'])) {
      $this->dt->orderBy($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
    } else if (isset($this->order)) {
      $order = $this->order;
      $this->dt->orderBy(key($order), $order[key($order)]);
    }
  }

  public function getDatatables()
  {
    $this->getDatatablesQuery();
    if ($_POST['length'] != -1)
      $this->dt->limit($_POST['length'], $_POST['start']);
    $query = $this->dt->get();
    return $query->getResult();
  }

  public function countFiltered()
  {
    $this->getDatatablesQuery();
    return $this->dt->countAllResults();
  }

  public function countAll()
  {
    $tbl_storage = $this->db->table($this->table);
    return $tbl_storage->countAllResults();
  }
  function reset_id()
  {
    $this->db->query('ALTER TABLE ' . $this->table . ' AUTO_INCREMENT = 1');
  }
}
