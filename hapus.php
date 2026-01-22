<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location:login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

// hapus data booking
mysqli_query($conn, "DELETE FROM booking WHERE id_booking='$id'");

header("Location:index.php");
exit;
?>
