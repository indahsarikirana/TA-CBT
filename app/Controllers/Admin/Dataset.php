<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MJawabanEsai;
use App\Models\MKelasUjian;

class Dataset extends BaseController
{
  protected $r;
  protected $v;
  protected $j;
  protected $ku;

  public function __construct()
  {
    $this->r = service('request');
    $this->v = \Config\Services::validation();
    $this->j = new MJawabanEsai();
    $this->ku = new MKelasUjian();
  }

  public function index()
  {
    $jml_dataset = $this->j
      ->join('jawaban_siswa', 'jawaban_siswa.id_jawaban = jawaban_esai.id_jawaban')
      ->join('soal', 'soal.id_soal = jawaban_siswa.id_soal', 'left')
      ->join('penilaian_esai_otomatis', 'jawaban_esai.id_jawaban = penilaian_esai_otomatis.id_jawaban')
      ->join(
        'nilai',
        'nilai.id_ujian = jawaban_siswa.id_ujian AND nilai.id_siswa = jawaban_siswa.id_siswa',
        'left'
      )
      ->where('soal.tipe_soal', 'esai')
      ->whereIn('nilai.status_validasi', ['disetujui', 'direvisi'])
      ->groupBy('penilaian_esai_otomatis.id_penilaian')
      ->findAll();

    $jml_dataset = count($jml_dataset);

    $data = [
      'title' => 'Dataset Penilaian Esai',
      'jml_dataset' => $jml_dataset
    ];
    if (isMobile()) {
      return view('mobile/admin/dataset', $data);
    } else {
      return view('desktop/admin/dataset', $data);
    }
  }

  function list_data()
  {

    if ($this->r->getMethod(true) == 'POST') {
      $lists = $this->j->getDatatablesbyDataset();
      $data = [];
      $no = $this->r->getPost("start");
      foreach ($lists as $p) {
        $nilai_rasio = min(10, round(($p->skor_aes / $p->bobot) * 10, 2));
        $nilai = '<span class="text-green">' . $nilai_rasio . '</span>';

        $no++;
        $row = [];
        $row[] = $no;
        $row[] = $p->pertanyaan;
        $row[] = $p->jawaban_teks;
        $row[] = $p->rubrik;
        $row[] = $nilai;
        $data[] = $row;
      }
      $output = [
        "draw" => $this->r->getPost('draw'),
        "recordsTotal" => $this->j->countAllbyDataset(),
        "recordsFiltered" => $this->j->countFilteredbyDataset(),
        "data" => $data
      ];
      echo json_encode($output);
    }
  }

  public function export_excel()
  {
    $dataset = $this->j
      ->join('jawaban_siswa', 'jawaban_siswa.id_jawaban = jawaban_esai.id_jawaban')
      ->join('soal', 'soal.id_soal = jawaban_siswa.id_soal', 'left')
      ->join('penilaian_esai_otomatis', 'jawaban_esai.id_jawaban = penilaian_esai_otomatis.id_jawaban')
      ->join(
        'nilai',
        'nilai.id_ujian = jawaban_siswa.id_ujian AND nilai.id_siswa = jawaban_siswa.id_siswa',
        'left'
      )
      ->where('soal.tipe_soal', 'esai')
      ->whereIn('nilai.status_validasi', ['disetujui', 'direvisi'])
      ->groupBy('penilaian_esai_otomatis.id_penilaian')
      ->get()
      ->getResult();

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Dataset Evaluasi AES');

    $sheet->setShowGridlines(true);

    $headerStyle = [
      'font' => [
        'name' => 'Calibri',
        'size' => 11,
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
      ],
      'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => ['rgb' => '1B365D'],
      ],
      'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        'wrapText' => true,
      ],
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => ['rgb' => 'CCCCCC'],
        ],
      ],
    ];

    $dataStyle = [
      'font' => ['name' => 'Calibri', 'size' => 10],
      'alignment' => [
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
        'wrapText' => true,
      ],
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => ['rgb' => 'E0E0E0'],
        ],
      ],
    ];

    $zebraFill = [
      'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
      'startColor' => ['rgb' => 'F9FAFC'],
    ];

    $sheet->setCellValue('A1', 'DATASET EVALUASI AUTOMATED ESSAY SCORING (AES)');
    $sheet->getStyle('A1')->getFont()
      ->setName('Calibri')
      ->setSize(14)
      ->setBold(true)
      ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('1B365D'));

    $sheet->getRowDimension(1)->setRowHeight(25);

    $headers = ['No', 'Pertanyaan', 'Jawaban Siswa', 'Rubrik / Kunci', 'Skor'];
    $headerRow = 3;
    $sheet->getRowDimension($headerRow)->setRowHeight(28);

    foreach ($headers as $colIdx => $title) {
      $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
      $sheet->setCellValue($columnLetter . $headerRow, $title);
      $sheet->getStyle($columnLetter . $headerRow)->applyFromArray($headerStyle);
    }

    $currentRow = 4;
    $no = 1;

    foreach ($dataset as $row) {
      $nilai_rasio = min(10, round(($row->skor_aes / $row->bobot) * 10, 2));

      $sheet->getRowDimension($currentRow)->setRowHeight(-1);

      $sheet->setCellValue('A' . $currentRow, $no++);
      $sheet->setCellValue('B' . $currentRow, $row->pertanyaan ?? '-');
      $sheet->setCellValue('C' . $currentRow, $row->jawaban_teks ?? '-');
      $sheet->setCellValue('D' . $currentRow, $row->rubrik ?? '-');
      $sheet->setCellValue('E' . $currentRow, $nilai_rasio ?? 0);

      $sheet->getStyle('A' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('B' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
      $sheet->getStyle('C' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
      $sheet->getStyle('D' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
      $sheet->getStyle('E' . $currentRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

      $sheet->getStyle('E' . $currentRow)
        ->getNumberFormat()
        ->setFormatCode('#,##0');

      $sheet->getStyle('A' . $currentRow . ':E' . $currentRow)
        ->applyFromArray($dataStyle);

      if ($no % 2 == 0) {
        $sheet->getStyle('A' . $currentRow . ':E' . $currentRow)
          ->getFill()
          ->applyFromArray($zebraFill);
      }

      $currentRow++;
    }

    $sheet->getColumnDimension('A')->setWidth(6);
    $sheet->getColumnDimension('B')->setWidth(35);
    $sheet->getColumnDimension('C')->setWidth(45);
    $sheet->getColumnDimension('D')->setWidth(45);
    $sheet->getColumnDimension('E')->setWidth(12);

    $filename = 'Dataset_AES_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
  }

  public function latih_model()
  {
    try {
      $dataset = $this->j
        ->join('jawaban_siswa', 'jawaban_siswa.id_jawaban = jawaban_esai.id_jawaban')
        ->join('soal', 'soal.id_soal = jawaban_siswa.id_soal', 'left')
        ->join('penilaian_esai_otomatis', 'jawaban_esai.id_jawaban = penilaian_esai_otomatis.id_jawaban')
        ->join(
          'nilai',
          'nilai.id_ujian = jawaban_siswa.id_ujian AND nilai.id_siswa = jawaban_siswa.id_siswa',
          'left'
        )
        ->where('soal.tipe_soal', 'esai')
        ->whereIn('nilai.status_validasi', ['disetujui', 'direvisi'])
        ->groupBy('penilaian_esai_otomatis.id_penilaian')
        ->findAll();

      $data_training = [];

      foreach ($dataset as $row) {

        $mapel = $this->ku->join('ujian', 'ujian.id_ujian = kelas_ujian.id_ujian')
          ->join('guru_mapel', 'guru_mapel.id_guru_mapel = kelas_ujian.id_guru_mapel')
          ->join('mata_pelajaran', 'mata_pelajaran.id_mata_pelajaran = guru_mapel.id_mata_pelajaran')
          ->where('kelas_ujian.id_ujian', $row['id_ujian'])
          ->get()
          ->getRow();

        $nama_mapel = $mapel->nama_mata_pelajaran ?? 'Umum';

        $skor = round(($row['skor_aes'] / $row['bobot']) * 10, 2);

        $data_training[] = [
          'soal'          => $row['pertanyaan'],
          'jawaban_kunci' => $row['rubrik'],
          'jawaban_siswa' => $row['jawaban_teks'],
          'skor_label'    => $skor,
          'nama_mapel'    => $nama_mapel
        ];
      }

      $client = \Config\Services::curlrequest();

      $response = $client->post(
        'http://127.0.0.1:8000/retuning/start',
        [
          'json' => [
            'dataset' => $data_training
          ],
          'timeout' => 0
        ]
      );

      $result = json_decode($response->getBody(), true);

      return $this->response->setJSON([
        'status' => true,
        'data'   => $result
      ]);
    } catch (\Exception $e) {

      return $this->response->setJSON([
        'status'  => false,
        'message' => $e->getMessage()
      ]);
    }
  }
}
