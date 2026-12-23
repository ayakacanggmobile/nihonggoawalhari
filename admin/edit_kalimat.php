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
        "SELECT * FROM sentences WHERE id = $id"
    )
);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $jepang = $_POST['jepang'];
    $romaji = $_POST['romaji'];
    $arti   = $_POST['arti'];
    $level  = $_POST['level'];

    $sql = "UPDATE sentences SET
            jepang='$jepang',
            romaji='$romaji',
            arti='$arti',
            level='$level'
            WHERE id=$id";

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
    <title>Edit Kalimat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Kalimat &middot; JLPT</span>
            <h2>Edit Kalimat Jepang</h2>
        </div>

        <form method="POST" class="af-form">

            <div class="af-field">
                <label>Kalimat Jepang</label>
                <input
                    type="text"
                    name="jepang"
                    value="<?= htmlspecialchars($data['jepang']); ?>"
                    required>
            </div>

            <div class="af-row">
                <div class="af-field">
                    <label>Romaji</label>
                    <input
                        type="text"
                        name="romaji"
                        value="<?= htmlspecialchars($data['romaji']); ?>"
                        required>
                </div>

                <div class="af-field">
                    <label>Level JLPT</label>
                    <select name="level">
                        <?php foreach(['N5','N4','N3','N2','N1'] as $lv): ?>
                        <option value="<?= $lv ?>" <?= ($data['level']==$lv)?'selected':'' ?>>
                            <?= $lv ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Arti Indonesia</label>
                <input
                    type="text"
                    name="arti"
                    value="<?= htmlspecialchars($data['arti']); ?>"
                    required>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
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