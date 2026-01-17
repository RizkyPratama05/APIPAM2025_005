<?php
include "koneksi.php";

$id       = $_REQUEST['id'];
$kategori = $_REQUEST['kategori'];
$jenis    = $_REQUEST['jenis'];
$nominal  = $_REQUEST['nominal'];
$tanggal  = $_REQUEST['tanggal'];

$sql = "UPDATE transaksi SET 
        kategori='$kategori',
        jenis='$jenis',
        nominal=$nominal,
        tanggal=$tanggal
        WHERE id=$id";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>
