<?php
include "koneksi.php";

$kategori = $_REQUEST['kategori'];
$jenis    = $_REQUEST['jenis'];
$nominal  = $_REQUEST['nominal'];
$tanggal  = $_REQUEST['tanggal'];


$sql = "INSERT INTO transaksi (kategori, jenis, nominal, tanggal)
        VALUES ('$kategori', '$jenis', $nominal, $tanggal)";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>
