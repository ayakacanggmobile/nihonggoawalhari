<?php
session_start();
include '../config/koneksi.php';

if(
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../login.php");
    exit;
}

if(isset($_GET['hapus'])){

    $id = intval($_GET['hapus']);

    mysqli_query(
        $conn,
        "DELETE FROM percakapan WHERE id_percakapan = $id"
    );

    header("Location: percakapan.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT percakapan.*, topik.nama_topik
     FROM percakapan
     JOIN topik ON percakapan.id_topik = topik.id_topik
     ORDER BY percakapan.id_percakapan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Percakapan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>
<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>💬 Kelola Percakapan</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kembali</a>
                <a href="tambah_percakapan.php" class="al-btn al-btn-primary">+ Tambah Percakapan</a>
            </div>
        </div>
    </header>

    <main class="al-main">
        <div class="al-card">
            <table class="al-table">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Topik</th>
                    <th>Pembicara</th>
                    <th>Kalimat Jepang</th>
                    <th>Arti Indonesia</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($data) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($data)) : ?>

                <tr>
                    <td class="al-id" data-label="ID"><?= $row['id_percakapan']; ?></td>
                    <td data-label="Topik"><?= htmlspecialchars($row['nama_topik']); ?></td>
                    <td data-label="Pembicara"><?= htmlspecialchars($row['pembicara']); ?></td>
                    <td class="al-jp" data-label="Kalimat Jepang"><?= htmlspecialchars($row['kalimat_jepang']); ?></td>
                    <td data-label="Arti Indonesia"><?= htmlspecialchars($row['arti_indonesia']); ?></td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_percakapan.php?id=<?= $row['id_percakapan']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="percakapan.php?hapus=<?= $row['id_percakapan']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Hapus percakapan ini?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="6" class="al-empty">Belum ada data percakapan.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>