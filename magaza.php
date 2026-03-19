<?php
require_once __DIR__.'/includes/config.php';
define('NO_CART_FAB', true);
$page_title = 'Magaza — '.setting('site_name','MCsite.net');
$db   = db();
$kat  = $_GET['kat']  ?? '';
$sort = $_GET['sort'] ?? 'featured';
try{ $cats=$db->query('SELECT * FROM categories ORDER BY sira')->fetchAll(); }catch(Throwable){ $cats=[]; }
$sql = 'SELECT p.*,c.name AS cname,c.slug AS cslug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1';
$par = [];
if($kat){ $sql.=' AND c.slug=?'; $par[]=$kat; }
$sql .= match($sort){
    'fiyat-asc'  => ' ORDER BY p.price ASC',
    'fiyat-desc' => ' ORDER BY p.price DESC',
    'yeni'       => ' ORDER BY p.created_at DESC',
    default      => ' ORDER BY p.featured DESC,p.price ASC',
};
try{ $s=$db->prepare($sql); $s->execute($par); $prods=$s->fetchAll(); }catch(Throwable){ $prods=[]; }
$feats_map = [];
if(!empty($prods)){
    $ids = implode(',', array_map(fn($p)=>(int)$p['id'], $prods));
    try{
        $fs = $db->query("SELECT * FROM product_features WHERE product_id IN ($ids) ORDER BY sort ASC")->fetchAll();
        foreach($fs as $f) $feats_map[(int)$f['product_id']][] = $f;
    }catch(Throwable){}
}
$picons = ['rankler'=>'👑','esyalar'=>'⚔️','paketler'=>'📦','kosmetikler'=>'✨'];
include __DIR__.'/includes/header.php';
?>
<style>
.shop-hero{padding:110px 5% 52px;border-bottom:1px solid var(--border);position:relative;z-index:1}
.fbar{
    display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
    padding:13px 5%;
    background:rgba(6,9,20,.92);
    border-bottom:1px solid var(--border);
    position:sticky;top:64px;z-index:50;
    backdrop-filter:blur(24px) saturate(1.8);
}
.ktab{
    display:inline-flex;align-items:center;gap:6px;
    padding:8px 16px;border-radius:var(--r);
    font-size:.79rem;font-weight:600;cursor:pointer;
    transition:all .24s var(--ease-spring);
    text-decoration:none;border:1px solid var(--border-m);
    color:var(--text-2);background:transparent;white-space:nowrap;
}
.ktab:hover{color:var(--text);border-color:var(--border-l);background:rgba(255,255,255,.055)}
.ktab.on{background:var(--cim);color:#fff;border-color:var(--cim);box-shadow:0 0 24px rgba(46,125,50,.4)}
.sort-sel{
    padding:9px 34px 9px 13px;
    background:rgba(6,9,20,.94);
    border:1px solid var(--border-m);
    border-radius:var(--r);
    color:var(--text);font-size:.79rem;
    font-family:'Inter',sans-serif;
    outline:none;cursor:pointer;
    background-image:url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2212%22 height=%228%22><path fill=%22%237a8fa8%22 d=%22M6 8L0 0h12z%22/></svg>');
    background-repeat:no-repeat;
    background-position:right 11px center;
    -webkit-appearance:none;appearance:none;
    min-width:185px;
    transition:border-color .22s;
}
.sort-sel:focus{border-color:var(--cim)}
.pgrid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(265px,1fr));
    gap:18px;
    padding:36px 5%;
    position:relative;z-index:1;
}
.pc{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:var(--r-l);
    overflow:hidden;display:flex;flex-direction:column;
    transition:transform .3s var(--ease-spring),border-color .3s,box-shadow .3s;
    cursor:pointer;position:relative;
}
.pc:hover{
    transform:translateY(-7px);
    box-shadow:0 24px 56px rgba(0,0,0,.75),0 0 0 1px rgba(46,125,50,.12);
    border-color:rgba(255,255,255,.11);
}
.pc-img{
    height:152px;position:relative;overflow:hidden;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;
}
.pc-img::after{
    content:'';position:absolute;inset:0;
    background:linear-gradient(to bottom,transparent 30%,rgba(0,0,0,.5));
    pointer-events:none;
}
.pc-icon{
    font-size:4.8rem;position:relative;z-index:1;
    transition:transform .38s var(--ease-spring);
    filter:drop-shadow(0 6px 16px rgba(0,0,0,.6));
}
.pc:hover .pc-icon{transform:scale(1.15) translateY(-6px)}
.pc-badge{
    position:absolute;top:11px;left:11px;z-index:3;
    background:var(--altin);color:#000;
    font-size:.52rem;font-weight:800;
    padding:3px 10px;border-radius:5px;letter-spacing:.04em;
}
.pc-nostock{
    position:absolute;inset:0;z-index:3;
    background:rgba(0,0,0,.75);
    display:flex;align-items:center;justify-content:center;
    font-family:'Press Start 2P',monospace;font-size:.55rem;color:var(--nether-l);
}
.pc-body{padding:18px 20px;flex:1;display:flex;flex-direction:column;gap:5px}
.pc-cat{font-size:.57rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--text-3)}
.pc-name{font-family:'Press Start 2P',monospace;font-size:.58rem;line-height:1.7;color:#fff;transition:color .22s}
.pc:hover .pc-name{color:var(--cim-l)}
.pc-desc{font-size:.78rem;color:var(--text-2);line-height:1.74;flex:1;margin-top:3px}
.pc-feats{margin-top:10px;display:flex;flex-direction:column;gap:4px}
.pc-feat{font-size:.74rem;color:var(--text-2);display:flex;align-items:center;gap:7px}
.pc-feat-icon{flex-shrink:0;font-size:.84rem}
.pc-foot{
    display:flex;align-items:center;justify-content:space-between;
    margin-top:14px;padding-top:14px;
    border-top:1px solid var(--border);
}
.pc-price{font-family:'Fira Code',monospace;font-size:1.06rem;font-weight:700;color:var(--altin)}
.pc-price small{font-size:.58rem;color:var(--text-3);font-family:'Inter',sans-serif;display:block;margin-top:1px}
.add-btn{
    position:relative;overflow:hidden;
    transition:all .26s var(--ease-spring) !important;
}
.add-btn.added{
    background:var(--cim) !important;
    color:#fff !important;
    border-color:var(--cim) !important;
    transform:scale(1.06) !important;
}
.cdrawer{
    position:fixed;right:-420px;top:0;bottom:0;width:400px;
    background:var(--bg3);
    border-left:1px solid var(--border-l);
    z-index:1800;display:flex;flex-direction:column;
    transition:right .38s var(--ease-spring);
    box-shadow:-12px 0 52px rgba(0,0,0,.65);
}
.cdrawer.open{right:0}
.cbg{
    position:fixed;inset:0;z-index:1799;
    background:rgba(0,0,0,.62);backdrop-filter:blur(6px);
    opacity:0;pointer-events:none;transition:opacity .32s;
}
.cbg.open{opacity:1;pointer-events:all}
.chead{
    padding:18px 22px 16px;
    border-bottom:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
    flex-shrink:0;
    background:rgba(6,9,20,.5);
}
.chead-title{font-family:'Press Start 2P',monospace;font-size:.58rem;color:#fff;display:flex;align-items:center;gap:9px}
.chead-cnt{
    background:rgba(255,183,77,.15);color:var(--altin);
    border:1px solid rgba(255,183,77,.25);
    border-radius:20px;font-size:.62rem;font-weight:700;
    padding:1px 8px;min-width:22px;text-align:center;
}
.cbody{flex:1;overflow-y:auto;padding:4px 0}
.citem{
    display:flex;align-items:center;gap:12px;
    padding:13px 22px;border-bottom:1px solid var(--border);
    transition:background .18s;
}
.citem:hover{background:rgba(255,255,255,.02)}
.citem-ico{
    width:40px;height:40px;border-radius:var(--r);
    display:flex;align-items:center;justify-content:center;
    font-size:1.5rem;flex-shrink:0;
    background:rgba(255,183,77,.08);border:1px solid rgba(255,183,77,.14);
}
.citem-name{font-size:.82rem;font-weight:600;color:#fff;margin-bottom:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.citem-sub{font-size:.7rem;color:var(--text-3);font-family:'Fira Code',monospace}
.citem-price{font-family:'Fira Code',monospace;font-size:.82rem;color:var(--altin);white-space:nowrap;margin-right:10px;flex-shrink:0}
.citem-del{
    background:rgba(229,57,53,.1);border:1px solid rgba(229,57,53,.2);
    color:var(--nether-l);border-radius:6px;
    padding:5px 10px;cursor:pointer;font-size:.82rem;
    transition:all .18s;flex-shrink:0;
}
.citem-del:hover{background:rgba(229,57,53,.28)}
.cempty{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    height:100%;padding:48px 24px;text-align:center;gap:12px;
}
.cfoot{
    padding:18px 22px 22px;
    border-top:1px solid var(--border-l);
    background:rgba(6,9,20,.6);
    flex-shrink:0;
}
.ctot-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:5px}
.cfab{
    position:fixed;bottom:28px;right:28px;z-index:700;
    background:linear-gradient(135deg,#f57c00,#ffb74d);
    color:#000;border:none;border-radius:50px;
    padding:13px 24px;font-size:.84rem;font-weight:700;
    cursor:pointer;
    box-shadow:0 6px 28px rgba(255,183,77,.5),0 0 0 1px rgba(255,183,77,.18);
    display:flex;align-items:center;gap:9px;
    transition:all .28s var(--ease-spring);
    font-family:'Inter',sans-serif;
}
.cfab:hover{transform:translateY(-3px) scale(1.04);box-shadow:0 14px 44px rgba(255,183,77,.62)}
.cfab:active{transform:scale(.97)}
.cbadge{
    background:#000;color:var(--altin);
    border-radius:50%;min-width:20px;height:20px;padding:0 4px;
    display:inline-flex;align-items:center;justify-content:center;
    font-size:.64rem;font-weight:800;
    transition:transform .22s var(--ease-spring);
}
.cfab:hover .cbadge{transform:scale(1.2)}
.pm-banner{
    height:210px;display:flex;align-items:center;justify-content:center;
    position:relative;overflow:hidden;flex-shrink:0;
}
.pm-banner::after{
    content:'absolute';bottom:0;left:0;right:0;height:90px;
    background:linear-gradient(to top,var(--bg3),transparent);
    pointer-events:none;
}
.pm-big-icon{
    font-size:7.5rem;position:relative;z-index:1;
    transition:transform .42s var(--ease-spring);
    filter:drop-shadow(0 8px 22px rgba(0,0,0,.65));
}
.pm-banner:hover .pm-big-icon{transform:scale(1.12) translateY(-8px)}
.pm-feat-list{margin-top:16px;display:flex;flex-direction:column;gap:8px}
.pm-feat-row{
    display:flex;align-items:center;gap:10px;
    padding:9px 13px;
    background:rgba(46,125,50,.06);border:1px solid rgba(46,125,50,.12);
    border-radius:var(--r);font-size:.83rem;color:var(--text);
    transition:background .18s;
}
.pm-feat-row:hover{background:rgba(46,125,50,.12)}
.pm-feat-row span:first-child{font-size:1.1rem;flex-shrink:0}
@media(max-width:900px){.cdrawer{width:100%;right:-100%}}
@media(max-width:640px){
    .pgrid{grid-template-columns:1fr 1fr;gap:11px;padding:18px 4%}
    .shop-hero{padding:90px 4% 36px}
    .fbar{padding:12px 4%;top:64px}
    .pc-body{padding:14px}
    .pc-feats{display:none}
}
@media(max-width:400px){.pgrid{grid-template-columns:1fr}}
</style>

<div class="shop-hero">
  <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px">
    <div>
      <div class="sec-eyebrow aos">Dijital Magaza</div>
      <h1 class="sec-title aos" data-d="50">OYUN MAGAZASI</h1>
      <p class="aos" data-d="90" style="color:var(--text-2);font-size:.92rem;margin-top:8px">Rank, esya ve paketlerle deneyimini guclendir.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <?php if(isLoggedIn()):
        try{ $bl=$db->prepare('SELECT balance FROM users WHERE id=?'); $bl->execute([$_SESSION['uid']]); $bv=(float)$bl->fetchColumn(); }catch(Throwable){ $bv=0; }
      ?>
      <div class="aos" data-d="110" style="background:rgba(46,125,50,.08);border:1px solid rgba(46,125,50,.18);border-radius:var(--r);padding:11px 18px;text-align:center">
        <div style="font-family:'Press Start 2P',monospace;font-size:.48rem;color:var(--text-3);margin-bottom:5px">BAKİYENİZ</div>
        <div style="font-family:'Fira Code',monospace;font-size:.95rem;color:var(--cim-l)"><?=formatMoney($bv)?></div>
      </div>
      <?php endif;?>
      <div class="aos" data-d="140" style="background:rgba(15,23,42,.7);border:1px solid var(--border);border-radius:var(--r);padding:11px 18px;text-align:center">
        <div style="font-family:'Press Start 2P',monospace;font-size:.48rem;color:var(--text-3);margin-bottom:5px">TOPLAM</div>
        <div style="font-family:'Fira Code',monospace;font-size:.95rem;color:#fff"><?=count($prods)?> Urun</div>
      </div>
    </div>
  </div>
</div>

<div class="fbar">
  <div style="display:flex;gap:7px;flex-wrap:wrap;flex:1;min-width:0">
    <a href="<?=SITE_URL?>/magaza<?=$sort!=='featured'?'?sort='.$sort:''?>" class="ktab <?=!$kat?'on':''?>">🛍️ Tumu</a>
    <?php foreach($cats as $c):?>
    <a href="<?=SITE_URL?>/magaza?kat=<?=e($c['slug'])?><?=$sort!=='featured'?'&sort='.$sort:''?>" class="ktab <?=$kat===$c['slug']?'on':''?>"><?=e(($c['icon']??'').' '.$c['name'])?></a>
    <?php endforeach;?>
  </div>
  <select class="sort-sel" onchange="location.href='<?=SITE_URL?>/magaza?<?=$kat?'kat='.urlencode($kat).'&':''?>sort='+this.value">
    <option value="featured"  <?=$sort==='featured'  ?'selected':''?>>⭐ One Cikanlar</option>
    <option value="yeni"      <?=$sort==='yeni'      ?'selected':''?>>🆕 En Yeni</option>
    <option value="fiyat-asc" <?=$sort==='fiyat-asc' ?'selected':''?>>💰 Ucuzdan Pahaliya</option>
    <option value="fiyat-desc"<?=$sort==='fiyat-desc'?'selected':''?>>💰 Pahalidan Ucuza</option>
  </select>
</div>

<div class="pgrid">
<?php if(empty($prods)):?>
  <div style="grid-column:1/-1;text-align:center;padding:80px 20px">
    <div style="font-size:5rem;margin-bottom:18px;opacity:.28">🏪</div>
    <div style="font-family:'Press Start 2P',monospace;font-size:.66rem;color:var(--text-3);margin-bottom:12px">URUN BULUNAMADI</div>
    <a href="<?=SITE_URL?>/magaza" class="btn btn-outline btn-sm">Tum Urunler</a>
  </div>
<?php else:?>
  <?php foreach($prods as $i=>$p):
    $icon    = $picons[strtolower($p['cslug']??'')] ?? '💎';
    $col     = e($p['color'] ?? '#00bcd4');
    $nostock = ((int)$p['stock'] === 0);
    $feats   = $feats_map[(int)$p['id']] ?? [];
    $pjson   = htmlspecialchars(json_encode($p, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP), ENT_QUOTES);
    $fjson   = htmlspecialchars(json_encode(array_values($feats), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP), ENT_QUOTES);
  ?>
  <div class="pc aos" data-d="<?=$i*40?>" onclick="showProd(<?=$pjson?>,<?=$fjson?>)">
    <div class="pc-img" style="background:linear-gradient(145deg,<?=$col?>28,<?=$col?>06,var(--bg3))">
      <span class="pc-icon"><?=$icon?></span>
      <?php if($p['featured']):?><div class="pc-badge">⭐ ONE CIKAN</div><?php endif;?>
      <?php if($nostock):?><div class="pc-nostock">STOKTA YOK</div><?php endif;?>
    </div>
    <div class="pc-body">
      <div class="pc-cat"><?=e($p['cname']??'Urun')?></div>
      <div class="pc-name"><?=e($p['name'])?></div>
      <div class="pc-desc"><?=e(mb_substr($p['description']??'',0,88))?>...</div>
      <?php if(!empty($feats)):?>
      <div class="pc-feats">
        <?php foreach(array_slice($feats,0,3) as $f):?>
        <div class="pc-feat"><span class="pc-feat-icon"><?=e($f['icon'])?></span><?=e($f['label'])?></div>
        <?php endforeach;?>
        <?php if(count($feats)>3):?><div class="pc-feat" style="color:var(--text-3)">+<?=count($feats)-3?> daha...</div><?php endif;?>
      </div>
      <?php endif;?>
      <div class="pc-foot" onclick="event.stopPropagation()">
        <div class="pc-price">
          <?=formatMoney((float)$p['price'])?>
          <?php if((int)$p['stock']===-1):?><small style="color:var(--cim-l)">∞ Stokta</small>
          <?php elseif(!$nostock):?><small><?=(int)$p['stock']?> adet</small><?php endif;?>
        </div>
        <?php if($nostock):?>
        <button class="btn btn-outline btn-sm" disabled style="opacity:.38;cursor:not-allowed">Tukendi</button>
        <?php elseif(isLoggedIn()):?>
        <button class="btn btn-altin btn-sm add-btn" id="ab<?=(int)$p['id']?>"
          onclick='event.stopPropagation();doAdd(<?=(int)$p['id']?>, <?=json_encode($p['name'], JSON_HEX_TAG|JSON_HEX_APOS)?>, <?=(float)$p['price']?>)'>🛒 Ekle</button>
        <?php else:?>
        <a href="<?=SITE_URL?>/login" class="btn btn-outline btn-sm" onclick="event.stopPropagation()">Giris Yap</a>
        <?php endif;?>
      </div>
    </div>
  </div>
  <?php endforeach;?>
<?php endif;?>
</div>

<div class="cbg" id="cbg" onclick="closeCart()"></div>
<div class="cdrawer" id="cdrawer">
  <div class="chead">
    <div class="chead-title">
      🛒 SEPETİM
      <span class="chead-cnt" id="cart-drawer-cnt"></span>
    </div>
    <button onclick="closeCart()" style="background:rgba(255,255,255,.06);border:1px solid var(--border-m);border-radius:7px;color:var(--text-2);font-size:1.1rem;cursor:pointer;width:34px;height:34px;display:flex;align-items:center;justify-content:center;transition:all .2s" onmouseover="this.style.background='rgba(255,255,255,.12)'" onmouseout="this.style.background='rgba(255,255,255,.06)'">✕</button>
  </div>
  <div class="cbody" id="cbody"></div>
  <div class="cfoot">
    <div class="ctot-row">
      <span style="font-size:.8rem;color:var(--text-2)">Ara Toplam</span>
      <span id="ctot" style="font-family:'Fira Code',monospace;font-size:1.1rem;font-weight:700;color:var(--altin)">0,00 ₺</span>
    </div>
    <div style="font-size:.68rem;color:var(--text-3);margin-bottom:16px">KDV dahil · Aninda teslimat</div>
    <?php if(isLoggedIn()):?>
    <a href="<?=SITE_URL?>/odeme" class="btn btn-cim btn-fw btn-lg">Odemeye Gec →</a>
    <?php else:?>
    <a href="<?=SITE_URL?>/login" class="btn btn-outline btn-fw btn-lg">Giris Yap ve Devam Et</a>
    <?php endif;?>
    <button onclick="clearCart()" class="btn btn-danger btn-sm btn-fw" style="margin-top:9px">Sepeti Temizle</button>
  </div>
</div>

<button class="cfab" onclick="openCart()" id="cfab-btn">
  🛒&nbsp;Sepet
  <span class="cbadge" id="cart-badge"></span>
</button>

<div class="overlay" id="pmodal" style="display:none">
  <div class="modal" style="max-width:530px">
    <div class="mhd"><h3 id="pm-t">—</h3><button class="mhd-x" onclick="closeModal('pmodal')">✕</button></div>
    <div class="pm-banner" id="pm-img"></div>
    <div class="mbd" id="pm-b" style="padding-top:20px"></div>
    <div class="mft" id="pm-f"></div>
  </div>
</div>

<script>
const _LI    = <?=isLoggedIn()?'true':'false'?>;
const _SURL  = <?=json_encode(SITE_URL, JSON_HEX_TAG)?>;
const _ICONS = {rankler:'👑',esyalar:'⚔️',paketler:'📦',kosmetikler:'✨'};

const Cart = {
    get: () => JSON.parse(localStorage.getItem('cart') || '[]'),
    save: (c) => localStorage.setItem('cart', JSON.stringify(c)),
    add: (id, name, price) => {
        let c = Cart.get();
        let i = c.find(x => x.id === id);
        if(i) i.qty++; else c.push({id, name, price, qty: 1});
        Cart.save(c);
    },
    remove: (id) => { Cart.save(Cart.get().filter(x => x.id !== id)); },
    clear: () => localStorage.removeItem('cart'),
    count: () => Cart.get().reduce((a, b) => a + b.qty, 0),
    total: () => Cart.get().reduce((a, b) => a + (b.price * b.qty), 0)
};

function openCart(){
    document.getElementById('cdrawer').classList.add('open');
    document.getElementById('cbg').classList.add('open');
    document.body.style.overflow = 'hidden';
    renderCart();
}
function closeCart(){
    document.getElementById('cdrawer').classList.remove('open');
    document.getElementById('cbg').classList.remove('open');
    document.body.style.overflow = '';
}
function clearCart(){
    Cart.clear();
    renderCart();
    toast('Sepet temizlendi.','info');
}
function updateBadges(){
    const cnt = Cart.count();
    const b1 = document.getElementById('cart-badge');
    const b2 = document.getElementById('cart-drawer-cnt');
    if(b1) b1.textContent = cnt || '';
    if(b2) b2.textContent = cnt || '';
}
function renderCart(){
    const items = Cart.get();
    const body  = document.getElementById('cbody');
    const tot   = document.getElementById('ctot');
    if(!body) return;
    updateBadges();
    if(!items.length){
        body.innerHTML = `<div class="cempty">
            <div style="font-size:4.5rem;opacity:.2">🛒</div>
            <div style="font-family:'Press Start 2P',monospace;font-size:.54rem;color:var(--text-3)">SEPET BOS</div>
            <p style="font-size:.8rem;color:var(--text-3);line-height:1.68;margin-top:6px">Urun eklemek icin<br>katalogu incele.</p>
        </div>`;
    } else {
        body.innerHTML = items.map(it=>`
            <div class="citem">
                <div class="citem-ico">${_ICONS[String(it.name).toLowerCase()]||'💎'}</div>
                <div style="flex:1;min-width:0">
                    <div class="citem-name">${it.name}</div>
                    <div class="citem-sub">x${it.qty} × ${it.price.toFixed(2).replace('.',',')} ₺</div>
                </div>
                <span class="citem-price">${(it.price*it.qty).toFixed(2).replace('.',',')} ₺</span>
                <button class="citem-del" onclick="Cart.remove(${it.id});renderCart()">×</button>
            </div>`).join('');
    }
    if(tot) tot.textContent = Cart.total().toFixed(2).replace('.',',') + ' ₺';
}
function doAdd(id, name, price){
    Cart.add(id, name, price);
    const btn = document.getElementById('ab'+id);
    if(btn){
        const orig = btn.innerHTML;
        btn.innerHTML = '✅ Eklendi!';
        btn.classList.add('added');
        btn.disabled = true;
        setTimeout(()=>{ btn.innerHTML=orig; btn.classList.remove('added'); btn.disabled=false; }, 1900);
    }
    updateBadges();
}
function showProd(p, feats){
    const slug    = (p.cslug||'').toLowerCase();
    const icon    = _ICONS[slug] || '💎';
    const col     = p.color || '#00bcd4';
    const nostock = (parseInt(p.stock)===0);
    const banner  = document.getElementById('pm-img');
    banner.style.background = `linear-gradient(145deg,${col}44,${col}0e,var(--bg3))`;
    banner.innerHTML = `<span class="pm-big-icon">${icon}</span>`;
    document.getElementById('pm-t').textContent = p.name;
    const featHtml = feats && feats.length
        ? `<div class="pm-feat-list">${feats.map(f=>`<div class="pm-feat-row"><span>${f.icon}</span><span>${f.label}</span></div>`).join('')}</div>`
        : '';
    document.getElementById('pm-b').innerHTML = `
        <div style="display:flex;flex-wrap:wrap;gap:7px;margin-bottom:16px">
            <span class="badge bg-b">${p.cname||'Urun'}</span>
            ${p.featured?'<span class="badge bg-y">⭐ ONE CIKAN</span>':''}
            ${nostock?'<span class="badge bg-r">❌ TUKENDI</span>':'<span class="badge bg-g">✅ STOKTA VAR</span>'}
        </div>
        <p style="font-size:.87rem;color:var(--text-2);line-height:1.85;margin-bottom:18px">${p.description||'Bu urun icin aciklama eklenmemis.'}</p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:11px;margin-bottom:${feats&&feats.length?18:0}px">
            <div style="background:rgba(255,183,77,.06);border:1px solid rgba(255,183,77,.15);border-radius:var(--r);padding:15px;text-align:center">
                <div style="font-size:.55rem;color:var(--text-3);margin-bottom:6px;font-weight:700;letter-spacing:.1em">FİYAT</div>
                <div style="font-family:'Fira Code',monospace;font-size:1.22rem;font-weight:700;color:var(--altin)">${parseFloat(p.price).toFixed(2).replace('.',',')} ₺</div>
            </div>
            <div style="background:rgba(46,125,50,.06);border:1px solid rgba(46,125,50,.15);border-radius:var(--r);padding:15px;text-align:center">
                <div style="font-size:.55rem;color:var(--text-3);margin-bottom:6px;font-weight:700;letter-spacing:.1em">STOK</div>
                <div style="font-family:'Fira Code',monospace;font-size:1rem;font-weight:700;color:var(--cim-l)">${parseInt(p.stock)===-1?'∞ Sinirsiz':nostock?'Tukendi':(p.stock+' adet')}</div>
            </div>
        </div>
        ${featHtml}`;
    const foot = document.getElementById('pm-f');
    if(nostock){
        foot.innerHTML = '<button class="btn btn-outline btn-fw" disabled style="opacity:.42">Stokta Yok</button>';
    } else if(_LI){
        foot.innerHTML = `
            <button class="btn btn-ghost" onclick="closeModal('pmodal')">Kapat</button>
            <button class="btn btn-altin" style="flex:1" onclick='doAdd(${p.id}, ${JSON.stringify(p.name)}, ${p.price}); closeModal("pmodal")'>
                🛒 Sepete Ekle — ${parseFloat(p.price).toFixed(2).replace('.',',')} ₺
            </button>`;
    } else {
        foot.innerHTML = `<a href="${_SURL}/login" class="btn btn-cim btn-fw btn-lg">⚡ Giris Yap ve Satin Al</a>`;
    }
    openModal('pmodal');
}
document.addEventListener('DOMContentLoaded', ()=>{ renderCart(); updateBadges(); });
</script>
<?php include __DIR__.'/includes/footer.php';?>