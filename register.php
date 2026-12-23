<?php
include "config/koneksi.php";

if(isset($_POST['register'])){

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($cek) > 0){
        $error = "Email sudah digunakan oleh nakama lain!";
    } else {
        mysqli_query($conn,
            "INSERT INTO users (nama, email, password, role)
             VALUES ('$nama', '$email', '$password', 'user')"
        );
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi Kru - Grand Line Nihongo</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{min-height:100vh;background:#fce8f0;font-family:'Segoe UI',sans-serif;display:flex;flex-direction:column;overflow-x:hidden;}
.petal{position:fixed;border-radius:50% 0 50% 0;opacity:0;pointer-events:none;animation:pfall var(--d) ease-in var(--dl) infinite;}
@keyframes pfall{0%{opacity:0;transform:translateY(-10px) rotate(0deg);}15%{opacity:.55;}85%{opacity:.3;}100%{opacity:0;transform:translateY(110vh) rotate(360deg) translateX(30px);}}
/* topbar */
.topbar{background:#fff;border-bottom:1.5px solid #f0b8ce;padding:0 2rem;height:56px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;position:relative;z-index:10;}
.logo-a{display:flex;align-items:center;gap:10px;}
.logo-circle{width:34px;height:34px;border-radius:50%;background:#e8769a;display:flex;align-items:center;justify-content:center;animation:pulse 3s ease-in-out infinite;}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(232,118,154,.3);}50%{box-shadow:0 0 0 6px rgba(232,118,154,0);}}
.logo-txt{font-family:'Cinzel',serif;font-size:14px;font-weight:600;color:#c2456e;letter-spacing:1px;}
.tb-right{font-size:13px;color:#a0607a;}
.tb-right a{color:#e8769a;text-decoration:none;font-weight:500;}
/* hero */
.hero{background:#fce8f0;padding:1.4rem 2rem 1.1rem;text-align:center;position:relative;overflow:hidden;}
.hero-tag{font-size:10px;letter-spacing:3px;color:#c2456e;text-transform:uppercase;margin-bottom:5px;opacity:.7;}
.hero-title{font-size:25px;color:#c2456e;margin-bottom:2px;font-weight:400;animation:fadeUp .6s ease both;}
.hero-sub{font-size:12px;color:#b07090;animation:fadeUp .6s .1s ease both;}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
/* main */
.main{display:flex;flex:1;align-items:stretch;}
.left-panel{flex:0 0 255px;background:#fff5f8;border-right:1.5px solid #f0b8ce;padding:1.6rem 1.4rem;display:flex;flex-direction:column;gap:.85rem;animation:slideL .5s ease both;}
@keyframes slideL{from{opacity:0;transform:translateX(-18px);}to{opacity:1;transform:translateX(0);}}
.panel-title{font-size:10px;letter-spacing:2px;color:#c2456e;text-transform:uppercase;font-weight:600;margin-bottom:.1rem;}
.step-item{display:flex;align-items:flex-start;gap:11px;padding:9px 11px;border-radius:10px;border:1px solid transparent;transition:all .25s;}
.step-item.active{background:#fce8f0;border-color:#f0b8ce;}
.step-num{width:26px;height:26px;min-width:26px;border-radius:50%;background:#e8769a;display:flex;align-items:center;justify-content:center;font-size:11px;color:#fff;font-weight:500;}
.step-num.inactive{background:#f0d0dc;}
.step-label{font-size:13px;color:#8a4a62;font-weight:500;margin-bottom:2px;}
.step-label.muted{color:#c0909a;}
.step-desc{font-size:11px;color:#b07090;}
.crew-badge{background:#fce8f0;border:1px solid #f0b8ce;border-radius:10px;padding:11px;margin-top:auto;}
.cb-title{font-size:10px;color:#c2456e;letter-spacing:1px;text-transform:uppercase;margin-bottom:7px;font-weight:600;}
.cb-row{display:flex;align-items:center;gap:7px;margin-bottom:5px;}
.cb-dot{width:7px;height:7px;border-radius:50%;background:#e8769a;}
.cb-dot.blue{background:#6ca0d4;} .cb-dot.green{background:#7cc96e;} .cb-dot.amber{background:#e8a84e;}
.cb-text{font-size:11px;color:#8a4a62;}
/* right */
.right-panel{flex:1;padding:1.6rem 2rem;display:flex;align-items:flex-start;justify-content:center;animation:slideR .5s .1s ease both;}
@keyframes slideR{from{opacity:0;transform:translateX(18px);}to{opacity:1;transform:translateX(0);}}
.form-card{background:#fff;border-radius:16px;border:1.5px solid #f0b8ce;padding:1.8rem;width:100%;max-width:430px;}
.fc-title{font-size:17px;font-weight:500;color:#c2456e;margin-bottom:3px;}
.fc-sub{font-size:12px;color:#b07090;margin-bottom:1.2rem;}
/* fields */
.field-group{margin-bottom:.85rem;}
.fl{display:block;font-size:10px;font-weight:600;color:#a0607a;letter-spacing:1px;text-transform:uppercase;margin-bottom:5px;}
.iw{position:relative;display:flex;align-items:center;}
.ii{position:absolute;left:11px;color:#d4a0b5;font-size:16px;pointer-events:none;z-index:1;}
.fi{width:100%;background:#fdf0f5;border:1.5px solid #f0c8d8;border-radius:10px;padding:10px 12px 10px 36px;font-size:13px;color:#6a3a52;outline:none;transition:border-color .2s,background .2s;font-family:'Segoe UI',sans-serif;}
.fi::placeholder{color:#d0a0b8;}
.fi:focus{border-color:#e8769a;background:#fff;}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:.85rem;}
.pw-str{display:flex;gap:3px;margin-top:5px;}
.pws{height:3px;flex:1;border-radius:2px;background:#f0d0dc;transition:background .3s;}
.pws.on{background:#e8323a;} .pws.on.med{background:#e8a84e;} .pws.on.str{background:#7cc96e;}
/* error */
.alert-error{background:#fff0f2;border:1px solid #f0b0bc;border-radius:8px;padding:8px 12px;font-size:12px;color:#c02030;margin-bottom:.9rem;display:flex;align-items:center;gap:6px;}
/* checkbox */
.check-row{display:flex;align-items:flex-start;gap:8px;margin:.1rem 0 1rem;}
.cbox{width:17px;height:17px;min-width:17px;border:1.5px solid #e0a0bc;border-radius:5px;background:#fdf0f5;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;margin-top:1px;flex-shrink:0;}
.cbox.on{background:#e8769a;border-color:#e8769a;}
.check-text{font-size:11px;color:#b07090;line-height:1.5;}
.check-text a{color:#e8769a;text-decoration:none;}
/* buttons */
.btn-daftar{width:100%;padding:12px;border:none;border-radius:10px;background:#e8769a;color:#fff;font-size:14px;font-weight:500;font-family:'Cinzel',serif;letter-spacing:1.5px;cursor:pointer;transition:transform .2s,box-shadow .2s;}
.btn-daftar:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(232,118,154,.4);}
.btn-daftar:active{transform:scale(.98);}
.login-link{text-align:center;margin-top:.9rem;font-size:12px;color:#b07090;}
.login-link a{color:#e8769a;font-weight:500;text-decoration:none;}
</style>
</head>
<body>

<div id="petals"></div>

<div class="topbar">
  <div class="logo-a">
    <div class="logo-circle">
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
        <circle cx="9" cy="7" r="4.5" fill="#fff" opacity=".9"/>
        <path d="M5 13 Q9 11 13 13" stroke="#fff" stroke-width="1.2" fill="none" stroke-linecap="round"/>
        <circle cx="9" cy="7" r="1.5" fill="#e8769a"/>
      </svg>
    </div>
    <span class="logo-txt">Grand Line Nihongo</span>
  </div>
  <div class="tb-right">Sudah punya akun? <a href="login.php">Login di sini</a></div>
</div>

<div class="hero">
  <div class="hero-tag">Grand Line Nihongo</div>
  <div class="hero-title">グランドライン日本語</div>
  <div class="hero-sub">Daftar dan mulai petualangan belajar bahasa Jepang bersama kru!</div>
</div>

<div class="main">
  <div class="left-panel">
    <div class="panel-title">Proses Pendaftaran</div>
    <div class="step-item active">
      <div class="step-num">1</div>
      <div><div class="step-label">Data Diri</div><div class="step-desc">Nama dan informasi akun</div></div>
    </div>
    <div class="step-item">
      <div class="step-num inactive">2</div>
      <div><div class="step-label muted">Pilih Level</div><div class="step-desc">N5 hingga N1</div></div>
    </div>
    <div class="step-item">
      <div class="step-num inactive">3</div>
      <div><div class="step-label muted">Mulai Belajar</div><div class="step-desc">Akses semua materi</div></div>
    </div>
    <div class="crew-badge">
      <div class="cb-title">Materi Tersedia</div>
      <div class="cb-row"><div class="cb-dot"></div><div class="cb-text">Hiragana &amp; Katakana</div></div>
      <div class="cb-row"><div class="cb-dot blue"></div><div class="cb-text">Kosakata N1–N5</div></div>
      <div class="cb-row"><div class="cb-dot green"></div><div class="cb-text">Kalimat Jepang</div></div>
      <div class="cb-row"><div class="cb-dot amber"></div><div class="cb-text">Kuis &amp; Latihan Soal</div></div>
    </div>
  </div>

  <div class="right-panel">
    <div class="form-card">
      <div class="fc-title">Registrasi Kru Baru</div>
      <div class="fc-sub">Isi data dirimu untuk bergabung bersama nakama!</div>

      <?php if(isset($error)): ?>
      <div class="alert-error">
        <i class="ti ti-alert-circle" style="font-size:15px;"></i>
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <form method="POST" action="register.php">

        <div class="field-group">
          <label class="fl">Nama Lengkap</label>
          <div class="iw">
            <i class="ti ti-user ii"></i>
            <input class="fi" type="text" name="nama" placeholder="Nama panggilanmu di kapal..."
              required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
          </div>
        </div>

        <div class="field-group">
          <label class="fl">Email</label>
          <div class="iw">
            <i class="ti ti-mail ii"></i>
            <input class="fi" type="email" name="email" placeholder="email@nakama.com"
              required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>

        <div class="row2">
          <div>
            <label class="fl">Password</label>
            <div class="iw">
              <i class="ti ti-lock ii"></i>
              <input class="fi" type="password" name="password" id="pw" placeholder="••••••••" required>
            </div>
            <div class="pw-str">
              <div class="pws" id="p1"></div><div class="pws" id="p2"></div>
              <div class="pws" id="p3"></div><div class="pws" id="p4"></div>
            </div>
          </div>
          <div>
            <label class="fl">Konfirmasi</label>
            <div class="iw">
              <i class="ti ti-shield-check ii"></i>
              <input class="fi" type="password" id="pw2" placeholder="••••••••">
            </div>
          </div>
        </div>

        <div class="check-row">
          <div class="cbox" id="cb" onclick="toggleCb()" role="checkbox" aria-checked="false" tabindex="0"></div>
          <div class="check-text">
            Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan
            <a href="#">Kebijakan Privasi</a> Grand Line Nihongo
          </div>
        </div>

        <button type="submit" name="register" class="btn-daftar" id="btnDaftar">
          ⚓ Daftar Sekarang — いざ出発！
        </button>

      </form>

      <div class="login-link">Sudah punya akun? <a href="login.php">Login di sini</a></div>
    </div>
  </div>
</div>

<script>
// petals
const pc = document.getElementById('petals');
const cols = ['#f7b8cc','#f9ccd9','#f4a0c0','#fce4ee'];
for(let i=0;i<18;i++){
  const p = document.createElement('div'); p.className='petal';
  const s = 7+Math.random()*8;
  p.style.cssText=`width:${s}px;height:${s*1.3}px;left:${Math.random()*100}%;top:0;background:${cols[i%4]};transform:rotate(${Math.random()*360}deg);--d:${5+Math.random()*7}s;--dl:${Math.random()*6}s;`;
  pc.appendChild(p);
}
// password strength
const pw = document.getElementById('pw');
const bars = [document.getElementById('p1'),document.getElementById('p2'),document.getElementById('p3'),document.getElementById('p4')];
pw.addEventListener('input', () => {
  const v = pw.value; let s=0;
  if(v.length>=6) s++; if(v.length>=10) s++;
  if(/[A-Z]/.test(v)&&/[0-9]/.test(v)) s++;
  if(/[^A-Za-z0-9]/.test(v)) s++;
  const cls = s<=1?'on':s<=2?'on med':'on str';
  bars.forEach((b,i)=>{ b.className='pws'+(i<s?' '+cls:''); });
});
// checkbox
let checked = false;
function toggleCb(){
  checked = !checked;
  const el = document.getElementById('cb');
  el.classList.toggle('on', checked);
  el.setAttribute('aria-checked', checked);
  el.innerHTML = checked ? '<svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4L4 7L9 1" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>' : '';
}
// shake jika belum centang
document.getElementById('btnDaftar').addEventListener('click', function(e){
  if(!checked){
    e.preventDefault();
    this.style.transform='translateX(-5px)';
    setTimeout(()=>this.style.transform='translateX(5px)',80);
    setTimeout(()=>this.style.transform='translateX(-3px)',160);
    setTimeout(()=>this.style.transform='',240);
  }
});
</script>
</body>
</html>