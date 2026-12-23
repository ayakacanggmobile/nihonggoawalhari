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
    "SELECT * FROM topik
    ORDER BY nama_topik"
);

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
        "INSERT INTO latihan
        (id_topik,jenis_soal,pertanyaan,jawaban_benar,opsi_a,opsi_b,opsi_c,opsi_d)
        VALUES
        ('$id_topik','$jenis_soal','$pertanyaan','$jawaban',".
        ($opsi_a === null ? "NULL" : "'$opsi_a'").",".
        ($opsi_b === null ? "NULL" : "'$opsi_b'").",".
        ($opsi_c === null ? "NULL" : "'$opsi_c'").",".
        ($opsi_d === null ? "NULL" : "'$opsi_d'").
        ")"
    );

    header("Location: latihan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Latihan</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin-form.css">
</head>
<body>

<div class="af-page af-theme-add">
    <div class="af-card">

        <div class="af-card-header">
            <span class="af-eyebrow">Latihan Baru</span>
            <h2>Tambah Latihan</h2>
        </div>

        <form method="POST" class="af-form" id="formLatihan" onsubmit="return validasiSebelumSubmit()">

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
                    <label>Jenis Soal</label>
                    <select name="jenis_soal" id="jenis_soal" required onchange="toggleOpsiPG()">
                        <option value="">-- Pilih Jenis Soal --</option>
                        <?php foreach(['Isi Kata','Terjemahan','Susun Kalimat','Pilihan Ganda'] as $js): ?>
                        <option value="<?= $js ?>"><?= $js ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="af-field">
                <label>Pertanyaan</label>
                <textarea name="pertanyaan" rows="5" required></textarea>
            </div>

            <div id="opsiPGWrapper" style="display:none;">
                <div class="af-row">
                    <div class="af-field">
                        <label>Opsi A</label>
                        <input type="text" name="opsi_a" id="opsi_a">
                    </div>
                    <div class="af-field">
                        <label>Opsi B</label>
                        <input type="text" name="opsi_b" id="opsi_b">
                    </div>
                </div>
                <div class="af-row">
                    <div class="af-field">
                        <label>Opsi C</label>
                        <input type="text" name="opsi_c" id="opsi_c">
                    </div>
                    <div class="af-field">
                        <label>Opsi D</label>
                        <input type="text" name="opsi_d" id="opsi_d">
                    </div>
                </div>
            </div>

            <div class="af-field" id="jawabanBenarNormalWrapper">
                <label>Jawaban Benar</label>
                <input type="text" name="jawaban_benar" id="jawabanBenarInput" required>
            </div>

            <div class="af-field" id="jawabanBenarPGWrapper" style="display:none;">
                <label>Jawaban Benar</label>
                <select id="jawabanBenarPGSelect" onchange="syncJawabanBenarPG()">
                    <option value="">-- Pilih opsi yang benar --</option>
                    <option value="opsi_a">Opsi A</option>
                    <option value="opsi_b">Opsi B</option>
                    <option value="opsi_c">Opsi C</option>
                    <option value="opsi_d">Opsi D</option>
                </select>
                <small style="color:#a0607a;">Tinggal pilih opsi yang benar, otomatis tersinkron — tidak perlu ketik ulang.</small>
            </div>

            <div class="af-actions">
                <button type="submit" class="af-btn af-btn-primary">
                    Simpan Latihan
                </button>
                <a href="latihan.php" class="af-btn af-btn-ghost">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

<script>
function toggleOpsiPG(){
    const jenis   = document.getElementById('jenis_soal').value;
    const wrapper = document.getElementById('opsiPGWrapper');
    const isPG    = (jenis === 'Pilihan Ganda');

    wrapper.style.display = isPG ? 'block' : 'none';

    ['opsi_a','opsi_b','opsi_c','opsi_d'].forEach(function(id){
        document.getElementById(id).required = isPG;
    });

    // tampilkan mode pilih-opsi untuk jawaban benar kalau PG,
    // tampilkan input teks biasa untuk jenis soal lain
    document.getElementById('jawabanBenarNormalWrapper').style.display = isPG ? 'none' : 'block';
    document.getElementById('jawabanBenarPGWrapper').style.display     = isPG ? 'block' : 'none';

    const inputBenar = document.getElementById('jawabanBenarInput');
    inputBenar.required = !isPG;

    if(isPG){
        syncJawabanBenarPG();
    } else {
        document.getElementById('jawabanBenarPGSelect').value = '';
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

// kalau admin masih mengetik ulang opsi setelah memilih jawaban benar,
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
</script>

</body>
</html>