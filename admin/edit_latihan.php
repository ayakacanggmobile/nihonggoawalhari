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
        "SELECT * FROM latihan
        WHERE id_latihan=$id"
    )
);

$topik = mysqli_query(
    $conn,
    "SELECT * FROM topik"
);

// Deteksi opsi mana (kalau ada) yang cocok persis dengan jawaban_benar
// yang tersimpan, supaya dropdown "Jawaban Benar" otomatis terpilih.
$pgMatchLetter = '';
if($data['jenis_soal'] == 'Pilihan Ganda'){
    $normJawaban = strtolower(trim(preg_replace('/\s+/',' ', $data['jawaban_benar'] ?? '')));
    foreach(['opsi_a','opsi_b','opsi_c','opsi_d'] as $key){
        $normVal = strtolower(trim(preg_replace('/\s+/',' ', $data[$key] ?? '')));
        if($normVal !== '' && $normVal === $normJawaban){
            $pgMatchLetter = $key;
            break;
        }
    }
}
$pgTidakCocok = ($data['jenis_soal'] == 'Pilihan Ganda' && $pgMatchLetter === '');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $id_topik   = mysqli_real_escape_string($conn, $_POST['id_topik']);
    $jenis_soal = mysqli_real_escape_string($conn, $_POST['jenis_soal']);
    $pertanyaan = mysqli_real_escape_string($conn, $_POST['pertanyaan']);
    $jawaban    = mysqli_real_escape_string($conn, $_POST['jawaban_benar']);

    // Opsi A-D hanya dipakai kalau jenis soal = Pilihan Ganda,
    // selain itu disimpan sebagai NULL
    if($jenis_soal == 'Pilihan Ganda'){
        $opsi_a = mysqli_real_escape_string($conn, $_POST['opsi_a']);
        $opsi_b = mysqli_real_escape_string($conn, $_POST['opsi_b']);
        $opsi_c = mysqli_real_escape_string($conn, $_POST['opsi_c']);
        $opsi_d = mysqli_real_escape_string($conn, $_POST['opsi_d']);
    } else {
        $opsi_a = $opsi_b = $opsi_c = $opsi_d = null;
    }

    mysqli_query(
        $conn,
        "UPDATE latihan SET
        id_topik='$id_topik',
        jenis_soal='$jenis_soal',
        pertanyaan='$pertanyaan',
        jawaban_benar='$jawaban',
        opsi_a=".($opsi_a === null ? "NULL" : "'$opsi_a'").",
        opsi_b=".($opsi_b === null ? "NULL" : "'$opsi_b'").",
        opsi_c=".($opsi_c === null ? "NULL" : "'$opsi_c'").",
        opsi_d=".($opsi_d === null ? "NULL" : "'$opsi_d'")."
        WHERE id_latihan=$id"
    );

    header("Location: latihan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Latihan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Latihan Soal</span>
            <h2>Edit Latihan</h2>
        </div>

        <form method="POST" class="af-form" onsubmit="return validasiSebelumSubmit()">

            <div class="af-row">
                <div class="af-field">
                    <label>Topik</label>
                    <select name="id_topik">
                        <?php while($t = mysqli_fetch_assoc($topik)) : ?>
                        <option
                            value="<?= $t['id_topik']; ?>"
                            <?= $data['id_topik']==$t['id_topik'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($t['nama_topik']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="af-field">
                    <label>Jenis Soal</label>
                    <select name="jenis_soal" id="jenis_soal" onchange="onJenisSoalChange()">
                        <?php foreach(['Isi Kata','Terjemahan','Susun Kalimat','Pilihan Ganda'] as $js): ?>
                        <option value="<?= $js ?>" <?= ($data['jenis_soal']==$js) ? 'selected' : ''; ?>>
                            <?= $js ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Pertanyaan</label>
                <textarea
                    name="pertanyaan"
                    rows="5"
                    required><?= htmlspecialchars($data['pertanyaan']); ?></textarea>
            </div>

            <div id="opsiPGWrapper" style="display:none;">
                <div class="af-row">
                    <div class="af-field">
                        <label>Opsi A</label>
                        <input type="text" name="opsi_a" id="opsi_a" value="<?= htmlspecialchars($data['opsi_a'] ?? ''); ?>">
                    </div>
                    <div class="af-field">
                        <label>Opsi B</label>
                        <input type="text" name="opsi_b" id="opsi_b" value="<?= htmlspecialchars($data['opsi_b'] ?? ''); ?>">
                    </div>
                </div>
                <div class="af-row">
                    <div class="af-field">
                        <label>Opsi C</label>
                        <input type="text" name="opsi_c" id="opsi_c" value="<?= htmlspecialchars($data['opsi_c'] ?? ''); ?>">
                    </div>
                    <div class="af-field">
                        <label>Opsi D</label>
                        <input type="text" name="opsi_d" id="opsi_d" value="<?= htmlspecialchars($data['opsi_d'] ?? ''); ?>">
                    </div>
                </div>
            </div>

            <div class="af-field" id="jawabanBenarNormalWrapper">
                <label>Jawaban Benar</label>
                <input
                    type="text"
                    name="jawaban_benar"
                    id="jawabanBenarInput"
                    value="<?= htmlspecialchars($data['jawaban_benar']); ?>"
                    required>
            </div>

            <div class="af-field" id="jawabanBenarPGWrapper" style="display:none;">
                <label>Jawaban Benar</label>
                <select id="jawabanBenarPGSelect" onchange="syncJawabanBenarPG()">
                    <option value="">-- Pilih opsi yang benar --</option>
                    <option value="opsi_a" <?= $pgMatchLetter=='opsi_a' ? 'selected' : '' ?>>Opsi A</option>
                    <option value="opsi_b" <?= $pgMatchLetter=='opsi_b' ? 'selected' : '' ?>>Opsi B</option>
                    <option value="opsi_c" <?= $pgMatchLetter=='opsi_c' ? 'selected' : '' ?>>Opsi C</option>
                    <option value="opsi_d" <?= $pgMatchLetter=='opsi_d' ? 'selected' : '' ?>>Opsi D</option>
                </select>
                <small style="color:#a0607a;">Tinggal pilih opsi yang benar, otomatis tersinkron — tidak perlu ketik ulang.</small>
                <?php if($pgTidakCocok): ?>
                <div style="margin-top:8px;background:#fff3e0;border:1px solid #f0c080;color:#8a5a00;font-size:12px;padding:8px 12px;border-radius:8px;">
                    ⚠️ Jawaban benar yang tersimpan sekarang (<strong><?= htmlspecialchars($data['jawaban_benar']); ?></strong>) tidak cocok persis dengan opsi manapun — ini kemungkinan penyebab soal ini selalu dianggap salah. Silakan pilih ulang opsi yang benar di atas.
                </div>
                <?php endif; ?>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Perubahan
                </button>
                <a href="latihan.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

<script>
function showHideOpsiPG(isPG){
    document.getElementById('opsiPGWrapper').style.display = isPG ? 'block' : 'none';

    ['opsi_a','opsi_b','opsi_c','opsi_d'].forEach(function(id){
        document.getElementById(id).required = isPG;
    });

    document.getElementById('jawabanBenarNormalWrapper').style.display = isPG ? 'none' : 'block';
    document.getElementById('jawabanBenarPGWrapper').style.display     = isPG ? 'block' : 'none';
    document.getElementById('jawabanBenarInput').required = !isPG;
}

// dipanggil saat admin GANTI jenis soal secara manual
function onJenisSoalChange(){
    const isPG = (document.getElementById('jenis_soal').value === 'Pilihan Ganda');
    showHideOpsiPG(isPG);
    if(isPG){
        // jenis soal baru diganti -> reset pilihan supaya admin pilih ulang jawabannya
        document.getElementById('jawabanBenarPGSelect').value = '';
        syncJawabanBenarPG();
    }
}

// salin teks opsi yang dipilih admin ke field jawaban_benar,
// supaya selalu persis sama (tidak ada risiko typo)
function syncJawabanBenarPG(){
    const pilihan = document.getElementById('jawabanBenarPGSelect').value;
    const inputBenar = document.getElementById('jawabanBenarInput');
    if(pilihan){
        inputBenar.value = document.getElementById(pilihan).value;
    } else {
        inputBenar.value = '';
    }
}

// kalau admin mengedit ulang teks opsi setelah memilih jawaban benar,
// ikut perbarui supaya tetap sinkron
['opsi_a','opsi_b','opsi_c','opsi_d'].forEach(function(id){
    document.getElementById(id).addEventListener('input', syncJawabanBenarPG);
});

function validasiSebelumSubmit(){
    const jenis = document.getElementById('jenis_soal').value;
    if(jenis === 'Pilihan Ganda'){
        syncJawabanBenarPG();
        if(!document.getElementById('jawabanBenarInput').value){
            alert('Pilih dulu opsi mana yang jadi jawaban benar.');
            return false;
        }
    }
    return true;
}

// Saat halaman pertama dibuka: cuma tampilkan/sembunyikan sesuai jenis soal
// yang tersimpan, TANPA mengubah nilai jawaban benar yang sudah ada.
(function initPage(){
    const isPG = (document.getElementById('jenis_soal').value === 'Pilihan Ganda');
    showHideOpsiPG(isPG);
})();
</script>

</body>
</html>