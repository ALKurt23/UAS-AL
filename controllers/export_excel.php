<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../models/Book.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$book = new Book();
$data = $book->getAllBooks();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Judul');
$sheet->setCellValue('C1', 'Penulis');
$sheet->setCellValue('D1', 'Penerbit');
$sheet->setCellValue('E1', 'Tahun');

$row = 2;
$no = 1;

while ($buku = $data->fetch_assoc()) {

    $sheet->setCellValue('A'.$row, $no++);
    $sheet->setCellValue('B'.$row, $buku['judul']);
    $sheet->setCellValue('C'.$row, $buku['penulis']);
    $sheet->setCellValue('D'.$row, $buku['penerbit']);
    $sheet->setCellValue('E'.$row, $buku['tahun']);

    $row++;
}

$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Laporan_Buku.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;