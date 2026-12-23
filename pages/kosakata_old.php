<?php 
include '../config/koneksi.php'; 

// Cek apakah ada request filter level
$filter_level = isset($_GET['level']) ? $_GET['level'] : '';

// Buat Query SQL sesuai filter
if ($filter_level) {
    // Jika ada filter, ambil sesuai level
    $sql = "SELECT * FROM vocabulary WHERE level = '$filter_level' ORDER BY id DESC";
} else {
    // Jika tidak ada filter, ambil semua
    $sql = "SELECT * FROM vocabulary ORDER BY level ASC";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kamus Kosakata</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav>
        <h1>📚 Kosakata (<?= $filter_level ? $filter_level : 'Semua' ?>)</h1>
        <div>
            <a href="../index.php">Home</a>
            <a href="../pages/quiz.php" class="btn-quiz">Latihan</a>
        </div>
    </nav>

    <div class="container">
        <div class="filter-bar">
            <span>Filter Level: </span>
            <a href="../pages/kosakata.php" class="<?= $filter_level == '' ? 'active' : '' ?>">Semua</a>
            <a href="../pages/kosakata.php?level=N5" class="<?= $filter_level == 'N5' ? 'active' : '' ?>">N5</a>
            <a href="../pages/kosakata.php?level=N4" class="<?= $filter_level == 'N4' ? 'active' : '' ?>">N4</a>
            <a href="../pages/kosakata.php?level=N3" class="<?= $filter_level == 'N3' ? 'active' : '' ?>">N3</a>
            <a href="../pages/kosakata.php?level=N2" class="<?= $filter_level == 'N2' ? 'active' : '' ?>">N2</a>
            <a href="../pages/kosakata.php?level=N1" class="<?= $filter_level == 'N1' ? 'active' : '' ?>">N1</a>
        </div>

        <div class="card-grid">
            <?php
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    // Warna badge berdasarkan level (Opsional logika tampilan)
                    $badgeClass = strtolower($row['level']);
                    
                    echo "
                    <div class='card'>
                        <span class='level-tag $badgeClass'>{$row['level']}</span>
                        <div class='kanji'>{$row['kanji']}</div>
                        <div class='reading'>{$row['hiragana']}</div>
                        <div class='romaji'>{$row['romaji']}</div>
                        <div class='meaning'>{$row['arti']}</div>
                    </div>";
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align:center;'>Belum ada kosakata untuk level ini.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>