<?php
require_once __DIR__.'/includes/config.php';
$page_title = 'Dunyalar — '.setting('site_name','MCsite.net');
$dunyalar=[
    ['🏕️','Survival','Ana hayatta kalma haritasi','Ekonomi sistemi, klan savasları, arazi alimi ve cok daha fazlasi seni bekliyor.','Aktif','var(--cim-l)','1.20.4',['Ekonomi','Klanlar','Arazi','PvP']],
    ['🏝️','Skyblock','Ucucu adada hayatta kal','Kucuk bir adadan baslayip imparatorluk kur. Ozel gorevler ve haftalik odeduller.','Aktif','var(--elmas)','1.20.4',['Ozel Ada','Gorevler','Ticaret','Liderboard']],
    ['🎨','Creative','Yaraticiliginin siniri yok','Sinirsiz malzemeler, ozel parseller ve toplulukla paylasim. Harikalar insa et.','Aktif','var(--ender)','1.20.4',['Sinirsiz Mal','Parseller','Paylasim','WorldEdit']],
    ['⚔️','PvP Arena','Rankli dövüs sistemi','1v1, takım savasları ve haftalik turnuvalar. Sezonluk odullerle rekabetin zirvesi.','Aktif','var(--nether)','1.20.4',['Rankli','Turnuvalar','1v1','Odul']],
    ['🧱','Mini Oyunlar','Hizli ve eglenceli','Bed Wars, Sky Wars, TNT Run, Spleef ve daha cok mini oyun. Her zevke uygun.','Aktif','var(--altin)','1.20.4',['Bed Wars','Sky Wars','TNT Run','Spleef']],
    ['⛏️','Madencilik','Nadir kaynak av','Ozel madencilik dunyasi, nadir minerallar ve oyuncu takas sistemi.','Aktif','var(--tas-l)','1.20.4',['Nadir Maden','Takas','Haftalik Reset','Odul']],
    ['🏰','RPG Dunyas','Macera ve kesfet','Gorevciler, zindan sistemleri, boss savasları ve epik kostumler. Yakinda!','Gelistiriliyor','#9c27b0','1.20.4',['Gorevler','Boss','Zindan','Kostum']],
    ['🌙','Hardcore','Tek can, maksimum zorluk','Olursen bastan baslamak zorundasin. En cesur oyuncular icin nihai meydan okuma.','Yakinda','#546e7a','1.20.4',['Tek Can','Maksimum','Perm-Death','Liderboard']],
];
include __DIR__.'/includes/header.php';
?>
<style>
.dny-hero{padding:110px 5% 52px;border-bottom:1px solid var(--border);position:relative;z-index:1}
.dny-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:18px;padding:52px 5%;position:relative;z-index:1}
.dny-card{
    background:var(--card);border:1px solid var(--border);
    border-radius:var(--r-l);overflow:hidden;
    transition:transform .28s var(--ease-spring),box-shadow .28s,border-color .28s;
    display:flex;flex-direction:column;
}
.dny-card:hover{transform:translateY(-6px);box-shadow:0 22px 52px rgba(0,0,0,.7)}
.dny-banner{
    height:110px;position:relative;
    display:flex;align-items:center;justify-content:center;
    overflow:hidden;
}
.dny-banner::after{
    content:'';position:absolute;bottom:0;left:0;right:0;height:50px;
    background:linear-gradient(to top,var(--card),transparent);
}
.dny-icon{font-size:3.5rem;position:relative;z-index:1;transition:transform .38s var(--ease-spring);filter:drop-shadow(0 4px 12px rgba(0,0,0,.6))}
.dny-card:hover .dny-icon{transform:scale(1.18) translateY(-5px)}
.dny-body{padding:20px;flex:1;display:flex;flex-direction:column}
.dny-head{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:9px;gap:10px}
.dny-name{font-family:'Press Start 2P',monospace;font-size:.6rem;color:#fff;line-height:1.55}
.dny-status{font-size:.58rem;font-weight:700;padding:3px 9px;border-radius:5px;flex-shrink:0;white-space:nowrap}
.st-aktif{background:rgba(46,125,50,.18);color:var(--cim-l);border:1px solid rgba(46,125,50,.28)}
.st-yakin{background:rgba(0,188,212,.14);color:var(--elmas-l);border:1px solid rgba(0,188,212,.24)}
.st-gelis{background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.26)}
.dny-desc{font-size:.8rem;color:var(--text-2);line-height:1.75;flex:1;margin-bottom:16px}
.dny-tags{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px}
.dny-tag{
    font-size:.62rem;padding:3px 10px;border-radius:20px;
    background:rgba(255,255,255,.04);border:1px solid var(--border-m);color:var(--text-2);
}
.dny-foot{display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--border)}
@media(max-width:640px){.dny-grid{grid-template-columns:1fr;padding:32px 4%}.dny-hero{padding:90px 4% 36px}}
</style>

<div class="dny-hero">
  <div class="sec-eyebrow aos">Kesfet</div>
  <h1 class="sec-title aos" data-d="55">DUNYALARIMIZ</h1>
  <p class="aos" data-d="90" style="color:var(--text-2);font-size:.92rem;margin-top:8px">Her oyuncu icin farkli bir deneyim. Her gun yeni bir macera.</p>
</div>

<div class="dny-grid">
  <?php foreach($dunyalar as $i=>$d):[$icon,$ad,$tip,$acik,$durum,$renk,$ver,$tags]=$d;
    $stcls=match($durum){'Aktif'=>'st-aktif','Yakinda'=>'st-yakin',default=>'st-gelis'};
  ?>
  <div class="dny-card aos" data-d="<?=$i*45?>">
    <div class="dny-banner" style="background:linear-gradient(145deg,<?=$renk?>22,<?=$renk?>06,var(--bg3));border-bottom:1px solid <?=$renk?>22">
      <span class="dny-icon"><?=$icon?></span>
    </div>
    <div class="dny-body">
      <div class="dny-head">
        <div>
          <div style="font-size:.6rem;color:<?=$renk?>;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px"><?=$tip?></div>
          <div class="dny-name"><?=$ad?></div>
        </div>
        <span class="dny-status <?=$stcls?>"><?=$durum?></span>
      </div>
      <p class="dny-desc"><?=e($acik)?></p>
      <div class="dny-tags">
        <?php foreach($tags as $t):?><span class="dny-tag"><?=e($t)?></span><?php endforeach;?>
      </div>
      <div class="dny-foot">
        <span style="font-family:'Fira Code',monospace;font-size:.72rem;color:var(--text-3)"><?=e($ver)?></span>
        <?php if($durum==='Aktif'):?>
        <a href="<?=SITE_URL?>/kayit" class="btn btn-cim btn-sm">Katil →</a>
        <?php elseif($durum==='Yakinda'):?>
        <span style="font-size:.74rem;color:var(--elmas)">⏳ Cok Yakinda</span>
        <?php else:?>
        <span style="font-size:.74rem;color:var(--text-3)">🔧 Gelistiriliyor</span>
        <?php endif;?>
      </div>
    </div>
  </div>
  <?php endforeach;?>
</div>

<section style="background:var(--bg2);border-top:1px solid var(--border);padding:60px 5%;text-align:center">
  <h2 class="sec-title aos" style="font-size:clamp(.75rem,2.4vw,1.2rem);text-align:center">SUNUCUYA BAGLAN</h2>
  <p class="aos" data-d="55" style="color:var(--text-2);font-size:.9rem;margin:12px auto 28px;max-width:400px">Herhangi bir dunya icin sunucu IP adresini kullan.</p>
  <div class="aos" data-d="90" style="display:inline-flex;align-items:center;gap:12px;background:rgba(46,125,50,.08);border:1px solid rgba(46,125,50,.2);border-radius:var(--r);padding:14px 24px;cursor:pointer;font-family:'Fira Code',monospace" onclick="copyIP('<?=e(setting('server_ip','play.mcsite.net'))?>')">
    <span class="nav-dot"></span>
    <span style="font-size:.95rem;color:var(--cim-l)"><?=e(setting('server_ip','play.mcsite.net'))?></span>
    <span style="font-size:.72rem;color:var(--text-3)">Kopyala 📋</span>
  </div>
</section>
<?php include __DIR__.'/includes/footer.php';?>
