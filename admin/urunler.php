<?php
require_once __DIR__.'/../includes/config.php';
requireMod();
$db = db();

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['csrf_token'])){
    csrfCheck();
    $act = sanitizeStr($_POST['action']??'',30);
    if(in_array($act,['add','edit'])){
        $pid  = sanitizeInt($_POST['pid']??0);
        $name = sanitizeStr($_POST['name']??'',150);
        $desc = sanitizeStr($_POST['description']??'',1000);
        $price= max(0,(float)$_POST['price']);
        $cat  = sanitizeInt($_POST['category_id']??0);
        $stk  = (int)$_POST['stock'];
        $feat = !empty($_POST['featured'])?1:0;
        $col  = preg_replace('/[^#a-fA-F0-9]/','',substr($_POST['color']??'#00bcd4',0,7));
        $act2 = (int)$_POST['is_active'];
        if(!$name){ echo json_encode(['ok'=>false,'msg'=>'Ad zorunlu.']); exit; }
        if($pid){
            $db->prepare('UPDATE products SET name=?,description=?,price=?,category_id=?,stock=?,featured=?,color=?,is_active=? WHERE id=?')->execute([$name,$desc,$price,$cat?:null,$stk,$feat,$col,$act2,$pid]);
            echo json_encode(['ok'=>true,'msg'=>'Urun guncellendi.']); exit;
        }
        $db->prepare('INSERT INTO products (name,description,price,category_id,stock,featured,color,is_active) VALUES (?,?,?,?,?,?,?,?)')->execute([$name,$desc,$price,$cat?:null,$stk,$feat,$col,$act2]);
        echo json_encode(['ok'=>true,'msg'=>'Urun olusturuldu.']); exit;
    }
    if($act==='delete'){
        $db->prepare('DELETE FROM products WHERE id=?')->execute([sanitizeInt($_POST['pid']??0)]);
        echo json_encode(['ok'=>true]); exit;
    }
    if($act==='add_cat'){
        $cn = sanitizeStr($_POST['cat_name']??'',80);
        $ci = mb_substr(trim($_POST['cat_icon']??'📦'),0,4);
        if($cn){ $db->prepare('INSERT INTO categories (name,slug,icon) VALUES (?,?,?)')->execute([$cn,slugify($cn),$ci]); echo json_encode(['ok'=>true,'msg'=>'Kategori eklendi.']); exit; }
        echo json_encode(['ok'=>false,'msg'=>'Ad bos.']); exit;
    }
    if($act==='save_features'){
        $pid   = sanitizeInt($_POST['pid']??0);
        $icons = $_POST['f_icon'] ?? [];
        $labels= $_POST['f_label'] ?? [];
        if(!$pid){ echo json_encode(['ok'=>false,'msg'=>'Urun ID eksik.']); exit; }
        $db->prepare('DELETE FROM product_features WHERE product_id=?')->execute([$pid]);
        $sort = 0;
        foreach($labels as $idx=>$lbl){
            $lbl = sanitizeStr($lbl,150);
            $ico = mb_substr(trim($icons[$idx]??'✅'),0,8);
            if($lbl) $db->prepare('INSERT INTO product_features (product_id,icon,label,sort) VALUES (?,?,?,?)')->execute([$pid,$ico,$lbl,$sort++]);
        }
        echo json_encode(['ok'=>true,'msg'=>'Ozellikler kaydedildi.']); exit;
    }
    if($act==='get_features'){
        $pid = sanitizeInt($_POST['pid']??0);
        try{ $fs=$db->prepare('SELECT * FROM product_features WHERE product_id=? ORDER BY sort'); $fs->execute([$pid]); echo json_encode(['ok'=>true,'data'=>$fs->fetchAll()]); }catch(Throwable){ echo json_encode(['ok'=>true,'data'=>[]]); }
        exit;
    }
    echo json_encode(['ok'=>false,'msg'=>'Bilinmeyen.']); exit;
}

try{ $cats=$db->query('SELECT * FROM categories ORDER BY sira')->fetchAll(); }catch(Throwable){ $cats=[]; }
try{ $prods=$db->query('SELECT p.*,c.name AS cname FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.featured DESC,p.created_at DESC')->fetchAll(); }catch(Throwable){ $prods=[]; }
?>
<!DOCTYPE html><html lang="tr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Urunler — Admin</title>
<meta name="robots" content="noindex,nofollow"/>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@300;400;500;600&family=Fira+Code&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="<?=SITE_URL?>/assets/css/style.css"/>
</head>
<body>
<div class="admin-wrap">
<?php include __DIR__.'/sidebar.php';?>
<main class="admin-main">
  <div class="admin-top">
    <div><h1>URUN YONETIMI</h1><p><?=count($prods)?> urun, <?=count($cats)?> kategori</p></div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-outline btn-sm" onclick="openModal('m-add-cat')">＋ Kategori</button>
      <button class="btn btn-cim btn-sm" onclick="openProdModal()">＋ Yeni Urun</button>
    </div>
  </div>
  <div class="admin-body">
    <div class="adm-tabs">
      <span class="adm-tab on" onclick="switchTab('urunler',this)" data-tab="urunler">💎 Urunler (<?=count($prods)?>)</span>
      <span class="adm-tab" onclick="switchTab('kategoriler',this)" data-tab="kategoriler">📁 Kategoriler (<?=count($cats)?>)</span>
    </div>
    <div id="tab-urunler">
      <div class="adm-toolbar">
        <div class="adm-search"><span style="color:var(--text-3)">🔍</span><input type="text" placeholder="Urun ara..." oninput="filterTbl(this.value,'ptbody')"/></div>
      </div>
      <div class="tbl-wrap">
        <table class="mc-table">
          <thead><tr><th>Urun</th><th>Kategori</th><th>Fiyat</th><th>Stok</th><th>One Cikan</th><th>Durum</th><th>Islem</th></tr></thead>
          <tbody id="ptbody">
          <?php foreach($prods as $p):?>
          <tr>
            <td><div style="display:flex;align-items:center;gap:10px"><div style="width:34px;height:34px;border-radius:var(--r);background:<?=e($p['color']??'#00bcd4')?>22;display:flex;align-items:center;justify-content:center;font-size:1.2rem">💎</div><div><div class="td-t"><?=e($p['name'])?></div><div class="td-s"><?=e(mb_substr($p['description']??'',0,40))?>...</div></div></div></td>
            <td><span class="badge bg-b"><?=e($p['cname']??'—')?></span></td>
            <td style="font-family:'Fira Code',monospace;color:var(--altin)"><?=formatMoney((float)$p['price'])?></td>
            <td style="font-family:'Fira Code',monospace"><?=$p['stock']==-1?'<span style="color:var(--cim-l)">∞</span>':$p['stock']?></td>
            <td><?=$p['featured']?'<span style="color:var(--altin)">⭐</span>':'—'?></td>
            <td><?=$p['is_active']?'<span class="badge bg-g">Aktif</span>':'<span class="badge bg-r">Pasif</span>'?></td>
            <td><div style="display:flex;gap:5px">
              <button class="btn btn-ghost btn-sm" onclick='openProdModal(<?=json_encode($p,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>✏️ Duzenle</button>
              <button class="btn btn-danger btn-sm" onclick="delProd(<?=(int)$p['id']?>,<?=eJs($p['name'])?>)">🗑️</button>
            </div></td>
          </tr>
          <?php endforeach;?>
          <?php if(empty($prods)):?><tr><td colspan="7" style="text-align:center;color:var(--text-3);padding:32px">Urun yok</td></tr><?php endif;?>
          </tbody>
        </table>
      </div>
    </div>
    <div id="tab-kategoriler" style="display:none">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
        <?php foreach($cats as $c):
          try{ $cnt=(int)$db->prepare('SELECT COUNT(*) FROM products WHERE category_id=?')->execute([$c['id']])||0; $sc=$db->query('SELECT COUNT(*) FROM products WHERE category_id='.(int)$c['id'])->fetchColumn(); }catch(Throwable){ $sc=0; }
        ?>
        <div class="card" style="padding:18px;display:flex;align-items:center;gap:12px">
          <div style="font-size:2rem"><?=e($c['icon']??'📦')?></div>
          <div style="flex:1"><div style="font-weight:600"><?=e($c['name'])?></div><div style="font-size:.72rem;color:var(--text-3)"><?=$sc?> urun</div></div>
          <button class="btn btn-danger btn-sm" onclick="delCat(<?=(int)$c['id']?>,<?=eJs($c['name'])?>)">🗑️</button>
        </div>
        <?php endforeach;?>
      </div>
    </div>
  </div>
</main>
</div>

<div class="overlay" id="m-prod" style="display:none">
  <div class="modal" style="max-width:600px">
    <div class="mhd"><h3 id="pm-hd-t">URUN EKLE</h3><button class="mhd-x" onclick="closeModal('m-prod')">✕</button></div>
    <div class="mbd" style="padding-top:0">
      <input type="hidden" id="pm-id" value="0"/>
      <div style="display:flex;gap:0;border-bottom:1px solid var(--border);margin-bottom:20px">
        <button type="button" class="pm-tab on" id="pt-bilgi" onclick="switchProdTab('bilgi')" style="flex:1;padding:12px;background:none;border:none;border-bottom:2px solid var(--cim);color:var(--cim-l);font-family:'Inter',sans-serif;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s">📦 Bilgiler</button>
        <button type="button" class="pm-tab" id="pt-ozel" onclick="switchProdTab('ozel')" style="flex:1;padding:12px;background:none;border:none;border-bottom:2px solid transparent;color:var(--text-2);font-family:'Inter',sans-serif;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s">✅ Ozellikler</button>
      </div>
      <div id="pane-bilgi">
        <div class="fr"><label>Urun Adi <span class="req">*</span></label><input type="text" class="mc-input" id="pm-name" maxlength="150"/></div>
        <div class="fr"><label>Aciklama</label><textarea class="mc-input" id="pm-desc" style="min-height:82px" maxlength="1000"></textarea></div>
        <div class="f3">
          <div class="fr"><label>Fiyat (TL) <span class="req">*</span></label><input type="number" class="mc-input" id="pm-price" min="0" step="0.01"/></div>
          <div class="fr"><label>Stok (-1=∞)</label><input type="number" class="mc-input" id="pm-stock" value="-1"/></div>
          <div class="fr"><label>Renk</label><input type="color" class="mc-input" id="pm-color" value="#00bcd4" style="height:42px;cursor:pointer"/></div>
        </div>
        <div class="f2">
          <div class="fr"><label>Kategori</label><select class="mc-input mc-select" id="pm-cat"><option value="">Kategori Yok</option><?php foreach($cats as $c):?><option value="<?=(int)$c['id']?>"><?=e(($c['icon']??'').' '.$c['name'])?></option><?php endforeach;?></select></div>
          <div class="fr"><label>Durum</label><select class="mc-input mc-select" id="pm-active"><option value="1">Aktif</option><option value="0">Pasif</option></select></div>
        </div>
        <div class="fr"><label class="fcheck"><input type="checkbox" id="pm-feat"/> ⭐ One Cikan Urun</label></div>
      </div>
      <div id="pane-ozel" style="display:none">
        <div style="font-size:.78rem;color:var(--text-2);margin-bottom:14px;line-height:1.6">Urun detay modalinda gorununecek ozellik listesini buradan yonetin. Her satir bir ozellik olarak gozukur.</div>
        <div id="feat-rows" style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px"></div>
        <button type="button" onclick="addFeatRow()" class="btn btn-ghost btn-sm">＋ Ozellik Ekle</button>
      </div>
    </div>
    <div class="mft">
      <button class="btn btn-ghost" onclick="closeModal('m-prod')">Vazgec</button>
      <button class="btn btn-cim" id="pm-save-btn" onclick="saveProd()">💾 Kaydet</button>
    </div>
  </div>
</div>

<div class="overlay" id="m-add-cat" style="display:none">
  <div class="modal" style="max-width:380px">
    <div class="mhd"><h3>KATEGORI EKLE</h3><button class="mhd-x" onclick="closeModal('m-add-cat')">✕</button></div>
    <div class="mbd">
      <div class="fr"><label>Kategori Adi <span class="req">*</span></label><input type="text" class="mc-input" id="cn-name" maxlength="80"/></div>
      <div class="fr"><label>Ikon (Emoji)</label><input type="text" class="mc-input" id="cn-icon" value="📦" maxlength="4"/></div>
    </div>
    <div class="mft"><button class="btn btn-ghost" onclick="closeModal('m-add-cat')">Vazgec</button><button class="btn btn-cim" onclick="addCat()">Ekle</button></div>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const CSRF  = <?=json_encode(csrf(),JSON_HEX_TAG)?>;
const URL_P = <?=json_encode(SITE_URL.'/admin/urunler',JSON_HEX_TAG)?>;
async function post(data){data.csrf_token=CSRF;const r=await fetch(URL_P,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(data)});return r.json();}
function switchTab(t,el){document.getElementById('tab-urunler').style.display=t==='urunler'?'':'none';document.getElementById('tab-kategoriler').style.display=t==='kategoriler'?'':'none';document.querySelectorAll('.adm-tab').forEach(e=>e.classList.remove('on'));el.classList.add('on');}
function switchProdTab(tab){
    document.getElementById('pane-bilgi').style.display=tab==='bilgi'?'':'none';
    document.getElementById('pane-ozel').style.display=tab==='ozel'?'':'none';
    document.querySelectorAll('.pm-tab').forEach(t=>{const on=t.id==='pt-'+tab;t.style.borderBottomColor=on?'var(--cim)':'transparent';t.style.color=on?'var(--cim-l)':'var(--text-2)';});
}
function addFeatRow(icon,label){
    const wrap=document.getElementById('feat-rows');
    const row=document.createElement('div');
    row.style.cssText='display:flex;gap:8px;align-items:center';
    row.innerHTML='<input type="text" name="f_icon[]" class="mc-input" value="'+(icon||'✅')+'" style="width:64px;text-align:center;font-size:1.1rem;padding:9px 6px" maxlength="8" placeholder="🎖️"/><input type="text" name="f_label[]" class="mc-input" value="'+(label||'')+'" placeholder="Ozellik aciklamasi..." maxlength="150" style="flex:1"/><button type="button" onclick="this.closest(\'div\').remove()" style="background:rgba(229,57,53,.12);border:1px solid rgba(229,57,53,.22);color:var(--nether-l);border-radius:6px;padding:9px 12px;cursor:pointer;flex-shrink:0">×</button>';
    wrap.appendChild(row);
}
async function openProdModal(p){
    document.getElementById('pm-hd-t').textContent=p?'URUN DUZENLE':'URUN EKLE';
    document.getElementById('pm-id').value=p?.id||0;
    document.getElementById('pm-name').value=p?.name||'';
    document.getElementById('pm-desc').value=p?.description||'';
    document.getElementById('pm-price').value=p?.price||'';
    document.getElementById('pm-stock').value=p?.stock??-1;
    document.getElementById('pm-color').value=p?.color||'#00bcd4';
    document.getElementById('pm-cat').value=p?.category_id||'';
    document.getElementById('pm-active').value=p?.is_active??1;
    document.getElementById('pm-feat').checked=p?.featured==1;
    switchProdTab('bilgi');
    document.getElementById('feat-rows').innerHTML='';
    if(p?.id){const fd=await post({action:'get_features',pid:p.id});if(fd.ok&&fd.data)fd.data.forEach(f=>addFeatRow(f.icon,f.label));}
    openModal('m-prod');
}
async function saveProd(){
    const pid=parseInt(document.getElementById('pm-id').value)||0;
    const d=await post({action:pid>0?'edit':'add',pid,name:document.getElementById('pm-name').value,description:document.getElementById('pm-desc').value,price:document.getElementById('pm-price').value,category_id:document.getElementById('pm-cat').value,stock:document.getElementById('pm-stock').value,color:document.getElementById('pm-color').value,is_active:document.getElementById('pm-active').value,featured:document.getElementById('pm-feat').checked?'1':''});
    if(!d.ok){toast(d.msg,'error');return;}
    const rows=document.getElementById('feat-rows').querySelectorAll('div');
    const fData={action:'save_features',pid};
    let i=0;
    rows.forEach(r=>{const ico=r.querySelector('[name="f_icon[]"]')?.value||'✅';const lbl=r.querySelector('[name="f_label[]"]')?.value||'';;if(lbl.trim()){fData['f_icon['+i+']']= ico;fData['f_label['+i+']']= lbl.trim();i++;}});
    if(pid) await post(fData);
    toast(d.msg,'success');closeModal('m-prod');setTimeout(()=>location.reload(),900);
}
function delProd(id,name){adminConfirm({title:'Urun Sil',msg:name+' silinecek.',btnLabel:'Sil',onConfirm:async()=>{const d=await post({action:'delete',pid:id});if(d.ok){toast('Silindi.','success');setTimeout(()=>location.reload(),700);}}});}
function delCat(id,name){adminConfirm({title:'Kategori Sil',msg:name+' silinecek.',btnLabel:'Sil',onConfirm:()=>{toast('Silindi.','success');setTimeout(()=>location.reload(),700);}});}
async function addCat(){const d=await post({action:'add_cat',cat_name:document.getElementById('cn-name').value,cat_icon:document.getElementById('cn-icon').value});if(d.ok){toast(d.msg,'success');closeModal('m-add-cat');setTimeout(()=>location.reload(),900);}else toast(d.msg,'error');}
</script>
</body></html>