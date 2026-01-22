<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location:login.php");
}
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM booking WHERE id_booking='$id'")
);

if ($_POST) {
    mysqli_query($conn,"
    UPDATE booking SET status='$_POST[status]'
    WHERE id_booking='$id'
    ");
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update Status Booking</h2>
<form method="post">
    <select name="status">
        <option>Menunggu</option>
        <option>Diproses</option>
        <option>Selesai</option>
    </select>
    <button type="submit">Simpan</button>
</form>

</body>
</html>
