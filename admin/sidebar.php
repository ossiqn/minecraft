<?php
if(!defined('SITE_URL')) require_once __DIR__.'/../includes/config.php';
$_cur = basename($_SERVER['PHP_SELF'],'.php');
try{ $pend = db()->query("SELECT COUNT(*) FROM orders WHERE status='bekliyor'")->fetchColumn(); }catch(Throwable){ $pend=0; }
?>
<aside class="admin-sb">
  <div class="sb-brand">
    <div class="nav-logo">🧱</div>
    <div>
      <div style="font-family:'Press Start 2P',monospace;font-size:.58rem;color:var(--cim-l)">ADMIN</div>
      <div style="font-size:.62rem;color:var(--text-3)"><?=e(setting('site_name','MCsite'))?></div>
    </div>
  </div>
  <div class="sb-sec">ANA</div>
  <a href="<?=SITE_URL?>/admin/dashboard" class="sb-item <?=$_cur==='dashboard'?'on':''?>"><span class="sb-ic">📊</span>Dashboard</a>
  <div class="sb-sec">YONETIM</div>
  <a href="<?=SITE_URL?>/admin/kullanicilar" class="sb-item <?=$_cur==='kullanicilar'?'on':''?>"><span class="sb-ic">👥</span>Kullanicilar</a>
  <a href="<?=SITE_URL?>/admin/urunler"      class="sb-item <?=$_cur==='urunler'?'on':''?>"><span class="sb-ic">💎</span>Urunler</a>
  <a href="<?=SITE_URL?>/admin/siparisler"   class="sb-item <?=$_cur==='siparisler'?'on':''?>">
    <span class="sb-ic">🛒</span>Siparisler
    <?php if($pend>0):?><span class="sb-badge"><?=$pend?></span><?php endif;?>
  </a>
  <a href="<?=SITE_URL?>/admin/icerik"       class="sb-item <?=$_cur==='icerik'?'on':''?>"><span class="sb-ic">📝</span>Icerik</a>
  <div class="sb-sec">SITE</div>
  <a href="<?=SITE_URL?>/admin/ayarlar"      class="sb-item <?=$_cur==='ayarlar'?'on':''?>"><span class="sb-ic">⚙️</span>Ayarlar</a>
  <a href="<?=SITE_URL?>/" target="_blank"   class="sb-item"><span class="sb-ic">🌐</span>Siteyi Gor ↗</a>
  <div style="margin-top:auto;padding:13px;border-top:1px solid var(--border)">
    <div style="display:flex;align-items:center;gap:9px;padding:9px 10px;background:rgba(255,255,255,.03);border-radius:var(--r);margin-bottom:9px">
      <img src="https://crafatar.com/avatars/<?=e($_SESSION['uname']??'Steve')?>?size=26" style="width:26px;height:26px;border-radius:3px;image-rendering:pixelated" onerror="this.src='https://crafatar.com/avatars/Steve?size=26'"/>
      <div>
        <div style="font-size:.76rem;color:#fff;font-weight:500"><?=e($_SESSION['uname']??'')?></div>
        <div style="font-size:.62rem;color:var(--cim-l)"><?=e(ucfirst($_SESSION['urank']??''))?></div>
      </div>
    </div>
    <a href="<?=SITE_URL?>/logout" class="btn btn-danger btn-sm btn-fw">🚪 Cikis</a>
  </div>
</aside>
