<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grand Line Nihongo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Noto+Serif+JP:wght@400;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #FFF5F8;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        nav {
            background: #fff;
            border-bottom: 2.5px solid #E8739A;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 58px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .nav-logo-mark {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #E8739A;
            border: 2px solid #FFD700;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; line-height: 1;
        }
        .nav-logo-text {
            font-family: 'Cinzel', serif;
            font-size: 16px; font-weight: 700;
            color: #C0436A; letter-spacing: .5px;
        }
        .nav-logo-text span { color: #222; }
        .nav-user {
            display: flex; align-items: center; gap: 12px;
            font-size: 13px; color: #888;
        }
        .nav-user b { color: #222; }
        .nav-user a {
            color: #E8739A;
            border: 1px solid #E8739A;
            border-radius: 20px;
            padding: 4px 14px;
            text-decoration: none;
            font-size: 12px;
            transition: background .15s;
        }
        .nav-user a:hover { background: #FFF0F4; }

        /* ── HERO ── */
        .hero {
            background: #FADADF;
            position: relative;
            overflow: hidden;
            padding: 36px 24px 58px;
            text-align: center;
        }
        .hero-stripes {
            position: absolute; inset: 0;
            background: repeating-linear-gradient(
                -45deg, transparent, transparent 28px,
                rgba(255,255,255,0.35) 28px, rgba(255,255,255,0.35) 29px
            );
        }
        .hero-cloud {
            position: absolute;
            background: #fff;
            border-radius: 999px;
            opacity: .65;
        }
        .hero-cloud-1 { width: 90px; height: 24px; top: 20px; left: 28px; box-shadow: 0 0 0 10px #fff; }
        .hero-cloud-2 { width: 60px; height: 18px; top: 32px; right: 56px; box-shadow: 0 0 0 7px #fff; }
        .hero-cloud-3 { width: 44px; height: 14px; top: 14px; right: 180px; box-shadow: 0 0 0 5px #fff; }
        .sakura-bg { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .petal {
            position: absolute;
            background: #F7A8C0;
            opacity: .7;
            animation: petalFall linear infinite;
        }
        @keyframes petalFall {
            0%   { transform: translateY(-20px) rotate(0deg);   opacity: .8; }
            100% { transform: translateY(320px) rotate(400deg); opacity: 0; }
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-eyebrow {
            font-family: 'Cinzel', serif;
            font-size: 11px; font-weight: 700;
            letter-spacing: 2.5px;
            color: #E8739A;
            margin-bottom: 6px;
        }
        .hero h1 {
            font-family: 'Noto Serif JP', serif;
            font-size: 32px; font-weight: 700;
            color: #C0436A;
            letter-spacing: 4px;
            text-shadow: 0 1px 0 rgba(255,255,255,.7);
            margin-bottom: 8px;
        }
        .hero p {
            font-size: 14px;
            color: #D4698A;
            margin-bottom: 16px;
        }
        .hero-badges {
            display: flex; align-items: center;
            justify-content: center; gap: 8px; flex-wrap: wrap;
        }
        .hero-badge {
            border-radius: 999px;
            padding: 5px 16px;
            font-size: 11px; font-weight: 700;
            font-family: 'Cinzel', serif;
            letter-spacing: .4px;
            border: 1.5px solid;
        }
        .badge-lv    { background: #FFD700; color: #7a4200; border-color: #e5be00; }
        .badge-sakura { background: #fff; color: #E8739A; border-color: #F4A8C0; }
        .hero-wave {
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 38px; background: #FFF5F8;
            clip-path: ellipse(54% 100% at 50% 100%);
        }

        /* ── CONTAINER ── */
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 20px 160px;
            margin-top: -14px;
            position: relative; z-index: 3;
        }

        /* ── SECTION LABEL ── */
        .section-label {
            font-size: 10px; font-weight: 700;
            letter-spacing: 1.8px; color: #C0436A;
            text-transform: uppercase;
            display: flex; align-items: center; gap: 8px;
            margin: 24px 0 12px;
        }
        .section-label::before {
            content: '';
            display: inline-block;
            width: 3px; height: 13px;
            background: #E8739A; border-radius: 2px;
        }
        .section-label::after {
            content: ''; flex: 1;
            height: 1px; background: #F4C8D6;
        }

        /* ── MENU GRID ── */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        /* ── MENU CARD ── */
        .menu-card {
            background: #fff;
            border-radius: 16px;
            border: 1.5px solid #F4C8D6;
            padding: 22px 16px 18px;
            text-decoration: none;
            text-align: center;
            position: relative; overflow: hidden;
            transition: border-color .15s, transform .15s, box-shadow .15s;
            display: block;
        }
        .menu-card:hover {
            border-color: #E8739A;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(232,115,154,.13);
        }
        .menu-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 4px;
            background: #E8739A;
            border-radius: 16px 16px 0 0;
        }
        .menu-card::after {
            content: '🌸';
            position: absolute; bottom: -4px; right: 5px;
            font-size: 24px; opacity: .1;
        }
        .menu-card:nth-child(2)::before { background: #FFB347; }
        .menu-card:nth-child(3)::before { background: #7B68EE; }
        .menu-card:nth-child(4)::before { background: #E8739A; }
        .menu-card:nth-child(5)::before { background: #4CAF50; }

        .menu-card .icon {
            font-family: 'Noto Serif JP', serif;
            font-size: 38px; line-height: 1;
            color: #222;
            margin-bottom: 10px;
            display: block;
        }
        .menu-card h3,
        .menu-card .title {
            font-size: 14px; font-weight: 700;
            color: #C0436A;
            margin-bottom: 4px;
        }
        .menu-card:nth-child(2) h3,
        .menu-card:nth-child(2) .title { color: #CC7700; }
        .menu-card:nth-child(3) h3,
        .menu-card:nth-child(3) .title { color: #5548CC; }
        .menu-card:nth-child(5) h3,
        .menu-card:nth-child(5) .title { color: #2E7D32; }

        .menu-card p {
            font-size: 11px;
            color: #C0A0AE;
            line-height: 1.5;
        }

        /* last 2 cards span bawah */
        .menu-grid .menu-card:nth-child(4),
        .menu-grid .menu-card:nth-child(5) {
            /* tetap ikut grid normal */
        }

        /* ── FLOATING THOUSAND SUNNY ── */
        .sunny-float {
            position: fixed;
            bottom: 24px; right: 20px;
            z-index: 200;
            animation: sunnyBob 3.5s ease-in-out infinite;
            cursor: pointer;
            filter: drop-shadow(0 4px 10px rgba(232,115,154,.22));
        }
        @keyframes sunnyBob {
            0%,100% { transform: translateY(0)    rotate(-1deg); }
            50%      { transform: translateY(-11px) rotate(1.5deg); }
        }
        .sunny-float:hover {
            filter: drop-shadow(0 6px 18px rgba(232,115,154,.4));
        }
        .sunny-tip {
            position: absolute; bottom: 110%; right: 0;
            margin-bottom: 6px;
            background: #C0436A; color: #FFD700;
            font-size: 11px; font-weight: 700;
            border-radius: 8px; padding: 5px 11px;
            white-space: nowrap;
            font-family: 'Cinzel', serif; letter-spacing: .5px;
            opacity: 0; pointer-events: none;
            transition: opacity .2s;
        }
        .sunny-float:hover .sunny-tip { opacity: 1; }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            padding: 12px;
            font-size: 12px;
            color: #D4A8B8;
            letter-spacing: .5px;
        }
        .footer span { color: #E8739A; font-weight: 700; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="nav-logo">
        <div class="nav-logo-mark">🌸</div>
        <span class="nav-logo-text">Grand Line <span>Nihongo</span></span>
    </div>
    <div class="nav-user">
        Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-stripes"></div>
    <div class="hero-cloud hero-cloud-1"></div>
    <div class="hero-cloud hero-cloud-2"></div>
    <div class="hero-cloud hero-cloud-3"></div>
    <div class="sakura-bg" id="sakuraBg"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">GRAND LINE NIHONGO</div>
        <h1>グランドライン日本語</h1>
        <p>Pilih materi yang ingin kamu pelajari hari ini 🌸</p>
        <div class="hero-badges">
            <span class="hero-badge badge-lv">⚓ Nakama Level</span>
            <span class="hero-badge badge-sakura">🌸 Selamat Belajar!</span>
        </div>
    </div>
    <div class="hero-wave"></div>
</div>

<!-- MENU -->
<div class="container">
    <div class="section-label">Materi belajar</div>
    <div class="menu-grid">

        <a href="pages/hiragana.php" class="menu-card">
            <div class="icon">あ</div>
            <h3 class="title">Hiragana</h3>
            <p>Huruf dasar bahasa Jepang</p>
        </a>

        <a href="pages/katakana.php" class="menu-card">
            <div class="icon">ア</div>
            <h3 class="title">Katakana</h3>
            <p>Huruf untuk kata asing</p>
        </a>

        <a href="pages/kosakata.php" class="menu-card">
            <div class="icon">本</div>
            <h3 class="title">Kosakata (N1-N5)</h3>
            <p>Kumpulan kata-kata bahasa Jepang</p>
        </a>

        <a href="pages/quiz.php" class="menu-card">
            <div class="icon">📚</div>
            <h3 class="title">Quiz</h3>
            <p>Latihan Soal</p>
        </a>

        
        
        <a href="pages/belajar.php" class="menu-card">
            <div class="icon">⏰</div>
            <h3 class="title">Belajar </h3>
            <p>Mari belajar</p>
        </a>

        <a href="pages/profil.php" class="menu-card">
            <div class="icon">📖</div>
            <h3 class="title">My Profil</h3>
            <p>Lihat profil</p>
        </a>

       
    </div>

    <div class="footer">🌸 <span>Grand Line Nihongo</span> — Belajar dengan hati nakama sejati 🌸</div>
</div>

<!-- THOUSAND SUNNY FLOATING -->
<div class="sunny-float">
    <div class="sunny-tip">Thousand Sunny ☀️</div>
    <svg width="160" height="115" viewBox="0 0 170 120" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="85" cy="108" rx="63" ry="7" fill="rgba(200,100,150,0.12)"/>
        <path d="M22 85 Q30 100 85 103 Q140 100 148 85 Z" fill="#4CAF50" stroke="#2E7D32" stroke-width="1.5"/>
        <path d="M25 85 Q85 96 145 85" fill="none" stroke="#2E7D32" stroke-width="1"/>
        <rect x="22" y="76" width="126" height="12" rx="6" fill="#81C784" stroke="#4CAF50" stroke-width="1.2"/>
        <rect x="30" y="56" width="110" height="24" rx="5" fill="#FFF9E6" stroke="#E8C96A" stroke-width="1.3"/>
        <rect x="30" y="56" width="110" height="8" rx="4" fill="#FFF3CC" stroke="#E8C96A" stroke-width=".8"/>
        <circle cx="50"  cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="66"  cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="104" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="120" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <rect x="83" y="8" width="3.5" height="50" rx="1.5" fill="#795548"/>
        <rect x="60" y="22" width="45" height="2.5" rx="1.2" fill="#6D4C41"/>
        <line x1="84.5" y1="10" x2="60"  y2="56" stroke="#A0825A" stroke-width="1" stroke-dasharray="3,2"/>
        <line x1="84.5" y1="10" x2="110" y2="56" stroke="#A0825A" stroke-width="1" stroke-dasharray="3,2"/>
        <polygon points="84,10 84,52 58,28"  fill="#FFFDE7" stroke="#E8C96A" stroke-width="1.2"/>
        <polygon points="84,10 84,52 112,30" fill="#FFFDE7" stroke="#E8C96A" stroke-width="1.2"/>
        <line x1="62"  y1="26" x2="84" y2="38" stroke="#FFD700" stroke-width="1.5"/>
        <line x1="109" y1="28" x2="84" y2="40" stroke="#FFD700" stroke-width="1.5"/>
        <circle cx="84.5" cy="7" r="7" fill="#FFD700" stroke="#FFA000" stroke-width="1.3"/>
        <g stroke="#FFA000" stroke-width="1.2" stroke-linecap="round">
            <line x1="84.5" y1="-2"  x2="84.5" y2="1"/>
            <line x1="84.5" y1="13"  x2="84.5" y2="16"/>
            <line x1="75.5" y1="7"   x2="72.5"  y2="7"/>
            <line x1="93.5" y1="7"   x2="96.5"  y2="7"/>
            <line x1="78"   y1=".5"  x2="76"    y2="-1.5"/>
            <line x1="91"   y1=".5"  x2="93"    y2="-1.5"/>
            <line x1="78"   y1="13.5" x2="76"   y2="15.5"/>
            <line x1="91"   y1="13.5" x2="93"   y2="15.5"/>
        </g>
        <circle cx="82" cy="6" r="1.2" fill="#7a4000"/>
        <circle cx="87" cy="6" r="1.2" fill="#7a4000"/>
        <path d="M81.5 9 Q84.5 11 87.5 9" fill="none" stroke="#7a4000" stroke-width="1" stroke-linecap="round"/>
        <ellipse cx="148" cy="82" rx="11" ry="9" fill="#FFD54F" stroke="#F9A825" stroke-width="1.2"/>
        <ellipse cx="148" cy="80" rx="7" ry="6" fill="#FFE082"/>
        <circle cx="148" cy="82" r="11" fill="none" stroke="#F9A825" stroke-width="3" stroke-dasharray="2,2"/>
        <circle cx="145" cy="79" r="1.2" fill="#7a4000"/>
        <circle cx="151" cy="79" r="1.2" fill="#7a4000"/>
        <ellipse cx="148" cy="82" rx="2" ry="1.2" fill="#E67E22"/>
        <path d="M145 84 Q148 86.5 151 84" fill="none" stroke="#7a4000" stroke-width=".9" stroke-linecap="round"/>
        <path d="M22 100 Q38 94 54 100 Q70 106 86 100 Q102 94 118 100 Q134 106 148 100" fill="none" stroke="#90CAF9" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M18 106 Q38 99 58 106 Q78 113 98 106 Q118 99 148 106" fill="none" stroke="#BBDEFB" stroke-width="1.8" stroke-linecap="round" opacity=".6"/>
    </svg>
</div>

<script>
// Sakura petals
(function(){
    const container = document.getElementById('sakuraBg');
    const colors = ['#F7A8C0','#F9C0D0','#FDDDE6','#F4869E','#FFB7C5'];
    for(let i = 0; i < 20; i++){
        const p = document.createElement('div');
        p.className = 'petal';
        const size = 6 + Math.random() * 9;
        p.style.cssText = [
            'left:' + Math.random() * 100 + '%',
            'width:' + size + 'px',
            'height:' + size + 'px',
            'background:' + colors[Math.floor(Math.random() * colors.length)],
            'animation-duration:' + (4 + Math.random() * 5) + 's',
            'animation-delay:' + (-Math.random() * 7) + 's',
            'border-radius:' + (Math.random() > 0.5 ? '50% 0 50% 0' : '0 50% 0 50%')
        ].join(';');
        container.appendChild(p);
    }
})();
</script>

</body>
</html>