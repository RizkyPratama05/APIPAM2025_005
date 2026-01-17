<?php
include "koneksi.php";

$sql = "SELECT * FROM transaksi ORDER BY tanggal DESC";
$result = $conn->query($sql);

$transaksi = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $transaksi[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($transaksi);
?>
