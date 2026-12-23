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

$materi = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM materi
        WHERE id_materi = $id"
    )
);

$topik = mysqli_query(
    $conn,
    "SELECT * FROM topik
    ORDER BY nama_topik ASC"
);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id_topik = $_POST['id_topik'];
    $judul = $_POST['judul'];
    $pola = $_POST['pola_kalimat'];
    $penjelasan = $_POST['penjelasan'];
    $contoh = $_POST['contoh'];

    mysqli_query(
        $conn,
        "UPDATE materi SET
        id_topik='$id_topik',
        judul='$judul',
        pola_kalimat='$pola',
        penjelasan='$penjelasan',
        contoh='$contoh'
        WHERE id_materi='$id'"
    );

    header("Location: materi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Materi</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Materi Pembelajaran</span>
            <h2>Edit Materi</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Topik</label>
                    <select name="id_topik">
                        <?php while($t = mysqli_fetch_assoc($topik)) : ?>
                        <option
                            value="<?= $t['id_topik']; ?>"
                            <?= ($t['id_topik']==$materi['id_topik']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($t['nama_topik']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="af-field">
                    <label>Judul Materi</label>
                    <input
                        type="text"
                        name="judul"
                        value="<?= htmlspecialchars($materi['judul']); ?>"
                        required>
                </div>
            </div>

            <div class="af-field">
                <label>Pola Kalimat</label>
                <input
                    type="text"
                    name="pola_kalimat"
                    value="<?= htmlspecialchars($materi['pola_kalimat']); ?>"
                    required>
            </div>

            <div class="af-row">
                <div class="af-field">
                    <label>Penjelasan</label>
                    <textarea
                        name="penjelasan"
                        rows="6"
                        required><?= htmlspecialchars($materi['penjelasan']); ?></textarea>
                </div>

                <div class="af-field">
                    <label>Contoh</label>
                    <textarea
                        name="contoh"
                        rows="6"
                        required><?= htmlspecialchars($materi['contoh']); ?></textarea>
                </div>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
                </button>
                <a href="materi.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>