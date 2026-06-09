<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\MGuruMapel;
use App\Models\MUjian;

class Dashboard extends BaseController
{
    protected $r;
    protected $v;
    protected $gm;
    protected $u;

    public function __construct()
    {
        $this->r = service('request');
        $this->v = \Config\Services::validation();
        $this->gm = new MGuruMapel();
        $this->u = new MUjian();
    }

    public function index()
    {
        $id_guru = dec(session()->get('id_guru'));

        $ujianTersedia = $this->u
            ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
            ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
            ->where('guru_mapel.id_guru', $id_guru)
            ->where('ujian.status', 'aktif')
            ->groupBy('ujian.id_ujian')
            ->get()->getNumRows();

        $ujianDraft = $this->u
            ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
            ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
            ->where('guru_mapel.id_guru', $id_guru)
            ->where('ujian.status', 'draft')
            ->groupBy('ujian.id_ujian')
            ->get()->getNumRows();

        $ujianSelesai = $this->u
            ->join('kelas_ujian', 'kelas_ujian.id_ujian = ujian.id_ujian')
            ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
            ->where('guru_mapel.id_guru', $id_guru)
            ->where('ujian.status', 'selesai')
            ->groupBy('ujian.id_ujian')
            ->get()->getNumRows();

        $totalKelasDiampu = $this->gm
            ->where('id_guru', $id_guru)
            ->groupBy('id_kelas')
            ->countAllResults();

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
            ->where('guru_mapel.id_guru', $id_guru)
            ->groupBy('ujian.id_ujian')
            ->orderBy('ujian.created_at', 'DESC')
            ->limit(5)
            ->get()->getResult();

        $kelasMapel = $this->gm
            ->select('kelas.nama_kelas, mata_pelajaran.nama_mapel')
            ->join('kelas', 'kelas.id_kelas = guru_mapel.id_kelas')
            ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
            ->where('guru_mapel.id_guru', $id_guru)
            ->get()->getResult();

        $data = [
            'title'         => 'Dashboard Guru',
            'ujianTersedia' => $ujianTersedia,
            'ujianDraft'    => $ujianDraft,
            'ujianSelesai'  => $ujianSelesai,
            'kelasDiampu'   => $totalKelasDiampu,
            'daftarUjian'   => $daftarUjian,
            'kelasMapel'    => $kelasMapel
        ];

        if (isMobile()) {
            return view('mobile/guru/dashboard', $data);
        } else {
            return view('desktop/guru/dashboard', $data);
        }
    }
}
