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
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM vocabulary WHERE id = $id"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kanji = $_POST['kanji'];
    $hiragana = $_POST['hiragana'];
    $romaji = $_POST['romaji'];
    $arti = $_POST['arti'];
    $level = $_POST['level'];

    $sql = "UPDATE vocabulary SET 
            kanji='$kanji', hiragana='$hiragana', romaji='$romaji', arti='$arti', level='$level' 
            WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/admin.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Kosakata</span>
            <h2>Edit Kosakata</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-row">
                <div class="af-field">
                    <label>Kanji</label>
                    <input type="text" name="kanji" value="<?= htmlspecialchars($data['kanji']); ?>">
                </div>

                <div class="af-field">
                    <label>Hiragana</label>
                    <input type="text" name="hiragana" value="<?= htmlspecialchars($data['hiragana']); ?>" required>
                </div>
            </div>

            <div class="af-row">
                <div class="af-field">
                    <label>Romaji</label>
                    <input type="text" name="romaji" value="<?= htmlspecialchars($data['romaji']); ?>" required>
                </div>

                <div class="af-field">
                    <label>Level</label>
                    <select name="level">
                        <?php foreach(['N5','N4','N3','N2','N1'] as $lv): ?>
                        <option value="<?= $lv ?>" <?= ($data['level']==$lv) ? 'selected' : '' ?>>
                            <?= $lv ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Arti</label>
                <input type="text" name="arti" value="<?= htmlspecialchars($data['arti']); ?>" required>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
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