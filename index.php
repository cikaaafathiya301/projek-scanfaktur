<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data XML</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h1, h2 {
            background-color: #0074d9;
            color: white;
            padding: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .scan-container {
            text-align: center;
            margin-top: 20px;
        }

        #barcode-result {
            font-weight: bold;
            color: green;
        }

        .barcode-data {
            margin-top: 20px;
        }

        #submit-button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }
        #history-button {
            background-color: #80ced6;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-left: 870px;
        }
    </style>

    <!-- Link ke CSS Bootstrap 4.6.2-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    
    <!-- Link ke CSS DataTables dan Responsiveness -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.0/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.dataTables.min.css">
</head>

<body>
    <div class="submit-container">
        <h2>Scan Barcode</h2>
        <input type="text" id="other-data-input" placeholder="Scan Barcode" autocomplete="off">
        <button id="submit-button" onclick="submitData()">Submit</button>
        <button id="history-button"  onclick="openHistory()">History Faktur Pajak</button>
    </div>
    <br>

    <h1>Detail Faktur Pajak</h1>
    <table border="1" id="tabelPertama">
        <tr>
            <th>Nama Field</th>
            <th>Data</th>
        </tr>
        <tr>
            <td>Kode Jenis Transaksi</td>
            <td id="kdJenisTransaksi"></td>
        </tr>
        <tr>
            <td>Fg Pengganti</td>
            <td id="fgPengganti"></td>
        </tr>
        <tr>
            <td>Nomor Faktur</td>
            <td id="nomorFaktur"></td>
        </tr>
        <tr>
            <td>Tanggal Faktur</td>
            <td id="tanggalFaktur"></td>
        </tr>
        <tr>
            <td>NPWP Penjual</td>
            <td id="npwpPenjual"></td>
        </tr>
        <tr>
            <td>Nama Penjual</td>
            <td id="namaPenjual"></td>
        </tr>
        <tr>
            <td>Alamat Penjual</td>
            <td id="alamatPenjual"></td>
        </tr>
        <tr>
            <td>Status Faktur</td>
            <td id="statusFaktur"></td>
        </tr>
    </table>

    <h2>Detail Transaksi</h2>
    <table border="1" id="tabelKedua">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Harga Satuan</th>
                <th>Jumlah Barang</th>
                <th>Harga Total</th>
                <th>Diskon</th>
                <th>DPP</th>
                <th>PPN</th>
                <th>Tarif PPnBM</th>
                <th>PPnBM</th>
            </tr>
        <head>
        <tbody id="detailTransaksi"></tbody>
    </table>
    <!-- Modal untuk History Faktur Pajak -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="historyModalLabel">History Faktur Pajak</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <div class="form-group row">
                    <label for="cetak" class="col-sm-2 col-form-label">Periode Tanggal Faktur:</label>
                    <div class="col-sm-6">
                        <input type="month" id="bulan" name="bulan" class="form-control" placeholder="Pilih Bulan & Tahun" required>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-primary"  id="cetak">Cetak</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive" width="100%" id="historyTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Faktur</th>
                                <th>Tanggal Faktur</th>
                                <th>Nomor Faktur Pengganti</th>
                                <th>Jenis Transaksi</th>                                
                                <th>NPWP Penjual</th>
                                <th>Nama Penjual</th>
                                <th>Status Approval</th>
                                <th>Status Faktur</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Detail Faktur Pajak -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModal">Detail Faktur Pajak</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Kode Jenis Transaksi</th>
                            <td id="kdJenisTransaksiDetail"></td>
                        </tr>
                        <tr>
                            <th>Nomor Faktur Pengganti</th>
                            <td id="fgPenggantiDetail"></td>
                        </tr>
                        <tr>
                            <th>Nomor Faktur</th>
                            <td id="nomorFakturDetail"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Faktur</th>
                            <td id="tanggalFakturDetail"></td>
                        </tr>
                        <tr>
                            <th>NPWP Penjual</th>
                            <td id="npwpPenjualDetail"></td>
                        </tr>
                        <tr>
                            <th>Nama Penjual</th>
                            <td id="namaPenjualDetail"></td>
                        </tr>                        
                    </table>
                    <h5>Detail Transaksi</h5>
                    <div class="table-responsive">
                    <table class="table table-bordered dt-responsive" width="100%" id="detailTransaksiDetail">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah Barang</th>
                                <th>Harga Total</th>
                                <th>Harga Diskon</th>
                                <th>HargaDPP</th>
                                <th>Harga PPN</th>
                                <th>Tarif PPnBM</th>
                                <th>Harga PPnBM</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Script JavaScript jQuery dan Bootstrap 4.1 -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
    <!-- Script JavaScript Kustom -->

      <!-- Link ke JavaScript jQuery dan DataTables -->
    <script src="https://cdn.datatables.net/1.13.0/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>



    <script>
        // const barcodeDataInput = document.getElementById('barcode-data-input');
        const urlDataInput = document.getElementById('other-data-input');
        document.getElementById("other-data-input")
            .addEventListener("keyup", function(event) {
            event.preventDefault();
            if (event.keyCode === 13) {
                document.getElementById("submit-button").click();
            }
        });
        
        function submitData() {
            // const barcodeData = barcodeDataInput.value;
            const urlData = urlDataInput.value;

            fetch('proses.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ urlData }),
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                } else {
                    alert('Gagal mengirim data.');
                    throw new Error('Failed to submit data.');
                }
            })
            .then(data => {
                if (data.error) {
                    alert(data.error);
                    return;
                }
                // console.log(data.detailTransaksi);
                const tableBody = document.getElementById('detailTransaksi');
                tableBody.innerHTML = ''; 
                data.detailTransaksi.forEach(detail => {
                    console.log(detail.nama);
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${detail.nama}</td>
                    <td>${detail.hargaSatuan}</td>
                    <td>${detail.jumlahBarang}</td>
                    <td>${detail.hargaTotal}</td>
                    <td>${detail.diskon}</td>
                    <td>${detail.dpp}</td>
                    <td>${detail.ppn}</td>
                    <td>${detail.tarifPpnbm}</td>
                    <td>${detail.ppnbm}</td>
                    `;
                    document.getElementById('detailTransaksi').appendChild(row);
                });
                document.getElementById('other-data-input').value = '';
                document.getElementById('kdJenisTransaksi').textContent = data.kdJenisTransaksi;
                document.getElementById('fgPengganti').textContent = data.fgPengganti;
                document.getElementById('nomorFaktur').textContent = data.nomorFaktur;
                document.getElementById('tanggalFaktur').textContent = data.tanggalFaktur;
                document.getElementById('npwpPenjual').textContent = data.npwpPenjual;
                document.getElementById('namaPenjual').textContent = data.namaPenjual;
                document.getElementById('alamatPenjual').textContent = data.alamatPenjual;
                document.getElementById('statusFaktur').textContent = data.statusFaktur;
                document.getElementById('hargaSatuan').textContent = data.hargaSatuan;

            })
            .catch(error => {
                // console.error('Error:', error);
            });
        }

        //coba
        function openHistory() {
            
            fetch('history.php')
                .then(response => response.json())
                .then(data => {
                    const historyTableBody = document.querySelector('#historyTable tbody');
                    historyTableBody.innerHTML = ''; // Clear existing data

                    data.forEach((item, index) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${item.nomor_faktur}</td>
                            <td>${item.tanggal_faktur}</td>
                            <td>${item.fg_pengganti}</td>
                            <td>${item.kd_jenis_transaksi}</td>
                            <td>${item.npwp_penjual}</td>
                            <td>${item.nama_penjual}</td>
                            <td>${item.status_approval}</td>
                            <td>${item.status_faktur}</td>
                            <td><button class="btn btn-primary" data-id="${item.id}" onclick="viewDetail(this)">Detail</button></td>
                        `;
                        historyTableBody.appendChild(row);
                    });
                    $('#historyModal').modal('show');
                    $('#historyTable').DataTable();
                    
                })
                .catch(error => console.error('Error fetching history:', error));
        }

        function viewDetail(button) {
            const id = button.getAttribute('data-id');
            $('#detailModal').modal('show');
            fetch('detail.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error('Error fetching detail:', data.error);
                        return;
                    }
                    document.getElementById('kdJenisTransaksiDetail').textContent = data.kdJenisTransaksi;
                    document.getElementById('fgPenggantiDetail').textContent = data.fgPengganti;
                    document.getElementById('nomorFakturDetail').textContent = data.nomorFaktur;
                    document.getElementById('tanggalFakturDetail').textContent = data.tanggalFaktur;
                    document.getElementById('npwpPenjualDetail').textContent = data.npwpPenjual;
                    document.getElementById('namaPenjualDetail').textContent = data.namaPenjual;

                    const detailTransaksiTableBody = document.querySelector('#detailTransaksiDetail tbody');
                    detailTransaksiTableBody.innerHTML = ''; 

                    data.detailTransaksi.forEach((detail, index) => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${detail.nama}</td>
                            <td>${detail.hargaSatuan}</td>
                            <td>${detail.jumlahBarang}</td>
                            <td>${detail.hargaTotal}</td>
                            <td>${detail.diskon}</td>
                            <td>${detail.dpp}</td>
                            <td>${detail.ppn}</td>
                            <td>${detail.tarifPpnbm}</td>
                            <td>${detail.ppnbm}</td>
                        `;
                        detailTransaksiTableBody.appendChild(row);
                    });
                    $('#detailTransaksiDetail').DataTable();
                })
                .catch(error => console.error('Error fetching detail:', error));
        }
        document.getElementById('cetak').addEventListener('click', function() {
            const bulan = document.getElementById('bulan').value; 
            if (!bulan) {
                alert('Silakan pilih bulan terlebih dahulu.');
                return;
            }

            fetch(`history.php?TANGGAL=${bulan}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json(); 
                })
                .then(data => {
                    if (data.exists) {
                       
                        const url = `cetak/cetak.php?format=xls&TANGGAL=${bulan}`;
                        window.open(url, '_blank');
                    } else {
                        alert('Data tidak ditemukan untuk bulan yang dipilih.');
                    }
                })
                .catch(error => {
                    console.error('Terjadi kesalahan:', error);
                    alert('Terjadi kesalahan saat memeriksa data.');
                });
        });



    </script>
</body>
