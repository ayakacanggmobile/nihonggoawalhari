<?php
include '../config/koneksi.php';

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'dasar';

$result = mysqli_query(
    $conn,
    "SELECT * FROM hiragana WHERE kategori='$kategori' ORDER BY id ASC"
);

// ── Tema per kategori ──
$themes = [
    'dasar' => [
        'season'      => 'Musim Dingin',
        'season_jp'   => '冬',
        'season_icon' => '❄️',
        'hero_grad'   => 'linear-gradient(145deg,#daeeff 0%,#b8d4e8 40%,#7fb8df 70%,#4a90c4 100%)',
        'body_bg'     => '#F0F8FF',
        'primary'     => '#2E6EA6',
        'deep'        => '#1A3A5C',
        'light'       => '#B8D4E8',
        'pale'        => '#E3F2FD',
        'accent'      => '#4a90c4',
        'card_top'    => 'linear-gradient(90deg,#2E6EA6,#B8D4E8,#7fb8df)',
        'filter_active_bg'   => '#1A3A5C',
        'filter_active_text' => '#B8D4E8',
        'badge_grad'  => 'linear-gradient(135deg,#2E6EA6,#1A3A5C)',
        'badge_text'  => '#B8D4E8',
        'particle'    => '❄',
        'particle_color' => 'rgba(184,212,232,{o})',
        'snow_type'   => 'snow',
        'sub_label'   => 'Grand Line Nihongo',
    ],
    'dakuon' => [
        'season'      => 'Musim Semi',
        'season_jp'   => '春',
        'season_icon' => '🌸',
        'hero_grad'   => 'linear-gradient(145deg,#ffe0ec 0%,#ffb3cc 35%,#ff80aa 65%,#e8557a 100%)',
        'body_bg'     => '#FFF5F8',
        'primary'     => '#c0446b',
        'deep'        => '#7a1f3d',
        'light'       => '#ffb3cc',
        'pale'        => '#ffe0ec',
        'accent'      => '#e8557a',
        'card_top'    => 'linear-gradient(90deg,#e8557a,#ffb3cc,#ff80aa)',
        'filter_active_bg'   => '#7a1f3d',
        'filter_active_text' => '#ffb3cc',
        'badge_grad'  => 'linear-gradient(135deg,#e8557a,#7a1f3d)',
        'badge_text'  => '#ffe0ec',
        'particle'    => '🌸',
        'particle_color' => 'rgba(255,150,180,{o})',
        'snow_type'   => 'sakura',
        'sub_label'   => 'Grand Line Nihongo',
    ],
    'handakuon' => [
        'season'      => 'Musim Panas',
        'season_jp'   => '夏',
        'season_icon' => '☀️',
        'hero_grad'   => 'linear-gradient(145deg,#fff3cd 0%,#ffd166 35%,#f4a11b 65%,#e07b00 100%)',
        'body_bg'     => '#FFFBF0',
        'primary'     => '#d4820a',
        'deep'        => '#7a4500',
        'light'       => '#ffd166',
        'pale'        => '#fff3cd',
        'accent'      => '#f4a11b',
        'card_top'    => 'linear-gradient(90deg,#f4a11b,#ffd166,#ffe599)',
        'filter_active_bg'   => '#7a4500',
        'filter_active_text' => '#ffd166',
        'badge_grad'  => 'linear-gradient(135deg,#f4a11b,#7a4500)',
        'badge_text'  => '#fff3cd',
        'particle'    => '✦',
        'particle_color' => 'rgba(255,209,102,{o})',
        'snow_type'   => 'summer',
        'sub_label'   => 'Grand Line Nihongo',
    ],
    'yoon' => [
        'season'      => 'Musim Hujan',
        'season_jp'   => '雨',
        'season_icon' => '🌧️',
        'hero_grad'   => 'linear-gradient(145deg,#e8e0f5 0%,#c5aee8 35%,#9b6fd4 65%,#6a3fa6 100%)',
        'body_bg'     => '#F5F0FF',
        'primary'     => '#7c4daa',
        'deep'        => '#3d1f6e',
        'light'       => '#c5aee8',
        'pale'        => '#ede8f8',
        'accent'      => '#9b6fd4',
        'card_top'    => 'linear-gradient(90deg,#9b6fd4,#c5aee8,#b89ee0)',
        'filter_active_bg'   => '#3d1f6e',
        'filter_active_text' => '#c5aee8',
        'badge_grad'  => 'linear-gradient(135deg,#9b6fd4,#3d1f6e)',
        'badge_text'  => '#ede8f8',
        'particle'    => '|',
        'particle_color' => 'rgba(180,150,220,{o})',
        'snow_type'   => 'rain',
        'sub_label'   => 'Grand Line Nihongo',
    ],
];

$t = $themes[$kategori] ?? $themes['dasar'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hiragana – <?= $t['season'] ?> – Grand Line Nihongo</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&family=Cinzel:wght@700;900&family=Noto+Sans+JP:wght@300;400;500&display=swap');

:root {
  --primary:  <?= $t['primary'] ?>;
  --deep:     <?= $t['deep'] ?>;
  --light:    <?= $t['light'] ?>;
  --pale:     <?= $t['pale'] ?>;
  --accent:   <?= $t['accent'] ?>;
  --body-bg:  <?= $t['body_bg'] ?>;
  --text-dark:#1a2030;
  --text-soft:#6a7a8a;
}

* { margin:0; padding:0; box-sizing:border-box; }

body {
  min-height:100vh;
  font-family:'Noto Sans JP',sans-serif;
  background:var(--body-bg);
  overflow-x:hidden;
  transition:background .5s ease;
}

#particle-canvas {
  position:fixed; inset:0;
  pointer-events:none; z-index:0;
}

/* ── HEADER ── */
header {
  position:sticky; top:0; z-index:100;
  background:white;
  border-bottom:1px solid color-mix(in srgb, var(--light) 60%, transparent);
  padding:0 32px; height:58px;
  display:flex; align-items:center; justify-content:space-between;
  box-shadow:0 2px 12px color-mix(in srgb, var(--primary) 10%, transparent);
  transition:border-color .5s, box-shadow .5s;
}
.header-left { display:flex; align-items:center; gap:10px; }
.logo-circle {
  width:36px; height:36px; border-radius:50%;
  background:linear-gradient(135deg, var(--primary), var(--deep));
  display:flex; align-items:center; justify-content:center;
  font-size:18px;
  box-shadow:0 2px 8px color-mix(in srgb, var(--primary) 40%, transparent);
  transition:background .5s;
}
.site-name {
  font-family:'Cinzel',serif; font-size:1rem; font-weight:700;
  color:var(--deep); letter-spacing:1px; transition:color .5s;
}
.site-name span { color:var(--primary); }
.btn-back {
  font-family:'Cinzel',serif; font-size:.75rem; font-weight:700;
  color:var(--deep);
  background:linear-gradient(135deg, color-mix(in srgb,var(--light) 70%,white), var(--light));
  border:1px solid color-mix(in srgb,var(--primary) 30%,transparent);
  padding:7px 18px; border-radius:6px;
  text-decoration:none; letter-spacing:1.5px;
  transition:all .2s;
  box-shadow:0 1px 6px color-mix(in srgb,var(--primary) 20%,transparent);
}
.btn-back:hover {
  box-shadow:0 3px 14px color-mix(in srgb,var(--primary) 35%,transparent);
  transform:translateY(-1px);
}

/* ── HERO ── */
.hero {
  position:relative; z-index:10;
  background: <?= $t['hero_grad'] ?>;
  padding:44px 20px 52px; text-align:center; overflow:hidden;
  transition:background .5s;
}
.hero::before {
  content:''; position:absolute; inset:0;
  background-image:radial-gradient(circle,rgba(255,255,255,.3) 1px,transparent 1px);
  background-size:28px 28px;
}
.hero::after {
  content:''; position:absolute; bottom:-1px; left:0; right:0;
  height:40px; background:var(--body-bg);
  clip-path:ellipse(55% 100% at 50% 100%);
  transition:background .5s;
}
.hero-blob {
  position:absolute; border-radius:50%;
  background:rgba(255,255,255,.22);
  animation:blobFloat 6s ease-in-out infinite;
}
.hero-blob.b1{width:90px;height:90px;top:14px;left:40px;}
.hero-blob.b2{width:55px;height:55px;top:22px;right:80px;animation-delay:1.5s;}
.hero-blob.b3{width:38px;height:38px;bottom:54px;right:160px;animation-delay:3s;}
.hero-eyebrow {
  font-family:'Cinzel',serif; font-size:.65rem; letter-spacing:5px;
  color:var(--deep); opacity:.7; margin-bottom:8px;
  position:relative; z-index:1;
}
.hero-title {
  font-family:'Noto Serif JP',serif;
  font-size:clamp(2rem,6vw,3rem);
  font-weight:700; color:var(--deep); letter-spacing:6px;
  position:relative; z-index:1;
  text-shadow:0 2px 14px rgba(255,255,255,.7);
  animation:fadeDown .7s ease both;
}
.hero-season-badge {
  display:inline-flex; align-items:center; gap:8px;
  margin-top:12px; padding:8px 22px; border-radius:20px;
  background:rgba(255,255,255,.5); backdrop-filter:blur(6px);
  border:1px solid rgba(255,255,255,.6);
  font-family:'Cinzel',serif; font-size:.75rem; font-weight:700;
  letter-spacing:3px; color:var(--deep);
  position:relative; z-index:1;
  animation:fadeDown 1s ease both;
}

/* ── MAIN ── */
main {
  position:relative; z-index:10;
  max-width:900px; margin:0 auto;
  padding:32px 20px 80px;
}

.section-label {
  display:flex; align-items:center; gap:10px; margin-bottom:20px;
}
.section-label::before {
  content:''; width:4px; height:18px;
  background:linear-gradient(to bottom,var(--primary),var(--light));
  border-radius:2px;
}
.section-label span {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:3px; color:var(--text-dark); text-transform:uppercase;
}

/* ── FILTER BAR ── */
.filter-bar {
  display:flex; align-items:center; gap:8px;
  flex-wrap:wrap;
  background:white;
  border:1px solid color-mix(in srgb,var(--light) 60%,transparent);
  border-radius:12px; padding:14px 20px;
  margin-bottom:28px;
  box-shadow:0 2px 12px color-mix(in srgb,var(--primary) 7%,transparent);
  position:relative; overflow:hidden;
}
.filter-bar::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:<?= $t['card_top'] ?>;
  border-radius:12px 12px 0 0;
}
.filter-label {
  font-family:'Cinzel',serif; font-size:.7rem; font-weight:700;
  letter-spacing:2px; color:var(--text-soft);
  text-transform:uppercase; margin-right:4px;
}
.filter-bar a {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:1.5px; text-decoration:none;
  padding:7px 16px; border-radius:20px;
  border:1px solid color-mix(in srgb,var(--primary) 30%,transparent);
  color:var(--primary);
  background:color-mix(in srgb,var(--light) 20%,white);
  transition:all .25s ease;
}
.filter-bar a:hover {
  background:color-mix(in srgb,var(--light) 40%,white);
  border-color:var(--primary);
}
.filter-bar a.active {
  background:<?= $t['filter_active_bg'] ?>;
  color:<?= $t['filter_active_text'] ?>;
  border-color:transparent;
  box-shadow:0 3px 10px color-mix(in srgb,var(--deep) 35%,transparent);
}

/* ── KANA GRID ── */
.kana-grid {
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(120px,1fr));
  gap:14px;
}

/* ── KANA CARD ── */
.kana-card {
  background:white;
  border:1px solid color-mix(in srgb,var(--light) 60%,transparent);
  border-radius:12px;
  padding:22px 12px 16px;
  text-align:center;
  position:relative; overflow:hidden;
  cursor:default;
  opacity:0; transform:translateY(20px) scale(.96);
  transition:opacity .45s ease, transform .45s ease,
              box-shadow .2s ease, border-color .2s ease;
  box-shadow:0 2px 8px color-mix(in srgb,var(--primary) 6%,transparent);
}
.kana-card.visible {
  opacity:1; transform:translateY(0) scale(1);
}
.kana-card:hover {
  transform:translateY(-5px) scale(1.03);
  box-shadow:0 10px 28px color-mix(in srgb,var(--primary) 22%,transparent);
  border-color:color-mix(in srgb,var(--primary) 50%,transparent);
}
.kana-card::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:<?= $t['card_top'] ?>;
  border-radius:12px 12px 0 0;
}
.kana-card::after {
  content:''; position:absolute; bottom:8px;right:10px;
  width:6px; height:6px; border-radius:50%;
  background:color-mix(in srgb,var(--primary) 20%,transparent);
}

.char {
  font-family:'Noto Serif JP',serif;
  font-size:2.8rem; font-weight:700;
  color:var(--deep); line-height:1;
  margin-bottom:8px;
}
.romaji {
  font-family:'Cinzel',serif; font-size:.7rem; font-weight:700;
  letter-spacing:3px;
  color:var(--primary);
  background:color-mix(in srgb,var(--light) 30%,white);
  border-radius:20px; padding:3px 10px;
  display:inline-block;
}

/* ── EMPTY ── */
.empty-state {
  grid-column:1/-1; text-align:center;
  padding:60px 20px;
  font-family:'Cinzel',serif; font-size:.85rem;
  letter-spacing:2px; color:var(--text-soft);
}

/* ── FOOTER ── */
footer {
  position:relative; z-index:10; text-align:center;
  padding:20px; font-family:'Cinzel',serif;
  font-size:.7rem; letter-spacing:3px;
  color:color-mix(in srgb,var(--primary) 50%,transparent);
}
footer strong { color:var(--primary); }

/* ── KEYFRAMES ── */
@keyframes fadeDown  { from{opacity:0;transform:translateY(-16px)} to{opacity:1;transform:translateY(0)} }
@keyframes blobFloat { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-10px) scale(1.05)} }
</style>
</head>
<body>

<canvas id="particle-canvas"></canvas>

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
  <div class="hero-title"><?= $t['season_icon'] ?> <?= $t['season_jp'] ?> · ひらがな</div>
  <div class="hero-season-badge"><?= $t['season_icon'] ?> <?= $t['season'] ?></div>
</div>

<!-- MAIN -->
<main>

  <!-- Filter -->
  <div class="filter-bar">
    <span class="filter-label">Kategori :</span>
    <a href="?kategori=dasar"      class="<?= $kategori=='dasar'      ? 'active' : '' ?>">❄️ Dasar</a>
    <a href="?kategori=dakuon"     class="<?= $kategori=='dakuon'     ? 'active' : '' ?>">🌸 Dakuon</a>
    <a href="?kategori=handakuon"  class="<?= $kategori=='handakuon'  ? 'active' : '' ?>">☀️ Handakuon</a>
    <a href="?kategori=yoon"       class="<?= $kategori=='yoon'       ? 'active' : '' ?>">🌧️ Yoon</a>
  </div>

  <!-- Section label -->
  <div class="section-label">
    <span>ひらがな · <?= $t['season'] ?></span>
  </div>

  <!-- Grid -->
  <div class="kana-grid">
    <?php
    $i = 0;
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>
    <div class="kana-card" data-delay="<?= $i * 50 ?>">
      <div class="char"><?= $row['karakter'] ?></div>
      <div class="romaji"><?= strtoupper($row['romaji']) ?></div>
    </div>
    <?php $i++; } } else { ?>
    <div class="empty-state">Data belum tersedia.</div>
    <?php } ?>
  </div>

</main>

<footer>
  <?= $t['season_icon'] ?> <strong>Grand Line Nihongo</strong> — Belajar dengan hati nakama sejati <?= $t['season_icon'] ?>
</footer>

<script>
// ── PARTICLE SYSTEM ──
const canvas = document.getElementById('particle-canvas');
const ctx    = canvas.getContext('2d');
const TYPE   = '<?= $t['snow_type'] ?>';

let W = canvas.width  = window.innerWidth;
let H = canvas.height = window.innerHeight;
window.addEventListener('resize', () => {
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
  initParticles();
});

let particles = [];

function initParticles() {
  particles = [];
  const count = TYPE === 'rain' ? 180 : TYPE === 'sakura' ? 60 : 90;

  for (let i = 0; i < count; i++) {
    particles.push(makeParticle(true));
  }
}

function makeParticle(randomY = false) {
  const base = {
    x:       Math.random() * W,
    y:       randomY ? Math.random() * H : -20,
    opacity: Math.random() * 0.5 + 0.15,
  };

  if (TYPE === 'snow') {
    return { ...base,
      r:     Math.random() * 3 + 0.5,
      speed: Math.random() * 0.9 + 0.25,
      drift: (Math.random() - 0.5) * 0.4,
      angle: 0, spin: 0,
    };
  } else if (TYPE === 'sakura') {
    return { ...base,
      r:     Math.random() * 6 + 4,
      speed: Math.random() * 0.7 + 0.2,
      drift: (Math.random() - 0.5) * 0.8,
      angle: Math.random() * Math.PI * 2,
      spin:  (Math.random() - 0.5) * 0.04,
      sway:  Math.random() * 0.6,
      swayT: Math.random() * Math.PI * 2,
    };
  } else if (TYPE === 'summer') {
    return { ...base,
      r:     Math.random() * 2 + 0.8,
      speed: Math.random() * 0.5 + 0.1,
      drift: (Math.random() - 0.5) * 0.3,
      angle: Math.random() * Math.PI * 2,
      spin:  (Math.random() - 0.5) * 0.03,
      pulse: Math.random() * Math.PI * 2,
    };
  } else if (TYPE === 'rain') {
    return { ...base,
      len:   Math.random() * 18 + 10,
      speed: Math.random() * 8 + 10,
      drift: Math.random() * 1.5 + 0.5,
      opacity: Math.random() * 0.3 + 0.1,
    };
  }
  return base;
}

function drawPetal(cx, cy, r, angle, opacity) {
  ctx.save();
  ctx.translate(cx, cy);
  ctx.rotate(angle);
  ctx.beginPath();
  ctx.ellipse(0, 0, r, r * 0.55, 0, 0, Math.PI * 2);
  ctx.fillStyle = `rgba(255,150,180,${opacity})`;
  ctx.fill();
  ctx.restore();
}

function drawStar(cx, cy, r, angle, opacity) {
  ctx.save();
  ctx.translate(cx, cy);
  ctx.rotate(angle);
  ctx.strokeStyle = `rgba(255,209,102,${opacity})`;
  ctx.lineWidth = r * 0.35;
  ctx.lineCap = 'round';
  for (let i = 0; i < 4; i++) {
    const a = (Math.PI / 2) * i;
    ctx.beginPath();
    ctx.moveTo(0,0);
    ctx.lineTo(Math.cos(a)*r*2, Math.sin(a)*r*2);
    ctx.stroke();
  }
  ctx.restore();
}

let frame = 0;
function animate() {
  ctx.clearRect(0, 0, W, H);
  frame++;

  for (let i = 0; i < particles.length; i++) {
    const p = particles[i];

    if (TYPE === 'snow') {
      p.y += p.speed; p.x += p.drift;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
      ctx.fillStyle = `rgba(184,212,232,${p.opacity})`;
      ctx.fill();
    } else if (TYPE === 'sakura') {
      p.swayT += 0.015;
      p.y += p.speed;
      p.x += p.drift + Math.sin(p.swayT) * p.sway;
      p.angle += p.spin;
      drawPetal(p.x, p.y, p.r, p.angle, p.opacity);
    } else if (TYPE === 'summer') {
      p.pulse += 0.04;
      p.y -= p.speed;
      p.x += p.drift;
      p.angle += p.spin;
      const pr = p.r * (1 + 0.3 * Math.sin(p.pulse));
      drawStar(p.x, p.y, pr, p.angle, p.opacity);
    } else if (TYPE === 'rain') {
      p.y += p.speed; p.x += p.drift;
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
      ctx.lineTo(p.x + p.drift * 2, p.y + p.len);
      ctx.strokeStyle = `rgba(180,150,220,${p.opacity})`;
      ctx.lineWidth = 1;
      ctx.stroke();
    }

    // Reset if off screen
    const offBottom = p.y > H + 30;
    const offSide   = p.x < -30 || p.x > W + 30;
    const offTop    = p.y < -30;
    if (offBottom || offSide || offTop) {
      const np = makeParticle(false);
      if (TYPE === 'summer') np.y = H + 10; // rise from bottom
      particles[i] = np;
    }
  }

  requestAnimationFrame(animate);
}

initParticles();
animate();

// ── SCROLL REVEAL ──
const cards = document.querySelectorAll('.kana-card');
function reveal() {
  cards.forEach(c => {
    if (c.getBoundingClientRect().top < window.innerHeight - 40) {
      setTimeout(() => c.classList.add('visible'), +c.dataset.delay || 0);
    }
  });
}
setTimeout(reveal, 100);
window.addEventListener('scroll', reveal);
</script>
</body>
</html>