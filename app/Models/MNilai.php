<?php

namespace App\Models;

use CodeIgniter\Model;

class MNilai extends Model
{
  protected $table            = 'nilai';
  protected $primaryKey       = 'id_nilai';
  protected $allowedFields = [
    'id_nilai',
    'id_ujian',
    'id_siswa',
    'nilai_pg',
    'nilai_aes',
    'nilai_final',
    'catatan',
    'status_validasi'
  ];

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $column_search = ['a.judul', 'a.nilai_final', 'b.tipe_ujian'];
  protected $column_order = ['id_nilai'];
  protected $order = ['id_nilai' => 'DESC'];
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

  public function getDatatablesbyGuru($id_guru, $id_ujian)
  {
    $this->getDatatablesQuery();

    if ($_POST['length'] != -1) {
      $this->dt->limit($_POST['length'], $_POST['start']);
    }

    $query = $this->dt
      ->select('a.*,u.tipe_ujian')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'g.id_guru' => $id_guru,
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai')
      ->get();

    return $query->getResult();
  }

  public function countFilteredbyGuru($id_guru, $id_ujian)
  {
    $this->getDatatablesQuery();

    return $this->dt->select('a.*')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'g.id_guru' => $id_guru,
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai')
      ->countAllResults();
  }

  public function countAllbyGuru($id_guru, $id_ujian)
  {
    $this->dt->select('a.*')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'g.id_guru' => $id_guru,
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai');
    return $this->dt->countAllResults();
  }





  public function getDatatablesbyAdmin($id_ujian)
  {
    $this->getDatatablesQuery();

    if ($_POST['length'] != -1) {
      $this->dt->limit($_POST['length'], $_POST['start']);
    }

    $query = $this->dt
      ->select('a.*,u.tipe_ujian')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai')
      ->get();

    return $query->getResult();
  }

  public function countFilteredbyAdmin($id_ujian)
  {
    $this->getDatatablesQuery();
    return $this->dt->select('a.*')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai')
      ->countAllResults();
  }

  public function countAllbyAdmin($id_ujian)
  {
    $this->dt->select('a.*')
      ->join('ujian u', 'a.id_ujian = u.id_ujian', 'left')
      ->join('kelas_ujian ku', 'ku.id_ujian = u.id_ujian', 'left')
      ->join('guru_mapel g', 'g.id_guru_mapel = ku.id_guru_mapel', 'left')
      ->where([
        'u.id_ujian' => $id_ujian,
      ])
      ->groupBy('a.id_nilai');
    return $this->dt->countAllResults();
  }
}
