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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = $_POST['nama_topik'];
    $level = $_POST['level'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query(
        $conn,
        "INSERT INTO topik
        (nama_topik, level, deskripsi)
        VALUES
        ('$nama','$level','$deskripsi')"
    );

    header("Location: topik.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Topik</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Topik Baru</span>
            <h2>Tambah Topik</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Nama Topik</label>
                    <input type="text" name="nama_topik" required>
                </div>

                <div class="af-field">
                    <label>Level JLPT</label>
                    <select name="level" required>
                        <?php foreach(['N5','N4','N3','N2','N1'] as $lv): ?>
                        <option value="<?= $lv ?>"><?= $lv ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Deskripsi</label>
                <textarea name="deskripsi" required></textarea>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Topik
                </button>
                <a href="topik.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>