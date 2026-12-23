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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kanji = $_POST['kanji'];
    $hiragana = $_POST['hiragana'];
    $romaji = $_POST['romaji'];
    $arti = $_POST['arti'];
    $level = $_POST['level'];

    $sql = "INSERT INTO vocabulary (kanji, hiragana, romaji, arti, level) 
            VALUES ('$kanji', '$hiragana', '$romaji', '$arti', '$level')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/admin.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Kosakata Baru</span>
            <h2>Tambah Kosakata</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Kanji (Opsional)</label>
                    <input type="text" name="kanji">
                </div>

                <div class="af-field">
                    <label>Hiragana (Wajib)</label>
                    <input type="text" name="hiragana" required>
                </div>
            </div>

            <div class="af-row">
                <div class="af-field">
                    <label>Romaji</label>
                    <input type="text" name="romaji" required>
                </div>

                <div class="af-field">
                    <label>Level JLPT</label>
                    <select name="level">
                        <?php foreach(['N5','N4','N3','N2','N1'] as $lv): ?>
                        <option value="<?= $lv ?>"><?= $lv ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Arti (Indonesia)</label>
                <input type="text" name="arti" required>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Data
                </button>
                <a href="../admin/admin.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>