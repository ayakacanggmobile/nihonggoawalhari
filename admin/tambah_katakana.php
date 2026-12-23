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

if(isset($_POST['simpan'])){

    $karakter = $_POST['karakter'];
    $romaji = $_POST['romaji'];
    $kategori = $_POST['kategori'];

    mysqli_query(
        $conn,
        "INSERT INTO katakana
        (karakter,romaji,kategori)
        VALUES
        ('$karakter','$romaji','$kategori')"
    );

    header("Location: katakana.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Katakana</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Karakter Baru</span>
            <h2>Tambah Katakana</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Karakter</label>
                    <input type="text" name="karakter" placeholder="ア" required>
                </div>

                <div class="af-field">
                    <label>Romaji</label>
                    <input type="text" name="romaji" placeholder="a" required>
                </div>
            </div>

            <div class="af-field">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="dasar">Dasar</option>
                    <option value="dakuon">Dakuon</option>
                    <option value="handakuon">Handakuon</option>
                    <option value="yoon">Yoon</option>
                </select>
            </div>

            <div class="af-actions">
                <button type="submit" name="simpan" class="af-btn af-btn-primary">
                    Simpan
                </button>
                <a href="katakana.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>