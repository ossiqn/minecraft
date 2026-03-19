<?php
require_once __DIR__.'/../includes/config.php';
requireMod();
$db = db();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['csrf_token'])){
    csrfCheck();
    $oid = sanitizeInt($_POST['oid']??0);
    $st  = $_POST['status']??'';
    if($oid && in_array($st,['bekliyor','odendi','tamamlandi','iptal'])){
        $db->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$st,$oid]);
        echo json_encode(['ok'=>true,'msg'=>'Siparis guncellendi.']); exit;
    }
    echo json_encode(['ok'=>false,'msg'=>'Gecersiz.']); exit;
}

$stf  = $_GET['st']??'';
$page = max(1,sanitizeInt($_GET['p']??1));
$lim  = 25; $off = ($page-1)*$lim;
$w=''; $par=[];
$valid_st = ['bekliyor','odendi','tamamlandi','iptal'];
if($stf && in_array($stf,$valid_st)){ $w=" AND o.status=?"; $par[]=$stf; }
try{
    $tot=$db->prepare("SELECT COUNT(*) FROM orders o WHERE 1=1$w"); $tot->execute($par); $total=(int)$tot->fetchColumn();
    $s=$db->prepare("SELECT o.*,u.username,u.minecraft_username,COUNT(oi.id) AS item_count FROM orders o JOIN users u ON u.id=o.user_id LEFT JOIN order_items oi ON oi.order_id=o.id WHERE 1=1$w GROUP BY o.id ORDER BY o.order_date DESC LIMIT $lim OFFSET $off");
    $s->execute($par); $orders=$s->fetchAll();
}catch(Throwable){ $orders=[]; $total=0; }
$pages=max(1,(int)ceil($total/$lim));
try{
    $stats=[
        'rev'  =>(float)$db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='tamamlandi'")->fetchColumn(),
        'bekl' =>(int)$db->query("SELECT COUNT(*) FROM orders WHERE status='bekliyor'")->fetchColumn(),
        'done' =>(int)$db->query("SELECT COUNT(*) FROM orders WHERE status='tamamlandi'")->fetchColumn(),
        'iptal'=>(int)$db->query("SELECT COUNT(*) FROM orders WHERE status='iptal'")->fetchColumn(),
    ];
}catch(Throwable){ $stats=['rev'=>0,'bekl'=>0,'done'=>0,'iptal'=>0]; }
$bm=['bekliyor'=>'bg-y','odendi'=>'bg-b','tamamlandi'=>'bg-g','iptal'=>'bg-r'];
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Siparisler — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top"><div><h1>SIPARIS YONETIMI</h1><p><?=$total?> siparis</p></div></div>
  <div class="admin-body">
    <div class="kpi-grid">
      <div class="kpi aos"><div><div class="kpi-l">Toplam Gelir</div><div class="kpi-n" style="font-size:.72rem"><?=formatMoney($stats['rev'])?></div><div class="kpi-t">Tamamlanan</div></div><div class="kpi-ic">💰</div></div>
      <div class="kpi aos" data-d="55"><div><div class="kpi-l">Bekleyen</div><div class="kpi-n" style="color:var(--nether)" data-count="<?=$stats['bekl']?>"><?=$stats['bekl']?></div><div class="kpi-t">Islem bekliyor</div></div><div class="kpi-ic">⏳</div></div>
      <div class="kpi aos" data-d="110"><div><div class="kpi-l">Tamamlanan</div><div class="kpi-n" style="color:var(--cim-l)" data-count="<?=$stats['done']?>"><?=$stats['done']?></div><div class="kpi-t">Basarili siparis</div></div><div class="kpi-ic">✅</div></div>
      <div class="kpi aos" data-d="165"><div><div class="kpi-l">Iptal</div><div class="kpi-n" style="color:var(--text-3)" data-count="<?=$stats['iptal']?>"><?=$stats['iptal']?></div><div class="kpi-t">Iptal edilen</div></div><div class="kpi-ic">❌</div></div>
    </div>
    <div class="adm-tabs">
      <?php foreach([['','Tumu'],['bekliyor','Bekliyor'],['odendi','Odendi'],['tamamlandi','Tamamlandi'],['iptal','Iptal']] as [$v,$l]):?>
      <a href="?st=<?=$v?>" class="adm-tab <?=$stf===$v?'on':''?>"><?=$l?></a>
      <?php endforeach;?>
    </div>
    <div class="tbl-wrap">
      <table class="mc-table">
        <thead><tr><th>#</th><th>Kullanici</th><th>Urun</th><th>Toplam</th><th>Tarih</th><th>Durum</th><th>Islem</th></tr></thead>
        <tbody>
        <?php foreach($orders as $o):?>
        <tr>
          <td style="font-family:'Fira Code',monospace;color:var(--text-3)">#<?=(int)$o['id']?></td>
          <td><div style="display:flex;align-items:center;gap:8px"><img src="https://crafatar.com/avatars/<?=e($o['minecraft_username']??'Steve')?>?size=24" style="width:24px;height:24px;border-radius:3px;image-rendering:pixelated" onerror="this.src='https://crafatar.com/avatars/Steve?size=24'"/><?=e($o['username'])?></div></td>
          <td style="color:var(--text-2)"><?=(int)$o['item_count']?> urun</td>
          <td style="font-family:'Fira Code',monospace;color:var(--altin);font-weight:600"><?=formatMoney((float)$o['total'])?></td>
          <td style="font-size:.76rem;color:var(--text-3);white-space:nowrap"><?=date('d.m.Y H:i',strtotime($o['order_date']))?></td>
          <td><span class="badge <?=$bm[$o['status']]??'bg-x'?>"><?=e($o['status'])?></span></td>
          <td><button class="btn btn-ghost btn-sm" onclick='openOrderModal(<?=json_encode($o,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>📋 Detay</button></td>
        </tr>
        <?php endforeach;?>
        <?php if(empty($orders)):?><tr><td colspan="7" style="text-align:center;color:var(--text-3);padding:32px">Siparis bulunamadi</td></tr><?php endif;?>
        </tbody>
      </table>
    </div>
    <?php if($pages>1):?>
    <div style="display:flex;gap:7px;justify-content:center;margin-top:16px;flex-wrap:wrap">
      <?php for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++):?>
      <a href="?st=<?=$stf?>&p=<?=$i?>" class="btn <?=$i===$page?'btn-cim':'btn-outline'?> btn-sm"><?=$i?></a>
      <?php endfor;?>
    </div>
    <?php endif;?>
  </div>
</main>
</div>

<div class="overlay" id="m-order" style="display:none">
  <div class="modal" style="max-width:460px">
    <div class="mhd"><h3>SIPARIS DETAYI</h3><button class="mhd-x" onclick="closeModal('m-order')">✕</button></div>
    <div class="mbd" id="om-body"></div>
    <div class="mft">
      <select class="mc-input mc-select" id="om-status" style="flex:1"><option value="bekliyor">Bekliyor</option><option value="odendi">Odendi</option><option value="tamamlandi">Tamamlandi</option><option value="iptal">Iptal</option></select>
      <input type="hidden" id="om-id"/>
      <button class="btn btn-ghost" onclick="closeModal('m-order')">Kapat</button>
      <button class="btn btn-cim" onclick="updateOrder()">Guncelle</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const CSRF = <?=json_encode(csrf(),JSON_HEX_TAG)?>;
const URL_S = <?=json_encode(SITE_URL.'/admin/siparisler',JSON_HEX_TAG)?>;
const BM = {bekliyor:'bg-y',odendi:'bg-b',tamamlandi:'bg-g',iptal:'bg-r'};

function openOrderModal(o){
    document.getElementById('om-id').value = o.id;
    document.getElementById('om-status').value = o.status;
    document.getElementById('om-body').innerHTML = `
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px">
            <div style="background:rgba(8,13,26,.7);border:1px solid var(--border);border-radius:var(--r);padding:13px">
                <div style="font-size:.6rem;color:var(--text-3);margin-bottom:4px;letter-spacing:.07em">SIPARIS NO</div>
                <div style="font-family:'Fira Code',monospace;font-weight:700">#${o.id}</div>
            </div>
            <div style="background:rgba(8,13,26,.7);border:1px solid var(--border);border-radius:var(--r);padding:13px">
                <div style="font-size:.6rem;color:var(--text-3);margin-bottom:4px;letter-spacing:.07em">KULLANICI</div>
                <div style="font-weight:600">${o.username}</div>
            </div>
            <div style="background:rgba(255,183,77,.06);border:1px solid rgba(255,183,77,.15);border-radius:var(--r);padding:13px">
                <div style="font-size:.6rem;color:var(--text-3);margin-bottom:4px;letter-spacing:.07em">TOPLAM</div>
                <div style="font-family:'Fira Code',monospace;color:var(--altin);font-weight:700;font-size:1.1rem">${parseFloat(o.total).toFixed(2).replace('.',',')} ₺</div>
            </div>
            <div style="background:rgba(8,13,26,.7);border:1px solid var(--border);border-radius:var(--r);padding:13px">
                <div style="font-size:.6rem;color:var(--text-3);margin-bottom:4px;letter-spacing:.07em">URUN SAYISI</div>
                <div style="font-weight:600">${o.item_count} urun</div>
            </div>
        </div>
        <div style="font-size:.76rem;color:var(--text-3)">Tarih: ${o.order_date}</div>
    `;
    openModal('m-order');
}
async function updateOrder(){
    const oid = document.getElementById('om-id').value;
    const st  = document.getElementById('om-status').value;
    const r = await fetch(URL_S,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({csrf_token:CSRF,oid,status:st})});
    const d = await r.json();
    if(d.ok){ toast(d.msg,'success'); closeModal('m-order'); setTimeout(()=>location.reload(),900); }
    else toast(d.msg||'Hata.','error');
}
</script>
</body></html>
