<?php

namespace App\Models;

use CodeIgniter\Model;

class MGuruMapel extends Model
{
  protected $table            = 'guru_mapel';
  protected $primaryKey       = 'id_guru_mapel';
  protected $allowedFields = [
    'id_guru_mapel',
    'id_guru',
    'id_mata_pelajaran',
    'id_kelas',
    'id_tahun_ajaran',
  ];

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $column_search = ['id_guru_mapel'];
  protected $column_order = ['id_guru_mapel'];
  protected $order = ['id_guru_mapel' => 'DESC'];
  protected $request;
  protected $db;
  protected $dt;

  public function __construct()
  {
    parent::__construct();
    $this->db = db_connect();
    $db = $this->db->table($this->table . ' a');
    $this->dt = $db;
  }

  private function getDatatablesQuery()
  {
    $this->dt->join('user b', 'a.id_user = b.id_user');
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
    $order = $this->order;
    $this->dt->orderBy(key($order), $order[key($order)]);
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
