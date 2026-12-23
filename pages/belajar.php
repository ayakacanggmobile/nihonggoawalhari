<?php
session_start();
include '../config/koneksi.php';

$level = isset($_GET['level']) ? $_GET['level'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Belajar Jepang - Grand Line Nihongo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{min-height:100vh;background:#fdf5f8;font-family:'Segoe UI',sans-serif;color:#3a2030;}

/* topbar */
.topbar{background:#fff;border-bottom:1.5px solid #f0b8ce;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}
.logo-a{display:flex;align-items:center;gap:10px;text-decoration:none;}
.logo-circle{width:34px;height:34px;border-radius:50%;background:#e8769a;display:flex;align-items:center;justify-content:center;}
.logo-txt{font-family:'Cinzel',serif;font-size:14px;font-weight:600;color:#c2456e;letter-spacing:1px;}
.back-btn{display:flex;align-items:center;gap:6px;font-size:13px;color:#a0607a;text-decoration:none;padding:6px 12px;border-radius:8px;border:1px solid #f0b8ce;transition:all .2s;}
.back-btn:hover{background:#fce8f0;color:#c2456e;}

/* hero */
.hero{background:linear-gradient(135deg,#e8323a 0%,#c2456e 50%,#e8769a 100%);padding:3rem 2rem 5rem;text-align:center;position:relative;overflow:hidden;}
.hero-cloud{position:absolute;background:rgba(255,255,255,.08);border-radius:50px;animation:drift var(--d) ease-in-out infinite alternate;}
@keyframes drift{from{transform:translateX(0);}to{transform:translateX(15px);}}
.hero-petal{position:absolute;border-radius:50% 0 50% 0;opacity:0;animation:hpfall var(--d) ease-in var(--dl) infinite;}
@keyframes hpfall{0%{opacity:0;transform:translateY(-5px) rotate(0deg);}20%{opacity:.5;}80%{opacity:.3;}100%{opacity:0;transform:translateY(200px) rotate(360deg) translateX(20px);}}
.hero-tag{font-size:11px;letter-spacing:3px;color:rgba(255,255,255,.65);text-transform:uppercase;margin-bottom:10px;}
.hero-jp{font-size:36px;color:#fff;font-weight:400;margin-bottom:6px;text-shadow:0 2px 20px rgba(0,0,0,.15);}
.hero-sub{font-size:14px;color:rgba(255,255,255,.8);margin-bottom:0;}

/* wave */
.wave-sep{display:block;margin-top:-2px;background:#fdf5f8;}

/* level section */
.section{max-width:900px;margin:0 auto;padding:0 2rem 4rem;}
.section-title{font-size:12px;letter-spacing:2px;color:#c2456e;text-transform:uppercase;font-weight:600;margin-bottom:1.4rem;margin-top:-2.5rem;display:flex;align-items:center;gap:10px;}
.section-title::after{content:'';flex:1;height:1px;background:#f0b8ce;}

/* level cards */
.level-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:.7rem;margin-bottom:2.5rem;}
.level-card{background:#fff;border-radius:14px;border:2px solid transparent;padding:1rem .6rem 1.6rem;text-align:center;text-decoration:none;color:inherit;transition:all .3s;position:relative;overflow:hidden;box-shadow:0 2px 12px rgba(232,118,154,.08);}
.level-card::before{content:'';position:absolute;inset:0;opacity:0;transition:opacity .3s;}
.level-card.n5{border-color:#f7b8cc;}
.level-card.n5:hover{border-color:#e8769a;background:#fff9fb;}
.level-card.n5::before{background:linear-gradient(135deg,rgba(247,184,204,.08),transparent);}
.level-card.n4{border-color:#b0d4f0;}
.level-card.n4:hover{border-color:#6ca0d4;background:#f5f9fd;}
.level-card.n4::before{background:linear-gradient(135deg,rgba(108,160,212,.08),transparent);}
.level-card.n3{border-color:#b0e0b0;}
.level-card.n3:hover{border-color:#7cc96e;background:#f5fbf5;}
.level-card.n3::before{background:linear-gradient(135deg,rgba(124,201,110,.08),transparent);}
.level-card.n2{border-color:#c9b8f0;}
.level-card.n2:hover{border-color:#8f6cd4;background:#f8f5fd;}
.level-card.n2::before{background:linear-gradient(135deg,rgba(143,108,212,.08),transparent);}
.level-card.n1{border-color:#f0d0a0;}
.level-card.n1:hover{border-color:#d4a03a;background:#fdf9f2;}
.level-card.n1::before{background:linear-gradient(135deg,rgba(212,160,58,.08),transparent);}
.level-card.active-lv{transform:translateY(-4px);box-shadow:0 8px 28px rgba(232,118,154,.22);}
.level-card.active-lv.n5{border-color:#e8769a;background:#fff9fb;}
.level-card.active-lv.n4{border-color:#6ca0d4;background:#f5f9fd;}
.level-card.active-lv.n3{border-color:#7cc96e;background:#f5fbf5;}
.level-card.active-lv.n2{border-color:#8f6cd4;background:#f8f5fd;}
.level-card.active-lv.n1{border-color:#d4a03a;background:#fdf9f2;}
.lv-badge{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .6rem;font-family:'Cinzel',serif;font-size:13px;font-weight:600;color:#fff;}
.lv-badge.n5{background:linear-gradient(135deg,#e8769a,#c2456e);}
.lv-badge.n4{background:linear-gradient(135deg,#6ca0d4,#3a70a4);}
.lv-badge.n3{background:linear-gradient(135deg,#7cc96e,#4aa43a);}
.lv-badge.n2{background:linear-gradient(135deg,#a98cdc,#6c4aa4);}
.lv-badge.n1{background:linear-gradient(135deg,#e0b060,#b47a1a);}
.lv-title{font-family:'Cinzel',serif;font-size:14px;font-weight:600;margin-bottom:3px;}
.lv-title.n5{color:#c2456e;}
.lv-title.n4{color:#3a70a4;}
.lv-title.n3{color:#4aa43a;}
.lv-title.n2{color:#6c4aa4;}
.lv-title.n1{color:#b47a1a;}
.lv-desc{font-size:10.5px;color:#a08090;margin-bottom:.7rem;line-height:1.4;}
.lv-stat{font-size:9.5px;padding:3px 8px;border-radius:20px;font-weight:500;}
.lv-stat.n5{background:#fce8f0;color:#c2456e;}
.lv-stat.n4{background:#e8f0f8;color:#3a70a4;}
.lv-stat.n3{background:#e8f5e8;color:#4aa43a;}
.lv-stat.n2{background:#f0e8fc;color:#6c4aa4;}
.lv-stat.n1{background:#fcf0dc;color:#b47a1a;}
.lv-arrow{position:absolute;bottom:8px;right:10px;font-size:14px;opacity:.3;transition:all .3s;}
.level-card:hover .lv-arrow,.level-card.active-lv .lv-arrow{opacity:.7;transform:translateX(3px);}

/* info strip */
.info-strip{background:#fff;border-radius:14px;border:1px solid #f0b8ce;padding:1.2rem 1.5rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2.5rem;}
.info-item{text-align:center;}
.info-num{font-family:'Cinzel',serif;font-size:22px;font-weight:600;color:#c2456e;}
.info-lbl{font-size:11px;color:#a08090;margin-top:2px;}

/* topics section */
#topicsSection{scroll-margin-top:76px;}
.topics-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem;}
.topics-title-txt{font-family:'Cinzel',serif;font-size:16px;color:#c2456e;}
.topics-lv-tag{font-size:11px;padding:4px 12px;border-radius:20px;font-weight:500;}
.topics-lv-tag.n5{background:#fce8f0;color:#c2456e;}
.topics-lv-tag.n4{background:#e8f0f8;color:#3a70a4;}
.topics-lv-tag.n3{background:#e8f5e8;color:#4aa43a;}
.topics-lv-tag.n2{background:#f0e8fc;color:#6c4aa4;}
.topics-lv-tag.n1{background:#fcf0dc;color:#b47a1a;}
.topic-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:1rem;}
.topic-card{background:#fff;border-radius:14px;border:1px solid #f0d0dc;padding:1.3rem;text-decoration:none;color:inherit;display:flex;align-items:flex-start;gap:12px;transition:all .25s;animation:tcardIn .4s ease both;}
@keyframes tcardIn{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
.topic-card:hover{border-color:#e8769a;box-shadow:0 4px 16px rgba(232,118,154,.12);transform:translateY(-2px);}
.topic-icon{width:40px;height:40px;min-width:40px;border-radius:10px;background:#fce8f0;display:flex;align-items:center;justify-content:center;font-size:18px;}
.topic-body{flex:1;}
.topic-name{font-size:14px;font-weight:500;color:#4a2040;margin-bottom:4px;}
.topic-desc{font-size:12px;color:#a08090;line-height:1.4;margin-bottom:8px;}
.topic-open{font-size:11px;color:#e8769a;font-weight:500;display:flex;align-items:center;gap:4px;}
.topic-open i{font-size:13px;}
.empty-state{text-align:center;padding:3rem;color:#c0a0b0;grid-column:1/-1;}
.empty-state i{font-size:40px;margin-bottom:10px;display:block;opacity:.4;}

@media (max-width:700px){
  .level-grid{grid-template-columns:repeat(2,1fr);}
}
@media (max-width:420px){
  .level-grid{grid-template-columns:1fr;}
}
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
  <a href="../dashboard.php" class="back-btn"><i class="ti ti-arrow-left"></i> Kembali ke Dashboard</a>
</div>

<div class="hero">
  <div class="hero-cloud" style="width:100px;height:34px;top:15%;left:5%;--d:7s;"></div>
  <div class="hero-cloud" style="width:70px;height:24px;top:25%;right:8%;--d:9s;"></div>
  <div id="heroPetals"></div>
  <div class="hero-tag">Grand Line Nihongo</div>
  <div class="hero-jp">🎓 Belajar Jepang</div>
  <div class="hero-sub">Pilih level dan mulai petualangan belajarmu, nakama!</div>
</div>

<svg style="display:block;background:#e8769a;" viewBox="0 0 1440 48" preserveAspectRatio="none" height="48">
  <path d="M0 0 Q360 48 720 24 Q1080 0 1440 32 L1440 48 L0 48 Z" fill="#fdf5f8"/>
</svg>

<div class="section">

  <div class="section-title">Pilih Level JLPT</div>

  <div class="level-grid">
    <a href="?level=N5#topicsSection" class="level-card n5 <?= $level=='N5'?'active-lv':'' ?>">
      <div class="lv-badge n5">N5</div>
      <div class="lv-title n5">Level N5</div>
      <div class="lv-desc">Dasar bahasa Jepang.<br>Kosakata & pola kalimat sederhana sehari-hari.</div>
      <span class="lv-stat n5">Pemula</span>
      <i class="ti ti-chevron-right lv-arrow"></i>
    </a>
    <a href="?level=N4#topicsSection" class="level-card n4 <?= $level=='N4'?'active-lv':'' ?>">
      <div class="lv-badge n4">N4</div>
      <div class="lv-title n4">Level N4</div>
      <div class="lv-desc">Dasar lanjut.<br>Memahami percakapan dan teks sederhana.</div>
      <span class="lv-stat n4">Dasar Lanjut</span>
      <i class="ti ti-chevron-right lv-arrow"></i>
    </a>
    <a href="?level=N3#topicsSection" class="level-card n3 <?= $level=='N3'?'active-lv':'' ?>">
      <div class="lv-badge n3">N3</div>
      <div class="lv-title n3">Level N3</div>
      <div class="lv-desc">Menengah.<br>Memahami situasi sehari-hari dengan lancar.</div>
      <span class="lv-stat n3">Menengah</span>
      <i class="ti ti-chevron-right lv-arrow"></i>
    </a>
    <a href="?level=N2#topicsSection" class="level-card n2 <?= $level=='N2'?'active-lv':'' ?>">
      <div class="lv-badge n2">N2</div>
      <div class="lv-title n2">Level N2</div>
      <div class="lv-desc">Menengah Atas.<br>Memahami bahasa Jepang dalam situasi sehari-hari yang lebih kompleks.</div>
      <span class="lv-stat n2">Menengah Atas</span>
      <i class="ti ti-chevron-right lv-arrow"></i>
    </a>
    <a href="?level=N1#topicsSection" class="level-card n1 <?= $level=='N1'?'active-lv':'' ?>">
      <div class="lv-badge n1">N1</div>
      <div class="lv-title n1">Level N1</div>
      <div class="lv-desc">Mahir.<br>Memahami bahasa Jepang tingkat tinggi seperti penutur asli dalam berbagai situasi.</div>
      <span class="lv-stat n1">Mahir</span>
      <i class="ti ti-chevron-right lv-arrow"></i>
    </a>
  </div>

  <div class="info-strip">
    <div class="info-item"><div class="info-num">5</div><div class="info-lbl">Level JLPT</div></div>
    <div class="info-item"><div class="info-num">N5–N1</div><div class="info-lbl">Range Level</div></div>
    <div class="info-item"><div class="info-num">🏴‍☠️</div><div class="info-lbl">Nakama Belajar</div></div>
  </div>

  <?php if($level != ''): ?>
  <div id="topicsSection">
  <div class="topics-header">
    <div class="topics-title-txt">Topik — Level <?= htmlspecialchars($level) ?></div>
    <span class="topics-lv-tag <?= strtolower($level) ?>"><?= htmlspecialchars($level) ?></span>
  </div>
  <div class="topic-grid">
    <?php
    $icons = ['📖','✏️','💬','🗾','🏮','🌸','⛩️','🍜','🎋','🎴','🎎','🗻'];
    $ic = 0;
    $topik = mysqli_query($conn, "SELECT * FROM topik WHERE level='$level' ORDER BY nama_topik");
    if(mysqli_num_rows($topik) == 0):
    ?>
    <div class="empty-state">
      <i class="ti ti-book-off"></i>
      Belum ada topik untuk level <?= htmlspecialchars($level) ?>.
    </div>
    <?php else: while($row = mysqli_fetch_assoc($topik)): ?>
    <a href="detail_topik.php?id=<?= $row['id_topik'] ?>" class="topic-card" style="animation-delay:<?= $ic*.07 ?>s">
      <div class="topic-icon"><?= $icons[$ic % count($icons)] ?></div>
      <div class="topic-body">
        <div class="topic-name"><?= htmlspecialchars($row['nama_topik']) ?></div>
        <div class="topic-desc"><?= htmlspecialchars($row['deskripsi']) ?></div>
        <div class="topic-open"><i class="ti ti-book-open"></i> Buka Materi</div>
      </div>
    </a>
    <?php $ic++; endwhile; endif; ?>
  </div>
  </div>
  <?php endif; ?>

</div>

<script>
const hp = document.getElementById('heroPetals');
const pc = ['rgba(255,200,215,.5)','rgba(255,230,235,.4)','rgba(255,180,200,.45)'];
for(let i=0;i<12;i++){
  const p=document.createElement('div'); p.className='hero-petal';
  const s=6+Math.random()*8;
  p.style.cssText=`width:${s}px;height:${s*1.3}px;left:${Math.random()*100}%;top:${Math.random()*40}%;background:${pc[i%3]};transform:rotate(${Math.random()*360}deg);--d:${5+Math.random()*6}s;--dl:${Math.random()*5}s;`;
  hp.appendChild(p);
}

// Auto-scroll ke bagian topik begitu level dipilih (biar keliatan ada perubahan)
const topicsSection = document.getElementById('topicsSection');
if (topicsSection) {
  setTimeout(() => {
    topicsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 150);
}
</script>
</body>
</html>