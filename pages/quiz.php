<?php 
session_start();
include '../config/koneksi.php'; 

if(!isset($_SESSION['id_user'])){
    header("Location: ../pages/quiz.php");
    exit;
}

$levels = [
    1 => ['name' => 'Hiragana', 'mode' => 'kana',  'col' => 'hiragana', 'target' => 5, 'icon' => 'あ'],
    2 => ['name' => 'Katakana', 'mode' => 'kana',  'col' => 'katakana', 'target' => 5, 'icon' => 'ア'],
    3 => ['name' => 'JLPT N5',  'mode' => 'vocab', 'code' => 'N5',      'target' => 5, 'icon' => '本'],
    4 => ['name' => 'JLPT N4',  'mode' => 'vocab', 'code' => 'N4',      'target' => 5, 'icon' => '語'],
    5 => ['name' => 'JLPT N3',  'mode' => 'vocab', 'code' => 'N3',      'target' => 5, 'icon' => '海'],
];

$id_user = $_SESSION['id_user'];

$qProgress = mysqli_query($conn, "SELECT * FROM progress_user WHERE id_user='$id_user'");

if(mysqli_num_rows($qProgress) == 0){
    mysqli_query($conn, "INSERT INTO progress_user (id_user, level_terbuka, benar, salah) VALUES ('$id_user',1,0,0)");
    $qProgress = mysqli_query($conn, "SELECT * FROM progress_user WHERE id_user='$id_user'");
}

$progress = mysqli_fetch_assoc($qProgress);
$benar    = $progress['benar'];
$salah    = $progress['salah'];
$total_jawaban = $benar + $salah;
$akurasi  = $total_jawaban > 0 ? round(($benar / $total_jawaban) * 100) : 0;
$current_user_level = $progress['level_terbuka'];
$score    = $benar;

$is_playing = isset($_GET['play_level']) && isset($levels[$_GET['play_level']]);
$level_id   = $is_playing ? intval($_GET['play_level']) : 0;
$level_data = $is_playing ? $levels[$level_id] : null;

if ($is_playing && $level_id > $current_user_level) {
    header("Location: ../pages/quiz.php");
    exit;
}

$message = "";
$msg_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_answer    = strtolower(trim($_POST['jawaban']));
    $correct_answer = strtolower(trim($_POST['kunci_jawaban']));

    if ($user_answer == $correct_answer) {
        mysqli_query($conn, "UPDATE progress_user SET benar = benar + 1 WHERE id_user='$id_user'");
        $benar++;
        $msg_type = "success";
        $message  = "✅ Benar! Lanjutkan, Nakama!";

        if($benar >= ($level_id * $level_data['target'])){
            $next_level = $level_id + 1;
            mysqli_query($conn, "UPDATE progress_user SET level_terbuka='$next_level' WHERE id_user='$id_user'");
            $current_user_level = $next_level;
            $msg_type = "level-up";
            $message  = "🎉 Level Selesai! Level berikutnya telah terbuka!";
        }
    } else {
        mysqli_query($conn, "UPDATE progress_user SET salah = salah + 1 WHERE id_user='$id_user'");
        $salah++;
        $msg_type = "error";
        $message  = "❌ Salah! Jawaban benar: <b>$correct_answer</b>";
    }
}

$soal = [];
if ($is_playing) {
    if ($level_data['mode'] == 'kana') {
        $kolom_soal = $level_data['col'];
        $query  = "SELECT $kolom_soal as pertanyaan, romaji as jawaban FROM master_kana ORDER BY RAND() LIMIT 1";
        $result = mysqli_query($conn, $query);
        $data   = mysqli_fetch_assoc($result);
        if ($data) {
            $soal = ['tanya' => $data['pertanyaan'], 'sub' => 'Huruf apa ini?', 'kunci' => $data['jawaban']];
        }
    } elseif ($level_data['mode'] == 'vocab') {
        $lvl_code = $level_data['code'];
        $query  = "SELECT * FROM vocabulary WHERE level = '$lvl_code' ORDER BY RAND() LIMIT 1";
        $result = mysqli_query($conn, $query);
        $data   = mysqli_fetch_assoc($result);
        if ($data) {
            $soal = [
                'tanya' => $data['kanji'] ? $data['kanji'] : $data['hiragana'],
                'sub'   => $data['hiragana'],
                'kunci' => $data['arti']
            ];
        }
    }
    if (empty($soal)) {
        $msg_type = "error";
        $message  = "Database kosong! Tambahkan data dulu.";
    }
}

if(isset($_GET['reset'])){
    mysqli_query($conn, "UPDATE progress_user SET level_terbuka=1, benar=0, salah=0 WHERE id_user='$id_user'");
    header("Location: quiz.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz – Grand Line Nihongo</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&family=Cinzel:wght@700;900&family=Noto+Sans+JP:wght@300;400;500&display=swap');

:root {
  --blue-deep:  #1A3A5C;
  --blue-mid:   #2E6EA6;
  --blue-light: #B8D4E8;
  --blue-ice:   #F0F8FF;
  --blue-pale:  #E3F2FD;
  --gold:       #D4A843;
  --green:      #27ae60;
  --red:        #e74c3c;
  --text-dark:  #1a2e45;
  --text-soft:  #5a7a99;
}

* { margin:0; padding:0; box-sizing:border-box; }

body {
  min-height:100vh;
  font-family:'Noto Sans JP',sans-serif;
  background:var(--blue-ice);
  overflow-x:hidden;
}

#snow-canvas {
  position:fixed; inset:0;
  pointer-events:none; z-index:0;
}

/* ── HEADER ── */
header {
  position:sticky; top:0; z-index:100;
  background:white;
  border-bottom:1px solid rgba(184,212,232,0.5);
  padding:0 32px; height:58px;
  display:flex; align-items:center; justify-content:space-between;
  box-shadow:0 2px 12px rgba(46,110,166,0.08);
}
.header-left { display:flex; align-items:center; gap:10px; }
.logo-circle {
  width:36px; height:36px; border-radius:50%;
  background:linear-gradient(135deg,var(--blue-mid),var(--blue-deep));
  display:flex; align-items:center; justify-content:center;
  font-size:18px;
  box-shadow:0 2px 8px rgba(46,110,166,0.35);
}
.site-name {
  font-family:'Cinzel',serif; font-size:1rem; font-weight:700;
  color:var(--blue-deep); letter-spacing:1px;
}
.site-name span { color:var(--blue-mid); }
.btn-back {
  font-family:'Cinzel',serif; font-size:.75rem; font-weight:700;
  color:var(--blue-deep);
  background:linear-gradient(135deg,#aad4f0,var(--blue-light));
  border:1px solid rgba(46,110,166,0.25);
  padding:7px 18px; border-radius:6px;
  text-decoration:none; letter-spacing:1.5px;
  transition:all .2s; box-shadow:0 1px 6px rgba(46,110,166,0.2);
}
.btn-back:hover { box-shadow:0 3px 14px rgba(46,110,166,0.35); transform:translateY(-1px); }

/* ── HERO ── */
.hero {
  position:relative; z-index:10;
  background:linear-gradient(145deg,#daeeff 0%,#b8d4e8 40%,#7fb8df 70%,#4a90c4 100%);
  padding:40px 20px 50px; text-align:center; overflow:hidden;
}
.hero::before {
  content:''; position:absolute; inset:0;
  background-image:radial-gradient(circle,rgba(255,255,255,.35) 1px,transparent 1px);
  background-size:28px 28px;
}
.hero::after {
  content:''; position:absolute; bottom:-1px; left:0; right:0;
  height:40px; background:var(--blue-ice);
  clip-path:ellipse(55% 100% at 50% 100%);
}
.hero-eyebrow {
  font-family:'Cinzel',serif; font-size:.65rem; letter-spacing:5px;
  color:var(--blue-deep); opacity:.7; margin-bottom:8px;
  position:relative; z-index:1;
}
.hero-title {
  font-family:'Noto Serif JP',serif;
  font-size:clamp(1.8rem,5vw,2.6rem);
  font-weight:700; color:var(--blue-deep); letter-spacing:3px;
  position:relative; z-index:1;
  text-shadow:0 2px 12px rgba(255,255,255,.6);
  animation:fadeDown .7s ease both;
}
.hero-sub {
  font-size:.88rem; color:var(--blue-deep); opacity:.75;
  margin-top:6px; position:relative; z-index:1;
}
.hero-blob {
  position:absolute; border-radius:50%;
  background:rgba(255,255,255,.25);
  animation:blobFloat 6s ease-in-out infinite;
}
.hero-blob.b1{width:80px;height:80px;top:14px;left:40px;}
.hero-blob.b2{width:50px;height:50px;top:20px;right:80px;animation-delay:1.5s;}
.hero-blob.b3{width:36px;height:36px;bottom:50px;right:160px;animation-delay:3s;}

/* ── MAIN ── */
main {
  position:relative; z-index:10;
  max-width:860px; margin:0 auto;
  padding:36px 20px 80px;
}

.section-label {
  display:flex; align-items:center; gap:10px;
  margin-bottom:24px;
}
.section-label::before {
  content:''; width:4px; height:18px;
  background:linear-gradient(to bottom,var(--blue-mid),var(--blue-light));
  border-radius:2px;
}
.section-label span {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:3px; color:var(--text-dark); text-transform:uppercase;
}

/* ── STATS BOX ── */
.stats-box {
  background:white;
  border:1px solid rgba(184,212,232,0.6);
  border-radius:12px;
  padding:24px 32px;
  margin-bottom:28px;
  position:relative; overflow:hidden;
  box-shadow:0 2px 12px rgba(46,110,166,0.07);
  display:grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap:0;
}
.stats-box::before {
  content:''; position:absolute; top:0; left:0; right:0; height:3px;
  background:linear-gradient(90deg,var(--blue-mid),var(--blue-light),#7fb8df);
  border-radius:12px 12px 0 0;
}
.stats-box-title {
  grid-column:1/-1;
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:3px; color:var(--blue-mid); text-transform:uppercase;
  margin-bottom:16px; text-align:center;
}
.stat-item { text-align:center; padding:0 12px; }
.stat-item + .stat-item { border-left:1px solid rgba(184,212,232,0.5); }
.stat-num {
  font-family:'Cinzel',serif; font-size:2rem; font-weight:900;
  color:var(--blue-deep); line-height:1;
}
.stat-num.green { color:var(--green); }
.stat-num.red   { color:var(--red); }
.stat-num.gold  { color:var(--gold); }
.stat-label {
  font-size:.7rem; color:var(--text-soft);
  letter-spacing:2px; margin-top:4px; text-transform:uppercase;
}

/* ── LEVEL GRID ── */
.level-grid {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:16px;
}
@media(max-width:600px){ .level-grid { grid-template-columns:repeat(2,1fr); } }

.level-card {
  background:white;
  border:1px solid rgba(184,212,232,0.6);
  border-radius:12px;
  padding:28px 16px 22px;
  text-align:center;
  text-decoration:none;
  position:relative; overflow:hidden;
  transition:all .25s ease;
  box-shadow:0 2px 12px rgba(46,110,166,0.07);
  display:flex; flex-direction:column; align-items:center; gap:8px;
}
.level-card::before {
  content:''; position:absolute; top:0; left:0; right:0; height:3px;
  border-radius:12px 12px 0 0;
}
.level-card.unlocked::before {
  background:linear-gradient(90deg,var(--blue-mid),var(--blue-light));
}
.level-card.locked::before {
  background:rgba(184,212,232,0.3);
}
.level-card.unlocked:hover {
  transform:translateY(-4px);
  box-shadow:0 10px 32px rgba(46,110,166,0.2);
  border-color:rgba(46,110,166,0.4);
}
.level-card.locked {
  opacity:.6; cursor:not-allowed;
}
.card-kanji {
  font-family:'Noto Serif JP',serif; font-size:2.2rem;
  color:var(--blue-deep); line-height:1;
}
.level-card.locked .card-kanji { color:#aaa; }
.card-name {
  font-family:'Cinzel',serif; font-size:.85rem; font-weight:700;
  letter-spacing:1px;
}
.level-card.unlocked .card-name { color:var(--blue-mid); }
.level-card.locked   .card-name { color:#aaa; }
.card-status {
  font-size:.72rem; letter-spacing:1px;
}
.level-card.unlocked .card-status { color:var(--blue-mid); }
.level-card.locked   .card-status { color:#bbb; }
.card-dot {
  position:absolute; bottom:10px; right:12px;
  width:8px; height:8px; border-radius:50%;
  background:rgba(46,110,166,0.15);
}
.level-card.locked .card-dot { background:rgba(0,0,0,0.06); }

/* ── PLAYING VIEW ── */
.play-header {
  background:white;
  border:1px solid rgba(184,212,232,0.6);
  border-radius:12px;
  padding:16px 24px;
  margin-bottom:20px;
  display:flex; align-items:center; justify-content:space-between;
  box-shadow:0 2px 8px rgba(46,110,166,0.07);
  position:relative; overflow:hidden;
}
.play-header::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:linear-gradient(90deg,var(--blue-mid),var(--blue-light));
  border-radius:12px 12px 0 0;
}
.play-level-name {
  font-family:'Cinzel',serif; font-size:.85rem; font-weight:700;
  color:var(--blue-deep); letter-spacing:1px;
}
.play-score {
  font-family:'Cinzel',serif; font-size:.85rem;
  color:var(--blue-mid); letter-spacing:1px;
}
.play-score b { color:var(--blue-deep); }

/* ALERT */
.alert {
  border-radius:10px; padding:14px 20px;
  margin-bottom:18px; font-size:.9rem;
  text-align:center; font-weight:500;
  animation:popIn .3s ease;
}
.alert.success { background:#e8f8f0; border:1px solid #a8e6c0; color:#1a6b3a; }
.alert.error   { background:#fdf0ef; border:1px solid #f5c0bc; color:#922b21; }
.alert.level-up{
  background:linear-gradient(135deg,#e8f4fd,#d4ecf7);
  border:1px solid var(--blue-light); color:var(--blue-deep);
  font-family:'Cinzel',serif; letter-spacing:1px;
}

/* QUIZ CARD */
.quiz-card {
  background:white;
  border:1px solid rgba(184,212,232,0.6);
  border-radius:12px;
  padding:36px 40px 28px;
  text-align:center;
  box-shadow:0 4px 20px rgba(46,110,166,0.1);
  position:relative; overflow:hidden;
  animation:fadeUp .4s ease both;
}
.quiz-card::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:linear-gradient(90deg,var(--blue-mid),var(--blue-light),#7fb8df);
  border-radius:12px 12px 0 0;
}
.quiz-prompt {
  font-family:'Cinzel',serif; font-size:.68rem; font-weight:700;
  letter-spacing:3px; color:var(--text-soft); margin-bottom:20px;
  text-transform:uppercase;
}
.soal-besar {
  font-family:'Noto Serif JP',serif;
  font-size:clamp(3rem,10vw,5rem);
  font-weight:700; color:var(--blue-deep);
  line-height:1.2; margin-bottom:8px;
}
.soal-besar .sub {
  display:block; font-size:1rem;
  color:var(--text-soft); font-weight:400;
  letter-spacing:2px; margin-top:6px;
}
.card-divider {
  width:60px; height:2px;
  background:linear-gradient(90deg,transparent,var(--blue-light),transparent);
  margin:20px auto; border-radius:1px;
}
.quiz-card input[type=text] {
  width:100%; max-width:360px;
  padding:12px 18px; border-radius:8px;
  border:1.5px solid rgba(184,212,232,0.8);
  font-family:'Noto Sans JP',sans-serif; font-size:1rem;
  color:var(--text-dark);
  outline:none; transition:border-color .2s, box-shadow .2s;
  background:#f8fcff;
  text-align:center;
  display:block; margin:0 auto 16px;
}
.quiz-card input[type=text]:focus {
  border-color:var(--blue-mid);
  box-shadow:0 0 0 3px rgba(46,110,166,0.12);
}
.btn-jawab {
  font-family:'Cinzel',serif; font-size:.8rem; font-weight:700;
  letter-spacing:2px; color:white;
  background:linear-gradient(135deg,var(--blue-mid),var(--blue-deep));
  border:none; padding:12px 36px; border-radius:8px;
  cursor:pointer; transition:all .2s;
  box-shadow:0 3px 12px rgba(46,110,166,0.35);
}
.btn-jawab:hover {
  box-shadow:0 6px 20px rgba(46,110,166,0.5);
  transform:translateY(-2px);
}
.quiz-nav {
  margin-top:24px; display:flex; justify-content:space-between; align-items:center;
}
.btn-menyerah {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  color:var(--red); text-decoration:none; letter-spacing:1px;
  opacity:.7; transition:opacity .2s;
}
.btn-menyerah:hover { opacity:1; }
.btn-skip {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  color:var(--blue-mid); text-decoration:none; letter-spacing:1px;
  padding:7px 16px; border-radius:6px;
  border:1px solid rgba(46,110,166,0.3);
  background:rgba(184,212,232,0.2);
  transition:all .2s;
}
.btn-skip:hover {
  background:rgba(184,212,232,0.5);
  border-color:var(--blue-mid);
}

/* DEV RESET */
.dev-reset {
  text-align:center; margin-top:40px; opacity:.4;
}
.dev-reset a {
  font-size:.75rem; color:var(--text-soft); text-decoration:none;
  font-family:'Cinzel',serif; letter-spacing:1px;
}

/* FOOTER */
footer {
  position:relative; z-index:10; text-align:center;
  padding:20px; font-family:'Cinzel',serif;
  font-size:.7rem; letter-spacing:3px; color:rgba(46,110,166,0.45);
}
footer strong { color:var(--blue-mid); }

/* KEYFRAMES */
@keyframes fadeDown { from{opacity:0;transform:translateY(-16px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeUp   { from{opacity:0;transform:translateY(20px)}  to{opacity:1;transform:translateY(0)} }
@keyframes popIn    { from{opacity:0;transform:scale(.95)}        to{opacity:1;transform:scale(1)} }
@keyframes blobFloat{ 0%,100%{transform:translateY(0) scale(1)}   50%{transform:translateY(-10px) scale(1.05)} }
</style>
</head>
<body>

<canvas id="snow-canvas"></canvas>

<!-- HEADER -->
<header>
  <div class="header-left">
    <div class="logo-circle">☠️</div>
    <div class="site-name">Grand Line <span>Nihongo</span></div>
  </div>
  <a href="../dashboard.php" class="btn-back">← Kembali</a>
</header>

<!-- HERO -->
<div class="hero">
  <div class="hero-blob b1"></div>
  <div class="hero-blob b2"></div>
  <div class="hero-blob b3"></div>
  <div class="hero-eyebrow">GRAND LINE NIHONGO</div>
  <div class="hero-title">🏴‍☠️ クイズ挑戦</div>
  <div class="hero-sub">Jawab <?= $levels[1]['target'] ?> soal benar untuk membuka level selanjutnya ❄</div>
</div>

<!-- MAIN -->
<main>

<?php if (!$is_playing): ?>

  <!-- STATS -->
  <div class="section-label"><span>Statistik Belajar</span></div>
  <div class="stats-box" style="animation:fadeUp .5s ease both;">
    <div class="stats-box-title">📊 Progress Nakama</div>
    <div class="stat-item">
      <div class="stat-num green"><?= $benar ?></div>
      <div class="stat-label">Benar</div>
    </div>
    <div class="stat-item">
      <div class="stat-num red"><?= $salah ?></div>
      <div class="stat-label">Salah</div>
    </div>
    <div class="stat-item">
      <div class="stat-num gold"><?= $akurasi ?>%</div>
      <div class="stat-label">Akurasi</div>
    </div>
  </div>

  <!-- LEVEL GRID -->
  <div class="section-label"><span>Pilih Tantangan</span></div>
  <div class="level-grid">
    <?php foreach ($levels as $id => $lvl):
      $locked = $id > $current_user_level;
      $link   = $locked ? '#' : "?play_level=$id";
    ?>
    <a href="<?= $link ?>" class="level-card <?= $locked ? 'locked' : 'unlocked' ?>">
      <div class="card-kanji"><?= $lvl['icon'] ?></div>
      <div class="card-name"><?= $lvl['name'] ?></div>
      <div class="card-status"><?= $locked ? '🔒 Terkunci' : 'Mulai →' ?></div>
      <div class="card-dot"></div>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="dev-reset">
    <a href="../pages/quiz.php?reset=1">[Dev] Reset Progress</a>
  </div>

<?php else: ?>

  <!-- PLAY HEADER -->
  <div class="play-header">
    <span class="play-level-name">⚓ <?= $level_data['name'] ?></span>
    <span class="play-score">Skor: <b><?= $score ?></b> / <?= $level_id * $level_data['target'] ?></span>
  </div>

  <!-- ALERT -->
  <?php if($message): ?>
  <div class="alert <?= $msg_type ?>"><?= $message ?></div>
  <?php endif; ?>

  <!-- QUIZ CARD -->
  <?php if (!empty($soal)): ?>
  <div class="quiz-card">
    <div class="quiz-prompt">Jawab pertanyaan ini</div>
    <div class="soal-besar">
      <?= htmlspecialchars($soal['tanya']) ?>
      <span class="sub"><?= htmlspecialchars($soal['sub']) ?></span>
    </div>
    <div class="card-divider"></div>
    <form method="POST" action="">
      <input type="hidden" name="kunci_jawaban" value="<?= htmlspecialchars($soal['kunci']) ?>">
      <input type="text" name="jawaban" placeholder="Tulis jawabanmu di sini..." required autocomplete="off" autofocus>
      <button type="submit" class="btn-jawab">⚓ Jawab</button>
    </form>
    <div class="quiz-nav">
      <a href="../pages/quiz.php" class="btn-menyerah">← Menyerah</a>
      <a href="../pages/quiz.php?play_level=<?= $level_id ?>" class="btn-skip">Soal Lain →</a>
    </div>
  </div>
  <?php endif; ?>

<?php endif; ?>

</main>

<footer>
  ❄ <strong>Grand Line Nihongo</strong> — Belajar dengan hati nakama sejati ❄
</footer>

<script>
// SNOWFALL
const canvas = document.getElementById('snow-canvas');
const ctx    = canvas.getContext('2d');
let W = canvas.width  = window.innerWidth;
let H = canvas.height = window.innerHeight;
window.addEventListener('resize', () => {
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
});
const flakes = Array.from({ length: 90 }, () => ({
  x:       Math.random() * window.innerWidth,
  y:       Math.random() * window.innerHeight,
  r:       Math.random() * 2.8 + 0.4,
  speed:   Math.random() * 0.9 + 0.25,
  drift:   (Math.random() - 0.5) * 0.4,
  opacity: Math.random() * 0.4 + 0.1,
}));
(function animate() {
  ctx.clearRect(0, 0, W, H);
  for (const f of flakes) {
    f.y += f.speed; f.x += f.drift;
    if (f.y > H + 8) { f.y = -8; f.x = Math.random() * W; }
    if (f.x > W + 8) f.x = -8;
    if (f.x < -8)    f.x = W + 8;
    ctx.beginPath();
    ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(184,212,232,${f.opacity})`;
    ctx.fill();
  }
  requestAnimationFrame(animate);
})();
</script>
</body>
</html>