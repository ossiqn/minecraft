<?php
require_once __DIR__.'/../includes/config.php';
requireMod();
$db = db();
try{
  $oz = [
    'users'   => (int)$db->query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn(),
    'orders'  => (int)$db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'rev'     => (float)$db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='tamamlandi'")->fetchColumn(),
    'online'  => (int)($db->query('SELECT online_players FROM server_stats LIMIT 1')->fetchColumn()?:0),
    'bekl'    => (int)$db->query("SELECT COUNT(*) FROM orders WHERE status='bekliyor'")->fetchColumn(),
    'prods'   => (int)$db->query('SELECT COUNT(*) FROM products WHERE is_active=1')->fetchColumn(),
    'news'    => (int)$db->query('SELECT COUNT(*) FROM news WHERE is_active=1')->fetchColumn(),
  ];
}catch(Throwable){ $oz=['users'=>0,'orders'=>0,'rev'=>0,'online'=>0,'bekl'=>0,'prods'=>0,'news'=>0]; }
$son_orders = [];
$yeni_uyeler = [];
try{ $son_orders = $db->query("SELECT o.*,u.username,u.minecraft_username FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.order_date DESC LIMIT 7")->fetchAll(); }catch(Throwable){}
try{ $yeni_uyeler = $db->query("SELECT * FROM users ORDER BY registered_date DESC LIMIT 7")->fetchAll(); }catch(Throwable){}
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Dashboard — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top">
    <div><h1>DASHBOARD</h1><p>Hosgeldiniz, <?=e($_SESSION['uname']??'')?></p></div>
    <span style="font-size:.7rem;color:var(--text-3);font-family:'Fira Code',monospace"><?=date('d.m.Y H:i')?></span>
  </div>
  <div class="admin-body">
    <div class="kpi-grid">
      <div class="kpi aos"><div><div class="kpi-l">Aktif Uye</div><div class="kpi-n" data-count="<?=$oz['users']?>"><?=$oz['users']?></div><div class="kpi-t">Kayitli toplam</div></div><div class="kpi-ic">👥</div></div>
      <div class="kpi aos" data-d="55"><div><div class="kpi-l">Online</div><div class="kpi-n"><?=$oz['online']?></div><div class="kpi-t">Anlık oyuncu</div></div><div class="kpi-ic">🟢</div></div>
      <div class="kpi aos" data-d="110"><div><div class="kpi-l">Toplam Gelir</div><div class="kpi-n" style="font-size:.72rem"><?=formatMoney($oz['rev'])?></div><div class="kpi-t">Tamamlanan</div></div><div class="kpi-ic">💰</div></div>
      <div class="kpi aos" data-d="165"><div><div class="kpi-l">Bekleyen</div><div class="kpi-n" style="color:var(--nether)"><?=$oz['bekl']?></div><div class="kpi-t">Siparis bekliyor</div></div><div class="kpi-ic">🛒</div></div>
    </div>
    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:16px">
      <div class="a-card aos" data-d="80">
        <div class="a-card-t">Son Siparisler <a href="<?=SITE_URL?>/admin/siparisler" style="font-size:.5rem;color:var(--elmas);font-family:'Inter',sans-serif;font-weight:600">Tumunu Gor →</a></div>
        <?php $bm=['bekliyor'=>'bg-y','odendi'=>'bg-b','tamamlandi'=>'bg-g','iptal'=>'bg-r']; ?>
        <table class="mc-table">
          <thead><tr><th>#</th><th>Kullanici</th><th>Tutar</th><th>Durum</th></tr></thead>
          <tbody>
          <?php foreach($son_orders as $o):?>
          <tr>
            <td style="font-family:'Fira Code',monospace;color:var(--text-3);font-size:.76rem">#<?=(int)$o['id']?></td>
            <td><?=e($o['username'])?></td>
            <td style="color:var(--altin);font-family:'Fira Code',monospace;font-size:.82rem"><?=formatMoney((float)$o['total'])?></td>
            <td><span class="badge <?=$bm[$o['status']]??'bg-x'?>"><?=e($o['status'])?></span></td>
          </tr>
          <?php endforeach;?>
          <?php if(empty($son_orders)):?><tr><td colspan="4" style="text-align:center;color:var(--text-3);padding:24px">Henuz siparis yok</td></tr><?php endif;?>
          </tbody>
        </table>
      </div>
      <div style="display:flex;flex-direction:column;gap:14px">
        <div class="a-card aos" data-d="120">
          <div class="a-card-t">Hizli Islemler</div>
          <div style="display:flex;flex-direction:column;gap:7px">
            <a href="<?=SITE_URL?>/admin/kullanicilar" class="qa"><span class="qa-ic">👥</span><div><div class="qa-t">Kullanicilar</div><div class="qa-s"><?=$oz['users']?> aktif uye</div></div></a>
            <a href="<?=SITE_URL?>/admin/urunler" class="qa"><span class="qa-ic">💎</span><div><div class="qa-t">Urunler</div><div class="qa-s"><?=$oz['prods']?> aktif urun</div></div></a>
            <a href="<?=SITE_URL?>/admin/siparisler" class="qa"><span class="qa-ic">🛒</span><div><div class="qa-t">Siparisler</div><div class="qa-s"><?=$oz['bekl']?> bekleyen</div></div></a>
            <a href="<?=SITE_URL?>/admin/icerik" class="qa"><span class="qa-ic">📝</span><div><div class="qa-t">Icerik</div><div class="qa-s"><?=$oz['news']?> haber</div></div></a>
            <a href="<?=SITE_URL?>/admin/ayarlar" class="qa"><span class="qa-ic">⚙️</span><div><div class="qa-t">Ayarlar</div><div class="qa-s">Site yapilandirmasi</div></div></a>
          </div>
        </div>
        <div class="a-card aos" data-d="160">
          <div class="a-card-t">Son Uyeler</div>
          <?php foreach($yeni_uyeler as $u):?>
          <div style="display:flex;align-items:center;gap:9px;padding:8px 0;border-bottom:1px solid var(--border)">
            <img src="https://crafatar.com/avatars/<?=e($u['minecraft_username']??'Steve')?>?size=24" style="width:24px;height:24px;border-radius:3px;image-rendering:pixelated" onerror="this.src='https://crafatar.com/avatars/Steve?size=24'"/>
            <div style="flex:1"><div style="font-size:.8rem;font-weight:500"><?=e($u['username'])?></div><div style="font-size:.66rem;color:var(--text-3)"><?=timeAgo($u['registered_date'])?></div></div>
            <?=rankBadge($u['rank'])?>
          </div>
          <?php endforeach;?>
        </div>
      </div>
    </div>
  </div>
</main>
</div>
<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
</body></html>
