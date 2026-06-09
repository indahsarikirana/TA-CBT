<?php
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistem Ujian Online');
$pdf->SetTitle('Laporan Hasil Ujian');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN UJIAN', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(35, 6, 'Kelas', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, $info->nama_kelas, 0, 1);

$pdf->Cell(35, 6, 'Periode', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, strtoupper($info->tahap_ujian), 0, 1);

$pdf->Cell(35, 6, 'Mata Pelajaran', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(0, 6, $info->nama_mapel, 0, 1);

$pdf->SetLineWidth(0.8);
$pdf->Line(15, $pdf->GetY() + 2, 195, $pdf->GetY() + 2);
$pdf->Ln(10);

// Tabel Data
$pdf->SetLineWidth(0.2);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(15, 8, 'No', 1, 0, 'C');
$pdf->Cell(40, 8, 'NIS', 1, 0, 'C');
$pdf->Cell(75, 8, 'Nama Siswa', 1, 0, 'C');
$pdf->Cell(25, 8, 'Nilai', 1, 0, 'C');
$pdf->Cell(25, 8, 'Keterangan', 1, 1, 'C');

$pdf->SetFont('helvetica', '', 10);
$no = 1;
foreach ($hasil as $row) {
  $keterangan = ($row->nilai_final >= 75) ? 'Tuntas' : 'Tidak Tuntas';

  $pdf->Cell(15, 8, $no++ . '.', 1, 0, 'C');
  $pdf->Cell(90, 8, $row->nama, 1, 0, 'L');
  $pdf->Cell(35, 8, number_format($row->nilai_final, 0), 1, 0, 'C');
  $pdf->Cell(30, 8, $keterangan, 1, 1, 'C');
}

$filename = 'Laporan_Ujian_' . str_replace(' ', '_', $info->nama_kelas) . '.pdf';
$pdf->Output($filename, 'I');
exit();
