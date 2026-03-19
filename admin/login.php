<?php
require_once __DIR__.'/../includes/config.php';
if(isLoggedIn() && isAdmin()) redirect(SITE_URL.'/admin/dashboard');
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(empty($_POST['csrf_token'])||!hash_equals($_SESSION['csrf_token']??'',  $_POST['csrf_token'])){ http_response_code(403); die('Gecersiz istek.'); }
    $u = sanitizeStr($_POST['username']??'',150);
    $p = $_POST['password']??'';
    if($u && $p){
        $r = doLogin($u,$p);
        if($r['success'] && isAdmin()) redirect(SITE_URL.'/admin/dashboard');
        elseif($r['success']){ doLogout(); $err='Admin yetkisi gereklidir.'; }
        else $err=$r['msg'];
    } else $err='Tum alanlari doldurun.';
}
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Admin Girisi — <?=e(setting('site_name','MCsite'))?></title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@400;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
<style>
body{display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;position:relative;z-index:1}
.lg-wrap{width:100%;max-width:380px;animation:fadeUp .65s cubic-bezier(.22,1,.36,1) both}
.lg-card{background:rgba(19,31,53,.95);border:1px solid var(--border-l);border-radius:var(--r-l);padding:36px;backdrop-filter:blur(24px);box-shadow:var(--sh-lg),0 0 0 1px rgba(46,125,50,.06)}
</style>
</head>
<body>
<div class="lg-wrap">
  <div class="lg-card">
    <div style="text-align:center;margin-bottom:28px">
      <div class="nav-logo" style="width:52px;height:52px;margin:0 auto 14px;font-size:1.5rem;border-radius:10px">🧱</div>
      <h1 style="font-family:'Press Start 2P',monospace;font-size:.7rem;color:#fff;margin-bottom:5px">ADMIN GIRISI</h1>
      <p style="font-size:.72rem;color:var(--text-3)"><?=e(setting('site_name','MCsite.net'))?></p>
    </div>
    <?php if($err):?><div style="background:rgba(229,57,53,.12);border:1px solid rgba(229,57,53,.28);border-left:3px solid var(--nether);color:var(--nether-l);padding:11px 14px;border-radius:var(--r);margin-bottom:16px;font-size:.82rem">⚠️ <?=e($err)?></div><?php endif;?>
    <form method="POST" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
      <div class="fr"><label>Kullanici Adi</label><input type="text" name="username" class="mc-input" autocomplete="username" autofocus required/></div>
      <div class="fr"><label>Sifre</label>
        <div style="position:relative">
          <input type="password" name="password" id="pw" class="mc-input" autocomplete="current-password" required/>
          <button type="button" onclick="var i=document.getElementById('pw');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);font-size:.85rem;padding:4px">👁</button>
        </div>
      </div>
      <button type="submit" class="btn btn-cim btn-fw btn-lg" style="margin-top:6px">Giris Yap ⚡</button>
    </form>
    <div style="text-align:center;margin-top:16px"><a href="<?=SITE_URL?>/" style="font-size:.74rem;color:var(--text-3);transition:color .18s" onmouseover="this.style.color='var(--cim-l)'" onmouseout="this.style.color=''">← Siteye Don</a></div>
  </div>
</div>
<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
</body></html>
