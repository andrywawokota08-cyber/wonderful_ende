<?php
include("header.php");
include("navbar.php");
include("auth_check.php");
include("db.php");

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM transaksi WHERE id='$id'");
$d = mysqli_fetch_assoc($q);
?>

<link rel="stylesheet" href="transaksi.css">

<div class="pay-container">
    <div class="pay-card">

        <h2>Pembayaran Tiket</h2>
        <p>Tujuan: <b><?php echo $d['tujuan']; ?></b></p>
        <p>Total Bayar: <b>Rp <?php echo number_format($d['total_bayar']); ?></b></p>

        <h3>Pilih Metode Pembayaran</h3>

        <form method="POST">
            <select name="metode" required class="select-pay">
                <option value="">-- Pilih Metode --</option>
                <option value="Dana">Dana</option>
                <option value="OVO">OVO</option>
                <option value="Gopay">Gopay</option>
                <option value="Bank BRI">Bank BRI</option>
                <option value="Bank BNI">Bank BNI</option>
            </select>

            <button class="btn-submit-pay" name="bayar">Bayar Sekarang</button>
        </form>

        <?php
        if (isset($_POST['bayar'])) {
            $metode = $_POST['metode'];

            mysqli_query(
                $conn,
                "UPDATE transaksi SET status='Menunggu Verifikasi', metode='$metode'
                 WHERE id='$id'"
            );

            echo "<p class='success-msg'>Pembayaran berhasil diproses! Menunggu verifikasi admin.</p>";
            echo "<meta http-equiv='refresh' content='2; url=transaksi.php'>";
        }
        ?>

    </div>
</div>