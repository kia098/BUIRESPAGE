<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "db_buku"); 
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambah data genre
if (isset($_POST['submit'])) {
    $nama_genre = $_POST['nama_genre'];
    if (!empty($nama_genre)) {
        mysqli_query($koneksi, "INSERT INTO genre (nama_genre) VALUES ('$nama_genre')");
    }
    echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    exit();
}

// Hapus data genre
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM genre WHERE id_genre=$id");
    echo "<script>window.location.href='" . strtok($_SERVER["REQUEST_URI"], '?') . "';</script>";
    exit();
}

// Ambil data genre
$result = mysqli_query($koneksi, "SELECT * FROM genre ORDER BY id_genre ASC");
?>



<div class="container mt-4">
    <h4>Buat form untuk input kategori / genre</h4>
    <p>Sesuaikan dengan field yang harus diinputkan dalam tabel anda.</p>

    <!-- Form Input -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label for="nama_genre" class="form-label">Nama Genre</label>
            <input type="text" name="nama_genre" id="nama_genre" class="form-control" placeholder="Masukkan nama genre" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Genre</th>
                <th>Menu</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_genre']); ?></td>
                <td>
                    <a href="?edit=<?= $row['id_genre']; ?>" class="text-primary">Edit</a> |
                    <a href="?hapus=<?= $row['id_genre']; ?>" class="text-danger" onclick="return confirm('Yakin ingin menghapus genre ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
   <section class="product-section">
     <h2 class="section-title">Cupcakes</h2>
     <p class="subtitle">Cupcake Types</p>
     <div class="cupcake-types">
         <div class="type-card">
           <img src="/images/atas1.jpeg" alt="Single Cupcake">
            <p>Single Cupcake</p>
         </div>
         <div class="type-card">
            <img src="/images/atas2.jpeg" alt="Giant Cupcake">
            <p>Giant Cupcake</p>
         </div>
         <div class="type-card">
            <img src="/images/atas3.jpeg" alt="Family Box">
            <p>Family Box</p>
         </div>
     </div>
  </section>
