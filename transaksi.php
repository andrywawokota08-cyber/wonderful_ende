<?php include("header.php"); ?>
<?php include("navbar.php"); ?>
<?php include("auth_check.php"); ?>
<?php include("db.php"); ?>

<link rel="stylesheet" href="transaksi.css">

<h2 class="title-transaksi">Data Transaksi Pemesanan</h2>

<div class="table-container">

    <table class="transaksi-table">
        <tr>
            <th>ID</th>
            <th>Nama Pengunjung</th>
            <th>Jumlah</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Metode</th>
        </tr>

        <?php
        $uid = $_SESSION['user_id'];
        $data = mysqli_query($conn, "SELECT * FROM transaksi WHERE user_id='$uid' ORDER BY id DESC");

        while ($d = mysqli_fetch_assoc($data)) {

            echo "
        <tr>
            <td>$d[id]</td>
            <td>$d[nama_pengunjung]</td>
            <td>$d[jumlah_pengunjung]</td>
            <td>$d[tujuan]</td>
            <td>$d[tanggal]</td>
            <td>Rp " . number_format($d['total_bayar']) . "</td>
            <td>$d[status]</td>
            <td>
                <a href='bayar.php?id=$d[id]' class='btn-bayar'>Bayar</a>
            </td>
        </tr>
        ";
        }
        ?>
    </table>

</div>