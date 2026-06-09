<?php

namespace App\Models;

use CodeIgniter\Model;

class MJawabanEsai extends Model
{
  protected $table            = 'jawaban_esai';
  protected $primaryKey       = 'id_jawaban';
  protected $allowedFields = [
    'id_jawaban',
    'jawaban_teks',
  ];

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $column_search = ['a.jawaban_teks', 'c.pertanyaan', 'c.rubrik'];
  protected $column_order = ['a.id_jawaban'];
  protected $order = ['a.id_jawaban' => 'DESC'];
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
    $this->dt
      ->join('jawaban_siswa b', 'b.id_jawaban = a.id_jawaban')
      ->join('soal c', 'c.id_soal = b.id_soal', 'left')
      ->join('penilaian_esai_otomatis d', 'a.id_jawaban = d.id_jawaban')
      ->join(
        'nilai e',
        'e.id_ujian = b.id_ujian AND e.id_siswa = b.id_siswa',
        'left'
      );

    $i = 0;

    foreach ($this->column_search as $item) {
      if (!empty($_POST['search']['value'])) {

        if ($i === 0) {
          $this->dt->groupStart();
          $this->dt->like($item, $_POST['search']['value']);
        } else {
          $this->dt->orLike($item, $_POST['search']['value']);
        }

        if (count($this->column_search) - 1 == $i) {
          $this->dt->groupEnd();
        }
      }
      $i++;
    }

    $order = $this->order;
    $this->dt->orderBy(key($order), $order[key($order)]);
  }

  public function getDatatablesbyDataset()
  {
    $this->getDatatablesQuery();

    if ($_POST['length'] != -1) {
      $this->dt->limit($_POST['length'], $_POST['start']);
    }

    $query = $this->dt
      ->where('c.tipe_soal', 'esai')
      ->whereIn('e.status_validasi', ['disetujui', 'direvisi'])
      ->groupBy('d.id_penilaian')
      ->get();

    return $query->getResult();
  }

  public function countFilteredbyDataset()
  {
    $this->getDatatablesQuery();

    return count(
      $this->dt
        ->where('c.tipe_soal', 'esai')
        ->whereIn('e.status_validasi', ['disetujui', 'direvisi'])
        ->groupBy('d.id_penilaian')
        ->get()
        ->getResult()
    );
  }

  public function countAllbyDataset()
  {
    $this->getDatatablesQuery();

    return count(
      $this->dt
        ->where('c.tipe_soal', 'esai')
        ->whereIn('e.status_validasi', ['disetujui', 'direvisi'])
        ->groupBy('d.id_penilaian')
        ->get()
        ->getResult()
    );
  }

  function reset_id()
  {
    $this->db->query('ALTER TABLE ' . $this->table . ' AUTO_INCREMENT = 1');
  }
}
