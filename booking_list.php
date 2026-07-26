<?php include("header.php"); ?>
<?php include("navbar.php"); ?>
<?php include("auth_check.php"); ?>
<?php include("db.php"); ?>

<link rel="stylesheet" href="status.css">

<div class="container">
    <h2>Status Pemesanan</h2>
    <p class="sub">Daftar pemesanan wisata anda ditampilkan di bawah.</p>

    <?php
    $uid = $_SESSION['user_id'];
    $q = mysqli_query($conn, "SELECT * FROM booking WHERE user_id='$uid'");
    ?>

    <div class="table-box">
        <table class="status-table">
            <tr>
                <th>No</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;
            while ($b = mysqli_fetch_assoc($q)) {
                $status = $b['status'] ?? "Menunggu Konfirmasi";
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $b['tujuan']; ?></td>
                    <td><?php echo $b['tanggal']; ?></td>
                    <td>
                        <span class="badge 
                            <?php echo ($status == 'Disetujui') ? 'ok' :
                                (($status == 'Ditolak') ? 'no' : 'wait'); ?>">
                            <?php echo $status; ?>
                        </span>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("footer.php"); ?>