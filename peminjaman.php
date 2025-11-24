<?php
include 'fungsi.php';
requireLogin();

// Ambil id & action
$id = $_GET['id'];
$action = $_GET['action']; 

$stmt = $koneksi->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    die("Barang tidak ditemukan!");
}

// --- PROSES TRANSAKSI ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = $_POST['peminjam'];
    $jumlah   = intval($_POST['jumlah']);
    $catatan  = $_POST['catatan'];

    // Validasi stok
    $valid = true;
    if ($action == 'pinjam' && $jumlah > $item['jumlah_barang']) {
        $valid = false;
    }
    if ($action == 'kembali' && $jumlah > ($item['jumlah'] - $item['jumlah_barang'])) {
        $valid = false;
    }

    if ($valid) {

        // --- SIMPAN TRANSAKSI ---
        $stmt = $koneksi->prepare("
            INSERT INTO transaksi (id_barang, peminjam, jumlah, kategori, catatan)
            VALUES (?, ?, ?, ?, ?)
        ");

        if (!$stmt) {
            die("Prepare gagal: " . $koneksi->error);
        }

        $stmt->bind_param("isiss", $id, $peminjam, $jumlah, $action, $catatan);
        $stmt->execute();
        $stmt->close();

        // --- UPDATE STOK BARANG ---
        if ($action == 'pinjam') {
            $stmt2 = $koneksi->prepare("
                UPDATE barang SET jumlah_barang = jumlah_barang - ? WHERE id = ?
            ");
        } else {
            $stmt2 = $koneksi->prepare("
                UPDATE barang SET jumlah_barang = jumlah_barang + ? WHERE id = ?
            ");
        }

        $stmt2->bind_param("ii", $jumlah, $id);
        $stmt2->execute();
        $stmt2->close();

        header("Location: transaksi.php");
        exit();
    } else {
        echo "<script>alert('Jumlah tidak valid!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>
        <h2><?= ucfirst($action) ?>: <?= htmlspecialchars($item['nama']) ?></h2>
        <p>Stok Tersedia: <?= $item['jumlah_tersedia'] ?> / <?= $item['jumlah'] ?></p>

        <form method="post">
            <label>Nama Peminjam</label>
            <input type="text" name="peminjam" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" min="1" required>

            <label>Catatan</label>
            <textarea name="catatan" required></textarea>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="submit">Simpan</button>
                <a href="index.php">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>