<?php
include 'db.php';
include 'fungsi.php';

requireLogin();

if (!isSuperAdmin()) {
    die("Akses ditolak!");
}

// Ambil data semua user
$users = $koneksi->query("SELECT * FROM user ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>
        <nav style="display: flex; gap: 15px;">
            <a href="index.php">📦Barang</a>
            <a href="transaksi.php">📝Transaksi</a>
            <a href="users.php" style="font-weight:bold;">👥Users</a>
            <a href="logout.php" style="color: red;">🚪Logout</a>
        </nav>

        <h2 style="margin-top: 20px;">Data Users</h2>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Fullname</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= $u['username'] ?></td>
                        <td><?= ucfirst($u['role']) ?></td>
                        <td><?= $u['fullname'] ?></td>
                        <td>
                            <?php if ($u['id'] != ($_SESSION['user']['id'] ?? 0)): ?>
                                <a href="hapus_user.php?id=<?= $u['id']; ?>" 
                                   onclick="return confirm('Yakin mau hapus user ini?')">
                                    🗑️ Hapus
                                </a>
                            <?php else: ?>
                                (Tidak bisa hapus diri sendiri)
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</body>
</html>
 