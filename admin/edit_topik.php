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

$id = intval($_GET['id']);

$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM topik
        WHERE id_topik=$id"
    )
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = $_POST['nama_topik'];
    $level = $_POST['level'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query(
        $conn,
        "UPDATE topik SET
        nama_topik='$nama',
        level='$level',
        deskripsi='$deskripsi'
        WHERE id_topik=$id"
    );

    header("Location: topik.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Topik</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Topik Pembelajaran</span>
            <h2>Edit Topik</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Nama Topik</label>
                    <input
                        type="text"
                        name="nama_topik"
                        value="<?= htmlspecialchars($data['nama_topik']); ?>"
                        required>
                </div>

                <div class="af-field">
                    <label>Level JLPT</label>
                    <select name="level" required>
                        <?php foreach(['N5','N4','N3','N2','N1'] as $lv): ?>
                        <option value="<?= $lv ?>" <?= ($data['level']==$lv)?'selected':'' ?>>
                            <?= $lv ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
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