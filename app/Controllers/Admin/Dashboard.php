<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MGuru;
use App\Models\MKelas;
use App\Models\MMataPelajaran;
use App\Models\MSiswa;
use App\Models\MUjian;

class Dashboard extends BaseController
{
    protected $r;
    protected $v;
    protected $s;
    protected $g;
    protected $k;
    protected $m;
    protected $u;

    public function __construct()
    {
        $this->r = service('request');
        $this->v = \Config\Services::validation();
        $this->s = new MSiswa();
        $this->g = new MGuru();
        $this->k = new MKelas();
        $this->m = new MMataPelajaran();
        $this->u = new MUjian();
    }

    public function index()
    {
        $totalSiswa = $this->s->countAllResults();
        $totalGuru  = $this->g->countAllResults();
        $totalKelas = $this->k->countAllResults();
        $totalMapel = $this->m->countAllResults();

        $daftarUjian = $this->u
            ->select('
            ujian.*, 
            mata_pelajaran.nama_mapel, 
            GROUP_CONCAT(kelas.nama_kelas SEPARATOR ", ") as nama_kelas
        ')
            ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
            ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
            ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
            ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
            ->where('ujian.status', 'aktif')
            ->groupBy('ujian.id_ujian')
            ->limit(5)
            ->get()->getResult();

        $daftarKelas = $this->k
            ->select('kelas.nama_kelas, jurusan.nama_jurusan, COUNT(siswa.id_siswa) as jumlah_siswa')
            ->join('jurusan', 'jurusan.id_jurusan = kelas.id_jurusan', 'left')
            ->join('siswa', 'siswa.id_kelas = kelas.id_kelas', 'left')
            ->groupBy('kelas.id_kelas')
            ->limit(5)
            ->get()->getResult();

        $data = [
            'title'        => 'Dashboard',
            'totalSiswa'   => $totalSiswa,
            'totalGuru'    => $totalGuru,
            'totalKelas'   => $totalKelas,
            'totalMapel'   => $totalMapel,
            'daftarUjian'  => $daftarUjian,
            'daftarKelas'  => $daftarKelas
        ];

        if (isMobile()) {
            return view('mobile/admin/dashboard', $data);
        } else {
            return view('desktop/admin/dashboard', $data);
        }
    }
}
