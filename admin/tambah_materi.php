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
    $judul = $_POST['judul'];
    $pola_kalimat = $_POST['pola_kalimat'];
    $penjelasan = $_POST['penjelasan'];
    $contoh = $_POST['contoh'];

    mysqli_query(
        $conn,
        "INSERT INTO materi
        (id_topik, judul, pola_kalimat, penjelasan, contoh)
        VALUES
        ('$id_topik','$judul','$pola_kalimat','$penjelasan','$contoh')"
    );

    header("Location: materi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Materi</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Materi Baru</span>
            <h2>Tambah Materi</h2>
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
                    <label>Judul Materi</label>
                    <input
                        type="text"
                        name="judul"
                        placeholder="Contoh: Meminta Barang Saat Belanja"
                        required>
                </div>
            </div>

            <div class="af-field">
                <label>Pola Kalimat</label>
                <input
                    type="text"
                    name="pola_kalimat"
                    placeholder="Contoh: ～をください"
                    required>
            </div>

            <div class="af-row">
                <div class="af-field">
                    <label>Penjelasan</label>
                    <textarea
                        name="penjelasan"
                        rows="6"
                        placeholder="Jelaskan fungsi pola kalimat ini..."
                        required></textarea>
                </div>

                <div class="af-field">
                    <label>Contoh</label>
                    <textarea
                        name="contoh"
                        rows="6"
                        placeholder="りんごをください。&#10;Tolong berikan apel."
                        required></textarea>
                </div>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Materi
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