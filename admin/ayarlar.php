<?php
require_once __DIR__.'/../includes/config.php';
requireAdmin();
$db = db();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['csrf_token'])){
    csrfCheck();
    $act = sanitizeStr($_POST['action']??'',30);
    if($act==='save_settings'){
        foreach($_POST['s']??[] as $k=>$v){
            $k = preg_replace('/[^a-z_]/','',substr($k,0,80));
            if($k) $db->prepare('UPDATE settings SET setting_value=? WHERE setting_key=?')->execute([sanitizeStr($v,500),$k]);
        }
        if(!empty($_POST['srv'])){
            $s=$_POST['srv'];
            $db->prepare('UPDATE server_stats SET online_players=?,total_players=?,worlds_count=?,server_ip=?,server_version=?,max_players=? WHERE id=1')
               ->execute([sanitizeInt($s['online']??0,0,9999),sanitizeInt($s['total']??0,0,9999999),sanitizeInt($s['worlds']??0,0,999),sanitizeStr($s['ip']??'',100),sanitizeStr($s['version']??'',20),sanitizeInt($s['max']??200,1,9999)]);
        }
        echo json_encode(['ok'=>true,'msg'=>'Ayarlar kaydedildi.']); exit;
    }
    if($act==='change_pw'){
        $cur=$_POST['current_pw']??'';
        $new=$_POST['new_pw']??'';
        $n2 =$_POST['new_pw2']??'';
        $s=$db->prepare('SELECT password FROM users WHERE id=?'); $s->execute([(int)$_SESSION['uid']]); $hash=$s->fetchColumn();
        if(!password_verify($cur,$hash)){ echo json_encode(['ok'=>false,'msg'=>'Mevcut sifre hatali.']); exit; }
        if(strlen($new)<8){ echo json_encode(['ok'=>false,'msg'=>'En az 8 karakter.']); exit; }
        if($new!==$n2){ echo json_encode(['ok'=>false,'msg'=>'Sifreler eslesmiyor.']); exit; }
        $db->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($new,PASSWORD_BCRYPT,['cost'=>12]),(int)$_SESSION['uid']]);
        echo json_encode(['ok'=>true,'msg'=>'Sifre guncellendi.']); exit;
    }
    echo json_encode(['ok'=>false]); exit;
}

$settings=[]; try{ foreach($db->query('SELECT * FROM settings ORDER BY setting_group,id')->fetchAll() as $s) $settings[$s['setting_key']]=$s; }catch(Throwable){}
$srv=[]; try{ $srv=$db->query('SELECT * FROM server_stats LIMIT 1')->fetch()?:[]; }catch(Throwable){}
function sv(array $s, string $k, string $d=''): string { return e($s[$k]['setting_value']??$d); }
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Ayarlar — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top"><div><h1>SITE AYARLARI</h1><p>Genel yapilandirma</p></div><button class="btn btn-cim btn-sm" onclick="saveAll()">💾 Tamamini Kaydet</button></div>
  <div class="admin-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
      <div class="a-card aos">
        <div class="a-card-t">🌐 Genel Ayarlar</div>
        <div class="fr"><label>Site Adi</label><input type="text" class="mc-input" name="s[site_name]" value="<?=sv($settings,'site_name')?>"/></div>
        <div class="fr"><label>Site Aciklamasi</label><textarea class="mc-input" name="s[site_description]" style="min-height:70px"><?=sv($settings,'site_description')?></textarea></div>
      </div>
      <div class="a-card aos" data-d="55">
        <div class="a-card-t">⚙️ Sunucu</div>
        <div class="fr"><label>IP Adresi</label><input type="text" class="mc-input" name="srv[ip]" value="<?=e($srv['server_ip']??'')?>"/></div>
        <div class="fr"><label>Versiyon</label><input type="text" class="mc-input" name="srv[version]" value="<?=e($srv['server_version']??'')?>"/></div>
        <div class="f2">
          <div class="fr"><label>Online Oyuncu</label><input type="number" class="mc-input" name="srv[online]" value="<?=(int)($srv['online_players']??0)?>"/></div>
          <div class="fr"><label>Toplam Oyuncu</label><input type="number" class="mc-input" name="srv[total]" value="<?=(int)($srv['total_players']??0)?>"/></div>
          <div class="fr"><label>Dunya Sayisi</label><input type="number" class="mc-input" name="srv[worlds]" value="<?=(int)($srv['worlds_count']??0)?>"/></div>
          <div class="fr"><label>Max Oyuncu</label><input type="number" class="mc-input" name="srv[max]" value="<?=(int)($srv['max_players']??200)?>"/></div>
        </div>
      </div>
      <div class="a-card aos" data-d="80">
        <div class="a-card-t">📱 Sosyal Medya</div>
        <div class="fr"><label>Discord Linki</label><input type="text" class="mc-input" name="s[discord_link]" value="<?=sv($settings,'discord_link')?>" placeholder="https://discord.gg/..."/></div>
        <div class="fr"><label>Twitter/X</label><input type="text" class="mc-input" name="s[twitter_link]" value="<?=sv($settings,'twitter_link')?>" placeholder="https://twitter.com/..."/></div>
        <div class="fr"><label>YouTube</label><input type="text" class="mc-input" name="s[youtube_link]" value="<?=sv($settings,'youtube_link')?>" placeholder="https://youtube.com/..."/></div>
      </div>
      <div class="a-card aos" data-d="110">
        <div class="a-card-t">🔧 Sistem</div>
        <?php foreach(['maintenance'=>'Bakim Modu','registration_open'=>'Kayit Acik'] as $k=>$l):?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 0;border-bottom:1px solid var(--border)">
          <div><div style="font-size:.85rem;font-weight:500"><?=$l?></div></div>
          <select class="mc-input mc-select" name="s[<?=$k?>]" style="width:120px">
            <option value="0" <?=($settings[$k]['setting_value']??'0')==='0'?'selected':''?>>Kapali</option>
            <option value="1" <?=($settings[$k]['setting_value']??'0')==='1'?'selected':''?>>Acik</option>
          </select>
        </div>
        <?php endforeach;?>
        <div class="a-card-t" style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border)">🔑 Sifre Degistir</div>
        <div class="fr"><label>Mevcut Sifre</label><input type="password" class="mc-input" id="cp" autocomplete="current-password"/></div>
        <div class="fr"><label>Yeni Sifre (min 8)</label><input type="password" class="mc-input" id="np" autocomplete="new-password"/></div>
        <div class="fr"><label>Tekrar</label><input type="password" class="mc-input" id="np2" autocomplete="new-password"/></div>
        <button type="button" class="btn btn-outline btn-sm" onclick="changePw()">Sifreyi Guncelle</button>
      </div>
    </div>
  </div>
</main>
</div>
<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const CSRF = <?=json_encode(csrf(),JSON_HEX_TAG)?>;
const URL_A = <?=json_encode(SITE_URL.'/admin/ayarlar',JSON_HEX_TAG)?>;

async function post(data){ data.csrf_token=CSRF; const r=await fetch(URL_A,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(data)}); return r.json(); }

async function saveAll(){
    const data = {action:'save_settings'};
    document.querySelectorAll('[name^="s["]').forEach(el=>{ const k=el.name.match(/s\[([^\]]+)\]/)?.[1]; if(k) data['s['+k+']']=el.value; });
    document.querySelectorAll('[name^="srv["]').forEach(el=>{ const k=el.name.match(/srv\[([^\]]+)\]/)?.[1]; if(k) data['srv['+k+']']=el.value; });
    const d = await post(data);
    toast(d.ok?d.msg:'Hata.',d.ok?'success':'error');
}
async function changePw(){
    const d=await post({action:'change_pw',current_pw:document.getElementById('cp').value,new_pw:document.getElementById('np').value,new_pw2:document.getElementById('np2').value});
    if(d.ok){ toast(d.msg,'success'); document.getElementById('cp').value=document.getElementById('np').value=document.getElementById('np2').value=''; }
    else toast(d.msg,'error');
}
</script>
</body></html>
