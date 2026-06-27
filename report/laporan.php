<?php

require_once "../models/barang.php";
require_once "../dompdf/autoload.inc.php";

use Dompdf\Dompdf;

$barang = new Barang();
$data = $barang->tampil();

$html = '
<h2 style="text-align:center;">LAPORAN DATA BARANG</h2>

<table border="1" cellspacing="0" cellpadding="8" width="100%">

<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Kategori</th>
</tr>
';

$no = 1;

while($row = $data->fetch_assoc()){

$html .= '

<tr>
    <td>'.$no++.'</td>
    <td>'.$row['nama_barang'].'</td>
    <td>Rp '.number_format($row['harga'],0,",",".").'</td>
    <td>'.$row['stok'].'</td>
    <td>'.$row['nama_kategori'].'</td>
</tr>

';

}

$html .= '

</table>

<br>

<p>Tanggal Cetak : '.date("d-m-Y").'</p>

';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("laporan_barang.pdf", array("Attachment"=>false));

?>