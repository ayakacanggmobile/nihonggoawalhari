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

$result = mysqli_query(
    $conn,
    "SELECT * FROM katakana ORDER BY id DESC"
);

if(isset($_GET['hapus'])){

    $id = intval($_GET['hapus']);

    mysqli_query(
        $conn,
        "DELETE FROM katakana WHERE id=$id"
    );

    header("Location: katakana.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Katakana</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>

<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>📖 Kelola Katakana</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kembali</a>
                <a href="tambah_katakana.php" class="al-btn al-btn-primary">+ Tambah Katakana</a>
            </div>
        </div>
    </header>

    <main class="al-main">
        <div class="al-card">
            <table class="al-table">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Karakter</th>
                    <th>Romaji</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($result)) : ?>

                <tr>
                    <td class="al-id" data-label="ID"><?= $row['id']; ?></td>
                    <td class="al-jp" data-label="Karakter" style="font-size:26px;"><?= htmlspecialchars($row['karakter']); ?></td>
                    <td data-label="Romaji"><?= htmlspecialchars($row['romaji']); ?></td>
                    <td data-label="Kategori">
                        <span class="al-tag"><?= htmlspecialchars($row['kategori']); ?></span>
                    </td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_katakana.php?id=<?= $row['id']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="katakana.php?hapus=<?= $row['id']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Hapus data?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="5" class="al-empty">Belum ada karakter katakana.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>