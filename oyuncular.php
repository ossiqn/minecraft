<?php
require_once __DIR__.'/includes/config.php';
$page_title = 'Oyuncular — '.setting('site_name','MCsite.net');
$db   = db();
$sort = $_GET['sort'] ?? 'kills';
$valid = ['kills'=>'ps.kills','level'=>'ps.level','playtime'=>'ps.playtime','blocks'=>'ps.blocks_placed'];
$col  = $valid[$sort] ?? 'ps.kills';
try{
    $players = $db->query("
        SELECT u.id,u.username,u.minecraft_username,u.rank,u.registered_date,
               ps.kills,ps.deaths,ps.level,ps.playtime,ps.money,ps.blocks_placed,ps.last_seen
        FROM player_stats ps
        JOIN users u ON u.id=ps.user_id
        WHERE u.is_active=1
        ORDER BY $col DESC
        LIMIT 100
    ")->fetchAll();
}catch(Throwable){ $players=[]; }
include __DIR__.'/includes/header.php';
?>
<style>
.lb-hero{padding:110px 5% 52px;border-bottom:1px solid var(--border);position:relative;z-index:1}
.sort-tabs{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:28px}
.stab{
    display:inline-flex;align-items:center;gap:7px;
    padding:9px 18px;border-radius:var(--r);
    font-size:.79rem;font-weight:600;
    text-decoration:none;
    border:1px solid var(--border-m);color:var(--text-2);
    transition:all .24s var(--ease-spring);
    background:transparent;
}
.stab:hover{color:var(--text);border-color:var(--border-l);background:rgba(255,255,255,.055)}
.stab.on{background:var(--cim);color:#fff;border-color:var(--cim);box-shadow:0 0 24px rgba(46,125,50,.38)}
.lb-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:14px;
    position:relative;z-index:1;
}
.lb-card{
    background:var(--card);border:1px solid var(--border);
    border-radius:var(--r-l);padding:18px 20px;
    display:flex;align-items:center;gap:14px;
    transition:all .28s var(--ease-spring);
    text-decoration:none;position:relative;overflow:hidden;
}
.lb-card::before{
    content:'';position:absolute;left:0;top:0;bottom:0;width:3px;
    background:linear-gradient(180deg,var(--cim),var(--cim-l));
    transform:scaleY(0);transition:transform .28s var(--ease-spring);
    transform-origin:bottom;
}
.lb-card:hover{transform:translateY(-4px);box-shadow:0 16px 40px rgba(0,0,0,.6);border-color:rgba(46,125,50,.2)}
.lb-card:hover::before{transform:scaleY(1)}
.lb-num{
    font-family:'Press Start 2P',monospace;
    font-size:.78rem;width:28px;text-align:center;flex-shrink:0;
}
.lb-num.t1{color:var(--altin);text-shadow:0 0 16px rgba(255,183,77,.65)}
.lb-num.t2{color:#cfd8dc}
.lb-num.t3{color:#a0784c}
.lb-av{
    width:44px;height:44px;border-radius:7px;overflow:hidden;
    background:var(--bg3);image-rendering:pixelated;flex-shrink:0;
    box-shadow:3px 3px 0 rgba(0,0,0,.55);
}
.lb-av img{width:100%;height:100%;transition:transform .3s var(--ease-spring)}
.lb-card:hover .lb-av img{transform:scale(1.1)}
.lb-info{flex:1;min-width:0}
.lb-name{font-weight:600;font-size:.88rem;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;transition:color .2s}
.lb-card:hover .lb-name{color:var(--cim-l)}
.lb-meta{font-size:.7rem;color:var(--text-3);margin-top:3px;display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.lb-val{
    text-align:right;flex-shrink:0;
    font-family:'Fira Code',monospace;
}
.lb-big{font-size:1rem;font-weight:700;color:var(--cim-l)}
.lb-small{font-size:.68rem;color:var(--text-3);margin-top:2px}
.top3-grid{display:grid;grid-template-columns:1fr 1.1fr 1fr;gap:16px;margin-bottom:36px;align-items:end}
.podium{
    background:var(--card);border:1px solid var(--border);
    border-radius:var(--r-l);padding:24px 20px;
    text-align:center;position:relative;overflow:hidden;
    transition:transform .28s var(--ease-spring),box-shadow .28s;
}
.podium:hover{transform:translateY(-5px);box-shadow:0 20px 48px rgba(0,0,0,.65)}
.podium.first{border-color:rgba(255,183,77,.3);background:linear-gradient(160deg,rgba(255,183,77,.06),var(--card))}
.podium.second{border-color:rgba(207,216,220,.2)}
.podium.third{border-color:rgba(160,120,76,.2)}
.podium-crown{font-size:2.2rem;display:block;margin-bottom:10px}
.podium-av{width:64px;height:64px;border-radius:10px;image-rendering:pixelated;margin:0 auto 12px;display:block;box-shadow:4px 4px 0 rgba(0,0,0,.6)}
.podium-name{font-family:'Press Start 2P',monospace;font-size:.56rem;color:#fff;margin-bottom:7px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.podium-val{font-family:'Fira Code',monospace;font-size:1.1rem;font-weight:700;color:var(--cim-l)}
.podium-sub{font-size:.66rem;color:var(--text-3);margin-top:3px}
@media(max-width:700px){.top3-grid{grid-template-columns:1fr 1fr 1fr}.lb-grid{grid-template-columns:1fr}}
@media(max-width:480px){.top3-grid{gap:9px}.podium{padding:16px 12px}.podium-av{width:48px;height:48px}}
</style>

<div class="lb-hero">
  <div class="sec-eyebrow aos">Rekabet</div>
  <h1 class="sec-title aos" data-d="55">OYUNCU SIRALAMASI</h1>
  <p class="aos" data-d="90" style="color:var(--text-2);font-size:.92rem;margin-top:8px"><?=count($players)?> aktif oyuncu arasından en iyiler</p>
</div>

<section style="padding:52px 5%">
  <div class="sort-tabs">
    <?php foreach(['kills'=>'⚔️ En Cok Kill','level'=>'⚡ Seviye','playtime'=>'🕐 Oynama','blocks'=>'🧱 Blok'] as $k=>$l):?>
    <a href="<?=SITE_URL?>/oyuncular?sort=<?=$k?>" class="stab <?=$sort===$k?'on':''?>"><?=$l?></a>
    <?php endforeach;?>
  </div>

  <?php if(count($players)>=3):
    $top3 = array_slice($players,0,3);
    $ordered = [$top3[1],$top3[0],$top3[2]];
    $pc=['second','first','third'];
    $cr=['🥈','🥇','🥉'];
    $vals=['kills'=>['kills','kill'],'level'=>['level','Lv'],'playtime'=>['playtime','sa'],'blocks'=>['blocks_placed','blok']];
    [$vk,$vs]=$vals[$sort];
  ?>
  <div class="top3-grid">
    <?php foreach($ordered as $pi=>$p):
      $mc=$p['minecraft_username']??'Steve';
      $raw=(int)$p[$vk];
      $disp=$vs==='sa'?floor($raw/60).'sa':number_format($raw);
    ?>
    <div class="podium <?=$pc[$pi]?> aos" data-d="<?=$pi*60?>">
      <span class="podium-crown"><?=$cr[$pi]?></span>
      <img src="https://crafatar.com/avatars/<?=e($mc)?>?size=64&overlay" class="podium-av" alt="" onerror="this.src='https://crafatar.com/avatars/Steve?size=64'"/>
      <div class="podium-name"><?=e($p['username'])?></div>
      <div class="podium-val"><?=$disp?></div>
      <div class="podium-sub"><?=$vs?></div>
      <div style="margin-top:9px"><?=rankBadge($p['rank'])?></div>
    </div>
    <?php endforeach;?>
  </div>
  <?php endif;?>

  <div class="lb-grid">
    <?php foreach(array_slice($players,3) as $i=>$p):
      $mc=$p['minecraft_username']??'Steve';
      $rank=$i+4;
      $kd=$p['deaths']>0?round($p['kills']/$p['deaths'],2):$p['kills'];
      $disp=match($sort){
          'level' => 'Lv.'.(int)$p['level'],
          'playtime' => floor((int)$p['playtime']/60).'sa',
          'blocks' => number_format((int)$p['blocks_placed']).' blok',
          default => number_format((int)$p['kills']).' kill'
      };
    ?>
    <a href="<?=SITE_URL?>/profil?id=<?=(int)$p['id']?>" class="lb-card aos" data-d="<?=($i%6)*50?>">
      <div class="lb-num"><?=$rank?></div>
      <div class="lb-av"><img src="https://crafatar.com/avatars/<?=e($mc)?>?size=44&overlay" alt="" onerror="this.src='https://crafatar.com/avatars/Steve?size=44'"/></div>
      <div class="lb-info">
        <div class="lb-name"><?=e($p['username'])?></div>
        <div class="lb-meta">
          <?=rankBadge($p['rank'])?>
          <span>K/D <?=$kd?></span>
        </div>
      </div>
      <div class="lb-val">
        <div class="lb-big"><?=$disp?></div>
        <div class="lb-small"><?=timeAgo($p['registered_date'])?> katildi</div>
      </div>
    </a>
    <?php endforeach;?>
    <?php if(empty($players)):?>
    <div style="grid-column:1/-1;text-align:center;padding:64px;color:var(--text-3)">
      <div style="font-size:4rem;margin-bottom:14px;opacity:.25">👥</div>
      <div style="font-family:'Press Start 2P',monospace;font-size:.62rem">Henuz kayitli oyuncu yok</div>
    </div>
    <?php endif;?>
  </div>
</section>
<?php include __DIR__.'/includes/footer.php';?>
