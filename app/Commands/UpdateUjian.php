<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class UpdateUjian extends BaseCommand
{
  protected $group       = 'Custom';
  protected $name        = 'ujian:update-status';
  protected $description = 'Update status ujian otomatis berdasarkan rentang hari.';

  public function run(array $params)
  {
    $db = \Config\Database::connect();

    // Ambil tanggal dan waktu saat ini secara realtime
    $currentDate = date('Y-m-d');
    $currentTime = date('H:i:s');

    CLI::write("Memulai otomatisasi status ujian... [" . $currentDate . " " . $currentTime . "]", 'yellow');

    $db->query("
        UPDATE ujian 
        SET status = 'aktif' 
        WHERE status = 'draft' 
        AND tanggal_ujian = '$currentDate'
        AND '$currentTime' >= jam_mulai
        AND '$currentTime' < jam_selesai
    ");
    $aktifRows = $db->affectedRows();

    $db->query("
        UPDATE ujian 
        SET status = 'selesai' 
        WHERE status = 'aktif' 
        AND (
            tanggal_ujian < '$currentDate' 
            OR (tanggal_ujian = '$currentDate' AND '$currentTime' >= jam_selesai)
        )
    ");
    $selesaiRows = $db->affectedRows();

    $totalTerdampak = $aktifRows + $selesaiRows;
    CLI::write("Selesai! Total ujian diperbarui: " . $totalTerdampak, 'green');
  }
}
