<?php
include 'dbkoneksi.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : NULL;

$query = "SELECT kd_jenis_transaksi, fg_pengganti, nomor_faktur, 
                 tanggal_faktur, npwp_penjual, nama_penjual
          FROM faktur_pajak
          WHERE id = $id";


$query2 = "SELECT nama, harga_satuan, jumlah_barang, harga_total, 
                  harga_diskon, harga_dpp, harga_ppn, tarif_ppnbm, harga_ppnbm
           FROM faktur_pajak_detail
           WHERE faktur_pajak_id = $id";

$result = mysqli_query($conn, $query);
if (!$result) {
    echo json_encode(array('error' => 'Query error: ' . mysqli_error($conn)));
    exit;
}
$data = array();
$data['detailTransaksi'] = array();

if ($row = mysqli_fetch_assoc($result)) {
    $data['kdJenisTransaksi'] = $row['kd_jenis_transaksi'];
    $data['fgPengganti'] = $row['fg_pengganti'];
    $data['nomorFaktur'] = $row['nomor_faktur'];
    $data['tanggalFaktur'] = $row['tanggal_faktur'];
    $data['npwpPenjual'] = $row['npwp_penjual'];
    $data['namaPenjual'] = $row['nama_penjual'];
}

$result2 = mysqli_query($conn, $query2);
if (!$result2) {
    echo json_encode(array('error' => 'Query error: ' . mysqli_error($conn)));
    exit;
}


while ($row2 = mysqli_fetch_assoc($result2)) {
    $data['detailTransaksi'][] = array(
        'nama' => $row2['nama'],
        'hargaSatuan' => $row2['harga_satuan'],
        'jumlahBarang' => $row2['jumlah_barang'],
        'hargaTotal' => $row2['harga_total'],
        'diskon' => $row2['harga_diskon'],
        'dpp' => $row2['harga_dpp'],
        'ppn' => $row2['harga_ppn'],
        'tarifPpnbm' => $row2['tarif_ppnbm'],
        'ppnbm' => $row2['harga_ppnbm']
    );
}
echo json_encode($data);
?>
