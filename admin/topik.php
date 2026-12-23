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
        "DELETE FROM topik WHERE id_topik=$id"
    );

    header("Location: topik.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM topik ORDER BY id_topik DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Topik Jepang</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>

<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>📚 Kelola Topik Jepang</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kembali</a>
                <a href="tambah_topik.php" class="al-btn al-btn-primary">+ Tambah Topik</a>
            </div>
        </div>
    </header>

    <main class="al-main">
        <div class="al-card">
            <table class="al-table">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Topik</th>
                    <th>Level</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($data) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($data)) : ?>

                <tr>
                    <td class="al-id" data-label="ID"><?= $row['id_topik']; ?></td>
                    <td data-label="Nama Topik"><?= htmlspecialchars($row['nama_topik']); ?></td>
                    <td data-label="Level">
                        <span class="al-badge al-badge-<?= strtolower(htmlspecialchars($row['level'])); ?>">
                            <?= htmlspecialchars($row['level']); ?>
                        </span>
                    </td>
                    <td data-label="Deskripsi"><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_topik.php?id=<?= $row['id_topik']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="topik.php?hapus=<?= $row['id_topik']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Hapus topik ini?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="5" class="al-empty">Belum ada topik.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>