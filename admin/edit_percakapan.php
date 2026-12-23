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
        "SELECT * FROM percakapan
        WHERE id_percakapan = $id"
    )
);

$topik = mysqli_query(
    $conn,
    "SELECT * FROM topik
    ORDER BY nama_topik ASC"
);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id_topik = $_POST['id_topik'];
    $pembicara = $_POST['pembicara'];
    $kalimat_jepang = $_POST['kalimat_jepang'];
    $arti_indonesia = $_POST['arti_indonesia'];

    mysqli_query(
        $conn,
        "UPDATE percakapan SET
        id_topik='$id_topik',
        pembicara='$pembicara',
        kalimat_jepang='$kalimat_jepang',
        arti_indonesia='$arti_indonesia'
        WHERE id_percakapan='$id'"
    );

    header("Location: percakapan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Percakapan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Percakapan &middot; Dialog</span>
            <h2>Edit Percakapan</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Topik</label>
                    <select name="id_topik" required>
                        <?php while($t = mysqli_fetch_assoc($topik)) : ?>
                        <option
                            value="<?= $t['id_topik']; ?>"
                            <?= ($t['id_topik']==$data['id_topik']) ? 'selected' : ''; ?>>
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
                        value="<?= htmlspecialchars($data['pembicara']); ?>"
                        required>
                </div>
            </div>

            <div class="af-field">
                <label>Kalimat Jepang</label>
                <textarea
                    name="kalimat_jepang"
                    rows="4"
                    required><?= htmlspecialchars($data['kalimat_jepang']); ?></textarea>
            </div>

            <div class="af-field">
                <label>Arti Indonesia</label>
                <textarea
                    name="arti_indonesia"
                    rows="4"
                    required><?= htmlspecialchars($data['arti_indonesia']); ?></textarea>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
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