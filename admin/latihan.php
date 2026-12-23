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
        "DELETE FROM latihan
        WHERE id_latihan=$id"
    );

    header("Location: latihan.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT latihan.*, topik.nama_topik
     FROM latihan
     JOIN topik
     ON latihan.id_topik = topik.id_topik
     ORDER BY id_latihan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Latihan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>
<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>📝 Kelola Latihan</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kembali</a>
                <a href="tambah_latihan.php" class="al-btn al-btn-primary">+ Tambah Latihan</a>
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
                    <th>Jenis Soal</th>
                    <th>Pertanyaan</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($data) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($data)) : ?>

                <tr>
                    <td class="al-id" data-label="ID"><?= $row['id_latihan']; ?></td>
                    <td data-label="Topik"><?= htmlspecialchars($row['nama_topik']); ?></td>
                    <td data-label="Jenis Soal">
                        <?php if($row['jenis_soal'] == 'Pilihan Ganda'): ?>
                        <span style="background:#fce8f0;color:#c2456e;font-size:12px;padding:3px 10px;border-radius:20px;font-weight:500;">PG</span>
                        <?php else: ?>
                        <?= htmlspecialchars($row['jenis_soal']); ?>
                        <?php endif; ?>
                    </td>
                    <td data-label="Pertanyaan"><?= htmlspecialchars($row['pertanyaan']); ?></td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_latihan.php?id=<?= $row['id_latihan']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="latihan.php?hapus=<?= $row['id_latihan']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Hapus latihan ini?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="5" class="al-empty">Belum ada latihan.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>