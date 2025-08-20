<?php
                   if(isset($_POST['cetak'])){
                
                    $posdata = $_POST['bulan']; 
                    $datbul = explode("-",$posdata); 
                    $number = cal_days_in_month(CAL_GREGORIAN, $datbul[1], $datbul[0]);
                    echo "<script>
                            var x = window.open('cetak.php?format=xls&TANGGAL=$posdata-$number','_blank');
                            x.focus();
                            </script>";
                    }
                ?>
                


<?php
    $data = file_get_contents("php://input");

    $jsonData = json_decode($data);

    $url = $jsonData->urlData;
    
    if(empty($url)){
        echo "URL tidak boleh kosong";
        return ;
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
        die('Error retrieving XML data: ' . curl_error($curl));
    }

    // Ubah XML menjadi objek SimpleXML
    $xml = simplexml_load_string($response);
    if ($xml === false) {
        die('Error parsing XML data');
    }

    $data = array();
    // Mengambil data dari elemen-elemen XML
    $data['kdJenisTransaksi'] = (string)$xml->kdJenisTransaksi;
    $data['fgPengganti'] = (int)$xml->fgPengganti;
    $data['nomorFaktur'] = (string)$xml->nomorFaktur;
    $data['tanggalFaktur'] = (string)$xml->tanggalFaktur;
    $data['npwpPenjual'] = (string)$xml->npwpPenjual;
    $data['namaPenjual'] = (string)$xml->namaPenjual;
    $data['alamatPenjual'] = (string)$xml->alamatPenjual;
    $data['npwpLawanTransaksi'] = (string)$xml->npwpLawanTransaksi;
    $data['namaLawanTransaksi'] = (string)$xml->namaLawanTransaksi;
    $data['alamatLawanTransaksi'] = (string)$xml->alamatLawanTransaksi;
    $data['jumlahDpp'] = (float)$xml->jumlahDpp;
    $data['jumlahPpn'] = (float)$xml->jumlahPpn;
    $data['jumlahPpnBm'] = (float)$xml->jumlahPpnBm;
    $data['statusApproval'] = (string)$xml->statusApproval;
    $data['statusFaktur'] = (string)$xml->statusFaktur;
    $data['referensi'] = (string)$xml->referensi;

    $dataDetail = array();
    foreach ($xml->detailTransaksi as $detail) {
        $dataDetail['nama'] = (string)$detail->nama;
        $dataDetail['hargaSatuan'] = (float)$detail->hargaSatuan;
        $dataDetail['jumlahBarang'] = (int)$detail->jumlahBarang;
        $dataDetail['hargaTotal'] = (float)$detail->hargaTotal;
        $dataDetail['diskon'] = (float)$detail->diskon;
        $dataDetail['dpp'] = (float)$detail->dpp;
        $dataDetail['ppn'] = (float)$detail->ppn;
        $dataDetail['tarifPpnbm'] = (float)$detail->tarifPpnbm;
        $dataDetail['ppnbm'] = (float)$detail->ppnbm;
        
        $data['detailTransaksi'][] = $dataDetail;
    }

    echo json_encode($data);

?>