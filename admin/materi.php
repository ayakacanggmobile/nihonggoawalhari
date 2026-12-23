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
        "DELETE FROM materi WHERE id_materi = $id"
    );

    header("Location: materi.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT materi.*, topik.nama_topik
     FROM materi
     JOIN topik ON materi.id_topik = topik.id_topik
     ORDER BY materi.id_materi DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Materi Bahasa Jepang</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>

<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>📖 Kelola Materi Bahasa Jepang</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kembali</a>
                <a href="tambah_materi.php" class="al-btn al-btn-primary">+ Tambah Materi</a>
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
                    <th>Judul</th>
                    <th>Pola Kalimat</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($data) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($data)) : ?>

                <tr>
                    <td class="al-id" data-label="ID"><?= $row['id_materi']; ?></td>
                    <td data-label="Topik"><?= htmlspecialchars($row['nama_topik']); ?></td>
                    <td data-label="Judul"><?= htmlspecialchars($row['judul']); ?></td>
                    <td class="al-jp" data-label="Pola Kalimat"><?= htmlspecialchars($row['pola_kalimat']); ?></td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_materi.php?id=<?= $row['id_materi']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="materi.php?hapus=<?= $row['id_materi']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Hapus materi ini?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="5" class="al-empty">Belum ada materi.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>