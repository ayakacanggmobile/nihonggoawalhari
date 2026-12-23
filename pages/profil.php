<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/koneksi.php'; 


$id_user = $_SESSION['id_user'];

// Simpan karakter
if (isset($_POST['karakter'])) {
    $k = mysqli_real_escape_string($conn, $_POST['karakter']);
    $allowed = ['luffy','zoro','sanji','nami','robin'];
    if (in_array($k, $allowed)) {
        mysqli_query($conn, "UPDATE users SET karakter='$k' WHERE id_user=$id_user");
    }
}

$q_user = mysqli_query($conn, "SELECT nama, email, karakter FROM users WHERE id_user=$id_user");
$user   = mysqli_fetch_assoc($q_user);
$karakter = $user['karakter'] ?? 'luffy';

$q_prog = mysqli_query($conn, "SELECT level_terbuka, benar, salah FROM progress_user WHERE id_user=$id_user");
$prog   = mysqli_fetch_assoc($q_prog);
$level_terbuka = $prog['level_terbuka'] ?? 0;
$benar         = $prog['benar']         ?? 0;
$salah         = $prog['salah']         ?? 0;
$total_soal    = $benar + $salah;
$akurasi       = $total_soal > 0 ? round(($benar / $total_soal) * 100) : 0;

$q_latihan = mysqli_query($conn, "
SELECT
COUNT(*) AS jml,
MAX(nilai) AS nilai_tertinggi,
AVG(nilai) AS rata_nilai,
SUM(skor) AS total_benar
FROM hasil_latihan
WHERE id_user=$id_user
");

$latihan = mysqli_fetch_assoc($q_latihan);

$jumlah_latihan  = $latihan['jml'] ?? 0;
$skor_tertinggi  = $latihan['nilai_tertinggi'] ?? 0;
$rata_nilai      = round($latihan['rata_nilai'] ?? 0);
$total_benar     = $latihan['total_benar'] ?? 0;

$xp = ($jumlah_latihan * 20) + $rata_nilai;
$ranks = [
    ['⚓','Nakama Baru', 0,    100],
    ['⭐','Rookie',      100,  300],
    ['⚔️','Shichibukai',300,  700],
    ['👑','Yonko',       700,  1500],
    ['🏴‍☠️','Raja Bajak Laut',1500,null],
];
$gelar_idx = 0;
foreach ($ranks as $i => $r) { if ($xp >= $r[2]) $gelar_idx = $i; }
[$g_ico, $g_nama, $g_min, $g_next] = $ranks[$gelar_idx];
$xp_persen = $g_next ? min(100, round(($xp - $g_min) / ($g_next - $g_min) * 100)) : 100;
$xp_sisa   = $g_next ? ($g_next - $xp) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profil - Grand Line Nihongo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Noto+Serif+JP:wght@400;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#FFF5F8;font-family:'Inter',sans-serif;min-height:100vh;overflow-x:hidden;}

/* ── NAV (identik dashboard) ── */
nav{background:#fff;border-bottom:2.5px solid #E8739A;padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:58px;position:sticky;top:0;z-index:100;}
.nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none;}
.nav-logo-mark{width:36px;height:36px;border-radius:50%;background:#E8739A;border:2px solid #FFD700;display:flex;align-items:center;justify-content:center;font-size:18px;}
.nav-logo-text{font-family:'Cinzel',serif;font-size:16px;font-weight:700;color:#C0436A;letter-spacing:.5px;}
.nav-logo-text span{color:#222;}
.nav-user{display:flex;align-items:center;gap:12px;font-size:13px;color:#888;}
.nav-user b{color:#222;}
.nav-user a{color:#E8739A;border:1px solid #E8739A;border-radius:20px;padding:4px 14px;text-decoration:none;font-size:12px;transition:background .15s;}
.nav-user a:hover{background:#FFF0F4;}

/* ── HERO (identik dashboard) ── */
.hero{background:#FADADF;position:relative;overflow:hidden;padding:36px 24px 70px;text-align:center;}
.hero-stripes{position:absolute;inset:0;background:repeating-linear-gradient(-45deg,transparent,transparent 28px,rgba(255,255,255,.35) 28px,rgba(255,255,255,.35) 29px);}
.hero-cloud{position:absolute;background:#fff;border-radius:999px;opacity:.65;}
.hero-cloud-1{width:90px;height:24px;top:20px;left:28px;box-shadow:0 0 0 10px #fff;}
.hero-cloud-2{width:60px;height:18px;top:32px;right:56px;box-shadow:0 0 0 7px #fff;}
.hero-cloud-3{width:44px;height:14px;top:14px;right:180px;box-shadow:0 0 0 5px #fff;}
.sakura-bg{position:absolute;inset:0;pointer-events:none;overflow:hidden;}
.petal{position:absolute;background:#F7A8C0;opacity:.7;animation:petalFall linear infinite;}
@keyframes petalFall{0%{transform:translateY(-20px) rotate(0deg);opacity:.8;}100%{transform:translateY(320px) rotate(400deg);opacity:0;}}

/* Avatar area di hero */
.hero-content{position:relative;z-index:2;}
.hero-eyebrow{font-family:'Cinzel',serif;font-size:11px;font-weight:700;letter-spacing:2.5px;color:#E8739A;margin-bottom:14px;}
.char-showcase{display:inline-block;position:relative;margin-bottom:16px;}
.char-ring{position:absolute;inset:-8px;border-radius:50%;border:3px solid transparent;border-top-color:#E8739A;border-right-color:#FFD700;animation:spin 3s linear infinite;z-index:3;}
@keyframes spin{to{transform:rotate(360deg);}}
.char-aura{position:absolute;inset:-14px;border-radius:50%;animation:auraPulse 2.5s ease-in-out infinite;}
@keyframes auraPulse{0%,100%{opacity:.4;transform:scale(1);}50%{opacity:.8;transform:scale(1.07);}}
.char-circle{width:100px;height:100px;border-radius:50%;border:3.5px solid #FFD700;overflow:hidden;background:#fff;position:relative;z-index:2;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(232,115,154,.25);}
.char-circle svg{width:100%;height:100%;}

.hero-name{font-family:'Cinzel',serif;font-size:22px;font-weight:700;color:#C0436A;margin-bottom:4px;text-shadow:0 1px 0 rgba(255,255,255,.7);}
.hero-email{font-size:12px;color:#D4698A;margin-bottom:14px;}
.hero-badges{display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;}
.hero-badge{border-radius:999px;padding:5px 16px;font-size:11px;font-weight:700;font-family:'Cinzel',serif;letter-spacing:.4px;border:1.5px solid;}
.badge-gelar{background:#FFD700;color:#7a4200;border-color:#e5be00;}
.badge-xp{background:#fff;color:#E8739A;border-color:#F4A8C0;}
.hero-wave{position:absolute;bottom:0;left:0;right:0;height:38px;background:#FFF5F8;clip-path:ellipse(54% 100% at 50% 100%);}

/* ── CONTAINER ── */
.container{max-width:860px;margin:0 auto;padding:0 20px 160px;margin-top:-14px;position:relative;z-index:3;}

/* ── SECTION LABEL (identik dashboard) ── */
.section-label{font-size:10px;font-weight:700;letter-spacing:1.8px;color:#C0436A;text-transform:uppercase;display:flex;align-items:center;gap:8px;margin:28px 0 14px;}
.section-label::before{content:'';display:inline-block;width:3px;height:13px;background:#E8739A;border-radius:2px;}
.section-label::after{content:'';flex:1;height:1px;background:#F4C8D6;}

/* ── XP CARD ── */
.xp-card{background:#1a1a2e;border-radius:18px;padding:20px 24px;margin-bottom:16px;}
.xp-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
.xp-lbl{font-size:11px;color:rgba(255,255,255,.4);text-transform:uppercase;letter-spacing:.09em;}
.xp-val{font-size:18px;font-weight:700;color:#FFD700;font-family:'Cinzel',serif;}
.bar-bg{height:10px;background:rgba(255,255,255,.1);border-radius:99px;overflow:hidden;}
.bar-fill{height:100%;border-radius:99px;background:linear-gradient(90deg,#E8739A,#FFD700);width:0%;transition:width 1.4s cubic-bezier(.4,0,.2,1);}
.xp-next{font-size:11px;color:rgba(255,255,255,.35);margin-top:8px;text-align:right;}

/* ── STATS GRID (3 kolom, card besar seperti menu dashboard) ── */
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:16px;}
.stat-card{background:#fff;border-radius:16px;border:1.5px solid #F4C8D6;padding:28px 16px 22px;text-align:center;position:relative;overflow:hidden;transition:border-color .15s,transform .15s,box-shadow .15s;}
.stat-card:hover{border-color:#E8739A;transform:translateY(-3px);box-shadow:0 6px 20px rgba(232,115,154,.13);}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;border-radius:16px 16px 0 0;}
.stat-card:nth-child(1)::before{background:#E8739A;}
.stat-card:nth-child(2)::before{background:#FFB347;}
.stat-card:nth-child(3)::before{background:#7B68EE;}
.stat-card::after{content:'🌸';position:absolute;bottom:-4px;right:5px;font-size:24px;opacity:.1;}
.stat-ico{font-size:36px;margin-bottom:10px;display:block;}
.stat-n{font-size:32px;font-weight:700;color:#C0436A;line-height:1;}
.stat-card:nth-child(2) .stat-n{color:#CC7700;}
.stat-card:nth-child(3) .stat-n{color:#5548CC;}
.stat-l{font-size:12px;color:#C0A0AE;margin-top:6px;line-height:1.4;}

/* ── SCORE + AKURASI (2 kolom) ── */
.score-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;}
.score-card,.akurasi-card{background:#fff;border-radius:16px;border:1.5px solid #F4C8D6;padding:24px 20px;position:relative;overflow:hidden;transition:transform .15s,box-shadow .15s;}
.score-card:hover,.akurasi-card:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(232,115,154,.13);}
.score-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:#4CAF50;border-radius:16px 16px 0 0;}
.akurasi-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:#E8739A;border-radius:16px 16px 0 0;}
.score-card::after,.akurasi-card::after{content:'🌸';position:absolute;bottom:-4px;right:5px;font-size:24px;opacity:.1;}
.card-lbl{font-size:11px;color:#C0A0AE;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:10px;}
.card-ico{font-size:32px;display:block;margin-bottom:8px;animation:trophyBounce 2.2s ease-in-out infinite;}
@keyframes trophyBounce{0%,100%{transform:translateY(0);}50%{transform:translateY(-6px);}}
.card-num{font-size:36px;font-weight:700;color:#2E7D32;line-height:1;}
.akurasi-card .card-num{color:#C0436A;}
.card-sub{font-size:11px;color:#C0A0AE;margin-top:6px;}

/* ── CHAR PICKER (3+2 grid) ── */
.picker-card{background:#fff;border-radius:16px;border:1.5px solid #F4C8D6;padding:24px 20px;margin-bottom:16px;}
.picker-hint{font-size:12px;color:#C0A0AE;margin-bottom:16px;}
.char-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;}
.char-opt{display:flex;flex-direction:column;align-items:center;gap:6px;cursor:pointer;padding:10px 6px;border-radius:14px;border:2px solid #F4C8D6;background:#FFF5F8;transition:all .2s;}
.char-opt:hover{background:#FFF0F4;border-color:#E8739A;transform:translateY(-2px);}
.char-opt.selected{border-color:#E8739A;background:#FFF0F4;box-shadow:0 4px 12px rgba(232,115,154,.2);}
.char-opt svg{width:56px;height:56px;border-radius:50%;border:2.5px solid #F4C8D6;}
.char-opt.selected svg{border-color:#E8739A;}
.char-lbl{font-size:10px;color:#C0436A;font-weight:700;font-family:'Cinzel',serif;}
.save-btn{width:100%;margin-top:16px;background:#E8739A;color:#fff;border:none;border-radius:99px;padding:12px;font-size:13px;font-weight:700;font-family:'Cinzel',serif;cursor:pointer;transition:background .2s,transform .15s;letter-spacing:.5px;}
.save-btn:hover{background:#C0436A;transform:translateY(-1px);}
.save-btn:active{transform:translateY(0);}

/* ── RANK LIST ── */
.rank-list{display:flex;flex-direction:column;gap:8px;margin-bottom:28px;}
.rank-row{display:flex;align-items:center;gap:14px;background:#fff;border:1.5px solid #F4C8D6;border-radius:14px;padding:16px 20px;transition:transform .15s,box-shadow .15s;}
.rank-row:hover{transform:translateX(5px);box-shadow:0 4px 14px rgba(232,115,154,.1);}
.rank-row.rdone{border-color:#C8E6C9;background:#F1F8F1;}
.rank-row.ractive{border-color:#FFD700;background:#FFFBF0;box-shadow:0 0 0 3px rgba(255,215,0,.15);}
.rank-ico{font-size:22px;width:28px;text-align:center;flex-shrink:0;}
.rank-info{flex:1;}
.rank-name{font-size:14px;font-weight:700;color:#222;font-family:'Cinzel',serif;}
.rank-req{font-size:11px;color:#bbb;margin-top:2px;}
.pill{font-size:10px;font-weight:700;padding:4px 14px;border-radius:99px;font-family:'Cinzel',serif;}
.pill-done{background:#C8E6C9;color:#2E7D32;}
.pill-active{background:#FFF3CC;color:#7a4200;}
.pill-lock{background:#F5F5F5;color:#bbb;border:1px solid #eee;}

/* ── BACK BUTTON ── */
.back-wrap{text-align:center;margin-top:8px;}
.back-btn{display:inline-flex;align-items:center;gap:8px;background:#E8739A;color:#fff;border-radius:99px;padding:12px 32px;text-decoration:none;font-size:14px;font-weight:700;font-family:'Cinzel',serif;transition:background .2s,transform .15s;}
.back-btn:hover{background:#C0436A;transform:translateY(-2px);}

/* ── FOOTER ── */
.footer{text-align:center;padding:20px 0 0;font-size:12px;color:#D4A8B8;letter-spacing:.5px;}
.footer span{color:#E8739A;font-weight:700;}

/* ── THOUSAND SUNNY (identik dashboard) ── */
.sunny-float{position:fixed;bottom:24px;right:20px;z-index:200;animation:sunnyBob 3.5s ease-in-out infinite;cursor:pointer;filter:drop-shadow(0 4px 10px rgba(232,115,154,.22));}
@keyframes sunnyBob{0%,100%{transform:translateY(0) rotate(-1deg);}50%{transform:translateY(-11px) rotate(1.5deg);}}
.sunny-float:hover{filter:drop-shadow(0 6px 18px rgba(232,115,154,.4));}
.sunny-tip{position:absolute;bottom:110%;right:0;margin-bottom:6px;background:#C0436A;color:#FFD700;font-size:11px;font-weight:700;border-radius:8px;padding:5px 11px;white-space:nowrap;font-family:'Cinzel',serif;letter-spacing:.5px;opacity:0;pointer-events:none;transition:opacity .2s;}
.sunny-float:hover .sunny-tip{opacity:1;}

/* Toast notif */
.toast{position:fixed;top:70px;right:20px;background:#C0436A;color:#fff;padding:10px 22px;border-radius:99px;font-size:13px;font-weight:700;font-family:'Cinzel',serif;z-index:999;opacity:0;transform:translateY(-10px);transition:all .3s;pointer-events:none;}
.toast.show{opacity:1;transform:translateY(0);}
</style>
</head>
<body>

<!-- NAV -->
<nav>
    <a href="../dashboard.php" class="nav-logo">
        <div class="nav-logo-mark">🌸</div>
        <span class="nav-logo-text">Grand Line <span>Nihongo</span></span>
    </a>
    <div class="nav-user">
        Halo, <b><?= htmlspecialchars($user['nama']) ?></b>
        <a href="../logout.php">Logout</a>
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
        <div class="hero-eyebrow">MY PROFIL — GRAND LINE NIHONGO</div>
        <div class="char-showcase">
            <div class="char-aura" id="charAura"></div>
            <div class="char-circle" id="charDisplay"></div>
            <div class="char-ring"></div>
        </div>
        <div class="hero-name">👒 <?= htmlspecialchars($user['nama']) ?></div>
        <div class="hero-email">📧 <?= htmlspecialchars($user['email']) ?></div>
        <div class="hero-badges">
            <span class="hero-badge badge-gelar"><?= $g_ico ?> <?= $g_nama ?></span>
            <span class="hero-badge badge-xp">⚡ <?= $xp ?> XP</span>
        </div>
    </div>
    <div class="hero-wave"></div>
</div>

<!-- CONTENT -->
<div class="container">

    <!-- XP BAR -->
    <div class="section-label">Progress XP</div>
    <div class="xp-card">
        <div class="xp-top">
            <span class="xp-lbl">Total XP Nakama</span>
            <span class="xp-val"><?= $xp ?> XP</span>
        </div>
        <div class="bar-bg"><div class="bar-fill" id="xpBar"></div></div>
        <div class="xp-next">
            <?php if ($g_next): ?>
                <?= $xp_sisa ?> XP lagi menuju <?= $ranks[$gelar_idx+1][0] ?> <?= $ranks[$gelar_idx+1][1] ?>
            <?php else: ?>
                🏴‍☠️ Gelar tertinggi sudah tercapai!
            <?php endif; ?>
        </div>
    </div>

    <!-- STATS -->
    <div class="section-label">Statistik Belajar</div>
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-ico">📚</span>
            <div class="stat-n"><?= $level_terbuka ?></div>
            <div class="stat-l">Topik Dipelajari</div>
        </div>
        <div class="stat-card">
            <span class="stat-ico">📝</span>
            <div class="stat-n"><?= $jumlah_latihan ?></div>
            <div class="stat-l">Latihan Selesai</div>
        </div>
        <div class="stat-card">
            <span class="stat-ico">🎯</span>
            <div class="stat-n"><?= $akurasi ?>%</div>
            <div class="stat-l">Akurasi Jawaban</div>
        </div>
    </div>

    <!-- SCORE + AKURASI -->
    <div class="score-grid">
        <div class="score-card">
            <div class="card-lbl">Nilai Tertinggi</div>
            <span class="card-ico">🏆</span>
            <div class="card-num"><?= $skor_tertinggi ?></div>
            <div class="card-sub">✅ Benar: <?= $benar ?> &nbsp; ❌ Salah: <?= $salah ?></div>
        </div>
        <div class="akurasi-card">
            <div class="card-lbl">Total Soal</div>
            <span class="card-ico" style="animation:none;">📋</span>
            <div class="card-num"><?= $total_soal ?></div>
            <div class="card-sub">Dari <?= $jumlah_latihan ?> sesi latihan</div>
        </div>
    </div>

    <!-- CHAR PICKER -->
    <div class="section-label">Pilih Karakter Nakama</div>
    <div class="picker-card">
        <div class="picker-hint">🌸 Pilih nakama yang menemanimu belajar hari ini!</div>
        <form method="POST" id="charForm">
            <div class="char-grid" id="charGrid"></div>
            <button type="submit" class="save-btn" id="saveBtn">⚓ Simpan Karakter</button>
        </form>
    </div>

    <!-- RANK -->
    <div class="section-label">Perjalanan Gelar Nakama</div>
    <div class="rank-list">
        <?php foreach ($ranks as $i => [$ico,$nama,$min,$next]):
            if ($xp >= $min && ($next===null||$xp<$next)):
                $rc='ractive';$pc='pill-active';$pl='Aktif';
            elseif($xp>=$min):
                $rc='rdone';$pc='pill-done';$pl='Tercapai';
            else:
                $rc='';$pc='pill-lock';$pl='Terkunci';
            endif;
        ?>
        <div class="rank-row <?= $rc ?>">
            <div class="rank-ico"><?= $ico ?></div>
            <div class="rank-info">
                <div class="rank-name"><?= $nama ?></div>
                <div class="rank-req"><?= $min ?> XP diperlukan</div>
            </div>
            <span class="pill <?= $pc ?>"><?= $pl ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="back-wrap">
        <a href="../dashboard.php" class="back-btn">⚓ Kembali ke Dashboard</a>
    </div>
    <div class="footer">🌸 <span>Grand Line Nihongo</span> — Belajar dengan hati nakama sejati 🌸</div>
</div>

<!-- THOUSAND SUNNY -->
<div class="sunny-float">
    <div class="sunny-tip">Thousand Sunny ☀️</div>
    <svg width="160" height="115" viewBox="0 0 170 120" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="85" cy="108" rx="63" ry="7" fill="rgba(200,100,150,0.12)"/>
        <path d="M22 85 Q30 100 85 103 Q140 100 148 85 Z" fill="#4CAF50" stroke="#2E7D32" stroke-width="1.5"/>
        <path d="M25 85 Q85 96 145 85" fill="none" stroke="#2E7D32" stroke-width="1"/>
        <rect x="22" y="76" width="126" height="12" rx="6" fill="#81C784" stroke="#4CAF50" stroke-width="1.2"/>
        <rect x="30" y="56" width="110" height="24" rx="5" fill="#FFF9E6" stroke="#E8C96A" stroke-width="1.3"/>
        <rect x="30" y="56" width="110" height="8" rx="4" fill="#FFF3CC" stroke="#E8C96A" stroke-width=".8"/>
        <circle cx="50" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="66" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="104" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <circle cx="120" cy="68" r="5" fill="#AEE2FF" stroke="#7BBCE0" stroke-width=".8"/>
        <rect x="83" y="8" width="3.5" height="50" rx="1.5" fill="#795548"/>
        <rect x="60" y="22" width="45" height="2.5" rx="1.2" fill="#6D4C41"/>
        <line x1="84.5" y1="10" x2="60" y2="56" stroke="#A0825A" stroke-width="1" stroke-dasharray="3,2"/>
        <line x1="84.5" y1="10" x2="110" y2="56" stroke="#A0825A" stroke-width="1" stroke-dasharray="3,2"/>
        <polygon points="84,10 84,52 58,28" fill="#FFFDE7" stroke="#E8C96A" stroke-width="1.2"/>
        <polygon points="84,10 84,52 112,30" fill="#FFFDE7" stroke="#E8C96A" stroke-width="1.2"/>
        <circle cx="84.5" cy="7" r="7" fill="#FFD700" stroke="#FFA000" stroke-width="1.3"/>
        <g stroke="#FFA000" stroke-width="1.2" stroke-linecap="round">
            <line x1="84.5" y1="-2" x2="84.5" y2="1"/>
            <line x1="84.5" y1="13" x2="84.5" y2="16"/>
            <line x1="75.5" y1="7" x2="72.5" y2="7"/>
            <line x1="93.5" y1="7" x2="96.5" y2="7"/>
        </g>
        <circle cx="82" cy="6" r="1.2" fill="#7a4000"/>
        <circle cx="87" cy="6" r="1.2" fill="#7a4000"/>
        <path d="M81.5 9 Q84.5 11 87.5 9" fill="none" stroke="#7a4000" stroke-width="1" stroke-linecap="round"/>
        <ellipse cx="148" cy="82" rx="11" ry="9" fill="#FFD54F" stroke="#F9A825" stroke-width="1.2"/>
        <circle cx="145" cy="79" r="1.2" fill="#7a4000"/>
        <circle cx="151" cy="79" r="1.2" fill="#7a4000"/>
        <ellipse cx="148" cy="82" rx="2" ry="1.2" fill="#E67E22"/>
        <path d="M145 84 Q148 86.5 151 84" fill="none" stroke="#7a4000" stroke-width=".9" stroke-linecap="round"/>
        <path d="M22 100 Q38 94 54 100 Q70 106 86 100 Q102 94 118 100 Q134 106 148 100" fill="none" stroke="#90CAF9" stroke-width="2.5" stroke-linecap="round"/>
    </svg>
</div>

<div class="toast" id="toast">🌸 Karakter berhasil disimpan!</div>

<script>
const CHARS = {
    luffy:{label:'Luffy',aura:'rgba(232,57,42,0.3)',svg:`<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#FADADF"/><ellipse cx="50" cy="38" rx="28" ry="6" fill="#D4A017" stroke="#8B6914" stroke-width="1.5"/><path d="M28 38 Q50 20 72 38" fill="#F5C842" stroke="#8B6914" stroke-width="1.5"/><ellipse cx="50" cy="58" rx="18" ry="20" fill="#FDEBD0"/><circle cx="43" cy="55" r="3.5" fill="#222"/><circle cx="57" cy="55" r="3.5" fill="#222"/><circle cx="44.2" cy="53.8" r="1.2" fill="#fff"/><circle cx="58.2" cy="53.8" r="1.2" fill="#fff"/><line x1="43" y1="59" x2="40" y2="63" stroke="#E8392A" stroke-width="1.5" stroke-linecap="round"/><path d="M42 64 Q50 72 58 64" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round"/><ellipse cx="32" cy="58" rx="4" ry="5" fill="#FDEBD0"/><ellipse cx="68" cy="58" rx="4" ry="5" fill="#FDEBD0"/><path d="M32 45 Q50 34 68 45 Q65 38 50 36 Q35 38 32 45Z" fill="#222"/><path d="M32 45 Q28 50 30 56 Q30 48 35 46Z" fill="#222"/><path d="M68 45 Q72 50 70 56 Q70 48 65 46Z" fill="#222"/><path d="M33 76 Q50 70 67 76 L70 100 H30Z" fill="#E8392A"/></svg>`},
    zoro:{label:'Zoro',aura:'rgba(46,125,50,0.3)',svg:`<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#E8F5E9"/><ellipse cx="50" cy="44" rx="20" ry="18" fill="#388E3C"/><path d="M30 44 Q32 30 50 28 Q68 30 70 44" fill="#2E7D32"/><ellipse cx="50" cy="57" rx="18" ry="19" fill="#FDEBD0"/><circle cx="57" cy="54" r="3.5" fill="#222"/><circle cx="58.2" cy="52.8" r="1.2" fill="#fff"/><line x1="43" y1="48" x2="43" y2="61" stroke="#C0436A" stroke-width="2" stroke-linecap="round"/><rect x="28" y="40" width="44" height="8" rx="4" fill="#E8392A" opacity=".85"/><path d="M43 65 Q50 69 57 65" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round"/><ellipse cx="32" cy="57" rx="4" ry="5" fill="#FDEBD0"/><ellipse cx="68" cy="57" rx="4" ry="5" fill="#FDEBD0"/><circle cx="32" cy="62" r="2" fill="#FFD700"/><path d="M33 75 Q50 68 67 75 L70 100 H30Z" fill="#2E7D32"/></svg>`},
    sanji:{label:'Sanji',aura:'rgba(249,168,37,0.3)',svg:`<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#FFFDE7"/><ellipse cx="50" cy="44" rx="20" ry="18" fill="#F9A825"/><path d="M30 38 Q50 28 70 38 Q68 46 50 44 Q32 46 30 38Z" fill="#FFD700"/><path d="M30 38 Q35 52 42 56 Q36 48 32 42Z" fill="#F9A825"/><ellipse cx="50" cy="57" rx="18" ry="19" fill="#FDEBD0"/><circle cx="57" cy="54" r="3.5" fill="#222"/><circle cx="58.2" cy="52.8" r="1.2" fill="#fff"/><path d="M54 49 Q59 46 62 49" fill="none" stroke="#555" stroke-width="1.5" stroke-linecap="round"/><rect x="52" y="65" width="18" height="3" rx="1.5" fill="#EEE" stroke="#ccc" stroke-width=".5"/><rect x="67" y="64" width="4" height="5" rx="1" fill="#FF7043"/><path d="M43 63 Q50 67 52 65" fill="none" stroke="#333" stroke-width="1.8" stroke-linecap="round"/><ellipse cx="32" cy="57" rx="4" ry="5" fill="#FDEBD0"/><ellipse cx="68" cy="57" rx="4" ry="5" fill="#FDEBD0"/><path d="M33 75 Q50 68 67 75 L70 100 H30Z" fill="#212121"/><path d="M50 75 L47 85 L50 90 L53 85Z" fill="#E8392A"/></svg>`},
    nami:{label:'Nami',aura:'rgba(255,111,0,0.3)',svg:`<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#FFF3E0"/><path d="M30 44 Q32 28 50 26 Q68 28 70 44 Q72 60 68 75 Q60 85 55 90 Q52 80 54 70 Q56 60 50 58 Q44 56 46 70 Q42 80 45 90 Q38 82 32 70 Q28 60 30 44Z" fill="#FF6F00"/><ellipse cx="50" cy="55" rx="18" ry="19" fill="#FDEBD0"/><circle cx="43" cy="52" r="3.5" fill="#222"/><circle cx="57" cy="52" r="3.5" fill="#222"/><circle cx="44.2" cy="50.8" r="1.2" fill="#fff"/><circle cx="58.2" cy="50.8" r="1.2" fill="#fff"/><path d="M40 49 Q43 47 46 49" fill="none" stroke="#222" stroke-width="1.5"/><path d="M54 49 Q57 47 60 49" fill="none" stroke="#222" stroke-width="1.5"/><path d="M43 63 Q50 70 57 63" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round"/><ellipse cx="32" cy="55" rx="4" ry="5" fill="#FDEBD0"/><ellipse cx="68" cy="55" rx="4" ry="5" fill="#FDEBD0"/><circle cx="32" cy="60" r="3" fill="#FF6F00"/><circle cx="68" cy="60" r="3" fill="#FF6F00"/><path d="M33 73 Q50 66 67 73 L70 100 H30Z" fill="#FF6F00"/></svg>`},
    robin:{label:'Robin',aura:'rgba(74,20,140,0.3)',svg:`<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#EDE7F6"/><path d="M30 44 Q32 28 50 26 Q68 28 70 44 Q74 60 72 80 Q65 90 58 95 Q55 82 56 68 Q50 62 44 68 Q45 82 42 95 Q35 90 28 80 Q26 60 30 44Z" fill="#222"/><ellipse cx="50" cy="55" rx="17" ry="18" fill="#E8D5C0"/><ellipse cx="43" cy="52" rx="3.5" ry="4" fill="#1565C0"/><ellipse cx="57" cy="52" rx="3.5" ry="4" fill="#1565C0"/><circle cx="44.2" cy="51" r="1.3" fill="#fff"/><circle cx="58.2" cy="51" r="1.3" fill="#fff"/><path d="M40 47 Q43 45.5 46 47" fill="none" stroke="#555" stroke-width="1.2" stroke-linecap="round"/><path d="M54 47 Q57 45.5 60 47" fill="none" stroke="#555" stroke-width="1.2" stroke-linecap="round"/><path d="M44 64 Q50 68 56 64" fill="none" stroke="#8B5C3E" stroke-width="1.5" stroke-linecap="round"/><ellipse cx="33" cy="55" rx="4" ry="5" fill="#E8D5C0"/><ellipse cx="67" cy="55" rx="4" ry="5" fill="#E8D5C0"/><path d="M33 72 Q50 65 67 72 L70 100 H30Z" fill="#4A148C"/><circle cx="68" cy="38" r="5" fill="#E8739A" opacity=".9"/><circle cx="68" cy="38" r="2.5" fill="#FFD700"/></svg>`}
};

const currentChar = <?= json_encode($karakter) ?>;
let selectedChar = currentChar;

// Render char grid
const grid = document.getElementById('charGrid');
Object.entries(CHARS).forEach(([key, c]) => {
    const lbl = document.createElement('label');
    lbl.className = 'char-opt' + (key === currentChar ? ' selected' : '');
    lbl.innerHTML = c.svg + `<span class="char-lbl">${c.label}</span>`;
    lbl.addEventListener('click', () => {
        document.querySelectorAll('.char-opt').forEach(o => o.classList.remove('selected'));
        lbl.classList.add('selected');
        selectedChar = key;
        document.getElementById('saveBtn').value = key;
        renderHeroChar(key);
    });
    grid.appendChild(lbl);
});

// Hidden input untuk form
const inp = document.createElement('input');
inp.type = 'hidden'; inp.name = 'karakter'; inp.id = 'hiddenChar'; inp.value = currentChar;
document.getElementById('charForm').appendChild(inp);
document.getElementById('saveBtn').addEventListener('click', function() {
    document.getElementById('hiddenChar').value = selectedChar;
});

function renderHeroChar(key) {
    const c = CHARS[key];
    document.getElementById('charDisplay').innerHTML = c.svg;
    document.getElementById('charAura').style.background = `radial-gradient(circle, ${c.aura} 0%, transparent 70%)`;
}
renderHeroChar(currentChar);

// XP bar animasi
setTimeout(() => { document.getElementById('xpBar').style.width = '<?= $xp_persen ?>%'; }, 400);

// Toast
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['karakter'])): ?>
window.addEventListener('load', () => {
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
});
<?php endif; ?>

// Sakura petals
(function(){
    const bg = document.getElementById('sakuraBg');
    const colors = ['#F7A8C0','#F9C0D0','#FDDDE6','#F4869E','#FFB7C5'];
    for (let i = 0; i < 22; i++) {
        const p = document.createElement('div');
        p.className = 'petal';
        const s = 6 + Math.random() * 9;
        p.style.cssText = `left:${Math.random()*100}%;width:${s}px;height:${s}px;background:${colors[Math.floor(Math.random()*colors.length)]};animation-duration:${4+Math.random()*5}s;animation-delay:${-Math.random()*7}s;border-radius:${Math.random()>.5?'50% 0 50% 0':'0 50% 0 50%'};`;
        bg.appendChild(p);
    }
})();
</script>
</body>
</html>