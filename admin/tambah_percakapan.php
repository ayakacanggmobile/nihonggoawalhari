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

$topik = mysqli_query(
    $conn,
    "SELECT * FROM topik ORDER BY nama_topik ASC"
);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id_topik = $_POST['id_topik'];
    $pembicara = $_POST['pembicara'];
    $kalimat_jepang = $_POST['kalimat_jepang'];
    $arti_indonesia = $_POST['arti_indonesia'];

    mysqli_query(
        $conn,
        "INSERT INTO percakapan
        (id_topik,pembicara,kalimat_jepang,arti_indonesia)
        VALUES
        ('$id_topik','$pembicara','$kalimat_jepang','$arti_indonesia')"
    );

    header("Location: percakapan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Percakapan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Percakapan Baru</span>
            <h2>Tambah Percakapan</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Topik</label>
                    <select name="id_topik" required>
                        <option value="">-- Pilih Topik --</option>
                        <?php while($t = mysqli_fetch_assoc($topik)) : ?>
                        <option value="<?= $t['id_topik']; ?>">
                            <?= htmlspecialchars($t['nama_topik']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="af-field">
                    <label>Pembicara</label>
                    <input
                        type="text"
                        name="pembicara"
                        placeholder="A atau B"
                        required>
                </div>
            </div>

            <div class="af-field">
                <label>Kalimat Jepang</label>
                <textarea
                    name="kalimat_jepang"
                    rows="4"
                    required></textarea>
            </div>

            <div class="af-field">
                <label>Arti Indonesia</label>
                <textarea
                    name="arti_indonesia"
                    rows="4"
                    required></textarea>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Percakapan
                </button>
                <a href="percakapan.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>