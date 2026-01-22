<?php
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location:login.php");
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Booking Nail Art</h2>
<a href="logout.php" class="btn-logout">
    🔒 Logout
</a>

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Layanan</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$q = mysqli_query($conn,"
SELECT booking.*, pelanggan.nama, layanan.nama_layanan
FROM booking
JOIN pelanggan ON booking.id_pelanggan = pelanggan.id_pelanggan
JOIN layanan ON booking.id_layanan = layanan.id_layanan
");

while($d=mysqli_fetch_assoc($q)){
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['nama_layanan'] ?></td>
    <td><?= $d['tanggal'] ?></td>
    <td><?= $d['jam'] ?></td>
    <td><?= $d['status'] ?></td>
    <td>
    <a href="edit.php?id=<?= $d['id_booking'] ?>" class="btn btn-edit">
        Edit
    </a>

    <a href="hapus.php?id=<?= $d['id_booking'] ?>"
       class="btn btn-hapus"
       onclick="return confirm('Yakin ingin menghapus booking ini?')">
        Hapus
    </a>
</td>


</tr>
<?php } ?>
</table>

</body>
</html>
