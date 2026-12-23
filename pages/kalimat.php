<?php
include "../config/koneksi.php";

$data = mysqli_query(
    $conn,
    "SELECT * FROM sentences ORDER BY level ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalimat Jepang – Grand Line Nihongo</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&family=Cinzel:wght@700;900&family=Noto+Sans+JP:wght@300;400;500&display=swap');

  :root {
    --blue-deep:  #1A3A5C;
    --blue-mid:   #2E6EA6;
    --blue-light: #B8D4E8;
    --blue-ice:   #F0F8FF;
    --text-dark:  #1a2e45;
    --text-soft:  #5a7a99;
  }

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    min-height: 100vh;
    font-family: 'Noto Sans JP', sans-serif;
    background: var(--blue-ice);
    overflow-x: hidden;
  }

  /* SNOW */
  #snow-canvas {
    position: fixed; inset: 0;
    pointer-events: none; z-index: 0;
  }

  /* HEADER */
  header {
    position: sticky; top: 0; z-index: 100;
    background: white;
    border-bottom: 1px solid rgba(184,212,232,0.5);
    padding: 0 32px; height: 58px;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 2px 12px rgba(46,110,166,0.08);
  }
  .header-left { display:flex; align-items:center; gap:10px; }
  .logo-circle {
    width:36px; height:36px; border-radius:50%;
    background: linear-gradient(135deg, var(--blue-mid), var(--blue-deep));
    display:flex; align-items:center; justify-content:center;
    box-shadow: 0 2px 8px rgba(46,110,166,0.35);
    font-size: 18px; line-height:1;
  }
  .site-name {
    font-family:'Cinzel',serif; font-size:1rem; font-weight:700;
    color:var(--blue-deep); letter-spacing:1px;
  }
  .site-name span { color:var(--blue-mid); }
  .header-right { display:flex; align-items:center; gap:16px; }
  .header-user { font-size:.85rem; color:var(--text-soft); }
  .header-user strong { color:var(--text-dark); }
  .btn-kembali {
    font-family:'Cinzel',serif; font-size:.75rem; font-weight:700;
    color:var(--blue-deep);
    background: linear-gradient(135deg, #aad4f0, var(--blue-light));
    border: 1px solid rgba(46,110,166,0.25);
    padding:7px 18px; border-radius:6px;
    cursor:pointer; letter-spacing:1.5px; text-decoration:none;
    transition:all .2s ease;
    box-shadow: 0 1px 6px rgba(46,110,166,0.2);
  }
  .btn-kembali:hover {
    box-shadow: 0 3px 14px rgba(46,110,166,0.35);
    transform: translateY(-1px);
  }

  /* HERO */
  .hero {
    position:relative; z-index:10;
    background: linear-gradient(145deg, #daeeff 0%, #b8d4e8 40%, #7fb8df 70%, #4a90c4 100%);
    padding:44px 20px 52px; text-align:center; overflow:hidden;
  }
  .hero::before {
    content:''; position:absolute; inset:0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.35) 1px, transparent 1px);
    background-size:28px 28px;
  }
  .hero::after {
    content:''; position:absolute; bottom:-1px; left:0; right:0;
    height:40px; background:var(--blue-ice);
    clip-path: ellipse(55% 100% at 50% 100%);
  }
  .hero-eyebrow {
    font-family:'Cinzel',serif; font-size:.65rem; letter-spacing:5px;
    color:var(--blue-deep); opacity:.7; margin-bottom:10px;
    position:relative; z-index:1;
  }
  .hero-title {
    font-family:'Noto Serif JP',serif;
    font-size: clamp(1.8rem,5vw,2.8rem);
    font-weight:700; color:var(--blue-deep); letter-spacing:4px;
    position:relative; z-index:1;
    text-shadow:0 2px 12px rgba(255,255,255,0.6);
    animation:fadeDown .7s ease both;
  }
  .hero-sub {
    font-size:.9rem; color:var(--blue-deep); opacity:.75;
    margin-top:8px; position:relative; z-index:1;
    animation:fadeDown .9s ease both;
  }
  .hero-badge-row {
    margin-top:18px; display:flex; gap:10px; justify-content:center;
    position:relative; z-index:1; animation:fadeDown 1.1s ease both;
  }
  .hero-badge {
    font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
    letter-spacing:2px; padding:8px 20px; border-radius:20px;
    display:inline-flex; align-items:center; gap:6px;
  }
  .hero-badge.primary {
    background:var(--blue-deep); color:var(--blue-light);
    box-shadow:0 3px 14px rgba(26,58,92,0.35);
  }
  .hero-badge.secondary {
    background:white; color:var(--blue-mid);
    border:1px solid rgba(46,110,166,0.3);
    box-shadow:0 2px 8px rgba(46,110,166,0.15);
  }
  .hero-blob {
    position:absolute; border-radius:50%;
    background:rgba(255,255,255,0.25);
    animation:blobFloat 6s ease-in-out infinite;
  }
  .hero-blob.b1{width:80px;height:80px;top:14px;left:40px;animation-delay:0s;}
  .hero-blob.b2{width:50px;height:50px;top:20px;right:80px;animation-delay:1.5s;}
  .hero-blob.b3{width:36px;height:36px;bottom:50px;right:160px;animation-delay:3s;}

  /* MAIN */
  main {
    position:relative; z-index:10;
    max-width:820px; margin:0 auto;
    padding:36px 20px 80px;
  }
  .section-label {
    display:flex; align-items:center; gap:10px;
    margin-bottom:24px; animation:fadeDown .6s ease both;
  }
  .section-label::before {
    content:''; width:4px; height:18px;
    background:linear-gradient(to bottom,var(--blue-mid),var(--blue-light));
    border-radius:2px; flex-shrink:0;
  }
  .section-label span {
    font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
    letter-spacing:3px; color:var(--text-dark); text-transform:uppercase;
  }

  /* CARD */
  .sentence-card {
    background:white;
    border:1px solid rgba(184,212,232,0.6);
    border-radius:12px; margin-bottom:16px;
    padding:30px 36px 24px; text-align:center;
    position:relative; overflow:hidden;
    opacity:0; transform:translateY(24px);
    transition:opacity .55s ease, transform .55s ease,
                box-shadow .25s ease, border-color .25s ease;
    box-shadow:0 2px 12px rgba(46,110,166,0.07);
  }
  .sentence-card.visible { opacity:1; transform:translateY(0); }
  .sentence-card:hover {
    box-shadow:0 8px 32px rgba(46,110,166,0.18);
    border-color:rgba(46,110,166,0.4);
    transform:translateY(-3px);
  }
  .sentence-card::before {
    content:''; position:absolute; top:0;left:0;right:0; height:3px;
    background:linear-gradient(90deg,var(--blue-mid),var(--blue-light),#7fb8df);
    border-radius:12px 12px 0 0;
  }
  .card-dot {
    position:absolute; bottom:10px; right:14px;
    width:8px; height:8px; border-radius:50%;
    background:rgba(46,110,166,0.15);
  }
  .sentence-jp {
    font-family:'Noto Serif JP',serif; font-size:1.9rem;
    font-weight:700; color:var(--blue-deep);
    letter-spacing:3px; margin-bottom:14px; line-height:1.5;
  }
  .card-divider {
    width:60px; height:2px;
    background:linear-gradient(90deg,transparent,var(--blue-light),transparent);
    margin:0 auto 14px; border-radius:1px;
  }
  .meta-row {
    font-size:.875rem; color:var(--text-dark);
    margin-bottom:5px; display:flex;
    justify-content:center; align-items:baseline; gap:8px;
  }
  .meta-label {
    font-family:'Cinzel',serif; font-size:.68rem; font-weight:700;
    color:var(--blue-mid); letter-spacing:2px;
    min-width:52px; text-align:right;
  }
  .jlpt-badge {
    display:inline-flex; align-items:center; justify-content:center;
    margin-top:10px; padding:4px 14px; border-radius:20px;
    font-family:'Cinzel',serif; font-size:.7rem; font-weight:700;
    letter-spacing:2px;
    background:linear-gradient(135deg,var(--blue-mid),var(--blue-deep));
    color:var(--blue-light);
    box-shadow:0 2px 8px rgba(46,110,166,0.3);
    position:relative; overflow:hidden;
  }
  .jlpt-badge::after {
    content:''; position:absolute; top:0; left:-80%;
    width:60%; height:100%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,0.25),transparent);
    animation:shimmer 3.5s infinite;
  }

  .wave-sep {
    text-align:center; color:rgba(46,110,166,0.25);
    font-size:1rem; letter-spacing:6px;
    margin:4px 0 8px; animation:pulse 5s ease-in-out infinite;
  }

  footer {
    position:relative; z-index:10; text-align:center;
    padding:20px; font-family:'Cinzel',serif;
    font-size:.7rem; letter-spacing:3px; color:rgba(46,110,166,0.5);
  }
  footer strong { color:var(--blue-mid); }

  @keyframes fadeDown{from{opacity:0;transform:translateY(-16px)}to{opacity:1;transform:translateY(0)}}
  @keyframes blobFloat{0%,100%{transform:translateY(0) scale(1)}50%{transform:translateY(-10px) scale(1.05)}}
  @keyframes shimmer{0%{left:-80%}100%{left:180%}}
  @keyframes pulse{0%,100%{opacity:.3}50%{opacity:.8}}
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
  <div class="header-right">
    <a href="../dashboard.php" class="btn-kembali">← Kembali</a>
  </div>
</header>

<!-- HERO -->
<div class="hero">
  <div class="hero-blob b1"></div>
  <div class="hero-blob b2"></div>
  <div class="hero-blob b3"></div>
  <div class="hero-eyebrow">GRAND LINE NIHONGO</div>
  <div class="hero-title">📖 カリマット日本語</div>
  <div class="hero-sub">Pilih kalimat yang ingin kamu pelajari hari ini ❄</div>
  <div class="hero-badge-row">
    <span class="hero-badge primary">⚓ Kalimat Jepang</span>
    <span class="hero-badge secondary">❄ Selamat Belajar!</span>
  </div>
</div>

<!-- MAIN -->
<main>
  <div class="section-label"><span>Daftar Kalimat</span></div>

  <?php $i = 0; while($row = mysqli_fetch_assoc($data)): ?>

  <div class="sentence-card" data-delay="<?= $i * 120 ?>">
    <div class="sentence-jp"><?= htmlspecialchars($row['jepang']) ?></div>
    <div class="card-divider"></div>
    <div class="meta-row">
      <span class="meta-label">Romaji</span>
      <span><?= htmlspecialchars($row['romaji']) ?></span>
    </div>
    <div class="meta-row">
      <span class="meta-label">Arti</span>
      <span><?= htmlspecialchars($row['arti']) ?></span>
    </div>
    <span class="jlpt-badge"><?= htmlspecialchars($row['level']) ?></span>
    <div class="card-dot"></div>
  </div>

  <?php if($i % 1 === 0): ?>
  <div class="wave-sep">〜 ❄ 〜</div>
  <?php endif; ?>

  <?php $i++; endwhile; ?>
</main>

<footer>
  ❄ <strong>Grand Line Nihongo</strong> — Belajar dengan hati nakama sejati ❄
</footer>

<script>
// SNOWFALL
const canvas = document.getElementById('snow-canvas');
const ctx = canvas.getContext('2d');
let W = canvas.width = window.innerWidth;
let H = canvas.height = window.innerHeight;
window.addEventListener('resize', () => {
  W = canvas.width = window.innerWidth;
  H = canvas.height = window.innerHeight;
});
const flakes = Array.from({ length: 90 }, () => ({
  x: Math.random() * window.innerWidth,
  y: Math.random() * window.innerHeight,
  r: Math.random() * 2.8 + 0.4,
  speed: Math.random() * 0.9 + 0.25,
  drift: (Math.random() - 0.5) * 0.4,
  opacity: Math.random() * 0.45 + 0.1,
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

// SCROLL REVEAL
const cards = document.querySelectorAll('.sentence-card');
function reveal() {
  cards.forEach(c => {
    if (c.getBoundingClientRect().top < window.innerHeight - 50) {
      setTimeout(() => c.classList.add('visible'), +c.dataset.delay || 0);
    }
  });
}
setTimeout(reveal, 150);
window.addEventListener('scroll', reveal);
</script>
</body>
</html>