<?php
session_start();
include '../config/koneksi.php';

$id = intval($_GET['id']);

$topik = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM topik WHERE id_topik=$id")
);

$materi    = mysqli_query($conn, "SELECT * FROM materi WHERE id_topik=$id");
$percakapan= mysqli_query($conn, "SELECT * FROM percakapan WHERE id_topik=$id");
$latihanQ  = mysqli_query($conn, "SELECT * FROM latihan WHERE id_topik=$id");

$latihanRows = [];
while($lr = mysqli_fetch_assoc($latihanQ)) $latihanRows[] = $lr;

$jenisList = array_values(array_unique(array_column($latihanRows, 'jenis_soal')));

$filterAktif = isset($_POST['filter_aktif']) ? $_POST['filter_aktif'] : 'semua';

$hasil = []; $skor = 0; $total = 0;


if(isset($_POST['cek'])){
    foreach($_POST['jawaban'] as $lid => $jawaban){
        $total++;
        $user  = strtolower(trim(preg_replace('/\s+/',' ',$jawaban)));
        $kunci = strtolower(trim(preg_replace('/\s+/',' ',$_POST['kunci'][$lid])));
        $hasil[$lid] = ($user == $kunci) ? 'benar' : 'salah';
        if($hasil[$lid]=='benar') $skor++;
    }

    // Simpan hasil latihan
    $id_user = $_SESSION['id_user'];
    $id_topik = $id;          // id topik berasal dari URL
    $total_soal = $total;
    $nilai = ($total_soal > 0) ? round(($skor / $total_soal) * 100) : 0;

    mysqli_query($conn, "
        INSERT INTO hasil_latihan
        (id_user, id_topik, skor, total_soal, nilai, tanggal)
        VALUES
        ('$id_user', '$id_topik', '$skor', '$total_soal', '$nilai', NOW())
    ");
}


// karakter percakapan — bisa diperluas
$avatars = ['A'=>'🧑','B'=>'👩','C'=>'🧓','Guru'=>'👨‍🏫','Murid'=>'👦','Penjual'=>'🛒','Pembeli'=>'👜'];
function getAvatar($name, $avatars){
    foreach($avatars as $k=>$v){ if(stripos($name,$k)!==false) return $v; }
    return '🗣️';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($topik['nama_topik']) ?> - Grand Line Nihongo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;background:#fdf5f8;font-family:'Segoe UI',sans-serif;color:#3a2030;}

/* topbar */
.topbar{background:#fff;border-bottom:1.5px solid #f0b8ce;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}
.logo-a{display:flex;align-items:center;gap:10px;text-decoration:none;}
.logo-circle{width:34px;height:34px;border-radius:50%;background:#e8769a;display:flex;align-items:center;justify-content:center;}
.logo-txt{font-family:'Cinzel',serif;font-size:14px;font-weight:600;color:#c2456e;letter-spacing:1px;}
.back-btn{display:flex;align-items:center;gap:6px;font-size:13px;color:#a0607a;text-decoration:none;padding:6px 12px;border-radius:8px;border:1px solid #f0b8ce;transition:all .2s;}
.back-btn:hover{background:#fce8f0;color:#c2456e;}

/* hero */
.hero{background:linear-gradient(135deg,#c2456e 0%,#e8769a 100%);padding:2rem 2rem 4rem;text-align:center;position:relative;overflow:hidden;}
.hero-petal{position:absolute;border-radius:50% 0 50% 0;opacity:0;animation:hpfall var(--d) ease-in var(--dl) infinite;pointer-events:none;}
@keyframes hpfall{0%{opacity:0;}15%{opacity:.45;}85%{opacity:.25;}100%{opacity:0;transform:translateY(150px) rotate(360deg) translateX(15px);}}
.hero-lv{display:inline-block;padding:4px 14px;border-radius:20px;background:rgba(255,255,255,.2);font-size:12px;color:#fff;font-weight:500;margin-bottom:10px;}
.hero-title{font-family:'Cinzel',serif;font-size:24px;color:#fff;margin-bottom:6px;}
.hero-desc{font-size:13px;color:rgba(255,255,255,.8);}

/* wave */
.wave-sep{display:block;}

/* tabs */
.tabs-wrap{max-width:860px;margin:-24px auto 0;padding:0 2rem;position:relative;z-index:10;}
.tabs{background:#fff;border-radius:14px;border:1.5px solid #f0b8ce;display:flex;overflow:hidden;box-shadow:0 4px 20px rgba(232,118,154,.1);}
.tab-btn{flex:1;padding:14px 10px;border:none;background:transparent;cursor:pointer;font-size:13px;color:#a08090;font-weight:500;display:flex;align-items:center;justify-content:center;gap:7px;transition:all .25s;border-right:1px solid #f0e0e8;position:relative;font-family:'Segoe UI',sans-serif;}
.tab-btn:last-child{border-right:none;}
.tab-btn.active{background:#fce8f0;color:#c2456e;}
.tab-btn.active::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:#e8769a;border-radius:2px 2px 0 0;}
.tab-btn i{font-size:16px;}

/* content */
.content{max-width:860px;margin:1.5rem auto 3rem;padding:0 2rem;}
.tab-panel{display:none;animation:panelIn .35s ease both;}
.tab-panel.active{display:block;}
@keyframes panelIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}

/* ===== MATERI ===== */
.materi-card{background:#fff;border-radius:16px;border:1px solid #f0d0dc;overflow:hidden;margin-bottom:1.2rem;box-shadow:0 2px 12px rgba(232,118,154,.06);}
.materi-head{padding:1.2rem 1.4rem;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:12px;user-select:none;transition:background .2s;}
.materi-head:hover{background:#fff8fb;}
.materi-head-left{display:flex;align-items:center;gap:12px;}
.materi-num{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#e8769a,#c2456e);display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;font-weight:600;flex-shrink:0;}
.materi-judul{font-size:15px;font-weight:500;color:#4a2040;}
.materi-chevron{color:#c2456e;font-size:18px;transition:transform .3s;flex-shrink:0;}
.materi-head.open .materi-chevron{transform:rotate(180deg);}
.materi-body{display:none;padding:0 1.4rem 1.4rem;border-top:1px solid #f8e8f0;}
.materi-body.open{display:block;animation:panelIn .3s ease both;}
.label-tag{display:inline-block;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:#e8769a;background:#fce8f0;padding:3px 10px;border-radius:20px;margin:1rem 0 8px;}
.box-jepang{background:linear-gradient(135deg,#fff5f8,#fce8f0);border:1.5px solid #f0b8ce;border-radius:10px;padding:14px 16px;font-size:16px;color:#c2456e;font-weight:500;margin-bottom:.5rem;letter-spacing:.5px;}
.penjelasan{font-size:13px;color:#5a3a4a;line-height:1.7;margin-bottom:.5rem;}
.contoh-box{background:#f8f0f5;border-left:3px solid #e8769a;border-radius:0 10px 10px 0;padding:12px 14px;font-size:13px;color:#4a2040;line-height:1.8;}

/* ===== PERCAKAPAN ===== */
.chat-scene{background:linear-gradient(180deg,#f0f8ff 0%,#fdf5f8 100%);border-radius:16px;border:1px solid #d8e8f8;padding:1.5rem;margin-bottom:1rem;}
.chat-scene-title{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#6090b0;margin-bottom:1.2rem;font-weight:600;display:flex;align-items:center;gap:8px;}
.chat-scene-title::after{content:'';flex:1;height:1px;background:#d0e4f0;}

.chat-row{display:flex;align-items:flex-end;gap:10px;margin-bottom:1.2rem;}
.chat-row.right{flex-direction:row-reverse;}

.chat-avatar{width:42px;height:42px;min-width:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.1);flex-shrink:0;background:#fce8f0;animation:avIn .4s ease both;}
@keyframes avIn{from{opacity:0;transform:scale(.7);}to{opacity:1;transform:scale(1);}}
.chat-avatar.right-av{background:#e8f0f8;}

.chat-bubble-wrap{max-width:70%;display:flex;flex-direction:column;gap:4px;}
.chat-row.right .chat-bubble-wrap{align-items:flex-end;}
.chat-speaker{font-size:10px;font-weight:600;color:#7090a0;letter-spacing:.5px;text-transform:uppercase;padding:0 4px;}
.chat-row.right .chat-speaker{text-align:right;}

.bubble{background:#fff;border-radius:18px 18px 18px 4px;padding:10px 14px;box-shadow:0 2px 10px rgba(0,0,0,.07);position:relative;animation:bubbleIn .4s cubic-bezier(.34,1.56,.64,1) both;}
@keyframes bubbleIn{from{opacity:0;transform:scale(.85) translateY(8px);}to{opacity:1;transform:scale(1) translateY(0);}}
.chat-row.right .bubble{border-radius:18px 18px 4px 18px;background:#fce8f0;}
.bubble-jp{font-size:15px;color:#2a1a2a;margin-bottom:4px;font-weight:400;}
.bubble-id{font-size:12px;color:#8090a0;font-style:italic;}
.chat-row.right .bubble-id{color:#c06080;}

.typing-dots{display:flex;align-items:center;gap:4px;padding:12px 14px;}
.dot{width:7px;height:7px;border-radius:50%;background:#c0c8d0;animation:tdot 1.2s ease-in-out infinite;}
.dot:nth-child(2){animation-delay:.2s;}
.dot:nth-child(3){animation-delay:.4s;}
@keyframes tdot{0%,80%,100%{transform:scale(.8);opacity:.4;}40%{transform:scale(1.1);opacity:1;}}

/* ===== LATIHAN ===== */
.latihan-card{background:#fff;border-radius:14px;border:1px solid #f0d0dc;padding:1.4rem;margin-bottom:1rem;box-shadow:0 2px 8px rgba(232,118,154,.05);}
.soal-num{font-size:11px;font-weight:600;color:#e8769a;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;display:flex;align-items:center;gap:6px;}
.soal-num i{font-size:14px;}
.soal-text{font-size:14px;color:#3a2030;font-weight:500;margin-bottom:12px;line-height:1.5;}
.jawaban-input{width:100%;background:#fdf5f8;border:1.5px solid #f0c8d8;border-radius:10px;padding:10px 14px;font-size:14px;color:#3a2030;outline:none;transition:border-color .2s;font-family:'Segoe UI',sans-serif;}
.jawaban-input:focus{border-color:#e8769a;background:#fff;}
.jawaban-input.benar{border-color:#7cc96e;background:#f0faf0;}
.jawaban-input.salah{border-color:#e85050;background:#fff5f5;}
.hasil-tag{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:500;margin-top:8px;padding:6px 10px;border-radius:8px;}
.hasil-tag.benar{background:#edfaed;color:#3a9a3a;}
.hasil-tag.salah{background:#fdeeed;color:#c02020;}
.kunci-box{background:#fff8e8;border:1px solid #f0d890;border-radius:8px;padding:8px 12px;font-size:13px;color:#806020;margin-top:6px;display:flex;align-items:center;gap:6px;}

.pg-options{display:flex;flex-direction:column;gap:8px;}
.pg-option{display:flex;align-items:center;gap:10px;background:#fdf5f8;border:1.5px solid #f0c8d8;border-radius:10px;padding:10px 14px;cursor:pointer;transition:border-color .2s,background .2s;font-size:14px;color:#3a2030;}
.pg-option:hover{border-color:#e8769a;background:#fff;}
.pg-option input[type="radio"]{accent-color:#c2456e;width:16px;height:16px;flex-shrink:0;}
.pg-option-letter{font-weight:600;color:#c2456e;min-width:18px;}
.pg-option.benar{border-color:#7cc96e;background:#f0faf0;}
.pg-option.salah{border-color:#e85050;background:#fff5f5;}

.jenis-filter{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:1.2rem;}
.jenis-filter-btn{border:1.5px solid #f0c8d8;background:#fff;color:#a0607a;font-size:12px;font-weight:500;padding:8px 16px;border-radius:20px;cursor:pointer;transition:all .2s;font-family:'Segoe UI',sans-serif;}
.jenis-filter-btn:hover{border-color:#e8769a;color:#c2456e;}
.jenis-filter-btn.active{background:linear-gradient(135deg,#e8769a,#c2456e);border-color:transparent;color:#fff;}
.latihan-card.hide{display:none;}

.btn-cek{width:100%;padding:14px;border:none;border-radius:12px;background:linear-gradient(135deg,#e8769a,#c2456e);color:#fff;font-size:15px;font-weight:500;font-family:'Cinzel',serif;letter-spacing:1.5px;cursor:pointer;transition:transform .2s,box-shadow .2s;margin-top:.5rem;}
.btn-cek:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(232,118,154,.4);}
.btn-cek:active{transform:scale(.98);}

.skor-card{background:#fff;border-radius:16px;border:2px solid #f0b8ce;padding:2rem;text-align:center;margin-top:1.5rem;}
.skor-num{font-family:'Cinzel',serif;font-size:42px;font-weight:600;color:#c2456e;margin-bottom:4px;}
.skor-persen{font-size:16px;color:#a08090;margin-bottom:1rem;}
.skor-msg{font-size:14px;padding:10px 16px;border-radius:10px;display:inline-block;font-weight:500;}
.skor-msg.perfect{background:#edfaed;color:#3a9a3a;}
.skor-msg.good{background:#fff8e8;color:#806020;}
.skor-msg.retry{background:#fdeeed;color:#c02020;}
</style>
</head>
<body>

<div class="topbar">
  <a class="logo-a" href="../dashboard.php">
    <div class="logo-circle">
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
        <circle cx="9" cy="7" r="4.5" fill="#fff" opacity=".9"/>
        <path d="M5 13 Q9 11 13 13" stroke="#fff" stroke-width="1.2" fill="none" stroke-linecap="round"/>
        <circle cx="9" cy="7" r="1.5" fill="#e8769a"/>
      </svg>
    </div>
    <span class="logo-txt">Grand Line Nihongo</span>
  </a>
  <a href="belajar.php?level=<?= htmlspecialchars($topik['level']) ?>" class="back-btn">
    <i class="ti ti-arrow-left"></i> Level <?= htmlspecialchars($topik['level']) ?>
  </a>
</div>

<div class="hero">
  <div id="heroPetals"></div>
  <div class="hero-lv"><?= htmlspecialchars($topik['level']) ?></div>
  <div class="hero-title"><?= htmlspecialchars($topik['nama_topik']) ?></div>
  <div class="hero-desc"><?= htmlspecialchars($topik['deskripsi']) ?></div>
</div>

<svg style="display:block;" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
  <path d="M0 0 Q360 40 720 20 Q1080 0 1440 28 L1440 40 L0 40 Z" fill="#fdf5f8"/>
  <rect x="0" y="0" width="1440" height="2" fill="#e8769a" opacity=".3"/>
</svg>

<div class="tabs-wrap">
  <div class="tabs">
    <button class="tab-btn active" onclick="switchTab('materi',this)">
      <i class="ti ti-book"></i> Materi
    </button>
    <button class="tab-btn" onclick="switchTab('percakapan',this)">
      <i class="ti ti-messages"></i> Percakapan
    </button>
    <button class="tab-btn" onclick="switchTab('latihan',this)">
      <i class="ti ti-pencil"></i> Latihan
    </button>
  </div>
</div>

<div class="content">

  <!-- ===== TAB MATERI ===== -->
  <div id="tab-materi" class="tab-panel active">
    <?php
    $mn = 1;
    mysqli_data_seek($materi, 0);
    while($m = mysqli_fetch_assoc($materi)):
    ?>
    <div class="materi-card">
      <div class="materi-head <?= $mn==1?'open':'' ?>" onclick="toggleMateri(this)">
        <div class="materi-head-left">
          <div class="materi-num"><?= $mn ?></div>
          <div class="materi-judul"><?= htmlspecialchars($m['judul']) ?></div>
        </div>
        <i class="ti ti-chevron-down materi-chevron"></i>
      </div>
      <div class="materi-body <?= $mn==1?'open':'' ?>">
        <div class="label-tag">Pola Kalimat</div>
        <div class="box-jepang"><?= htmlspecialchars($m['pola_kalimat']) ?></div>
        <div class="label-tag">Penjelasan</div>
        <div class="penjelasan"><?= nl2br(htmlspecialchars($m['penjelasan'])) ?></div>
        <div class="label-tag">Contoh</div>
        <div class="contoh-box"><?= nl2br(htmlspecialchars($m['contoh'])) ?></div>
      </div>
    </div>
    <?php $mn++; endwhile; ?>
  </div>

  <!-- ===== TAB PERCAKAPAN ===== -->
  <div id="tab-percakapan" class="tab-panel">
    <div class="chat-scene">
      <div class="chat-scene-title"><i class="ti ti-messages"></i> Percakapan</div>
      <?php
      $chatRows = [];
      mysqli_data_seek($percakapan, 0);
      while($p = mysqli_fetch_assoc($percakapan)) $chatRows[] = $p;
      $speakers = [];
      foreach($chatRows as $r){
        if(!in_array($r['pembicara'],$speakers)) $speakers[]=$r['pembicara'];
      }
      foreach($chatRows as $ci => $p):
        $isRight = (array_search($p['pembicara'],$speakers) % 2 === 1);
        $av = getAvatar($p['pembicara'],$avatars);
      ?>
      <div class="chat-row <?= $isRight?'right':'' ?>" style="animation-delay:<?= $ci*.15 ?>s">
        <div class="chat-avatar <?= $isRight?'right-av':'' ?>"><?= $av ?></div>
        <div class="chat-bubble-wrap">
          <div class="chat-speaker"><?= htmlspecialchars($p['pembicara']) ?></div>
          <div class="bubble" style="animation-delay:<?= $ci*.15+.05 ?>s">
            <div class="bubble-jp"><?= htmlspecialchars($p['kalimat_jepang']) ?></div>
            <div class="bubble-id"><?= htmlspecialchars($p['arti_indonesia']) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- ===== TAB LATIHAN ===== -->
  <div id="tab-latihan" class="tab-panel">

    <div class="jenis-filter" id="jenisFilter">
        <button type="button" class="jenis-filter-btn" data-jenis="semua" onclick="filterSoal('semua', this)">Semua</button>
        <?php foreach($jenisList as $jn): ?>
        <button type="button" class="jenis-filter-btn" data-jenis="<?= htmlspecialchars($jn) ?>" onclick="filterSoal('<?= htmlspecialchars($jn) ?>', this)"><?= htmlspecialchars($jn) ?></button>
        <?php endforeach; ?>
    </div>

    <form method="POST" action="detail_topik.php?id=<?= $id ?>">
      <input type="hidden" name="filter_aktif" id="filterAktifInput" value="<?= htmlspecialchars($filterAktif) ?>">
      <?php
      $nomor = 1;
      foreach($latihanRows as $l):
        $lid = $l['id_latihan'];
        $st = isset($hasil[$lid]) ? $hasil[$lid] : '';
      ?>
      <div class="latihan-card" data-jenis="<?= htmlspecialchars($l['jenis_soal']) ?>">
        <div class="soal-num"><i class="ti ti-circle-number-<?= $nomor <= 9 ? $nomor : '9' ?>"></i> Soal <?= $nomor ?></div>
        <div class="soal-text"><?= htmlspecialchars($l['pertanyaan']) ?></div>

        <?php if($l['jenis_soal'] == 'Pilihan Ganda'): ?>

        <?php
        $opsiList = [];
        foreach(['opsi_a','opsi_b','opsi_c','opsi_d'] as $ok){
            if(!empty($l[$ok])) $opsiList[] = $l[$ok];
        }
        $userPilih = isset($_POST['jawaban'][$lid]) ? $_POST['jawaban'][$lid] : '';
        ?>
        <div class="pg-options">
            <?php foreach($opsiList as $oi => $opsiTeks):
                $huruf = chr(65 + $oi); // A, B, C, D
                $isSelected = ($userPilih === $opsiTeks);
                $cls = '';
                if($st == 'benar' && $isSelected) $cls = 'benar';
                elseif($st == 'salah' && $isSelected) $cls = 'salah';
            ?>
            <label class="pg-option <?= $cls ?>">
                <input type="radio" name="jawaban[<?= $lid ?>]" value="<?= htmlspecialchars($opsiTeks) ?>" <?= $isSelected ? 'checked' : '' ?>>
                <span class="pg-option-letter"><?= $huruf ?>.</span>
                <span><?= htmlspecialchars($opsiTeks) ?></span>
            </label>
            <?php endforeach; ?>
        </div>

        <?php else: ?>

        <input type="text" name="jawaban[<?= $lid ?>]"
          class="jawaban-input <?= $st ?>"
          value="<?= isset($_POST['jawaban'][$lid]) ? htmlspecialchars($_POST['jawaban'][$lid]) : '' ?>"
          placeholder="Tulis jawabanmu di sini...">

        <?php endif; ?>

        <input type="hidden" name="kunci[<?= $lid ?>]" value="<?= htmlspecialchars($l['jawaban_benar']) ?>">
        <?php if($st=='benar'): ?>
          <div class="hasil-tag benar"><i class="ti ti-circle-check"></i> Jawaban Benar!</div>
        <?php elseif($st=='salah'): ?>
          <div class="hasil-tag salah"><i class="ti ti-circle-x"></i> Jawaban Salah</div>
          <div class="kunci-box"><i class="ti ti-bulb"></i> Jawaban benar: <strong><?= htmlspecialchars($l['jawaban_benar']) ?></strong></div>
        <?php endif; ?>
      </div>
      <?php $nomor++; endforeach; ?>
      <button type="submit" name="cek" class="btn-cek">🎯 Periksa Jawaban</button>
    </form>

    <?php if(isset($_POST['cek'])): ?>
    <div class="skor-card">
      <div class="skor-num"><?= $skor ?>/<?= $total ?></div>
      <?php $persen = $total > 0 ? round(($skor/$total)*100) : 0; ?>
      <div class="skor-persen">Nilai: <strong><?= $persen ?>%</strong></div>
      <?php if($persen==100): ?>
        <div class="skor-msg perfect">🏆 Hebat! Semua jawaban benar, nakama!</div>
      <?php elseif($persen>=70): ?>
        <div class="skor-msg good">⭐ Bagus! Tinggal sedikit lagi sempurna!</div>
      <?php else: ?>
        <div class="skor-msg retry">📚 Yuk pelajari materi lagi dan coba ulangi!</div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

</div>

<script>
// hero petals
const hp = document.getElementById('heroPetals');
const pc2 = ['rgba(255,210,220,.5)','rgba(255,230,238,.4)','rgba(255,190,210,.45)'];
for(let i=0;i<10;i++){
  const p=document.createElement('div'); p.className='hero-petal';
  const s=5+Math.random()*8;
  p.style.cssText=`width:${s}px;height:${s*1.3}px;left:${Math.random()*100}%;top:${Math.random()*50}%;background:${pc2[i%3]};transform:rotate(${Math.random()*360}deg);--d:${5+Math.random()*6}s;--dl:${Math.random()*4}s;`;
  hp.appendChild(p);
}

// tabs
function switchTab(name, btn){
  document.querySelectorAll('.tab-panel').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('tab-'+name).classList.add('active');
  btn.classList.add('active');

  // auto open latihan tab saat ada hasil
  <?php if(isset($_POST['cek'])): ?>
  if(name==='latihan') document.getElementById('tab-latihan').scrollIntoView({behavior:'smooth',block:'start'});
  <?php endif; ?>
}

// accordion materi
function toggleMateri(head){
  const body = head.nextElementSibling;
  const isOpen = head.classList.contains('open');
  // tutup semua
  document.querySelectorAll('.materi-head').forEach(h=>{
    h.classList.remove('open');
    h.nextElementSibling.classList.remove('open');
    h.nextElementSibling.style.display='none';
  });
  if(!isOpen){
    head.classList.add('open');
    body.classList.add('open');
    body.style.display='block';
  }
}

// init: tampilkan materi pertama, sembunyikan sisanya
document.querySelectorAll('.materi-body').forEach((b,i)=>{
  b.style.display = i===0 ? 'block' : 'none';
});

// filter jenis soal latihan
function filterSoal(jenis, btn){
  document.querySelectorAll('.jenis-filter-btn').forEach(b=>b.classList.remove('active'));
  if(btn) btn.classList.add('active');

  document.querySelectorAll('.latihan-card').forEach(card=>{
    const cocok = (jenis === 'semua' || card.dataset.jenis === jenis);
    card.classList.toggle('hide', !cocok);
    // soal yang disembunyikan tidak ikut dikirim saat submit
    card.querySelectorAll('input').forEach(inp => inp.disabled = !cocok);
  });

  const filterInput = document.getElementById('filterAktifInput');
  if(filterInput) filterInput.value = jenis;
}

// set filter aktif saat halaman dibuka (default: semua, atau sesuai filter terakhir setelah submit)
(function initFilter(){
  const filterAwal = <?= json_encode($filterAktif) ?>;
  const btnAwal = document.querySelector('.jenis-filter-btn[data-jenis="'+CSS.escape(filterAwal)+'"]') || document.querySelector('.jenis-filter-btn[data-jenis="semua"]');
  filterSoal(btnAwal ? btnAwal.dataset.jenis : 'semua', btnAwal);
})();

// kalau ada hasil POST, auto pindah ke tab latihan
<?php if(isset($_POST['cek'])): ?>
document.querySelector('[onclick="switchTab(\'latihan\',this)"]').click();
<?php endif; ?>
</script>
</body>
</html>