<?php
session_start();
include "config/koneksi.php";

if(isset($_SESSION['id_user'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin/admin.php");
    }else{
        header("Location: dashboard.php");
    }
    exit;
}

if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: admin/admin.php");
        }else{
            header("Location: dashboard.php");
        }
        exit;

    }else{
        $error = "Email atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Grand Line Nihongo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;background:#e8323a;font-family:'Segoe UI',sans-serif;display:flex;flex-direction:column;overflow:hidden;}
.cloud{position:fixed;background:rgba(255,255,255,0.09);border-radius:50px;pointer-events:none;animation:drift var(--dur) ease-in-out infinite alternate;}
@keyframes drift{from{transform:translateX(0);}to{transform:translateX(18px);}}
.petal{position:fixed;border-radius:50% 0 50% 0;opacity:0;pointer-events:none;animation:pfall var(--d) ease-in var(--dl) infinite;}
@keyframes pfall{0%{opacity:0;transform:translateY(-10px) rotate(0deg);}15%{opacity:.45;}85%{opacity:.25;}100%{opacity:0;transform:translateY(110vh) rotate(360deg) translateX(30px);}}
.topbar{background:rgba(0,0,0,0.18);padding:0 2rem;height:52px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;position:relative;z-index:10;}
.logo-a{display:flex;align-items:center;gap:9px;}
.logo-circle{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,0.18);border:1.5px solid rgba(255,255,255,0.35);display:flex;align-items:center;justify-content:center;}
.logo-txt{font-family:'Cinzel',serif;font-size:13px;font-weight:500;color:#fff;letter-spacing:1px;}
.tb-right{font-size:12px;color:rgba(255,255,255,0.6);}
.layout{display:flex;flex:1;align-items:stretch;position:relative;z-index:5;}
.left-side{flex:0 0 255px;padding:2rem 1.6rem;display:flex;flex-direction:column;justify-content:center;gap:1.2rem;animation:fadeL .6s ease both;}
@keyframes fadeL{from{opacity:0;transform:translateX(-16px);}to{opacity:1;transform:translateX(0);}}
.ls-tag{font-size:10px;letter-spacing:3px;color:rgba(255,255,255,.55);text-transform:uppercase;}
.ls-jp{font-size:28px;color:#fff;line-height:1.2;font-weight:400;}
.ls-sub{font-size:12px;color:rgba(255,255,255,.72);line-height:1.6;}
.feat{display:flex;align-items:center;gap:10px;margin-bottom:8px;}
.feat-icon{width:28px;height:28px;min-width:28px;border-radius:7px;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;}
.feat-icon i{color:#fff;font-size:14px;}
.feat-text{font-size:12px;color:rgba(255,255,255,.78);line-height:1.4;}
.feat-text strong{color:#fff;font-weight:500;display:block;}
.divider-v{width:1px;background:rgba(255,255,255,.1);margin:2rem 0;align-self:stretch;}
.right-side{flex:1;display:flex;align-items:center;justify-content:center;padding:1.5rem 2rem;animation:fadeR .6s .1s ease both;}
@keyframes fadeR{from{opacity:0;transform:translateX(16px);}to{opacity:1;transform:translateX(0);}}
.login-card{background:#fff;border-radius:20px;padding:2rem 1.8rem 1.6rem;width:100%;max-width:370px;position:relative;}
.card-top{text-align:center;margin-bottom:1.4rem;}
.hat-card{display:block;margin:0 auto 8px;animation:hatbob 3s ease-in-out infinite alternate;}
@keyframes hatbob{from{transform:translateY(0) rotate(-2deg);}to{transform:translateY(-4px) rotate(2deg);}}
.card-title{font-family:'Cinzel',serif;font-size:19px;font-weight:600;color:#c8222a;letter-spacing:1px;margin-bottom:3px;}
.card-sub-jp{font-size:13px;color:#e8323a;margin-bottom:2px;}
.card-sub{font-size:11px;color:#a08090;}
.field{margin-bottom:.85rem;}
.fl{display:block;font-size:10px;font-weight:600;color:#a06070;letter-spacing:1px;text-transform:uppercase;margin-bottom:5px;}
.iw{position:relative;display:flex;align-items:center;}
.ii{position:absolute;left:11px;font-size:16px;color:#e8a0a8;pointer-events:none;z-index:1;}
.fi{width:100%;background:#fff5f6;border:1.5px solid #f0c0c8;border-radius:10px;padding:10px 12px 10px 36px;font-size:13px;color:#6a2030;outline:none;transition:border-color .2s,background .2s;font-family:'Segoe UI',sans-serif;}
.fi::placeholder{color:#d0a0a8;}
.fi:focus{border-color:#e8323a;background:#fff;}
.forgot{text-align:right;margin-top:3px;margin-bottom:.9rem;}
.forgot a{font-size:11px;color:#e8769a;text-decoration:none;}
.alert-error{background:#fff0f0;border:1px solid #f0b0b0;border-radius:8px;padding:8px 12px;font-size:12px;color:#c02020;margin-bottom:.9rem;display:flex;align-items:center;gap:6px;}
.btn-login{width:100%;padding:12px;border:none;border-radius:10px;background:#e8323a;color:#fff;font-size:14px;font-weight:500;font-family:'Cinzel',serif;letter-spacing:1.5px;cursor:pointer;transition:transform .2s,box-shadow .2s;}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(232,50,58,.4);}
.btn-login:active{transform:scale(.98);}
.divider-h{display:flex;align-items:center;gap:10px;margin:.9rem 0;}
.dhl{flex:1;height:1px;background:#f0d0d4;}
.dht{font-size:11px;color:#c0a0a4;}
.btn-daftar{width:100%;padding:11px;border:1.5px solid #e8323a;border-radius:10px;background:#fff;color:#e8323a;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;display:block;text-align:center;transition:background .2s;font-family:'Segoe UI',sans-serif;}
.btn-daftar:hover{background:#fdf0f1;}
.chopper-wrap{position:absolute;bottom:-8px;right:-14px;z-index:20;}
.bubble{position:absolute;bottom:112px;right:10px;background:#fff;border:2px solid #e8323a;border-radius:14px 14px 4px 14px;padding:8px 11px;font-size:11px;color:#c8222a;font-weight:500;white-space:nowrap;opacity:0;transform:scale(.85) translateY(6px);transform-origin:bottom right;transition:all .25s cubic-bezier(.34,1.56,.64,1);pointer-events:none;line-height:1.5;}
.bubble.show{opacity:1;transform:scale(1) translateY(0);}
.bubble::after{content:'';position:absolute;bottom:-8px;right:14px;border:4px solid transparent;border-top-color:#e8323a;}
.bubble::before{content:'';position:absolute;bottom:-6px;right:14px;border:4px solid transparent;border-top-color:#fff;z-index:1;}
.chopper-body{animation:chopbob 2s ease-in-out infinite alternate;}
@keyframes chopbob{from{transform:translateY(0);}to{transform:translateY(-6px);}}
.chopper-arm-l{animation:arml 1.8s ease-in-out infinite alternate;transform-origin:12px 34px;}
.chopper-arm-r{animation:armr 1.8s ease-in-out infinite alternate;transform-origin:52px 34px;animation-delay:.3s;}
@keyframes arml{from{transform:rotate(-5deg);}to{transform:rotate(15deg);}}
@keyframes armr{from{transform:rotate(5deg);}to{transform:rotate(-15deg);}}
.chopper-leg-l{animation:legl .9s ease-in-out infinite alternate;transform-origin:24px 68px;}
.chopper-leg-r{animation:legr .9s ease-in-out infinite alternate;transform-origin:40px 68px;animation-delay:.45s;}
@keyframes legl{from{transform:rotate(-4deg);}to{transform:rotate(4deg);}}
@keyframes legr{from{transform:rotate(4deg);}to{transform:rotate(-4deg);}}
.hat-anim{animation:hatw 2.5s ease-in-out infinite alternate;transform-origin:32px 8px;}
@keyframes hatw{from{transform:rotate(-3deg);}to{transform:rotate(3deg);}}
</style>
</head>
<body>

<div class="cloud" style="width:110px;height:38px;top:11%;left:4%;--dur:7s;"></div>
<div class="cloud" style="width:75px;height:26px;top:22%;right:7%;--dur:9s;"></div>
<div class="cloud" style="width:55px;height:20px;top:38%;left:14%;--dur:11s;"></div>
<div id="petals"></div>

<div class="topbar">
  <div class="logo-a">
    <div class="logo-circle">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
        <circle cx="8" cy="6.5" r="4" fill="#fff" opacity=".9"/>
        <path d="M4 12 Q8 10 12 12" stroke="#fff" stroke-width="1.2" fill="none" stroke-linecap="round"/>
        <circle cx="8" cy="6.5" r="1.2" fill="#e8323a"/>
      </svg>
    </div>
    <span class="logo-txt">Grand Line Nihongo</span>
  </div>
  <div class="tb-right">日本語を学ぼう！</div>
</div>

<div class="layout">
  <div class="left-side">
    <div class="ls-tag">Grand Line Nihongo</div>
    <div class="ls-jp">グランドライン<br>日本語</div>
    <div class="ls-sub">Belajar Bahasa Jepang Bersama Kru Grand Line — mulai petualanganmu sekarang!</div>
    <div>
      <div class="feat"><div class="feat-icon"><i class="ti ti-writing"></i></div><div class="feat-text"><strong>Hiragana &amp; Katakana</strong>Huruf dasar bahasa Jepang</div></div>
      <div class="feat"><div class="feat-icon"><i class="ti ti-book"></i></div><div class="feat-text"><strong>Kosakata N1–N5</strong>Ribuan kosakata terstruktur</div></div>
      <div class="feat"><div class="feat-icon"><i class="ti ti-pencil"></i></div><div class="feat-text"><strong>Kuis &amp; Latihan</strong>Uji kemampuan tiap level</div></div>
      <div class="feat"><div class="feat-icon"><i class="ti ti-message-circle"></i></div><div class="feat-text"><strong>Kalimat Jepang</strong>Contoh kalimat sehari-hari</div></div>
    </div>
  </div>

  <div class="divider-v"></div>

  <div class="right-side">
    <div class="login-card">

      <div class="card-top">
        <svg class="hat-card" width="80" height="58" viewBox="0 0 80 58" fill="none">
          <ellipse cx="40" cy="50" rx="38" ry="7.5" fill="#c8950a"/>
          <path d="M10 50 Q12 24 40 18 Q68 24 70 50 Z" fill="#e8b020"/>
          <path d="M10 50 Q12 24 40 18 Q68 24 70 50 Z" fill="none" stroke="#c8950a" stroke-width="1"/>
          <path d="M8 50 Q8 57 40 58 Q72 57 72 50 Q72 43 40 42 Q8 43 8 50 Z" fill="#c8950a"/>
          <ellipse cx="40" cy="50" rx="36" ry="6" fill="#b07808"/>
          <path d="M14 44 Q40 38 66 44" stroke="rgba(255,255,255,.18)" stroke-width="1.5" fill="none" stroke-dasharray="3 3"/>
          <rect x="29" y="13" width="22" height="7" rx="3.5" fill="#cc1010" opacity=".85"/>
          <path d="M29 16.5 Q40 14 51 16.5" stroke="rgba(255,255,255,.35)" stroke-width="1" fill="none"/>
        </svg>
        <div class="card-title">Masuk ke Grand Line</div>
        <div class="card-sub-jp">日本語を学ぼう！</div>
        <div class="card-sub">Belajar Bahasa Jepang Bersama Kru Grand Line</div>
      </div>

      <?php if(isset($error)): ?>
      <div class="alert-error">
        <i class="ti ti-alert-circle" style="font-size:15px;"></i>
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="field">
          <label class="fl">Email</label>
          <div class="iw">
            <i class="ti ti-mail ii"></i>
            <input class="fi" type="email" name="email" placeholder="Masukkan Email" required
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>
        <div class="field">
          <label class="fl">Password</label>
          <div class="iw">
            <i class="ti ti-lock ii"></i>
            <input class="fi" type="password" name="password" placeholder="Masukkan Password" required>
          </div>
        </div>
        <div class="forgot"><a href="#">Lupa password?</a></div>
        <button type="submit" name="login" class="btn-login">🚢 Masuk ke Grand Line</button>
      </form>

      <div class="divider-h"><div class="dhl"></div><div class="dht">belum nakama?</div><div class="dhl"></div></div>
      <a href="register.php" class="btn-daftar">✨ Daftar Menjadi Kru</a>

      <div class="chopper-wrap">
        <div class="bubble" id="bubble">Ayo login dulu,<br>nakama! 🏴‍☠️</div>
        <svg width="72" height="110" viewBox="0 0 72 110" fill="none">
          <g class="chopper-body">
            <g class="hat-anim">
              <ellipse cx="36" cy="16" rx="28" ry="5.5" fill="#c8950a"/>
              <path d="M12 16 Q14 4 36 1 Q58 4 60 16 Z" fill="#e8b020"/>
              <path d="M10 16 Q10 21 36 22 Q62 21 62 16 Q62 11 36 10 Q10 11 10 16 Z" fill="#c8950a"/>
              <ellipse cx="36" cy="16" rx="26" ry="4.5" fill="#b07808"/>
              <rect x="27" y="0" width="18" height="5.5" rx="2.7" fill="#cc1010" opacity=".9"/>
            </g>
            <ellipse cx="36" cy="38" rx="18" ry="20" fill="#f5b8b0"/>
            <ellipse cx="26" cy="30" rx="5.5" ry="6.5" fill="#e89090"/>
            <ellipse cx="46" cy="30" rx="5.5" ry="6.5" fill="#e89090"/>
            <circle cx="29" cy="37" r="3.5" fill="#1a0a08"/>
            <circle cx="43" cy="37" r="3.5" fill="#1a0a08"/>
            <circle cx="30" cy="36" r="1.2" fill="#fff"/>
            <circle cx="44" cy="36" r="1.2" fill="#fff"/>
            <ellipse cx="36" cy="43" rx="6" ry="3.5" fill="#e89090"/>
            <path d="M30 43.5 Q36 47 42 43.5" stroke="#c87070" stroke-width="1" fill="none" stroke-linecap="round"/>
            <ellipse cx="26" cy="22" rx="5" ry="4" fill="#f5b8b0"/>
            <ellipse cx="46" cy="22" rx="5" ry="4" fill="#f5b8b0"/>
            <circle cx="26" cy="22" r="2.5" fill="#e89090"/>
            <circle cx="46" cy="22" r="2.5" fill="#e89090"/>
            <rect x="20" y="55" width="32" height="26" rx="8" fill="#2060c0"/>
            <rect x="24" y="62" width="24" height="4" rx="2" fill="#4090e0" opacity=".5"/>
            <g class="chopper-arm-l">
              <rect x="6" y="52" width="16" height="10" rx="5" fill="#2060c0"/>
              <ellipse cx="7" cy="57" rx="5" ry="6" fill="#f5b8b0"/>
            </g>
            <g class="chopper-arm-r">
              <rect x="50" y="52" width="16" height="10" rx="5" fill="#2060c0"/>
              <ellipse cx="65" cy="57" rx="5" ry="6" fill="#f5b8b0"/>
            </g>
            <g class="chopper-leg-l">
              <rect x="22" y="78" width="13" height="18" rx="6" fill="#2060c0"/>
              <ellipse cx="28" cy="97" rx="7" ry="5" fill="#8b4513"/>
            </g>
            <g class="chopper-leg-r">
              <rect x="37" y="78" width="13" height="18" rx="6" fill="#2060c0"/>
              <ellipse cx="44" cy="97" rx="7" ry="5" fill="#8b4513"/>
            </g>
          </g>
        </svg>
      </div>

    </div>
  </div>
</div>

<script>
const pc = document.getElementById('petals');
const cols = ['rgba(255,200,210,.45)','rgba(255,220,225,.38)','rgba(255,180,190,.42)'];
for(let i=0;i<14;i++){
  const p = document.createElement('div');
  p.className = 'petal';
  const s = 7+Math.random()*7;
  p.style.cssText = `width:${s}px;height:${s*1.3}px;left:${Math.random()*100}%;top:0;background:${cols[i%3]};transform:rotate(${Math.random()*360}deg);--d:${6+Math.random()*7}s;--dl:${Math.random()*6}s;`;
  pc.appendChild(p);
}
const msgs = [
  'Ayo login dulu,<br>nakama! 🏴‍☠️',
  'Login sekarang,<br>aku tunggu! 🦌',
  'Yosh! Belajar<br>bahasa Jepang! 📖',
  'Nakama baru<br>selamat datang! 🌸',
  'Jangan malu,<br>masuk aja! ⚓'
];
let mi = 0;
const bub = document.getElementById('bubble');
setTimeout(() => bub.classList.add('show'), 800);
setInterval(() => {
  bub.classList.remove('show');
  setTimeout(() => { mi=(mi+1)%msgs.length; bub.innerHTML=msgs[mi]; bub.classList.add('show'); }, 300);
}, 3500);
</script>
</body>
</html>