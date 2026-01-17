<?php
include "koneksi.php";

$id = $_REQUEST['id'];

$sql = "DELETE FROM transaksi WHERE id=$id";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>
