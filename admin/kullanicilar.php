<?php
require_once __DIR__.'/../includes/config.php';
requireAdmin();
$db = db();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['csrf_token'])){
    csrfCheck();
    $act = sanitizeStr($_POST['action']??'',30);

    if($act==='add'){
        $un  = sanitizeStr($_POST['username']??'',32);
        $em  = filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
        $pw  = $_POST['password']??'';
        $rnk = in_array($_POST['rank']??'',['uye','moderator','admin'])?$_POST['rank']:'uye';
        $mc  = sanitizeStr($_POST['minecraft_username']??'',32);
        if($un && $em && strlen($pw)>=6){
            try{
                $db->prepare('INSERT INTO users (username,email,password,rank,minecraft_username) VALUES (?,?,?,?,?)')->execute([$un,$em,password_hash($pw,PASSWORD_BCRYPT,['cost'=>12]),$rnk,$mc?:null]);
                $uid = $db->lastInsertId();
                $db->prepare('INSERT IGNORE INTO player_stats (user_id) VALUES (?)')->execute([$uid]);
                echo json_encode(['ok'=>true,'msg'=>'Kullanici olusturuldu.']); exit;
            }catch(PDOException){ echo json_encode(['ok'=>false,'msg'=>'Bu kullanici adi veya e-posta zaten var.']); exit; }
        }
        echo json_encode(['ok'=>false,'msg'=>'Eksik veya gecersiz veri.']); exit;
    }
    if($act==='edit'){
        $uid = sanitizeInt($_POST['uid']??0);
        $rnk = in_array($_POST['rank']??'',['misafir','uye','moderator','admin'])?$_POST['rank']:'uye';
        $bal = max(0,(float)($_POST['balance']??0));
        $mc  = sanitizeStr($_POST['minecraft_username']??'',32);
        $db->prepare('UPDATE users SET rank=?,balance=?,minecraft_username=? WHERE id=?')->execute([$rnk,$bal,$mc?:null,$uid]);
        if(!empty($_POST['new_password']) && strlen($_POST['new_password'])>=6){
            $db->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['new_password'],PASSWORD_BCRYPT,['cost'=>12]),$uid]);
        }
        echo json_encode(['ok'=>true,'msg'=>'Kullanici guncellendi.']); exit;
    }
    if($act==='ban'){
        $uid = sanitizeInt($_POST['uid']??0);
        if($uid!==(int)$_SESSION['uid']){
            $db->prepare('UPDATE users SET is_active = 1 - is_active WHERE id=?')->execute([$uid]);
        }
        echo json_encode(['ok'=>true]); exit;
    }
    if($act==='delete'){
        $uid = sanitizeInt($_POST['uid']??0);
        if($uid!==(int)$_SESSION['uid']){
            $db->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);
        }
        echo json_encode(['ok'=>true]); exit;
    }
    echo json_encode(['ok'=>false,'msg'=>'Bilinmeyen islem.']); exit;
}

$q    = sanitizeStr($_GET['q']??'',100);
$rnkf = $_GET['rank']??'';
$page = max(1,sanitizeInt($_GET['p']??1));
$lim  = 20; $off = ($page-1)*$lim;
$w=''; $par=[];
if($q){ $w.=' AND (u.username LIKE ? OR u.email LIKE ? OR u.minecraft_username LIKE ?)'; $par=["%$q%","%$q%","%$q%"]; }
if($rnkf && in_array($rnkf,['misafir','uye','moderator','admin'])){ $w.=' AND u.rank=?'; $par[]=$rnkf; }
try{
    $tc=$db->prepare("SELECT COUNT(*) FROM users u WHERE 1=1$w"); $tc->execute($par); $total=(int)$tc->fetchColumn();
    $s=$db->prepare("SELECT u.*,ps.kills,ps.level FROM users u LEFT JOIN player_stats ps ON ps.user_id=u.id WHERE 1=1$w ORDER BY u.registered_date DESC LIMIT $lim OFFSET $off");
    $s->execute($par); $users=$s->fetchAll();
}catch(Throwable){ $users=[]; $total=0; }
$pages=max(1,(int)ceil($total/$lim));
$cats_rank=['','misafir','uye','moderator','admin'];
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Kullanicilar — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top">
    <div><h1>KULLANICI YONETIMI</h1><p><?=$total?> kayitli uye</p></div>
    <button class="btn btn-cim btn-sm" onclick="openModal('m-add-user')">＋ Yeni Kullanici</button>
  </div>
  <div class="admin-body">
    <form method="GET" class="adm-toolbar">
      <div class="adm-search">
        <span style="color:var(--text-3)">🔍</span>
        <input type="text" name="q" value="<?=e($q)?>" placeholder="Kullanici adi, e-posta veya MC adi..."/>
      </div>
      <select name="rank" class="mc-input mc-select" style="width:160px" onchange="this.form.submit()">
        <option value="">Tum Ranklar</option>
        <?php foreach(['misafir','uye','moderator','admin'] as $r):?>
        <option value="<?=$r?>" <?=$rnkf===$r?'selected':''?>><?=strtoupper($r)?></option>
        <?php endforeach;?>
      </select>
      <button type="submit" class="btn btn-outline btn-sm">Ara</button>
      <?php if($q||$rnkf):?><a href="<?=SITE_URL?>/admin/kullanicilar" class="btn btn-ghost btn-sm">Temizle</a><?php endif;?>
    </form>
    <div class="tbl-wrap">
      <table class="mc-table">
        <thead><tr><th>Kullanici</th><th>E-posta</th><th>Rank</th><th>Bakiye</th><th>Kill/Lv</th><th>Durum</th><th>Kayit</th><th>Islem</th></tr></thead>
        <tbody>
        <?php foreach($users as $u):?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:9px">
              <img src="https://crafatar.com/avatars/<?=e($u['minecraft_username']??'Steve')?>?size=28&overlay" style="width:28px;height:28px;border-radius:4px;image-rendering:pixelated" onerror="this.src='https://crafatar.com/avatars/Steve?size=28'"/>
              <div><div class="td-t"><?=e($u['username'])?></div><div class="td-s"><?=e($u['minecraft_username']??'—')?></div></div>
            </div>
          </td>
          <td style="font-size:.78rem;color:var(--text-2)"><?=e($u['email'])?></td>
          <td><?=rankBadge($u['rank'])?></td>
          <td style="font-family:'Fira Code',monospace;color:var(--altin);font-size:.8rem"><?=formatMoney((float)$u['balance'])?></td>
          <td style="font-size:.78rem"><span style="color:var(--nether)"><?=number_format((int)($u['kills']??0))?></span><span style="color:var(--text-3)"> / Lv</span><span style="color:var(--elmas)"><?=(int)($u['level']??1)?></span></td>
          <td><?=$u['is_active']?'<span class="badge bg-g">Aktif</span>':'<span class="badge bg-r">Banli</span>'?></td>
          <td style="font-size:.74rem;color:var(--text-3)"><?=date('d.m.Y',strtotime($u['registered_date']))?></td>
          <td>
            <div style="display:flex;gap:5px">
              <button class="btn btn-ghost btn-sm" onclick='openEditUser(<?=json_encode($u,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>✏️</button>
              <button class="btn <?=$u['is_active']?'btn-danger':'btn-cim'?> btn-sm" onclick="banUser(<?=(int)$u['id']?>,<?=$u['is_active']?'true':'false'?>)"><?=$u['is_active']?'🚫':'✅'?></button>
              <?php if((int)$u['id']!==(int)$_SESSION['uid']):?>
              <button class="btn btn-danger btn-sm" onclick="delUser(<?=(int)$u['id']?>,<?=eJs($u['username'])?>)">🗑️</button>
              <?php endif;?>
            </div>
          </td>
        </tr>
        <?php endforeach;?>
        <?php if(empty($users)):?><tr><td colspan="8" style="text-align:center;color:var(--text-3);padding:36px">Kullanici bulunamadi</td></tr><?php endif;?>
        </tbody>
      </table>
    </div>
    <?php if($pages>1):?>
    <div style="display:flex;gap:7px;justify-content:center;margin-top:16px;flex-wrap:wrap">
      <?php for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++):?>
      <a href="?q=<?=urlencode($q)?>&rank=<?=urlencode($rnkf)?>&p=<?=$i?>" class="btn <?=$i===$page?'btn-cim':'btn-outline'?> btn-sm"><?=$i?></a>
      <?php endfor;?>
    </div>
    <?php endif;?>
  </div>
</main>
</div>

<div class="overlay" id="m-add-user" style="display:none">
  <div class="modal" style="max-width:500px">
    <div class="mhd"><h3>YEN KULLANICI</h3><button class="mhd-x" onclick="closeModal('m-add-user')">✕</button></div>
    <div class="mbd">
      <div class="f2"><div class="fr"><label>Kullanici Adi <span class="req">*</span></label><input type="text" class="mc-input" id="a-un" maxlength="32"/></div><div class="fr"><label>E-posta <span class="req">*</span></label><input type="email" class="mc-input" id="a-em"/></div></div>
      <div class="f2"><div class="fr"><label>Sifre <span class="req">*</span></label><input type="password" class="mc-input" id="a-pw" minlength="6"/></div><div class="fr"><label>Rank</label><select class="mc-input mc-select" id="a-rk"><option value="uye">UYE</option><option value="moderator">MODERATOR</option><option value="admin">ADMIN</option></select></div></div>
      <div class="fr"><label>Minecraft Kullanici Adi</label><input type="text" class="mc-input" id="a-mc" maxlength="32"/></div>
    </div>
    <div class="mft"><button class="btn btn-ghost" onclick="closeModal('m-add-user')">Vazgec</button><button class="btn btn-cim" onclick="addUser()">Olustur</button></div>
  </div>
</div>

<div class="overlay" id="m-edit-user" style="display:none">
  <div class="modal" style="max-width:500px">
    <div class="mhd"><h3>KULLANICI DUZENLE</h3><button class="mhd-x" onclick="closeModal('m-edit-user')">✕</button></div>
    <div class="mbd">
      <div class="fr"><label>Kullanici Adi</label><input type="text" class="mc-input" id="e-un" readonly style="opacity:.5"/></div>
      <div class="f2"><div class="fr"><label>Rank</label><select class="mc-input mc-select" id="e-rk"><option value="misafir">MISAFIR</option><option value="uye">UYE</option><option value="moderator">MODERATOR</option><option value="admin">ADMIN</option></select></div><div class="fr"><label>Bakiye (TL)</label><input type="number" class="mc-input" id="e-bal" step="0.01" min="0"/></div></div>
      <div class="fr"><label>Minecraft Kullanici Adi</label><input type="text" class="mc-input" id="e-mc" maxlength="32"/></div>
      <div class="fr"><label>Yeni Sifre <span style="color:var(--text-3)">(bos birakilabilir)</span></label><input type="password" class="mc-input" id="e-pw" minlength="6" placeholder="Min 6 karakter"/></div>
      <input type="hidden" id="e-uid"/>
    </div>
    <div class="mft"><button class="btn btn-ghost" onclick="closeModal('m-edit-user')">Vazgec</button><button class="btn btn-cim" onclick="editUser()">Kaydet</button></div>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const CSRF = <?=json_encode(csrf(),JSON_HEX_TAG)?>;
const ADM  = <?=json_encode(SITE_URL.'/admin/kullanicilar',JSON_HEX_TAG)?>;

async function post(data){
    data.csrf_token = CSRF;
    const r = await fetch(ADM, {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(data)});
    return r.json();
}

async function addUser(){
    const d = await post({action:'add',username:document.getElementById('a-un').value,email:document.getElementById('a-em').value,password:document.getElementById('a-pw').value,rank:document.getElementById('a-rk').value,minecraft_username:document.getElementById('a-mc').value});
    if(d.ok){ toast(d.msg,'success'); closeModal('m-add-user'); setTimeout(()=>location.reload(),900); }
    else toast(d.msg,'error');
}
function openEditUser(u){
    document.getElementById('e-uid').value = u.id;
    document.getElementById('e-un').value  = u.username;
    document.getElementById('e-rk').value  = u.rank;
    document.getElementById('e-bal').value = u.balance;
    document.getElementById('e-mc').value  = u.minecraft_username||'';
    document.getElementById('e-pw').value  = '';
    openModal('m-edit-user');
}
async function editUser(){
    const d = await post({action:'edit',uid:document.getElementById('e-uid').value,rank:document.getElementById('e-rk').value,balance:document.getElementById('e-bal').value,minecraft_username:document.getElementById('e-mc').value,new_password:document.getElementById('e-pw').value});
    if(d.ok){ toast(d.msg,'success'); closeModal('m-edit-user'); setTimeout(()=>location.reload(),900); }
    else toast(d.msg,'error');
}
function banUser(uid, active){
    adminConfirm({title:active?'Kullanici Banla':'Bani Kaldir',msg:active?'Bu kullanici banlanacak ve girisi engellenecek.':'Kullanicinin bani kaldirilacak.',btnLabel:active?'Banla':'Bani Kaldir',btnClass:active?'btn-danger':'btn-cim',onConfirm:async()=>{
        const d = await post({action:'ban',uid});
        if(d.ok){ toast('Islemi tamamlandi.','success'); setTimeout(()=>location.reload(),700); }
    }});
}
function delUser(uid, name){
    adminConfirm({title:'Kullanici Sil',msg:name+' adli kullanici kalici olarak silinecek. Bu islem geri alinamaz.',btnLabel:'Kalici Sil',btnClass:'btn-danger',onConfirm:async()=>{
        const d = await post({action:'delete',uid});
        if(d.ok){ toast('Silindi.','success'); setTimeout(()=>location.reload(),700); }
    }});
}
</script>
</body></html>
