<?php
if(!defined('SITE_URL')) require_once __DIR__.'/config.php';
$_cur=basename($_SERVER['PHP_SELF'],'.php');
try{$srv=db()->query('SELECT * FROM server_stats LIMIT 1')->fetch()?:[];}catch(Throwable){$srv=[];}
$sip =e($srv['server_ip']??setting('server_ip','play.mcsite.net'));
$son =(int)($srv['online_players']??0);
$smax=(int)($srv['max_players']??200);
$sver=e($srv['server_version']??setting('server_version','1.20.4'));
$snm =e(setting('site_name','MCsite.net'));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0,viewport-fit=cover"/>
<meta name="theme-color" content="#060914"/>
<title><?=e($page_title??$snm)?></title>
<meta name="description" content="<?=e($page_desc??setting('site_description','Minecraften en iyi Turkce sunucusu'))?>"/>
<meta property="og:title" content="<?=e($page_title??$snm)?>"/>
<meta property="og:type" content="website"/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;1,14..32,400&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="page">
<nav id="nav">
  <a href="<?=SITE_URL?>/" class="nav-brand">
    <div class="nav-logo">🧱</div>
    <span class="nav-name"><?=$snm?></span>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="<?=SITE_URL?>/"           class="<?=$_cur==='index'   ?'on':''?>">Ana Sayfa</a></li>
    <li><a href="<?=SITE_URL?>/oyuncular"  class="<?=$_cur==='oyuncular'?'on':''?>">Oyuncular</a></li>
    <li><a href="<?=SITE_URL?>/dunyalar"   class="<?=$_cur==='dunyalar'?'on':''?>">Dunyalar</a></li>
    <li><a href="<?=SITE_URL?>/magaza"     class="<?=$_cur==='magaza'  ?'on':''?>">Magaza</a></li>
    <li><a href="<?=SITE_URL?>/galeri"     class="<?=$_cur==='galeri'  ?'on':''?>">Galeri</a></li>
    <li><a href="<?=SITE_URL?>/iletisim"   class="<?=$_cur==='iletisim'?'on':''?>">Iletisim</a></li>
    <?php if(isMod()):?><li><a href="<?=SITE_URL?>/admin/dashboard" style="color:var(--altin)">⚙️ Admin</a></li><?php endif;?>
  </ul>
  <div class="nav-r">
    <div class="nav-ip" onclick="copyIP('<?=$sip?>')" title="Kopyalamak icin tikla">
      <span class="nav-dot"></span>
      <span><?=$sip?></span>
      <span style="color:var(--text-3);font-size:.58rem"><?=$son?>/<?=$smax?></span>
    </div>
    <?php if(isLoggedIn()):?>
    <a href="<?=SITE_URL?>/profil" class="btn btn-outline btn-sm" style="gap:7px">
      <img src="https://crafatar.com/avatars/<?=e($_SESSION['uname']??'Steve')?>?size=18&overlay" style="width:18px;height:18px;border-radius:3px;image-rendering:pixelated" onerror="this.style.display='none'"/>
      <?=e($_SESSION['uname']?:'')?>
    </a>
    <a href="<?=SITE_URL?>/logout" class="btn btn-outline btn-sm">Cikis</a>
    <?php else:?>
    <a href="<?=SITE_URL?>/login"  class="btn btn-outline btn-sm">Giris</a>
    <a href="<?=SITE_URL?>/kayit"  class="btn btn-cim btn-sm">Kayit Ol</a>
    <?php endif;?>
  </div>
  <button class="hbg" id="hbg" aria-label="Menu acmak icin tiklayin"><span></span><span></span><span></span></button>
</nav>
