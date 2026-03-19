<?php
require_once __DIR__.'/includes/config.php';
$page_title='Galeri — '.setting('site_name','MCsite.net');
$db=db();
$cat   = $_GET['cat'] ?? '';
$page  = max(1,(int)($_GET['p'] ?? 1));
$limit = 24;
$off   = ($page-1)*$limit;

$sql='SELECT * FROM gallery WHERE is_active=1';
$par=[];
if($cat){$sql.=' AND category=?';$par[]=$cat;}
$sql.=' ORDER BY created_at DESC';
$total_sql=str_replace('SELECT *','SELECT COUNT(*)',$sql);
try{$tc=$db->prepare($total_sql);$tc->execute($par);$total=(int)$tc->fetchColumn();}catch(Throwable){$total=0;}
$pages=max(1,ceil($total/$limit));
$sql.=" LIMIT $limit OFFSET $off";
try{$s=$db->prepare($sql);$s->execute($par);$photos=$s->fetchAll();}catch(Throwable){$photos=[];}
try{$cats=$db->query('SELECT DISTINCT category FROM gallery WHERE is_active=1 AND category IS NOT NULL ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);}catch(Throwable){$cats=[];}

$sample_imgs=[
    'https://images.unsplash.com/photo-1642252907637-3b89b7a7b1f2?w=600&q=80',
    'https://images.unsplash.com/photo-1612287230202-1ff1d85d1bdf?w=600&q=80',
    'https://images.unsplash.com/photo-1585771724684-38269d6639fd?w=600&q=80',
    'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=600&q=80',
];

include __DIR__.'/includes/header.php';
?>
<style>
.gal-hero{padding:110px 6% 52px;border-bottom:1px solid var(--border);position:relative;z-index:1}
.gal-stats{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px}
.gstat{background:rgba(15,23,42,.7);border:1px solid var(--border);border-radius:var(--r);padding:9px 16px;display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--text-2)}
.gstat strong{color:#fff;font-family:'Fira Code',monospace}
.gal-bar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:16px 6%;background:rgba(10,15,30,.85);border-bottom:1px solid var(--border);position:sticky;top:62px;z-index:50;backdrop-filter:blur(18px)}
.gcat{display:flex;align-items:center;gap:6px;padding:7px 14px;border-radius:var(--r);font-size:.78rem;font-weight:600;cursor:pointer;transition:all .18s;text-decoration:none;border:1px solid var(--border-l);color:var(--text-2)}
.gcat:hover{border-color:rgba(255,255,255,.2);color:var(--text);background:rgba(255,255,255,.05)}
.gcat.on{background:var(--elmas);color:#000;border-color:var(--elmas);box-shadow:0 0 20px rgba(0,188,212,.3)}
.gal-grid{columns:4 220px;column-gap:12px;padding:32px 6%;position:relative;z-index:1}
.gcard{break-inside:avoid;margin-bottom:12px;border-radius:var(--r-l);overflow:hidden;cursor:pointer;position:relative;background:var(--card);border:1px solid var(--border);display:block;transition:transform .25s cubic-bezier(.22,1,.36,1),box-shadow .25s}
.gcard:hover{transform:translateY(-3px);box-shadow:0 12px 36px rgba(0,0,0,.6);border-color:rgba(0,188,212,.35)}
.gcard img{width:100%;height:auto;display:block;transition:transform .4s cubic-bezier(.22,1,.36,1)}
.gcard:hover img{transform:scale(1.04)}
.gcard-ph{background:linear-gradient(135deg,var(--bg3),var(--bg4));display:flex;align-items:center;justify-content:center;font-size:3rem;padding:40px 20px}
.gover{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.8) 0%,transparent 50%);opacity:0;transition:opacity .28s;display:flex;align-items:flex-end;padding:16px}
.gcard:hover .gover{opacity:1}
.gover-inner{width:100%}
.gover-title{font-size:.82rem;font-weight:600;color:#fff;margin-bottom:3px}
.gover-cat{font-size:.68rem;color:rgba(255,255,255,.6)}
.gover-zoom{position:absolute;top:12px;right:12px;width:34px;height:34px;background:rgba(255,255,255,.15);backdrop-filter:blur(6px);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.9rem;opacity:0;transition:opacity .28s,transform .28s;transform:scale(.7)}
.gcard:hover .gover-zoom{opacity:1;transform:scale(1)}
.gal-empty{text-align:center;padding:80px 6%;position:relative;z-index:1}
.lightbox{position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.95);display:none;align-items:center;justify-content:center;backdrop-filter:blur(8px);padding:20px}
.lightbox.open{display:flex}
.lb-wrap{position:relative;max-width:1000px;max-height:90vh;width:100%;display:flex;flex-direction:column;align-items:center}
.lb-img-wrap{position:relative;max-height:80vh;border-radius:var(--r-l);overflow:hidden;box-shadow:0 24px 80px rgba(0,0,0,.8)}
.lb-img-wrap img{max-height:80vh;max-width:100%;object-fit:contain;display:block}
.lb-info{width:100%;padding:14px 4px 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.lb-close{position:fixed;top:20px;right:24px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:50%;width:42px;height:42px;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .18s;z-index:10}
.lb-close:hover{background:rgba(229,57,53,.3);border-color:var(--nether)}
.lb-nav{position:fixed;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:#fff;border-radius:50%;width:48px;height:48px;font-size:1.3rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;z-index:10}
.lb-nav:hover{background:rgba(255,255,255,.18)}
.lb-prev{left:16px}
.lb-next{right:16px}
.lb-counter{font-family:'Fira Code',monospace;font-size:.78rem;color:rgba(255,255,255,.4)}
.gal-pagination{display:flex;justify-content:center;gap:8px;padding:0 6% 48px;position:relative;z-index:1;flex-wrap:wrap}
@media(max-width:900px){.gal-grid{columns:3 180px}}
@media(max-width:600px){.gal-grid{columns:2 140px;padding:20px 4%}.gal-hero{padding:90px 4% 36px}.gal-bar{padding:12px 4%}}
</style>

<div class="gal-hero">
    <span class="s-label">Topluluk</span>
    <h1 class="s-title">FOTOGRAF GALERİSİ</h1>
    <p style="color:var(--text-2);font-size:.9rem;margin-top:6px">Oyuncularimizin paylastigi en guzel anlar.</p>
    <div class="gal-stats">
        <div class="gstat">📸 <span>Toplam: <strong><?=$total?></strong> fotograf</span></div>
        <?php if($cats):foreach($cats as $c):?>
        <div class="gstat">🏷️ <span><strong><?=e($c)?></strong></span></div>
        <?php endforeach;endif;?>
    </div>
</div>

<div class="gal-bar">
    <a href="<?=SITE_URL?>/galeri" class="gcat <?=!$cat?'on':''?>">🖼️ Tumu <?php if(!$cat):?><span style="background:rgba(0,0,0,.25);border-radius:3px;padding:1px 6px;font-size:.62rem"><?=$total?></span><?php endif;?></a>
    <?php foreach($cats as $c):
        try{$cc=$db->prepare('SELECT COUNT(*) FROM gallery WHERE is_active=1 AND category=?');$cc->execute([$c]);$ccnt=(int)$cc->fetchColumn();}catch(Throwable){$ccnt=0;}
    ?>
    <a href="<?=SITE_URL?>/galeri?cat=<?=urlencode($c)?>" class="gcat <?=$cat===$c?'on':''?>"><?=e($c)?> <span style="background:rgba(0,0,0,.25);border-radius:3px;padding:1px 6px;font-size:.62rem"><?=$ccnt?></span></a>
    <?php endforeach;?>
</div>

<?php if(empty($photos)):?>
<div class="gal-empty">
    <div style="font-size:5rem;margin-bottom:16px;opacity:.3">📷</div>
    <div style="font-family:'Press Start 2P',monospace;font-size:.68rem;color:var(--text-3);margin-bottom:10px">FOTOGRAF BULUNAMADI</div>
    <p style="color:var(--text-3);font-size:.85rem">Henuz galeri fotografi eklenmemis.</p>
    <?php if($cat):?><a href="<?=SITE_URL?>/galeri" class="btn btn-outline btn-sm" style="margin-top:18px">Tum Galeri</a><?php endif;?>
</div>
<?php else:?>
<div class="gal-grid" id="galGrid">
    <?php foreach($photos as $i=>$ph):
        $hasImg=!empty($ph['image']);
        $fallback=$sample_imgs[$i%count($sample_imgs)];
        $imgSrc=$hasImg?$ph['image']:$fallback;
    ?>
    <div class="gcard aos" data-idx="<?=$i?>" onclick="openLB(<?=$i?>)">
        <?php if($hasImg):?>
        <img src="<?=e($imgSrc)?>" alt="<?=e($ph['title'])?>" loading="lazy"/>
        <?php else:?>
        <div class="gcard-ph">🌄</div>
        <?php endif;?>
        <div class="gover">
            <div class="gover-inner">
                <div class="gover-title"><?=e($ph['title'])?></div>
                <div class="gover-cat"><?=e($ph['category']??'Genel')?> · <?=timeAgo($ph['created_at'])?></div>
            </div>
        </div>
        <div class="gover-zoom">🔍</div>
    </div>
    <?php endforeach;?>
</div>
<?php if($pages>1):?>
<div class="gal-pagination">
    <?php if($page>1):?><a href="?<?=$cat?'cat='.urlencode($cat).'&':''?>p=<?=$page-1?>" class="btn btn-outline btn-sm">← Onceki</a><?php endif;?>
    <?php for($i=max(1,$page-2);$i<=min($pages,$page+2);$i++):?>
    <a href="?<?=$cat?'cat='.urlencode($cat).'&':''?>p=<?=$i?>" class="btn <?=$i===$page?'btn-elmas':'btn-outline'?> btn-sm"><?=$i?></a>
    <?php endfor;?>
    <?php if($page<$pages):?><a href="?<?=$cat?'cat='.urlencode($cat).'&':''?>p=<?=$page+1?>" class="btn btn-outline btn-sm">Sonraki →</a><?php endif;?>
</div>
<?php endif;?>
<?php endif;?>

<div class="lightbox" id="lb" onclick="if(event.target===this)closeLB()">
    <button class="lb-close" onclick="closeLB()">✕</button>
    <button class="lb-nav lb-prev" onclick="moveLB(-1)">‹</button>
    <button class="lb-nav lb-next" onclick="moveLB(1)">›</button>
    <div class="lb-wrap">
        <div class="lb-img-wrap">
            <img id="lb-img" src="" alt=""/>
        </div>
        <div class="lb-info">
            <div>
                <div style="font-weight:600;color:#fff;font-size:.9rem" id="lb-title"></div>
                <div style="font-size:.76rem;color:rgba(255,255,255,.5);margin-top:3px" id="lb-cat"></div>
            </div>
            <div class="lb-counter" id="lb-cnt"></div>
        </div>
    </div>
</div>

<script>
const _PHOTOS=<?=json_encode(array_values(array_map(fn($p)=>['title'=>$p['title'],'image'=>$p['image']??'','cat'=>$p['category']??'Genel','date'=>$p['created_at']],$photos)))?>;
let _LBI=0;

function openLB(i){
    _LBI=i;
    renderLB();
    document.getElementById('lb').classList.add('open');
    document.body.style.overflow='hidden';
}
function closeLB(){
    document.getElementById('lb').classList.remove('open');
    document.body.style.overflow='';
}
function moveLB(dir){
    _LBI=(_LBI+dir+_PHOTOS.length)%_PHOTOS.length;
    renderLB();
}
function renderLB(){
    const p=_PHOTOS[_LBI];
    if(!p)return;
    const img=document.getElementById('lb-img');
    img.style.opacity='0';
    img.style.transform='scale(.97)';
    setTimeout(()=>{
        img.src=p.image||'';
        img.alt=p.title;
        document.getElementById('lb-title').textContent=p.title;
        document.getElementById('lb-cat').textContent=p.cat+' · '+(_LBI+1)+' / '+_PHOTOS.length;
        document.getElementById('lb-cnt').textContent=(_LBI+1)+' / '+_PHOTOS.length;
        img.style.opacity='1';
        img.style.transform='scale(1)';
    },120);
}

document.addEventListener('keydown',e=>{
    const lb=document.getElementById('lb');
    if(!lb.classList.contains('open'))return;
    if(e.key==='ArrowLeft')moveLB(-1);
    if(e.key==='ArrowRight')moveLB(1);
    if(e.key==='Escape')closeLB();
});

document.getElementById('lb-img').style.transition='opacity .18s,transform .18s';

let tx=0;
document.getElementById('lb').addEventListener('touchstart',e=>{tx=e.touches[0].clientX},{passive:true});
document.getElementById('lb').addEventListener('touchend',e=>{
    const dx=e.changedTouches[0].clientX-tx;
    if(Math.abs(dx)>60)moveLB(dx<0?1:-1);
});
</script>
<?php include __DIR__.'/includes/footer.php';?>
