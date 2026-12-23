<?php 
include '../config/koneksi.php'; 

$filter_level = isset($_GET['level']) ? $_GET['level'] : '';

if ($filter_level) {
    $sql = "SELECT * FROM vocabulary WHERE level = '$filter_level' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM vocabulary ORDER BY level ASC";
}
$result = mysqli_query($conn, $sql);

$level_themes = [
    'N5' => [
        'char'     => 'Usopp',   'char_jp' => 'ウソップ',
        'title'    => "Usopp's Arsenal",
        'icon'     => '🎯',
        'quote'    => 'Aku adalah Usopp! Sniper dari East Blue dengan 8000 pengikut!',
        'primary'  => '#8B5E3C', 'deep'  => '#5C3A1E',
        'light'    => '#D4A574', 'pale'  => '#FFF5E6', 'body_bg' => '#FFF8F0',
        'badge_bg' => '#8B5E3C', 'badge_text' => '#FFF5E6',
        'hero_grad'=> 'linear-gradient(145deg,#fff0d4 0%,#e8c08a 40%,#c47d3a 70%,#8B5E3C 100%)',
        'anim'     => 'slingshot',
    ],
    'N4' => [
        'char'     => 'Nami',    'char_jp' => 'ナミ',
        'title'    => 'Clima-Tact',
        'icon'     => '🌩️',
        'quote'    => 'Aku akan menggambar peta seluruh dunia Grand Line!',
        'primary'  => '#D4820A', 'deep'  => '#7A4500',
        'light'    => '#FFD166', 'pale'  => '#FFFBF0', 'body_bg' => '#FFFCF0',
        'badge_bg' => '#D4820A', 'badge_text' => '#FFF8E1',
        'hero_grad'=> 'linear-gradient(145deg,#fff3cd 0%,#ffd166 40%,#f0a020 70%,#D4820A 100%)',
        'anim'     => 'lightning',
    ],
    'N3' => [
        'char'     => 'Sanji',   'char_jp' => 'サンジ',
        'title'    => 'Diable Jambe',
        'icon'     => '🍳',
        'quote'    => 'Koki sejati tidak pernah menyerah demi nakama-nya!',
        'primary'  => '#1A3A6E', 'deep'  => '#0D1F42',
        'light'    => '#5A90D4', 'pale'  => '#EAF2FF', 'body_bg' => '#F0F5FF',
        'badge_bg' => '#1A3A6E', 'badge_text' => '#CCDEFF',
        'hero_grad'=> 'linear-gradient(145deg,#ccdeff 0%,#6e9fd4 40%,#2a5aaa 70%,#1A3A6E 100%)',
        'anim'     => 'bluefire',
    ],
    'N2' => [
        'char'     => 'Zoro',    'char_jp' => 'ゾロ',
        'title'    => 'Santoryu Style',
        'icon'     => '⚔️',
        'quote'    => 'Aku tidak akan pernah kalah lagi! Demi janji kepada sang kapten!',
        'primary'  => '#1E7A4A', 'deep'  => '#0F3D24',
        'light'    => '#6DBF8A', 'pale'  => '#EBF8F0', 'body_bg' => '#F0FBF4',
        'badge_bg' => '#1E7A4A', 'badge_text' => '#EBFFF3',
        'hero_grad'=> 'linear-gradient(145deg,#d4f5e2 0%,#7dd4a0 40%,#2ea866 70%,#1E7A4A 100%)',
        'anim'     => 'slash',
    ],
    'N1' => [
        'char'     => 'Luffy',   'char_jp' => 'ルフィ',
        'title'    => 'Gomu Gomu no Mi',
        'icon'     => '🍖',
        'quote'    => 'Aku AKAN jadi Raja Bajak Laut! Itulah janjiku!',
        'primary'  => '#C0392B', 'deep'  => '#7B241C',
        'light'    => '#E88B80', 'pale'  => '#FFF0EE', 'body_bg' => '#FFF5F4',
        'badge_bg' => '#C0392B', 'badge_text' => '#FFE8E6',
        'hero_grad'=> 'linear-gradient(145deg,#ffe8e6 0%,#f5a09a 40%,#e05a4e 70%,#C0392B 100%)',
        'anim'     => 'rubber',
    ],
    '' => [
        'char'     => 'Nakama',  'char_jp' => '仲間',
        'title'    => 'Grand Line Kosakata',
        'icon'     => '⚓',
        'quote'    => 'Belajar bersama, berlayar bersama menuju Grand Line!',
        'primary'  => '#2E6EA6', 'deep'  => '#1A3A5C',
        'light'    => '#B8D4E8', 'pale'  => '#E3F2FD', 'body_bg' => '#F0F8FF',
        'badge_bg' => '#1A3A5C', 'badge_text' => '#B8D4E8',
        'hero_grad'=> 'linear-gradient(145deg,#daeeff 0%,#b8d4e8 40%,#7fb8df 70%,#4a90c4 100%)',
        'anim'     => 'snow',
    ],
];

$level_colors = [
    'N5' => ['bg'=>'#8B5E3C','text'=>'#FFF5E6','icon'=>'🎯'],
    'N4' => ['bg'=>'#D4820A','text'=>'#FFF8E1','icon'=>'🌩️'],
    'N3' => ['bg'=>'#1A3A6E','text'=>'#CCDEFF','icon'=>'🍳'],
    'N2' => ['bg'=>'#1E7A4A','text'=>'#EBFFF3','icon'=>'⚔️'],
    'N1' => ['bg'=>'#C0392B','text'=>'#FFE8E6','icon'=>'🍖'],
];

$t = $level_themes[$filter_level] ?? $level_themes[''];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kosakata <?= $filter_level ?: 'Semua' ?> – Grand Line Nihongo</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;700&family=Cinzel:wght@700;900&family=Pirata+One&family=Noto+Sans+JP:wght@300;400;500&display=swap');

:root {
  --primary: <?= $t['primary'] ?>;
  --deep:    <?= $t['deep'] ?>;
  --light:   <?= $t['light'] ?>;
  --pale:    <?= $t['pale'] ?>;
  --body-bg: <?= $t['body_bg'] ?>;
  --text-dark:#1a2030;
  --text-soft:#6a7a8a;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { min-height:100vh; font-family:'Noto Sans JP',sans-serif; background:var(--body-bg); overflow-x:hidden; }

#fx-canvas { position:fixed; inset:0; pointer-events:none; z-index:0; }

/* HEADER */
header {
  position:sticky; top:0; z-index:100; background:white;
  border-bottom:2px solid var(--light); padding:0 28px; height:60px;
  display:flex; align-items:center; justify-content:space-between;
  box-shadow:0 3px 16px color-mix(in srgb,var(--primary) 15%,transparent);
}
.header-left { display:flex; align-items:center; gap:10px; }
.logo-circle {
  width:38px; height:38px; border-radius:50%;
  background:linear-gradient(135deg,var(--primary),var(--deep));
  display:flex; align-items:center; justify-content:center; font-size:20px;
  box-shadow:0 2px 10px color-mix(in srgb,var(--primary) 45%,transparent);
}
.site-name { font-family:'Pirata One',serif; font-size:1.2rem; color:var(--deep); letter-spacing:2px; }
.site-name span { color:var(--primary); }
.header-right { display:flex; gap:10px; align-items:center; }
.btn-nav {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:1.5px; text-decoration:none; padding:7px 16px; border-radius:6px; transition:all .2s;
}
.btn-nav.outline { color:var(--primary); border:1px solid color-mix(in srgb,var(--primary) 40%,transparent); background:color-mix(in srgb,var(--light) 15%,white); }
.btn-nav.outline:hover { background:color-mix(in srgb,var(--light) 35%,white); }
.btn-nav.filled { color:white; background:linear-gradient(135deg,var(--primary),var(--deep)); box-shadow:0 2px 8px color-mix(in srgb,var(--primary) 40%,transparent); }
.btn-nav.filled:hover { transform:translateY(-1px); }

/* HERO */
.hero {
  position:relative; z-index:10;
  background:<?= $t['hero_grad'] ?>;
  padding:48px 24px 60px; text-align:center; overflow:hidden;
}
.hero::before {
  content:''; position:absolute; inset:0;
  background-image:radial-gradient(circle,rgba(255,255,255,.25) 1.5px,transparent 1.5px);
  background-size:28px 28px;
}
.hero::after {
  content:''; position:absolute; bottom:-1px;left:0;right:0;
  height:44px; background:var(--body-bg);
  clip-path:ellipse(55% 100% at 50% 100%);
}
.hero-blob { position:absolute; border-radius:50%; background:rgba(255,255,255,.2); animation:blobFloat 6s ease-in-out infinite; }
.hero-blob.b1{width:100px;height:100px;top:10px;left:30px;}
.hero-blob.b2{width:60px;height:60px;top:18px;right:70px;animation-delay:1.5s;}
.hero-blob.b3{width:40px;height:40px;bottom:55px;right:180px;animation-delay:3s;}

.hero-eyebrow {
  font-family:'Pirata One',serif; font-size:.9rem; letter-spacing:6px;
  color:var(--deep); opacity:.6; margin-bottom:6px; position:relative; z-index:1;
}
.hero-char-badge {
  display:inline-flex; align-items:center; gap:8px;
  background:rgba(255,255,255,.45); backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.7); border-radius:30px; padding:6px 20px;
  margin-bottom:14px; position:relative; z-index:1; animation:fadeDown .5s ease both;
}
.hero-char-badge .char-name { font-family:'Pirata One',serif; font-size:1.1rem; color:var(--deep); letter-spacing:2px; }
.hero-char-badge .char-jp  { font-family:'Noto Serif JP',serif; font-size:.85rem; color:var(--deep); opacity:.75; }
.hero-title {
  font-family:'Pirata One',serif; font-size:clamp(1.8rem,5vw,3rem);
  color:var(--deep); letter-spacing:4px; position:relative; z-index:1;
  text-shadow:0 3px 16px rgba(255,255,255,.6); animation:fadeDown .7s ease both; line-height:1.2;
}
.hero-quote {
  font-family:'Noto Serif JP',serif; font-size:.85rem; color:var(--deep); opacity:.7;
  margin-top:10px; position:relative; z-index:1; font-style:italic; animation:fadeDown 1s ease both;
}

/* MAIN */
main { position:relative; z-index:10; max-width:1100px; margin:0 auto; padding:32px 20px 80px; }

/* FILTER */
.filter-wrap {
  background:white; border:1px solid color-mix(in srgb,var(--light) 60%,transparent);
  border-radius:14px; padding:16px 22px; margin-bottom:28px;
  box-shadow:0 2px 12px color-mix(in srgb,var(--primary) 7%,transparent);
  position:relative; overflow:hidden;
  display:flex; align-items:center; gap:10px; flex-wrap:wrap;
}
.filter-wrap::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:<?= $t['hero_grad'] ?>; border-radius:14px 14px 0 0;
}
.filter-label { font-family:'Cinzel',serif; font-size:.68rem; font-weight:700; letter-spacing:2px; color:var(--text-soft); text-transform:uppercase; }
.filter-wrap a {
  font-family:'Cinzel',serif; font-size:.72rem; font-weight:700;
  letter-spacing:1.5px; text-decoration:none; padding:7px 16px; border-radius:20px;
  transition:all .25s ease; display:inline-flex; align-items:center; gap:5px;
}
.filter-wrap a.f-all { color:var(--primary); border:1px solid color-mix(in srgb,var(--primary) 35%,transparent); background:color-mix(in srgb,var(--light) 20%,white); }
.filter-wrap a.f-all.active { background:var(--primary); color:white; border-color:transparent; box-shadow:0 3px 10px color-mix(in srgb,var(--primary) 40%,transparent); }
.filter-wrap a.f-n5 { color:#8B5E3C; border:1px solid #D4A574; background:#FFF5E6; }
.filter-wrap a.f-n5.active,.filter-wrap a.f-n5:hover { background:#8B5E3C; color:#FFF5E6; border-color:transparent; box-shadow:0 3px 10px rgba(139,94,60,.35); }
.filter-wrap a.f-n4 { color:#D4820A; border:1px solid #FFD166; background:#FFFBF0; }
.filter-wrap a.f-n4.active,.filter-wrap a.f-n4:hover { background:#D4820A; color:#FFF8E1; border-color:transparent; box-shadow:0 3px 10px rgba(212,130,10,.35); }
.filter-wrap a.f-n3 { color:#1A3A6E; border:1px solid #5A90D4; background:#EAF2FF; }
.filter-wrap a.f-n3.active,.filter-wrap a.f-n3:hover { background:#1A3A6E; color:#CCDEFF; border-color:transparent; box-shadow:0 3px 10px rgba(26,58,110,.35); }
.filter-wrap a.f-n2 { color:#1E7A4A; border:1px solid #6DBF8A; background:#EBF8F0; }
.filter-wrap a.f-n2.active,.filter-wrap a.f-n2:hover { background:#1E7A4A; color:#EBFFF3; border-color:transparent; box-shadow:0 3px 10px rgba(30,122,74,.35); }
.filter-wrap a.f-n1 { color:#C0392B; border:1px solid #E88B80; background:#FFF0EE; }
.filter-wrap a.f-n1.active,.filter-wrap a.f-n1:hover { background:#C0392B; color:#FFE8E6; border-color:transparent; box-shadow:0 3px 10px rgba(192,57,43,.35); }

/* SEARCH BOX */
.search-wrap {
  background:white; border:1px solid color-mix(in srgb,var(--light) 60%,transparent);
  border-radius:14px; padding:12px 22px; margin-bottom:16px;
  box-shadow:0 2px 12px color-mix(in srgb,var(--primary) 7%,transparent);
  position:relative; overflow:hidden;
  display:flex; align-items:center; gap:12px;
}
.search-wrap::before {
  content:''; position:absolute; top:0;left:0;right:0; height:3px;
  background:<?= $t['hero_grad'] ?>; border-radius:14px 14px 0 0;
}
.search-icon { font-size:1.1rem; opacity:.5; flex-shrink:0; }
.search-input {
  flex:1; border:none; outline:none; font-family:'Noto Sans JP',sans-serif;
  font-size:.88rem; color:var(--text-dark); background:transparent;
  letter-spacing:.3px;
}
.search-input::placeholder { color:var(--text-soft); opacity:.7; }
.search-clear {
  font-size:.75rem; font-family:'Cinzel',serif; letter-spacing:1px;
  color:var(--text-soft); cursor:pointer; padding:4px 10px; border-radius:20px;
  border:1px solid #e0e0e0; background:#fafafa; transition:all .2s;
  display:none; flex-shrink:0;
}
.search-clear:hover { background:color-mix(in srgb,var(--light) 25%,white); color:var(--primary); border-color:var(--light); }
.search-count {
  font-family:'Cinzel',serif; font-size:.65rem; font-weight:700;
  letter-spacing:1.5px; color:var(--text-soft); flex-shrink:0; white-space:nowrap;
}
.no-result {
  grid-column:1/-1; text-align:center; padding:60px 20px;
  font-family:'Pirata One',serif; font-size:1rem; letter-spacing:3px;
  color:var(--text-soft); display:none;
}

/* SECTION LABEL */
.section-label { display:flex; align-items:center; gap:10px; margin-bottom:18px; }
.section-label::before { content:''; width:4px; height:20px; background:linear-gradient(to bottom,var(--primary),var(--light)); border-radius:2px; }
.section-label span { font-family:'Pirata One',serif; font-size:1rem; letter-spacing:3px; color:var(--text-dark); }

/* CARD GRID */
.card-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px; }

/* VOCAB CARD */
.v-card {
  background:white; border-radius:14px; padding:20px 16px 16px;
  position:relative; overflow:hidden;
  opacity:0; transform:translateY(22px);
  transition:opacity .5s ease, transform .5s ease, box-shadow .2s ease;
  box-shadow:0 2px 10px rgba(0,0,0,.06); border:1px solid #eee; cursor:default;
}
.v-card.visible { opacity:1; transform:translateY(0); }
.v-card:hover { transform:translateY(-5px); box-shadow:0 12px 32px rgba(0,0,0,.12); }

.v-card[data-level="N5"] { border-color:#D4A574; }
.v-card[data-level="N5"]::before { background:linear-gradient(90deg,#8B5E3C,#D4A574,#c49060); }
.v-card[data-level="N4"] { border-color:#FFD166; }
.v-card[data-level="N4"]::before { background:linear-gradient(90deg,#D4820A,#FFD166,#f0c040); }
.v-card[data-level="N3"] { border-color:#5A90D4; }
.v-card[data-level="N3"]::before { background:linear-gradient(90deg,#1A3A6E,#5A90D4,#88b8ee); }
.v-card[data-level="N2"] { border-color:#6DBF8A; }
.v-card[data-level="N2"]::before { background:linear-gradient(90deg,#1E7A4A,#6DBF8A,#50b070); }
.v-card[data-level="N1"] { border-color:#E88B80; }
.v-card[data-level="N1"]::before { background:linear-gradient(90deg,#C0392B,#E88B80,#f07070); }

.v-card::before { content:''; position:absolute; top:0;left:0;right:0; height:4px; border-radius:14px 14px 0 0; }
.v-card::after  { content:''; position:absolute; bottom:10px;right:12px; width:7px;height:7px;border-radius:50%; background:rgba(0,0,0,.07); }

.v-level {
  display:inline-flex; align-items:center; gap:4px;
  font-family:'Cinzel',serif; font-size:.62rem; font-weight:700;
  letter-spacing:1.5px; padding:3px 10px; border-radius:20px; margin-bottom:10px;
  position:relative; overflow:hidden;
}
.v-level::after { content:''; position:absolute; top:0;left:-80%; width:60%;height:100%; background:linear-gradient(90deg,transparent,rgba(255,255,255,.4),transparent); animation:shimmer 3s infinite; }
.v-card[data-level="N5"] .v-level { background:#8B5E3C; color:#FFF5E6; }
.v-card[data-level="N4"] .v-level { background:#D4820A; color:#FFF8E1; }
.v-card[data-level="N3"] .v-level { background:#1A3A6E; color:#CCDEFF; }
.v-card[data-level="N2"] .v-level { background:#1E7A4A; color:#EBFFF3; }
.v-card[data-level="N1"] .v-level { background:#C0392B; color:#FFE8E6; }

.v-kanji   { font-family:'Noto Serif JP',serif; font-size:2rem; font-weight:700; color:var(--text-dark); line-height:1.2; margin-bottom:4px; }
.v-reading { font-family:'Noto Serif JP',serif; font-size:.8rem; color:var(--text-soft); margin-bottom:2px; }
.v-romaji  { font-family:'Cinzel',serif; font-size:.68rem; font-weight:700; letter-spacing:2px; color:var(--text-soft); margin-bottom:8px; }
.v-divider { height:1px; margin:10px 0; background:linear-gradient(90deg,transparent,#e0e0e0,transparent); }
.v-meaning { font-size:.85rem; font-weight:500; color:var(--text-dark); }

.empty-state { grid-column:1/-1; text-align:center; padding:60px 20px; font-family:'Pirata One',serif; font-size:1rem; letter-spacing:3px; color:var(--text-soft); }

footer { position:relative; z-index:10; text-align:center; padding:20px; font-family:'Pirata One',serif; font-size:.85rem; letter-spacing:3px; color:color-mix(in srgb,var(--primary) 50%,transparent); }
footer strong { color:var(--primary); }

@keyframes fadeDown  { from{opacity:0;transform:translateY(-16px)} to{opacity:1;transform:translateY(0)} }
@keyframes blobFloat { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-10px) scale(1.05)} }
@keyframes shimmer   { 0%{left:-80%} 100%{left:180%} }
</style>
</head>
<body>
<canvas id="fx-canvas"></canvas>

<header>
  <div class="header-left">
    <div class="logo-circle">☠️</div>
    <div class="site-name">Grand Line <span>Nihongo</span></div>
  </div>
  <div class="header-right">
    <a href="../dashboard.php" class="btn-nav outline">← Home</a>
    <a href="../pages/quiz.php" class="btn-nav filled">⚔️ Latihan</a>
  </div>
</header>

<div class="hero">
  <div class="hero-blob b1"></div><div class="hero-blob b2"></div><div class="hero-blob b3"></div>
  <div class="hero-eyebrow">GRAND LINE NIHONGO · KOSAKATA</div>
  <div class="hero-char-badge">
    <span style="font-size:1.4rem"><?= $t['icon'] ?></span>
    <span class="char-name"><?= $t['char'] ?></span>
    <span class="char-jp"><?= $t['char_jp'] ?></span>
  </div>
  <div class="hero-title"><?= $t['title'] ?></div>
  <div class="hero-quote">"<?= $t['quote'] ?>"</div>
</div>

<main>
  <div class="filter-wrap">
    <span class="filter-label">⚓ Level :</span>
    <a href="../pages/kosakata.php"           class="f-all <?= $filter_level==''   ?'active':''?>">Semua</a>
    <a href="../pages/kosakata.php?level=N5"  class="f-n5  <?= $filter_level=='N5' ?'active':''?>">🎯 N5 · Usopp</a>
    <a href="../pages/kosakata.php?level=N4"  class="f-n4  <?= $filter_level=='N4' ?'active':''?>">🌩️ N4 · Nami</a>
    <a href="../pages/kosakata.php?level=N3"  class="f-n3  <?= $filter_level=='N3' ?'active':''?>">🍳 N3 · Sanji</a>
    <a href="../pages/kosakata.php?level=N2"  class="f-n2  <?= $filter_level=='N2' ?'active':''?>">⚔️ N2 · Zoro</a>
    <a href="../pages/kosakata.php?level=N1"  class="f-n1  <?= $filter_level=='N1' ?'active':''?>">🍖 N1 · Luffy</a>
  </div>

  <div class="search-wrap">
    <span class="search-icon">🔍</span>
    <input type="text" class="search-input" id="searchInput"
      placeholder="Cari kosakata, hiragana, romaji, atau arti...">
    <span class="search-count" id="searchCount"></span>
    <span class="search-clear" id="searchClear" onclick="clearSearch()">✕ Hapus</span>
  </div>

  <div class="section-label">
    <span><?= $t['icon'] ?> Kosakata <?= $filter_level ?: 'Semua Level' ?> · <?= $t['char'] ?></span>
  </div>

  <div class="card-grid">
    <?php
    $i=0;
    if(mysqli_num_rows($result)>0){
      while($row=mysqli_fetch_assoc($result)){
        $lc=$level_colors[$row['level']]??['bg'=>'#888','text'=>'#fff','icon'=>'·'];
        $kanji=$row['kanji']?:$row['hiragana'];
        echo "<div class='v-card' data-level='{$row['level']}' data-delay='".($i*40)."'>
          <div class='v-level'>{$lc['icon']} {$row['level']}</div>
          <div class='v-kanji'>".htmlspecialchars($kanji)."</div>
          <div class='v-reading'>".htmlspecialchars($row['hiragana'])."</div>
          <div class='v-romaji'>".htmlspecialchars($row['romaji'])."</div>
          <div class='v-divider'></div>
          <div class='v-meaning'>".htmlspecialchars($row['arti'])."</div>
        </div>";
        $i++;
      }
    }else{
      echo "<div class='empty-state'>⚓ Belum ada kosakata untuk level ini.</div>";
    }
    ?>
  </div>
  <div class="no-result" id="noResult">⚓ Tidak ada kosakata yang cocok dengan pencarianmu.</div>
</main>

<footer><?= $t['icon'] ?> <strong>Grand Line Nihongo</strong> — Belajar dengan hati nakama sejati <?= $t['icon'] ?></footer>

<script>
const TYPE = '<?= $t['anim'] ?>';
const canvas = document.getElementById('fx-canvas');
const ctx    = canvas.getContext('2d');
let W = canvas.width  = window.innerWidth;
let H = canvas.height = window.innerHeight;
window.addEventListener('resize',()=>{ W=canvas.width=window.innerWidth; H=canvas.height=window.innerHeight; init(); });

let particles=[];
function rand(a,b){ return a+Math.random()*(b-a); }

function make(randomY=false){
  const baseY = randomY ? rand(0,H) : (TYPE==='rubber'||TYPE==='slingshot' ? -20 : H+10);
  const x = rand(0,W);

  if(TYPE==='slingshot') return {
    x, y: randomY?rand(0,H):-20,
    vx:rand(-1.5,1.5), vy:rand(-4,-1.5),
    r:rand(3,6), opacity:rand(.5,.9), life:1, decay:rand(.004,.008)
  };
  if(TYPE==='lightning') return {
    x:rand(0,W), y:0, segments:Math.floor(rand(5,10)),
    opacity:rand(.3,.7), life:1, decay:rand(.04,.09)
  };
  if(TYPE==='bluefire') return {
    x:rand(0,W), y:randomY?rand(0,H):H+10,
    r:rand(5,16), vy:rand(-1.8,-0.5), vx:rand(-.5,.5),
    opacity:rand(.35,.75), life:1, decay:rand(.005,.012),
    hue:rand(200,240)
  };
  if(TYPE==='slash') return {
    x:rand(0,W), y:randomY?rand(0,H):-40,
    len:rand(30,80), angle:rand(-0.3,0.3)+Math.PI/4,
    vy:rand(5,12), vx:rand(-1,1),
    opacity:rand(.2,.5), life:1, decay:rand(.01,.025)
  };
  if(TYPE==='rubber') return {
    x, y:randomY?rand(0,H):-20,
    w:rand(4,10), h:rand(2,5),
    vx:rand(-.5,.5), vy:rand(.5,1.8),
    scaleT:rand(0,Math.PI*2), opacity:rand(.3,.65)
  };
  // snow
  return { x, y:randomY?rand(0,H):-10, r:rand(.5,3), vy:rand(.3,1), vx:rand(-.3,.3), opacity:rand(.1,.45) };
}

function drawLightning(p){
  ctx.save();
  ctx.strokeStyle=`rgba(255,230,80,${p.opacity*p.life})`;
  ctx.lineWidth=1.5; ctx.shadowColor='rgba(255,220,0,.6)'; ctx.shadowBlur=6;
  let cx=p.x,cy=0,segH=H/p.segments;
  ctx.beginPath(); ctx.moveTo(cx,cy);
  for(let i=0;i<p.segments;i++){ cx+=rand(-40,40); cy+=segH; ctx.lineTo(cx,cy); }
  ctx.stroke(); ctx.restore();
}

function init(){
  particles=[];
  const counts={slingshot:45,lightning:14,bluefire:75,slash:35,rubber:60,snow:90};
  const n=counts[TYPE]||90;
  for(let i=0;i<n;i++) particles.push(make(true));
}

(function animate(){
  ctx.clearRect(0,0,W,H);
  for(let i=0;i<particles.length;i++){
    const p=particles[i];
    let dead=false;

    if(TYPE==='slingshot'){
      p.x+=p.vx; p.y+=p.vy; p.vy+=0.07; p.life-=p.decay;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=`rgba(139,94,60,${p.opacity*p.life})`; ctx.fill();
      ctx.beginPath(); ctx.arc(p.x-p.vx*3,p.y-p.vy*3,p.r*.5,0,Math.PI*2);
      ctx.fillStyle=`rgba(212,165,116,${p.opacity*p.life*.4})`; ctx.fill();
      dead = p.life<=0||p.y>H+20;
    }
    else if(TYPE==='lightning'){
      p.life-=p.decay; drawLightning(p); dead=p.life<=0;
      if(dead){ const np=make(false); np.y=0; particles[i]=np; continue; }
    }
    else if(TYPE==='bluefire'){
      p.x+=p.vx; p.y+=p.vy; p.r*=0.994; p.life-=p.decay;
      const g=ctx.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r);
      g.addColorStop(0,`hsla(${p.hue+20},100%,80%,${p.opacity*p.life})`);
      g.addColorStop(.5,`hsla(${p.hue},100%,55%,${p.opacity*p.life*.6})`);
      g.addColorStop(1,`hsla(${p.hue-10},80%,30%,0)`);
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=g; ctx.fill();
      dead=p.life<=0||p.y<-20||p.r<1;
    }
    else if(TYPE==='slash'){
      p.x+=p.vx; p.y+=p.vy; p.life-=p.decay;
      ctx.save(); ctx.translate(p.x,p.y); ctx.rotate(p.angle);
      ctx.beginPath(); ctx.moveTo(0,0); ctx.lineTo(p.len,0);
      const g=ctx.createLinearGradient(0,0,p.len,0);
      g.addColorStop(0,`rgba(100,200,120,${p.opacity*p.life})`);
      g.addColorStop(1,`rgba(200,255,200,0)`);
      ctx.strokeStyle=g; ctx.lineWidth=2; ctx.stroke(); ctx.restore();
      dead=p.life<=0||p.y>H+50;
    }
    else if(TYPE==='rubber'){
      p.scaleT+=0.06; p.x+=p.vx; p.y+=p.vy;
      const sx=1+0.5*Math.sin(p.scaleT);
      ctx.save(); ctx.translate(p.x,p.y); ctx.scale(sx,1/sx);
      ctx.beginPath(); ctx.ellipse(0,0,p.w,p.h,0,0,Math.PI*2);
      ctx.fillStyle=`rgba(220,60,50,${p.opacity})`; ctx.fill(); ctx.restore();
      dead=p.y>H+20;
    }
    else {
      p.x+=p.vx; p.y+=p.vy;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=`rgba(184,212,232,${p.opacity})`; ctx.fill();
      dead=p.y>H+8;
    }

    if(dead) particles[i]=make(false);
  }
  requestAnimationFrame(animate);
})();

init();

// SEARCH
const searchInput  = document.getElementById('searchInput');
const searchClear  = document.getElementById('searchClear');
const searchCount  = document.getElementById('searchCount');
const noResult     = document.getElementById('noResult');
const allCards     = document.querySelectorAll('.v-card');
const totalCards   = allCards.length;

function buildIndex(card){
  return [
    card.querySelector('.v-kanji')?.textContent   || '',
    card.querySelector('.v-reading')?.textContent  || '',
    card.querySelector('.v-romaji')?.textContent   || '',
    card.querySelector('.v-meaning')?.textContent  || '',
    card.dataset.level || ''
  ].join(' ').toLowerCase();
}

const cardIndex = Array.from(allCards).map(buildIndex);

function doSearch(q){
  q = q.trim().toLowerCase();
  let visible = 0;

  allCards.forEach((card, i) => {
    const match = q === '' || cardIndex[i].includes(q);
    if(match){
      card.style.display = '';
      setTimeout(() => card.classList.add('visible'), 10);
      visible++;
    } else {
      card.style.display = 'none';
    }
  });

  searchCount.textContent = q !== '' ? visible + ' / ' + totalCards + ' kata' : '';
  searchClear.style.display = q !== '' ? 'inline-flex' : 'none';
  noResult.style.display = (visible === 0 && q !== '') ? 'block' : 'none';

  const secLabel = document.querySelector('.section-label span');
  if(secLabel){
    secLabel.textContent = q !== ''
      ? '🔍 Hasil pencarian: "' + q + '"'
      : '<?= addslashes($t['icon'].' Kosakata '.($filter_level ?: 'Semua Level').' · '.$t['char']) ?>';
  }
}

searchInput.addEventListener('input', () => doSearch(searchInput.value));
searchInput.addEventListener('keydown', e => { if(e.key === 'Escape') clearSearch(); });
document.addEventListener('keydown', e => {
  if(e.key === '/' && document.activeElement !== searchInput){
    e.preventDefault();
    searchInput.focus();
    searchInput.scrollIntoView({ behavior:'smooth', block:'center' });
  }
});

function clearSearch(){
  searchInput.value = '';
  doSearch('');
  searchInput.focus();
}
const cards=document.querySelectorAll('.v-card');
function reveal(){
  cards.forEach(c=>{
    if(c.getBoundingClientRect().top<window.innerHeight-40)
      setTimeout(()=>c.classList.add('visible'),+c.dataset.delay||0);
  });
}
setTimeout(reveal,120);
window.addEventListener('scroll',reveal);
</script>
</body>
</html>