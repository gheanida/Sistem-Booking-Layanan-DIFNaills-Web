<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location:login.php");
}
include 'koneksi.php';

if ($_POST) {
    mysqli_query($conn,"
    INSERT INTO booking VALUES(
        '',
        '$_SESSION[id_admin]',
        1,
        1,
        '$_POST[tanggal]',
        '$_POST[jam]',
        'Menunggu'
    )");
    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Booking</h2>
<form method="post">
    <input type="date" name="tanggal" required>
    <input type="time" name="jam" required>
    <button type="submit">Simpan</button>
</form>

</body>
</html>
