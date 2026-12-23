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
    "SELECT * FROM sentences ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Kalimat Jepang</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-list.css">
</head>

<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo &middot; Admin</span>
                <h1>📖 Kelola Kalimat Jepang</h1>
            </div>
            <div class="al-actions">
                <a href="admin.php" class="al-btn al-btn-ghost">← Kosakata</a>
                <a href="tambah_kalimat.php" class="al-btn al-btn-primary">+ Tambah Kalimat</a>
            </div>
        </div>
    </header>

    <main class="al-main">
        <div class="al-card">
            <table class="al-table">

                <thead>
                <tr>
                    <th>No</th>
                    <th>Kalimat Jepang</th>
                    <th>Romaji</th>
                    <th>Arti</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>

                <tr>
                    <td class="al-id" data-label="No"><?= $no++; ?></td>
                    <td class="al-jp" data-label="Kalimat Jepang"><?= htmlspecialchars($row['jepang']); ?></td>
                    <td data-label="Romaji"><?= htmlspecialchars($row['romaji']); ?></td>
                    <td data-label="Arti"><?= htmlspecialchars($row['arti']); ?></td>
                    <td data-label="Level">
                        <span class="al-badge al-badge-<?= strtolower($row['level']); ?>">
                            <?= htmlspecialchars($row['level']); ?>
                        </span>
                    </td>
                    <td data-label="Aksi">
                        <div class="al-row-actions">
                            <a href="edit_kalimat.php?id=<?= $row['id']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                            <a href="hapus_kalimat.php?id=<?= $row['id']; ?>"
                               class="al-icon-btn delete"
                               title="Hapus"
                               onclick="return confirm('Yakin hapus kalimat ini?')">🗑️</a>
                        </div>
                    </td>
                </tr>

                <?php endwhile; ?>

                <?php else: ?>

                <tr>
                    <td colspan="6" class="al-empty">Belum ada kalimat.</td>
                </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </main>

</div>

</body>
</html>