<!DOCTYPE html>
<html>
<head>
    <title>Booking Nail Art</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="booking-container">
    <h2>Booking Nail Art 💅</h2>
    <p>Isi form di bawah untuk reservasi layanan nail art</p>

    <form method="post">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" required>

        <label>No HP</label>
        <input type="text" name="no_hp" required>

        <label>Pilih Layanan</label>
        <select name="id_layanan" required>
            <option value="">-- Pilih Layanan --</option>
            <?php
            include 'koneksi.php';
            $layanan = mysqli_query($conn, "SELECT * FROM layanan");
            while ($l = mysqli_fetch_assoc($layanan)) {
                echo "<option value='$l[id_layanan]'>$l[nama_layanan]</option>";
            }
            ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <label>Jam</label>
        <input type="time" name="jam" required>

        <button type="submit">Booking Sekarang</button>
    </form>
</div>

</body>
</html>

<?php
if ($_POST) {
    include 'koneksi.php';

    mysqli_query($conn, "
        INSERT INTO pelanggan (nama, no_hp)
        VALUES ('$_POST[nama]', '$_POST[no_hp]')
    ");

    $id_pelanggan = mysqli_insert_id($conn);

    mysqli_query($conn, "
        INSERT INTO booking (id_pelanggan, id_layanan, tanggal, jam, status)
        VALUES (
            '$id_pelanggan',
            '$_POST[id_layanan]',
            '$_POST[tanggal]',
            '$_POST[jam]',
            'Menunggu'
        )
    ");

    echo "
    <div class='popup-success'>
        <div class='popup-box'>
            <h3>Booking Berhasil 🎉</h3>
            <p>Terima kasih sudah melakukan booking nail art.<br>
            Admin akan segera memproses pesanan kamu 💅</p>
            <button onclick='closePopup()'>OK</button>
        </div>
    </div>

    <script>
    function closePopup() {
        document.querySelector('.popup-success').style.display = 'none';
    }
    </script>
    ";

}
?>
