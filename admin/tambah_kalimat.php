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

    $jepang = $_POST['jepang'];
    $romaji = $_POST['romaji'];
    $arti   = $_POST['arti'];
    $level  = $_POST['level'];

    $sql = "INSERT INTO sentences
            (jepang, romaji, arti, level)
            VALUES
            ('$jepang','$romaji','$arti','$level')";

    if(mysqli_query($conn,$sql)){
        header("Location: kalimat.php");
        exit;
    }else{
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Kalimat</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Kalimat Baru</span>
            <h2>Tambah Kalimat Jepang</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-field">
                <label>Kalimat Jepang</label>
                <input type="text" name="jepang" required>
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
                <label>Arti Indonesia</label>
                <input type="text" name="arti" required>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Kalimat
                </button>
                <a href="kalimat.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>