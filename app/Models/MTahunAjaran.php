<?php

namespace App\Models;

use CodeIgniter\Model;

class MTahunAjaran extends Model
{
  protected $table            = 'tahun_ajaran';
  protected $primaryKey       = 'id_tahun_ajaran';
  protected $allowedFields = [
    'id_tahun_ajaran',
    'tahun_mulai',
    'tahun_selesai',
    'semester',
    'status',
  ];

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $column_search = ['tahun_mulai', 'tahun_selesai'];
  protected $column_order = ['id_tahun_ajaran'];
  protected $order = ['id_tahun_ajaran' => 'DESC'];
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
