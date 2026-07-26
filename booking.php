<?php include("header.php"); ?>
<?php include("navbar.php"); ?>
<?php include("auth_check.php"); ?>
<?php include("db.php"); ?>

<link rel="stylesheet" href="booking.css">

<div class="container-booking">

    <div class="booking-card">

        <h2 class="title">Pemesanan Tiket Wisata</h2>
        <p class="subtitle">
            Silakan isi formulir pemesanan berikut. Setelah berhasil memesan, Anda akan otomatis diarahkan
            ke menu Transaksi.
        </p>

        <?php
        if (isset($_POST['pesan'])) {

            $uid = $_SESSION['user_id'];
            $nama = $_POST['nama_pengunjung'];
            $jumlah = $_POST['jumlah'];
            $tujuan = $_POST['tujuan'];
            $tgl = $_POST['tanggal'];

            // Harga tiket per orang
            $harga = 15000;
            $total = $jumlah * $harga;

            // Insert ke tabel booking
            mysqli_query(
                $conn,
                "INSERT INTO booking(user_id, tujuan, tanggal) 
                 VALUES('$uid', '$tujuan', '$tgl')"
            );

            // Ambil booking_id terakhir
            $booking_id = mysqli_insert_id($conn);

            // Insert ke tabel transaksi
            mysqli_query(
                $conn,
                "INSERT INTO transaksi(booking_id, user_id, nama_pengunjung, jumlah_pengunjung, tujuan, tanggal, total_bayar, status)
                 VALUES('$booking_id', '$uid', '$nama', '$jumlah', '$tujuan', '$tgl', '$total', 'Belum Bayar')"
            );

            // Redirect otomatis
            header("Location: transaksi.php");
            exit();
        }
        ?>

        <form method="POST" class="form-box">

            <label>Nama Pengunjung</label>
            <input type="text" name="nama_pengunjung" placeholder="Nama lengkap" required>

            <label>Jumlah Pengunjung</label>
            <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah" required>

            <label>Tujuan Wisata</label>
            <input type="text" name="tujuan" placeholder="Masukkan nama wisata" required>

            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal" required>

            <button name="pesan" class="btn-submit">Pesan Tiket</button>
        </form>

    </div>

</div>

<?php include("footer.php"); ?>