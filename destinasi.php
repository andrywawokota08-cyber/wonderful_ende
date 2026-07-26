<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("header.php");
include("navbar.php");
include("db.php");
?>

<link rel="stylesheet" href="destinasi.css">

<div class="container">
    <h2>Destinasi Wisata Kabupaten Ende</h2>

    <div class="card-grid">

        <?php
        // Cek koneksi
        if (!$conn) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }

        // Query
        $q = mysqli_query($conn, "SELECT * FROM destinasi");

        if (!$q) {
            die("Query error: " . mysqli_error($conn));
        }

        // Cek data
        if (mysqli_num_rows($q) > 0) {
            while ($d = mysqli_fetch_assoc($q)) {
                ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($d['nama']); ?></h3>
                    <p><?php echo htmlspecialchars($d['deskripsi']); ?></p>

                    <?php if (!empty($d['gambar'])) { ?>
                        <img src="assets/img/<?php echo $d['gambar']; ?>" width="200">
                    <?php } else { ?>
                        <p><i>Gambar belum tersedia</i></p>
                    <?php } ?>
                </div>
            <?php
            }
        } else {
            echo "<p>Data destinasi tidak ditemukan.</p>";
        }
        ?>

    </div>
</div>

<?php include("footer.php"); ?>