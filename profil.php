<?php
require_once __DIR__.'/includes/config.php';
$db  = db();
$uid = sanitizeInt($_GET['id'] ?? $_SESSION['uid'] ?? 0);
$self= ($uid===(int)($_SESSION['uid']??0));
if(!$uid) redirect(SITE_URL.'/login');
try{
    $user=$db->prepare('SELECT * FROM users WHERE id=? AND is_active=1 LIMIT 1');
    $user->execute([$uid]); $user=$user->fetch();
}catch(Throwable){ $user=null; }
if(!$user) redirect(SITE_URL.'/');
try{
    $stats=$db->prepare('SELECT * FROM player_stats WHERE user_id=? LIMIT 1');
    $stats->execute([$uid]); $stats=$stats->fetch()?:[];
}catch(Throwable){ $stats=[]; }
$orders=[];
if($self){
    try{
        $s=$db->prepare('SELECT o.*,COUNT(oi.id) AS item_count FROM orders o LEFT JOIN order_items oi ON oi.order_id=o.id WHERE o.user_id=? GROUP BY o.id ORDER BY o.order_date DESC LIMIT 6');
        $s->execute([$uid]); $orders=$s->fetchAll();
    }catch(Throwable){}
}
$err=$suc='';
if($self && $_SERVER['REQUEST_METHOD']==='POST'){
    csrfCheck();
    $act = sanitizeStr($_POST['action']??'',30);
    if($act==='update_profile'){
        $mc  = sanitizeStr($_POST['minecraft_username']??'',32);
        $em  = filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
        if(!$em){ $err='Gecerli e-posta girin.'; }
        else{
            $db->prepare('UPDATE users SET minecraft_username=?,email=? WHERE id=?')->execute([$mc?:null,$em,$uid]);
            $suc='Profil guncellendi.';
            $user['minecraft_username']=$mc;
            $user['email']=$em;
        }
    }
    if($act==='change_password'){
        $cur=$_POST['current_password']??'';
        $new=$_POST['new_password']??'';
        $n2 =$_POST['confirm_password']??'';
        if(!password_verify($cur,$user['password'])){ $err='Mevcut sifre hatali.'; }
        elseif(strlen($new)<6){ $err='Yeni sifre en az 6 karakter olmali.'; }
        elseif($new!==$n2){ $err='Sifreler eslesmiyor.'; }
        else{
            $db->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($new,PASSWORD_BCRYPT,['cost'=>12]),$uid]);
            $suc='Sifre basariyla degistirildi.';
        }
    }
}
$mc     = $user['minecraft_username']??'Steve';
$kd     = ($stats['deaths']??0)>0 ? round(($stats['kills']??0)/($stats['deaths']??1),2) : ($stats['kills']??0);
$page_title = e($user['username']).' — '.setting('site_name','MCsite.net');
include __DIR__.'/includes/header.php';
?>
<style>
.prf-hero{
    padding:96px 5% 0;position:relative;z-index:1;
    background:linear-gradient(180deg,rgba(46,125,50,.06) 0%,transparent 100%);
    border-bottom:1px solid var(--border);
}
.prf-top{display:flex;align-items:flex-end;gap:24px;padding-bottom:28px;flex-wrap:wrap}
.prf-skin-wrap{
    width:100px;height:100px;border-radius:14px;
    background:var(--bg3);border:2px solid var(--border-l);
    overflow:hidden;image-rendering:pixelated;
    flex-shrink:0;
    box-shadow:var(--shadow-lg);
    transition:transform .28s var(--ease-spring);
}
.prf-skin-wrap:hover{transform:scale(1.06) rotate(-2deg)}
.prf-skin-wrap img{width:100%;height:100%;image-rendering:pixelated}
.prf-meta{flex:1}
.prf-name{font-family:'Press Start 2P',monospace;font-size:clamp(.75rem,2.8vw,1.2rem);color:#fff;margin-bottom:10px;text-shadow:2px 2px 0 rgba(0,0,0,.8)}
.prf-tags{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:8px;align-items:center}
.prf-joined{font-size:.74rem;color:var(--text-3)}
.prf-body{padding:40px 5%;position:relative;z-index:1}
.prf-grid{display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start}
.stat-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px}
.scard{
    background:var(--card);border:1px solid var(--border);
    border-radius:var(--r-l);padding:18px;text-align:center;
    transition:all .26s var(--ease-spring);
}
.scard:hover{transform:translateY(-3px);box-shadow:0 12px 32px rgba(0,0,0,.5)}
.scard-n{font-family:'Press Start 2P',monospace;font-size:.95rem;color:var(--cim-l);line-height:1;margin-bottom:6px}
.scard-l{font-size:.62rem;color:var(--text-3);letter-spacing:.05em}
.sec-box{background:var(--card);border:1px solid var(--border);border-radius:var(--r-l);padding:22px;margin-bottom:18px}
.sec-box-title{font-family:'Press Start 2P',monospace;font-size:.54rem;color:#fff;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--border)}
.ord-row{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)}
.ord-row:last-child{border:none}
@media(max-width:960px){.prf-grid{grid-template-columns:1fr}}
@media(max-width:600px){.stat-cards{grid-template-columns:1fr 1fr}.prf-hero{padding:90px 4% 0}.prf-body{padding:28px 4%}}
@media(max-width:400px){.stat-cards{grid-template-columns:1fr}}
</style>

<div class="prf-hero">
  <div class="prf-top">
    <div class="prf-skin-wrap">
      <img src="https://crafatar.com/renders/body/<?=e($mc)?>?width=100&overlay" alt="" onerror="this.src='https://crafatar.com/renders/body/Steve?width=100'"/>
    </div>
    <div class="prf-meta">
      <h1 class="prf-name"><?=e($user['username'])?></h1>
      <div class="prf-tags">
        <?=rankBadge($user['rank'])?>
        <?php if($mc!=='Steve'):?><span class="badge bg-b" style="font-family:'Fira Code',monospace">⛏️ <?=e($mc)?></span><?php endif;?>
        <?php if($self):?><span class="badge bg-g">✓ Sen</span><?php endif;?>
      </div>
      <div class="prf-joined">Katilma: <?=date('d.m.Y',strtotime($user['registered_date']))?></div>
    </div>
    <?php if($self):?>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="<?=SITE_URL?>/magaza" class="btn btn-altin btn-sm">🛒 Magaza</a>
      <a href="<?=SITE_URL?>/odeme"  class="btn btn-outline btn-sm">💳 Sepet</a>
    </div>
    <?php endif;?>
  </div>
</div>

<div class="prf-body">
  <?php if($err):?><div style="background:rgba(229,57,53,.12);border:1px solid rgba(229,57,53,.28);border-left:3px solid var(--nether);color:var(--nether-l);padding:12px 16px;border-radius:var(--r);margin-bottom:18px;font-size:.84rem">⚠️ <?=e($err)?></div><?php endif;?>
  <?php if($suc):?><div style="background:rgba(46,125,50,.12);border:1px solid rgba(46,125,50,.28);border-left:3px solid var(--cim);color:var(--cim-ll);padding:12px 16px;border-radius:var(--r);margin-bottom:18px;font-size:.84rem">✅ <?=e($suc)?></div><?php endif;?>
  <div class="prf-grid">
    <div>
      <div class="stat-cards">
        <?php $scards=[['⚔️',(int)($stats['kills']??0),'Kill'],['💀',(int)($stats['deaths']??0),'Olum'],['⚡','Lv.'.(int)($stats['level']??1),'Seviye'],['🕐',floor((int)($stats['playtime']??0)/60).'sa','Oynama'],['🧱',number_format((int)($stats['blocks_placed']??0)),'Blok Koydu'],['💰',formatMoney((float)($stats['money']??0)),'Oyun Parasi']];
        foreach($scards as $s):[$ic,$val,$lab]=$s;?>
        <div class="scard aos"><div class="scard-n"><?=$val?></div><div class="scard-l"><?=$ic?> <?=$lab?></div></div>
        <?php endforeach;?>
      </div>

      <?php if(!empty($orders)):?>
      <div class="sec-box aos" data-d="60">
        <div class="sec-box-title">🛒 SON SİPARİŞLER</div>
        <?php $bm=['bekliyor'=>'bg-y','odendi'=>'bg-b','tamamlandi'=>'bg-g','iptal'=>'bg-r'];
        foreach($orders as $o):?>
        <div class="ord-row">
          <div style="flex:1">
            <div style="font-size:.82rem;font-weight:600">#<?=(int)$o['id']?> · <?=(int)$o['item_count']?> urun</div>
            <div style="font-size:.7rem;color:var(--text-3);margin-top:2px"><?=date('d.m.Y H:i',strtotime($o['order_date']))?></div>
          </div>
          <span class="badge <?=$bm[$o['status']]??'bg-x'?>"><?=e($o['status'])?></span>
          <div style="font-family:'Fira Code',monospace;font-size:.84rem;color:var(--altin);margin-left:10px"><?=formatMoney((float)$o['total'])?></div>
        </div>
        <?php endforeach;?>
      </div>
      <?php endif;?>
    </div>

    <div>
      <?php if($self):?>
      <div class="sec-box aos" data-d="40">
        <div class="sec-box-title">✏️ PROFİL DUZENLE</div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
          <input type="hidden" name="action" value="update_profile"/>
          <div class="fr"><label>E-posta</label><input type="email" name="email" class="mc-input" value="<?=e($user['email']?:'')?>"/></div>
          <div class="fr"><label>Minecraft Kullanici Adi</label><input type="text" name="minecraft_username" class="mc-input" value="<?=e($mc!=='Steve'?$mc:'')?>" placeholder="MC nickiniz" maxlength="32"/></div>
          <button type="submit" class="btn btn-cim btn-fw">Guncelle</button>
        </form>
      </div>
      <div class="sec-box aos" data-d="80">
        <div class="sec-box-title">🔑 SİFRE DEĞİŞTİR</div>
        <form method="POST">
          <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
          <input type="hidden" name="action" value="change_password"/>
          <div class="fr"><label>Mevcut Sifre</label><input type="password" name="current_password" class="mc-input" autocomplete="current-password"/></div>
          <div class="fr"><label>Yeni Sifre</label><input type="password" name="new_password" class="mc-input" minlength="6" autocomplete="new-password"/></div>
          <div class="fr"><label>Tekrar</label><input type="password" name="confirm_password" class="mc-input" autocomplete="new-password"/></div>
          <button type="submit" class="btn btn-outline btn-fw">Sifreyi Degistir</button>
        </form>
      </div>
      <div class="sec-box aos" data-d="110" style="background:rgba(46,125,50,.05);border-color:rgba(46,125,50,.15)">
        <div class="sec-box-title">💰 BAKİYEM</div>
        <div style="text-align:center;padding:10px 0 16px">
          <div style="font-family:'Fira Code',monospace;font-size:1.5rem;font-weight:700;color:var(--cim-l)"><?=formatMoney((float)($user['balance']??0))?></div>
          <div style="font-size:.74rem;color:var(--text-3);margin-top:6px">Mevcut bakiyeniz</div>
        </div>
        <a href="<?=SITE_URL?>/magaza" class="btn btn-altin btn-fw btn-sm">🛒 Magaza'dan Harca</a>
      </div>
      <?php else:?>
      <div class="sec-box aos">
        <div class="sec-box-title">📊 İSTATİSTİKLER</div>
        <div style="display:flex;flex-direction:column;gap:10px">
          <?php foreach(['Kill/Ölüm Oranı'=>$kd,'Toplam Kill'=>number_format((int)($stats['kills']??0)),'Toplam Olum'=>number_format((int)($stats['deaths']??0)),'Oynama Suresi'=>floor((int)($stats['playtime']??0)/60).'sa','Katilma'=>date('d.m.Y',strtotime($user['registered_date']))] as $k=>$v):?>
          <div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border)">
            <span style="font-size:.8rem;color:var(--text-2)"><?=$k?></span>
            <span style="font-family:'Fira Code',monospace;font-size:.82rem;color:#fff"><?=$v?></span>
          </div>
          <?php endforeach;?>
        </div>
      </div>
      <?php endif;?>
    </div>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php';?>
