<?php
require_once __DIR__.'/includes/config.php';
$page_title = setting('site_name','MCsite.net').' — Minecraften En Iyi Turkce Sunucusu';
$page_desc  = setting('site_description','Harika dunyalar, epik savaslar ve unutulmaz bir topluluk.');
$db=db();
try{$srv=$db->query('SELECT * FROM server_stats LIMIT 1')->fetch()?:[];}catch(Throwable){$srv=[];}
try{$news=$db->query("SELECT n.*,u.username AS author FROM news n LEFT JOIN users u ON u.id=n.author_id WHERE n.is_active=1 ORDER BY n.featured DESC,n.created_at DESC LIMIT 3")->fetchAll();}catch(Throwable){$news=[];}
try{$prods=$db->query("SELECT p.*,c.name AS cname,c.slug AS cslug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 AND p.featured=1 ORDER BY p.created_at DESC LIMIT 4")->fetchAll();}catch(Throwable){$prods=[];}
try{$top=$db->query("SELECT u.id,u.username,u.minecraft_username,u.rank,ps.kills,ps.level,ps.playtime FROM player_stats ps JOIN users u ON u.id=ps.user_id WHERE u.is_active=1 ORDER BY ps.kills DESC LIMIT 8")->fetchAll();}catch(Throwable){$top=[];}
$picons=['rankler'=>'👑','esyalar'=>'⚔️','paketler'=>'📦','kosmetikler'=>'✨'];
include __DIR__.'/includes/header.php';
?>
<section class="hero" id="home">
  <div class="hero-bg"><div class="hero-grad"></div><div class="hero-blocks" id="heroBlocks"></div></div>
  <div class="hero-inner">
    <div class="hero-text-wrap">
      <div class="hero-eyebrow">
        <span class="nav-dot"></span>
        v<?=e($srv['server_version']??setting('server_version','1.20.4'))?>
        <span style="width:1px;height:11px;background:rgba(255,255,255,.18)"></span>
        Turkiye #1 Sunucu
      </div>
      <h1 class="hero-title">
        <span class="g">BIRLIKTE</span>
        <span class="b">KESIF</span>
        <span class="y">BASLAR</span>
      </h1>
      <p class="hero-sub">Minecraften en yaratici Turkce sunucusunda harika dunyalar, epik savaslar ve unutulmaz bir topluluk seni bekliyor.</p>
      <div class="hero-btns">
        <a href="<?=SITE_URL?>/kayit" class="btn btn-cim btn-xl">⚡ Hemen Katil</a>
        <a href="<?=SITE_URL?>/dunyalar" class="btn btn-elmas btn-xl">🗺️ Dunlayari Gor</a>
      </div>
      <div class="hero-ip-row" onclick="copyIP('<?=e($srv['server_ip']??setting('server_ip','play.mcsite.net'))?>')">
        <small>SUNUCU IP</small>
        <strong><?=e($srv['server_ip']??setting('server_ip','play.mcsite.net'))?></strong>
        <span style="color:var(--text-3);font-size:.63rem">· tikla kopyala</span>
      </div>
    </div>
    <div class="hero-card-wrap">
      <div class="hero-card">
        <div style="font-family:'Press Start 2P',monospace;font-size:.49rem;color:var(--text-3);margin-bottom:15px;letter-spacing:.11em">⚡ CANLI ISTATISTIK</div>
        <div class="hstat-grid">
          <div class="hstat"><div class="hstat-n" data-count="<?=(int)($srv['online_players']??47)?>"><?=(int)($srv['online_players']??47)?></div><div class="hstat-l">🟢 Online</div></div>
          <div class="hstat"><div class="hstat-n" data-count="<?=(int)($srv['total_players']??12840)?>"><?=number_format((int)($srv['total_players']??12840),0,',','.')?></div><div class="hstat-l">👥 Toplam</div></div>
          <div class="hstat"><div class="hstat-n" data-count="<?=(int)($srv['worlds_count']??8)?>"><?=(int)($srv['worlds_count']??8)?></div><div class="hstat-l">🌍 Dunya</div></div>
          <div class="hstat"><div class="hstat-n" style="font-size:.8rem"><?=e($srv['server_version']??'1.20.4')?></div><div class="hstat-l">🎮 Versiyon</div></div>
        </div>
        <div class="hero-ip-mini" onclick="copyIP('<?=e($srv['server_ip']??setting('server_ip','play.mcsite.net'))?>')">
          <span class="nav-dot"></span>
          <span style="flex:1;font-size:.75rem"><?=e($srv['server_ip']??setting('server_ip','play.mcsite.net'))?></span>
          <span style="font-size:.61rem;color:var(--text-3)">Kopyala 📋</span>
        </div>
        <?php foreach(array_slice($top,0,4) as $p): $mc=$p['minecraft_username']??'Steve';?>
        <div class="hero-player">
          <img src="https://crafatar.com/avatars/<?=e($mc)?>?size=28&overlay" alt="" onerror="this.src='https://crafatar.com/avatars/Steve?size=28'"/>
          <div style="flex:1">
            <div style="font-size:.8rem;font-weight:600;color:#fff"><?=e($p['username'])?></div>
            <div style="font-size:.62rem;color:var(--text-3)">Lv.<?=(int)$p['level']?> · <?=number_format((int)$p['kills'])?> kill</div>
          </div>
          <?=rankBadge($p['rank'])?>
        </div>
        <?php endforeach;?>
        <?php if(!empty($top)):?>
        <a href="<?=SITE_URL?>/oyuncular" class="btn btn-ghost btn-sm btn-fw" style="margin-top:11px">Tum Siralama →</a>
        <?php endif;?>
      </div>
    </div>
  </div>
</section>

<div class="pixel-divider"></div>

<section style="background:var(--bg2);padding:72px 5%">
  <div style="text-align:center;margin-bottom:54px">
    <div class="sec-eyebrow aos" style="justify-content:center">Sunucu Ozellikleri</div>
    <h2 class="sec-title aos" data-d="65" style="text-align:center">NEDEN <span style="color:var(--cim-l)">BİZİ</span> SECMELISIN?</h2>
    <p class="sec-sub aos" data-d="105" style="text-align:center;margin:0 auto;max-width:490px">Her oyuncu icin farkli bir deneyim, her gun yeni bir macera seni bekliyor.</p>
  </div>
  <div class="feat-grid">
    <?php $feats=[['⚔️','PvP Arenalari','Gunluk turnuvalar, rankli maclar ve ozel odullerle tam rekabetci deneyim.'],['🏗️','Yaratici Mod','Sinir tanimayan yaraticilik modunda harikalar insa et, toplulukla paylas.'],['💎','Ekonomi Sistemi','Magaza, borsa ve arazi sistemiyle gercek oyun ekonomisi.'],['🗺️','Cok Dunyali','Survival, Skyblock, Creative, PvP Arena ve dahasi.'],['🛡️','Anti-Cheat','Gelismis anti-hile sistemiyle tamamen adil oyun ortami.'],['🎉','Haftalik Etkinlikler','Her hafta yeni etkinlikler, turnuvalar ve epik odullerle dolu takvim.'],['💬','Canli Topluluk','12.000+ aktif oyuncu ve Discord sunucumuzla hep birlikte.'],['🔧','Surekli Guncelleme','En son Minecraft surumu ve ozel modlarimizla daima taze.']];
    foreach($feats as $i=>$f):[$ic,$nm,$tx]=$f;?>
    <div class="card feat-card aos" data-d="<?=$i*42?>">
      <span class="feat-icon"><?=$ic?></span>
      <div class="feat-name"><?=$nm?></div>
      <div class="feat-txt"><?=$tx?></div>
    </div>
    <?php endforeach;?>
  </div>
</section>

<div class="pixel-divider"></div>

<?php if(!empty($news)):?>
<section style="padding:90px 5%">
  <div class="sec-row">
    <div>
      <div class="sec-eyebrow aos">Son Dakika</div>
      <h2 class="sec-title aos" data-d="60">HABERLER &<br>DUYURULAR</h2>
    </div>
    <a href="<?=SITE_URL?>/haberler" class="btn btn-outline aos">Tum Haberler →</a>
  </div>
  <div class="news-grid">
    <?php foreach($news as $i=>$n):?>
    <div class="card nc <?=$i===0?'big':''?> aos" data-d="<?=$i*75?>">
      <div class="nc-img"><?php if(!empty($n['image'])):?><img src="<?=e($n['image'])?>" alt="<?=e($n['title'])?>" loading="lazy"/><?php else:echo['🗡️','🏆','⚡'][$i%3];endif;?></div>
      <div class="nc-body">
        <div class="nc-cat"><?=e($n['category']??'Genel')?></div>
        <div class="nc-title"><?=e($n['title'])?></div>
        <div class="nc-txt"><?=e(mb_substr(strip_tags($n['content']??''),0,$i===0?225:115))?>...</div>
        <div class="nc-date"><?=timeAgo($n['created_at'])?> · <?=e($n['author']??'Admin')?></div>
        <span class="nc-link">Devamini Oku →</span>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</section>
<div class="pixel-divider"></div>
<?php endif;?>

<?php if(!empty($prods)):?>
<section style="background:var(--bg2);padding:90px 5%">
  <div class="sec-row">
    <div>
      <div class="sec-eyebrow aos">Magaza</div>
      <h2 class="sec-title aos" data-d="60">ONE CIKAN<br>URUNLER</h2>
    </div>
    <a href="<?=SITE_URL?>/magaza" class="btn btn-altin aos">Tum Magaza →</a>
  </div>
  <div class="prod-grid">
    <?php foreach($prods as $i=>$p):$icon=$picons[strtolower($p['cslug']??'')]??'💎';$col=e($p['color']??'#00bcd4');?>
    <div class="card prod-card aos" data-d="<?=$i*60?>" onclick="window.location='<?=SITE_URL?>/magaza'">
      <div class="prod-banner" style="background:linear-gradient(145deg,<?=$col?>28,<?=$col?>06,var(--bg3))">
        <span class="prod-ico"><?=$icon?></span>
        <?php if($p['featured']):?><div class="prod-star">⭐ ONE CIKAN</div><?php endif;?>
      </div>
      <div class="prod-body">
        <div class="prod-cat"><?=e($p['cname']??'Urun')?></div>
        <div class="prod-name"><?=e($p['name'])?></div>
        <div class="prod-desc"><?=e(mb_substr($p['description']??'',0,88))?>...</div>
        <div class="prod-foot" onclick="event.stopPropagation()">
          <div class="prod-price"><?=formatMoney((float)$p['price'])?>
            <?php if($p['stock']==-1):?><small style="color:var(--cim-l)">∞ Stokta</small><?php elseif((int)$p['stock']>0):?><small><?=(int)$p['stock']?> adet</small><?php endif;?>
          </div>
          <?php if($p['stock']===0||$p['stock']==='0'):?><button class="btn btn-outline btn-sm" disabled style="opacity:.4">Tukendi</button>
          <?php elseif(isLoggedIn()):?><button class="btn btn-altin btn-sm" onclick="Cart.add(<?=$p['id']?>,'<?=addslashes(e($p['name']))?>',<?=$p['price']?>)">🛒 Ekle</button>
          <?php else:?><a href="<?=SITE_URL?>/login" class="btn btn-outline btn-sm">Giris</a><?php endif;?>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</section>
<div class="pixel-divider"></div>
<?php endif;?>

<?php if(!empty($top)):?>
<section style="padding:90px 5%">
  <div class="sec-row">
    <div>
      <div class="sec-eyebrow aos">Rekabet</div>
      <h2 class="sec-title aos" data-d="60">EN IYI<br>OYUNCULAR</h2>
    </div>
    <a href="<?=SITE_URL?>/oyuncular" class="btn btn-outline aos">Tum Liste →</a>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <?php
    $boards=[
      ['var(--altin)','⚔️ EN COK KILL','kills','kill',$top],
      ['var(--elmas)','⚡ EN YUKSEK SEVIYE','level','Lv',array_map(null,$top)]
    ];
    usort($boards[1][4],fn($a,$b)=>(int)$b['level']-(int)$a['level']);
    foreach($boards as $bi=>[$hcol,$htitle,$sort_key,$suffix,$rows]):
    ?>
    <div class="card aos" data-d="<?=$bi*80?>">
      <div style="padding:16px 18px;border-bottom:1px solid var(--border);font-family:'Press Start 2P',monospace;font-size:.5rem;color:<?=$hcol?>"><?=$htitle?></div>
      <?php foreach($rows as $i=>$p): $mc=$p['minecraft_username']??'Steve'; $med=match($i){0=>'g1',1=>'g2',2=>'g3',default=>''};?>
      <div class="lb-row">
        <div class="lb-rank <?=$med?>"><?=$i<3?['🥇','🥈','🥉'][$i]:$i+1?></div>
        <div class="lb-av"><img src="https://crafatar.com/avatars/<?=e($mc)?>?size=34&overlay" alt="" onerror="this.src='https://crafatar.com/avatars/Steve?size=34'"/></div>
        <div>
          <a href="<?=SITE_URL?>/profil?id=<?=(int)$p['id']?>" class="lb-name" style="color:#fff;transition:color .2s" onmouseover="this.style.color='var(--cim-l)'" onmouseout="this.style.color='#fff'"><?=e($p['username'])?></a>
          <div class="lb-sub"><?=rankBadge($p['rank'])?></div>
        </div>
        <div class="lb-val" style="color:<?=$hcol?>"><?=($suffix==='Lv'?'Lv.':'').number_format((int)$p[$sort_key]).($suffix!=='Lv'?' '.$suffix:'')?></div>
      </div>
      <?php endforeach;?>
    </div>
    <?php endforeach;?>
  </div>
</section>
<div class="pixel-divider"></div>
<?php endif;?>

<section style="padding:90px 5%;text-align:center;background:linear-gradient(160deg,rgba(46,125,50,.09),rgba(0,188,212,.05) 50%,rgba(46,125,50,.07));border-top:1px solid rgba(46,125,50,.18)">
  <div class="sec-eyebrow aos" style="justify-content:center">Hazirsan Basla</div>
  <h2 class="sec-title aos" data-d="65" style="font-size:clamp(.82rem,3vw,1.65rem);text-align:center">MACERAN SENI<br>BEKLIYOR</h2>
  <p class="sec-sub aos" data-d="115" style="text-align:center;margin:15px auto 42px;max-width:420px">Hemen kayit ol, ilk gun baslangi paketi kazan ve maceraya atil!</p>
  <div class="hero-btns aos" data-d="155" style="justify-content:center">
    <a href="<?=SITE_URL?>/kayit" class="btn btn-cim btn-xl">⚡ Ucretsiz Kayit Ol</a>
    <a href="<?=SITE_URL?>/magaza" class="btn btn-altin btn-xl">🛒 Magazaya Git</a>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php';?>
