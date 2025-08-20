<?php
include 'dbkoneksi.php';
$data = file_get_contents("php://input");

$jsonData = json_decode($data);

$url = $jsonData->urlData;

if (empty($url)) {
    echo json_encode(array('error' => 'URL tidak boleh kosong'));
    return;
}

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
));

$response = curl_exec($curl);

curl_close($curl);

if ($response === false) {
    echo json_encode(array('error' => 'Error retrieving XML data: ' . curl_error($curl)));
    return;
}

$xml = simplexml_load_string($response);
if ($xml === false) {
    echo json_encode(array('error' => 'Error parsing XML data, Mohon coba lagi'));
    return;
}

$kdJenisTransaksi = (string)$xml->kdJenisTransaksi;
$fgPengganti = (int)$xml->fgPengganti;
$nomorFaktur = (string)$xml->nomorFaktur;
$tanggalFaktur = DateTime::createFromFormat('d/m/Y', (string)$xml->tanggalFaktur)->format('Y-m-d');
$npwpPenjual = (string)$xml->npwpPenjual;
$namaPenjual = (string)$xml->namaPenjual;
$alamatPenjual = (string)$xml->alamatPenjual;
$npwpLawan = (string)$xml->npwpLawanTransaksi;
$namaLawan = (string)$xml->namaLawanTransaksi;
$alamatLawan = (string)$xml->alamatLawanTransaksi;
$statusApp = (string)$xml->statusApproval;
$statusFak = (string)$xml->statusFaktur;
$referensi = (string)$xml->referensi;
$jumlahDpp = (float)$xml->jumlahDpp;
$jumlahPpn = (float)$xml->jumlahPpn;
$jumlahPpnBm = (float)$xml->jumlahPpnBm;


$queryCheck = "SELECT COUNT(*) AS count FROM faktur_pajak WHERE nomor_faktur = '$nomorFaktur'";
$resultCheck = mysqli_query($conn, $queryCheck);
$row = mysqli_fetch_assoc($resultCheck);

if ($row['count'] == 0) {
    $query = "INSERT INTO faktur_pajak (tgl_input, kd_jenis_transaksi, jum_dpp, jum_ppn, jum_ppnbm, fg_pengganti, nomor_faktur, tanggal_faktur, npwp_penjual, nama_penjual, alamat_penjual, npwp_lawan_transaksi, nama_lawan_transaksi, alamat_lawan_transaksi, status_approval, status_faktur, referensi) 
        VALUES (NOW(), '$kdJenisTransaksi', '$jumlahDpp','$jumlahPpn','$jumlahPpnBm', '$fgPengganti', '$nomorFaktur', '$tanggalFaktur', '$npwpPenjual', '$namaPenjual', '$alamatPenjual', '$npwpLawan', '$namaLawan', '$alamatLawan', '$statusApp', '$statusFak', '$referensi')";
    $result = mysqli_query($conn, $query);

    $ID = mysqli_insert_id($conn);

    foreach ($xml->detailTransaksi as $detail) {
        $nama = (string)$detail->nama;
        $hargaSatuan = (float)$detail->hargaSatuan;
        $jumlahBarang = (int)$detail->jumlahBarang;
        $hargaTotal = (float)$detail->hargaTotal;
        $diskon = (float)$detail->diskon;
        $dpp = (float)$detail->dpp;
        $ppn = (float)$detail->ppn;
        $tarifPpnbm = (float)$detail->tarifPpnbm;
        $ppnbm = (float)$detail->ppnbm;

        $queryDetail = "INSERT INTO faktur_pajak_detail (faktur_pajak_id, nama, harga_satuan, jumlah_barang, harga_total, harga_diskon, harga_dpp, harga_ppn, tarif_ppnbm, harga_ppnbm) 
            VALUES ('$ID', '$nama', '$hargaSatuan', '$jumlahBarang', '$hargaTotal', '$diskon', '$dpp', '$ppn', '$tarifPpnbm', '$ppnbm')";
        mysqli_query($conn, $queryDetail);
    }
}

$data = array(
    'kdJenisTransaksi' => $kdJenisTransaksi,
    'fgPengganti' => $fgPengganti,
    'nomorFaktur' => $nomorFaktur,
    'tanggalFaktur' => $tanggalFaktur,
    'npwpPenjual' => $npwpPenjual,
    'namaPenjual' => $namaPenjual,
    'alamatPenjual' => $alamatPenjual,
    'npwpLawanTransaksi' => $npwpLawan,
    'namaLawanTransaksi' => $namaLawan,
    'alamatLawanTransaksi' => $alamatLawan,
    'jumlahDpp' => (float)$xml->jumlahDpp,
    'jumlahPpn' => (float)$xml->jumlahPpn,
    'jumlahPpnBm' => (float)$xml->jumlahPpnBm,
    'statusApproval' => $statusApp,
    'statusFaktur' => $statusFak,
    'referensi' => $referensi,
    'detailTransaksi' => array()
);

foreach ($xml->detailTransaksi as $detail) {
    $data['detailTransaksi'][] = array(
        'nama' => (string)$detail->nama,
        'hargaSatuan' => (float)$detail->hargaSatuan,
        'jumlahBarang' => (int)$detail->jumlahBarang,
        'hargaTotal' => (float)$detail->hargaTotal,
        'diskon' => (float)$detail->diskon,
        'dpp' => (float)$detail->dpp,
        'ppn' => (float)$detail->ppn,
        'tarifPpnbm' => (float)$detail->tarifPpnbm,
        'ppnbm' => (float)$detail->ppnbm
    );
}

echo json_encode($data);
?>
