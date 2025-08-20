<?php
include 'dbkoneksi.php';

// Periksa apakah parameter TANGGAL ada dalam query string
if (isset($_GET['TANGGAL'])) {
    $bulan = $_GET['TANGGAL'];

    $query = "SELECT COUNT(*) as count FROM faktur_pajak WHERE DATE_FORMAT(tanggal_faktur, '%Y-%m') = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $bulan); 
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode(['exists' => $row['count'] > 0]);
} else {
    $query = "SELECT id, nomor_faktur, tanggal_faktur, fg_pengganti, kd_jenis_transaksi, npwp_penjual, nama_penjual, status_approval, status_faktur FROM faktur_pajak";
    $result = mysqli_query($conn, $query);

    $history = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $history[] = $row;
    }   
    echo json_encode($history);
}

$conn->close(); 
?>
