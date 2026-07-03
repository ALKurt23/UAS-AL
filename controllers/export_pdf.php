<?php

require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../models/Book.php";

use Dompdf\Dompdf;

$book = new Book();
$data = $book->getAllBooks();

$html = '
<h2 style="text-align:center;">Laporan Data Buku Perpustakaan</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr style="background:#eeeeee;">
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
</tr>';

$no = 1;

while($row = $data->fetch_assoc()){

$html .= '
<tr>
    <td>'.$no++.'</td>
    <td>'.$row['judul'].'</td>
    <td>'.$row['penulis'].'</td>
    <td>'.$row['penerbit'].'</td>
    <td>'.$row['tahun'].'</td>
</tr>';

}

$html .= "</table>";

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Laporan_Buku.pdf",["Attachment"=>true]);

?>