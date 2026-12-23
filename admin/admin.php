<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/koneksi.php';

/*
|--------------------------------------------------------------------------
| Proteksi Admin
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

if (isset($_GET['logout'])) {

    session_destroy();

    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Hapus Data
|--------------------------------------------------------------------------
*/

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    mysqli_query(
        $conn,
        "DELETE FROM vocabulary WHERE id = $id"
    );

    header("Location: admin.php?msg=deleted");
    exit;
}

/*
|--------------------------------------------------------------------------
| Sorting
|--------------------------------------------------------------------------
*/

$sort_col = isset($_GET['col']) ? $_GET['col'] : 'id';
$sort_dir = isset($_GET['dir']) ? $_GET['dir'] : 'DESC';
$new_dir  = ($sort_dir == 'ASC') ? 'DESC' : 'ASC';

$allowed_cols = ['id', 'kanji', 'hiragana', 'romaji', 'arti', 'level'];

if (!in_array($sort_col, $allowed_cols)) {
    $sort_col = 'id';
}

/*
|--------------------------------------------------------------------------
| Searching
|--------------------------------------------------------------------------
*/

$keyword = isset($_GET['q'])
    ? mysqli_real_escape_string($conn, $_GET['q'])
    : '';

$where_clause = "";

if (!empty($keyword)) {

    $where_clause = "WHERE
        kanji LIKE '%$keyword%'
        OR hiragana LIKE '%$keyword%'
        OR romaji LIKE '%$keyword%'
        OR arti LIKE '%$keyword%'
        OR level LIKE '%$keyword%'";
}

/*
|--------------------------------------------------------------------------
| Query Data
|--------------------------------------------------------------------------
*/

$query = "SELECT * FROM vocabulary
          $where_clause
          ORDER BY $sort_col $sort_dir";

$result = mysqli_query($conn, $query);

/*
|--------------------------------------------------------------------------
| Statistik
|--------------------------------------------------------------------------
*/

$total_kata = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary")
);

$total_n5 = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N5'")
);

$total_n4 = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N4'")
);

$total_n3 = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N3'")
);

$total_n2 = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N2'")
);

$total_n1 = mysqli_num_rows(
    mysqli_query($conn, "SELECT id FROM vocabulary WHERE level='N1'")
);

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin-list.css">
</head>
<body>

<div class="al-page">

    <header class="al-topbar">
        <div class="al-topbar-inner">
            <div class="al-brand">
                <span class="al-eyebrow">Grand Line Nihongo</span>
                <h1>⚙️ Admin Panel</h1>
            </div>
            <div class="al-nav-links">
                <a href="../dashboard.php" target="_blank" class="al-navlink">👁️ Lihat Web</a>
                <a href="admin.php" class="al-navlink is-active">Kosakata</a>
                <a href="kalimat.php" class="al-navlink">📖 Kalimat</a>
                <a href="hiragana.php" class="al-navlink">Hiragana</a>
                <a href="katakana.php" class="al-navlink">Katakana</a>
                <a href="topik.php" class="al-navlink">📚 Topik</a>
                <a href="materi.php" class="al-navlink">📖 Materi</a>
                <a href="percakapan.php" class="al-navlink">💬 Percakapan</a>
                <a href="latihan.php" class="al-navlink">📝 Latihan</a>
                <a href="admin.php?logout=true" class="al-btn al-btn-danger">Keluar</a>
            </div>
        </div>
    </header>

    <main class="al-main">

        <div class="al-stats-grid">

            <div class="al-stat-card">
                <p class="al-stat-label">Total Kosakata</p>
                <p class="al-stat-number"><?= $total_kata ?></p>
            </div>

            <div class="al-stat-card al-stat-card--level">
                <p class="al-stat-label"><span class="al-badge al-badge-n5">N5</span></p>
                <p class="al-stat-number"><?= $total_n5 ?></p>
            </div>

            <div class="al-stat-card al-stat-card--level">
                <p class="al-stat-label"><span class="al-badge al-badge-n4">N4</span></p>
                <p class="al-stat-number"><?= $total_n4 ?></p>
            </div>

            <div class="al-stat-card al-stat-card--level">
                <p class="al-stat-label"><span class="al-badge al-badge-n3">N3</span></p>
                <p class="al-stat-number"><?= $total_n3 ?></p>
            </div>

            <div class="al-stat-card al-stat-card--level">
                <p class="al-stat-label"><span class="al-badge al-badge-n2">N2</span></p>
                <p class="al-stat-number"><?= $total_n2 ?></p>
            </div>

            <div class="al-stat-card al-stat-card--level">
                <p class="al-stat-label"><span class="al-badge al-badge-n1">N1</span></p>
                <p class="al-stat-number"><?= $total_n1 ?></p>
            </div>

            <div class="al-stat-card al-stat-card--cta">
                <p class="al-stat-label">Aksi Cepat</p>
                <a href="../admin/tambah.php" class="al-btn al-btn-primary">+ Tambah Baru</a>
            </div>

        </div>

        <div class="al-card">

            <div class="al-toolbar">
                <form action="" method="GET" class="al-search-box">
                    <input type="text" name="q" placeholder="Cari kata, arti, atau level..." value="<?= htmlspecialchars($keyword) ?>">
                    <?php if($keyword): ?>
                        <a href="admin.php" class="al-clear-search" title="Hapus pencarian">✕</a>
                    <?php endif; ?>
                    <button type="submit">🔍 Cari</button>
                </form>
            </div>

            <table class="al-table">
                <thead>
                    <tr>
                        <th><a href="?col=id&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">No <?= $sort_col=='id' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=kanji&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">Kanji <?= $sort_col=='kanji' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=hiragana&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">Hiragana <?= $sort_col=='hiragana' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=romaji&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">Romaji <?= $sort_col=='romaji' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=arti&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">Arti <?= $sort_col=='arti' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th><a href="?col=level&dir=<?= $new_dir ?>&q=<?= htmlspecialchars($keyword) ?>">Level <?= $sort_col=='level' ? ($sort_dir=='ASC'?'▲':'▼') : '' ?></a></th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) :
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) :
                    ?>
                    <tr>
                        <td class="al-id" data-label="No"><?= $no++; ?></td>
                        <td class="al-jp" data-label="Kanji"><?= htmlspecialchars($row['kanji']); ?></td>
                        <td class="al-jp" data-label="Hiragana"><?= htmlspecialchars($row['hiragana']); ?></td>
                        <td data-label="Romaji"><?= htmlspecialchars($row['romaji']); ?></td>
                        <td data-label="Arti"><?= htmlspecialchars($row['arti']); ?></td>
                        <td data-label="Level">
                            <span class="al-badge al-badge-<?= strtolower($row['level']) ?>"><?= htmlspecialchars($row['level']); ?></span>
                        </td>
                        <td data-label="Aksi">
                            <div class="al-row-actions">
                                <a href="../admin/edit.php?id=<?= $row['id']; ?>" class="al-icon-btn edit" title="Edit">✏️</a>
                                <a href="../admin/admin.php?hapus=<?= $row['id']; ?>" class="al-icon-btn delete" title="Hapus" onclick="return confirm('Yakin hapus data <?= htmlspecialchars($row['hiragana']) ?>?')">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else :
                    ?>
                    <tr>
                        <td colspan="7" class="al-empty">
                            Data tidak ditemukan untuk kata kunci "<b><?= htmlspecialchars($keyword) ?></b>"
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>

    </main>

</div>

</body>
</html>