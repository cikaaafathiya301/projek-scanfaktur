<?php
include 'dbkoneksi.php';

$query = "SELECT id,nomor_faktur,tanggal_faktur, fg_pengganti, kd_jenis_transaksi, npwp_penjual, nama_penjual, status_approval,
status_faktur FROM faktur_pajak";
$result = mysqli_query($conn, $query);

$history = array();
while ($row = mysqli_fetch_assoc($result)) {
    $history[] = $row;
}

echo json_encode($history);
?>
