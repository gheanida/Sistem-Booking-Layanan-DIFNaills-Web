<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$q = mysqli_query($conn,"
SELECT * FROM admin
WHERE username='$username' AND password='$password'
");

$data = mysqli_fetch_assoc($q);

if ($data) {
    $_SESSION['id_admin'] = $data['id_admin'];
    header("Location:index.php");
} else {
    echo "Login gagal";
}
?>
