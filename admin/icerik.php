<?php
require_once __DIR__.'/../includes/config.php';
requireMod();
$db = db();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['csrf_token'])){
    csrfCheck();
    $act = sanitizeStr($_POST['action']??'',30);
    if($act==='save_news'){
        $nid   = sanitizeInt($_POST['nid']??0);
        $title = sanitizeStr($_POST['title']??'',255);
        $cont  = strip_tags(trim($_POST['content']??''),'<p><br><strong><em><ul><li><a>');
        $cat   = sanitizeStr($_POST['category']??'Genel',50);
        $image = filter_var(trim($_POST['image']??''),FILTER_VALIDATE_URL)?trim($_POST['image']??''):null;
        $feat  = !empty($_POST['featured'])?1:0;
        $act2  = (int)($_POST['is_active']??1);
        if(!$title){ echo json_encode(['ok'=>false,'msg'=>'Baslik zorunlu.']); exit; }
        if($nid){
            $db->prepare('UPDATE news SET title=?,content=?,category=?,image=?,featured=?,is_active=? WHERE id=?')->execute([$title,$cont,$cat,$image,$feat,$act2,$nid]);
            echo json_encode(['ok'=>true,'msg'=>'Haber guncellendi.']); exit;
        }
        $slug = slugify($title).'-'.time();
        $db->prepare('INSERT INTO news (title,slug,content,category,image,featured,is_active,author_id) VALUES (?,?,?,?,?,?,?,?)')->execute([$title,$slug,$cont,$cat,$image,$feat,$act2,(int)$_SESSION['uid']]);
        echo json_encode(['ok'=>true,'msg'=>'Haber yayinlandi.']); exit;
    }
    if($act==='del_news'){ $db->prepare('DELETE FROM news WHERE id=?')->execute([sanitizeInt($_POST['nid']??0)]); echo json_encode(['ok'=>true]); exit; }
    if($act==='add_gallery'){
        $title = sanitizeStr($_POST['title']??'',255);
        $image = filter_var(trim($_POST['image']??''),FILTER_VALIDATE_URL)?trim($_POST['image']??''):null;
        $cat   = sanitizeStr($_POST['category']??'Genel',50);
        if($title && $image){ $db->prepare('INSERT INTO gallery (title,image,category,author_id) VALUES (?,?,?,?)')->execute([$title,$image,$cat,(int)$_SESSION['uid']]); echo json_encode(['ok'=>true,'msg'=>'Gorsel eklendi.']); exit; }
        echo json_encode(['ok'=>false,'msg'=>'Baslik ve gecerli gorsel URL zorunlu.']); exit;
    }
    if($act==='del_gallery'){ $db->prepare('DELETE FROM gallery WHERE id=?')->execute([sanitizeInt($_POST['gid']??0)]); echo json_encode(['ok'=>true]); exit; }
    echo json_encode(['ok'=>false,'msg'=>'Bilinmeyen.']); exit;
}

$tab = $_GET['tab']??'haberler';
try{ $news=$db->query('SELECT n.*,u.username AS author FROM news n LEFT JOIN users u ON u.id=n.author_id ORDER BY n.created_at DESC LIMIT 60')->fetchAll(); }catch(Throwable){ $news=[]; }
try{ $gallery=$db->query('SELECT * FROM gallery ORDER BY created_at DESC LIMIT 80')->fetchAll(); }catch(Throwable){ $gallery=[]; }
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Icerik — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top">
    <div><h1>ICERIK YONETIMI</h1><p>Haberler ve galeri</p></div>
    <button class="btn btn-cim btn-sm" onclick="openAddModal()"><?=$tab==='haberler'?'＋ Yeni Haber':'＋ Gorsel Ekle'?></button>
  </div>
  <div class="admin-body">
    <div class="adm-tabs">
      <a href="?tab=haberler" class="adm-tab <?=$tab==='haberler'?'on':''?>">📰 Haberler (<?=count($news)?>)</a>
      <a href="?tab=galeri"   class="adm-tab <?=$tab==='galeri'?'on':''?>">🖼️ Galeri (<?=count($gallery)?>)</a>
    </div>
    <?php if($tab==='haberler'):?>
    <div class="tbl-wrap">
      <table class="mc-table">
        <thead><tr><th>Baslik</th><th>Kategori</th><th>Yazar</th><th>One Cikan</th><th>Durum</th><th>Tarih</th><th>Islem</th></tr></thead>
        <tbody>
        <?php foreach($news as $n):?>
        <tr>
          <td><div class="td-t"><?=e($n['title'])?></div><div class="td-s"><?=e(mb_substr(strip_tags($n['content']??''),0,50))?>...</div></td>
          <td><span class="badge bg-b"><?=e($n['category']??'Genel')?></span></td>
          <td style="font-size:.78rem"><?=e($n['author']??'—')?></td>
          <td><?=$n['featured']?'<span style="color:var(--altin)">⭐</span>':'—'?></td>
          <td><?=$n['is_active']?'<span class="badge bg-g">Yayinda</span>':'<span class="badge bg-r">Taslak</span>'?></td>
          <td style="font-size:.74rem;color:var(--text-3)"><?=date('d.m.Y',strtotime($n['created_at']))?></td>
          <td><div style="display:flex;gap:5px">
            <button class="btn btn-ghost btn-sm" onclick='openEditNews(<?=json_encode($n,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>✏️</button>
            <button class="btn btn-danger btn-sm" onclick="delNews(<?=(int)$n['id']?>,<?=eJs($n['title'])?>)">🗑️</button>
          </div></td>
        </tr>
        <?php endforeach;?>
        <?php if(empty($news)):?><tr><td colspan="7" style="text-align:center;color:var(--text-3);padding:32px">Haber yok</td></tr><?php endif;?>
        </tbody>
      </table>
    </div>
    <?php else:?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px">
      <?php foreach($gallery as $g):?>
      <div class="card" style="overflow:hidden">
        <div style="height:140px;overflow:hidden;position:relative"><img src="<?=e($g['image'])?>" alt="<?=e($g['title'])?>" style="width:100%;height:100%;object-fit:cover;transition:transform .35s" onmouseover="this.style.transform='scale(1.07)'" onmouseout="this.style.transform='scale(1)'"/>
        <button onclick="delGallery(<?=(int)$g['id']?>,<?=eJs($g['title'])?>)" style="position:absolute;top:6px;right:6px;background:rgba(229,57,53,.85);border:none;border-radius:4px;color:#fff;padding:3px 7px;font-size:.72rem;cursor:pointer">🗑️</button></div>
        <div style="padding:10px 12px"><div style="font-size:.8rem;font-weight:600"><?=e($g['title'])?></div><div style="font-size:.7rem;color:var(--text-3)"><?=e($g['category']??'')?> · <?=timeAgo($g['created_at'])?></div></div>
      </div>
      <?php endforeach;?>
      <?php if(empty($gallery)):?><div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--text-3)">Galeri bos</div><?php endif;?>
    </div>
    <?php endif;?>
  </div>
</main>
</div>

<div class="overlay" id="m-news" style="display:none">
  <div class="modal" style="max-width:580px">
    <div class="mhd"><h3 id="nm-hd">HABER EKLE</h3><button class="mhd-x" onclick="closeModal('m-news')">✕</button></div>
    <div class="mbd">
      <input type="hidden" id="nm-id" value="0"/>
      <div class="fr"><label>Baslik <span class="req">*</span></label><input type="text" class="mc-input" id="nm-title" maxlength="255"/></div>
      <div class="f2"><div class="fr"><label>Kategori</label><select class="mc-input mc-select" id="nm-cat"><option>Guncelleme</option><option>Etkinlik</option><option>Duyuru</option><option>Genel</option></select></div><div class="fr"><label>Durum</label><select class="mc-input mc-select" id="nm-active"><option value="1">Yayinda</option><option value="0">Taslak</option></select></div></div>
      <div class="fr"><label>Icerik</label><textarea class="mc-input" id="nm-cont" style="min-height:110px"></textarea></div>
      <div class="fr"><label>Gorsel URL</label><input type="text" class="mc-input" id="nm-img" placeholder="https://..."/></div>
      <div class="fr"><label class="fcheck"><input type="checkbox" id="nm-feat"/> ⭐ One Cikan</label></div>
    </div>
    <div class="mft"><button class="btn btn-ghost" onclick="closeModal('m-news')">Vazgec</button><button class="btn btn-cim" onclick="saveNews()">💾 Kaydet</button></div>
  </div>
</div>

<div class="overlay" id="m-gallery" style="display:none">
  <div class="modal" style="max-width:420px">
    <div class="mhd"><h3>GORSEL EKLE</h3><button class="mhd-x" onclick="closeModal('m-gallery')">✕</button></div>
    <div class="mbd">
      <div class="fr"><label>Baslik <span class="req">*</span></label><input type="text" class="mc-input" id="gm-title" maxlength="255"/></div>
      <div class="fr"><label>Gorsel URL <span class="req">*</span></label><input type="text" class="mc-input" id="gm-img" placeholder="https://..."/></div>
      <div class="fr"><label>Kategori</label><select class="mc-input mc-select" id="gm-cat"><option>Genel</option><option>PvP</option><option>Build</option><option>Etkinlik</option><option>Doga</option></select></div>
    </div>
    <div class="mft"><button class="btn btn-ghost" onclick="closeModal('m-gallery')">Vazgec</button><button class="btn btn-cim" onclick="addGallery()">Ekle</button></div>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const CSRF = <?=json_encode(csrf(),JSON_HEX_TAG)?>;
const URL_I = <?=json_encode(SITE_URL.'/admin/icerik',JSON_HEX_TAG)?>;
const TAB   = <?=json_encode($tab,JSON_HEX_TAG)?>;

async function post(data){ data.csrf_token=CSRF; const r=await fetch(URL_I,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(data)}); return r.json(); }

function openAddModal(){ if(TAB==='haberler'){ resetNews(); openModal('m-news'); } else openModal('m-gallery'); }
function resetNews(){ document.getElementById('nm-id').value=0; document.getElementById('nm-hd').textContent='HABER EKLE'; ['nm-title','nm-cont','nm-img'].forEach(id=>document.getElementById(id).value=''); document.getElementById('nm-feat').checked=false; document.getElementById('nm-active').value='1'; }
function openEditNews(n){ document.getElementById('nm-hd').textContent='HABER DUZENLE'; document.getElementById('nm-id').value=n.id; document.getElementById('nm-title').value=n.title; document.getElementById('nm-cat').value=n.category||'Genel'; document.getElementById('nm-cont').value=n.content||''; document.getElementById('nm-img').value=n.image||''; document.getElementById('nm-active').value=n.is_active; document.getElementById('nm-feat').checked=n.featured==1; openModal('m-news'); }
async function saveNews(){ const d=await post({action:'save_news',nid:document.getElementById('nm-id').value,title:document.getElementById('nm-title').value,category:document.getElementById('nm-cat').value,content:document.getElementById('nm-cont').value,image:document.getElementById('nm-img').value,is_active:document.getElementById('nm-active').value,featured:document.getElementById('nm-feat').checked?'1':''}); if(d.ok){toast(d.msg,'success');closeModal('m-news');setTimeout(()=>location.reload(),900);}else toast(d.msg,'error'); }
function delNews(id,name){ adminConfirm({title:'Haber Sil',msg:name+' silinecek.',btnLabel:'Sil',onConfirm:async()=>{const d=await post({action:'del_news',nid:id});if(d.ok){toast('Silindi.','success');setTimeout(()=>location.reload(),700);}}}); }
async function addGallery(){ const d=await post({action:'add_gallery',title:document.getElementById('gm-title').value,image:document.getElementById('gm-img').value,category:document.getElementById('gm-cat').value}); if(d.ok){toast(d.msg,'success');closeModal('m-gallery');setTimeout(()=>location.reload(),900);}else toast(d.msg,'error'); }
function delGallery(id,name){ adminConfirm({title:'Gorsel Sil',msg:name+' silinecek.',btnLabel:'Sil',onConfirm:async()=>{const d=await post({action:'del_gallery',gid:id});if(d.ok){toast('Silindi.','success');setTimeout(()=>location.reload(),700);}}}); }
</script>
</body></html>
