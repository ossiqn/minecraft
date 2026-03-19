<?php if(!defined('SITE_URL')) require_once __DIR__.'/config.php';?>
</div>
<footer>
  <div class="foot-grid">
    <div>
      <a href="<?=SITE_URL?>/" class="nav-brand" style="margin-bottom:15px;display:inline-flex">
        <div class="nav-logo">🧱</div>
        <span class="nav-name"><?=e(setting('site_name','MCsite.net'))?></span>
      </a>
      <p style="font-size:.81rem;color:var(--text-2);line-height:1.88;max-width:270px;margin-top:14px"><?=e(setting('site_description','Minecraften en iyi Turkce sunucusu'))?></p>
      <div class="foot-social">
        <?php if(setting('discord_link')):?><a href="<?=e(setting('discord_link'))?>" target="_blank" rel="noopener" class="foot-soc" style="background:rgba(114,137,218,.08);border-color:rgba(114,137,218,.2)" title="Discord">💬</a><?php endif;?>
        <?php if(setting('youtube_link')):?><a href="<?=e(setting('youtube_link'))?>" target="_blank" rel="noopener" class="foot-soc" style="background:rgba(255,0,0,.07);border-color:rgba(255,0,0,.14)" title="YouTube">▶️</a><?php endif;?>
        <?php if(setting('twitter_link')):?><a href="<?=e(setting('twitter_link'))?>" target="_blank" rel="noopener" class="foot-soc" style="background:rgba(29,161,242,.07);border-color:rgba(29,161,242,.14)" title="Twitter">🐦</a><?php endif;?>
      </div>
    </div>
    <div>
      <div class="foot-col-title">Sayfalar</div>
      <ul class="foot-links">
        <li><a href="<?=SITE_URL?>/">Ana Sayfa</a></li>
        <li><a href="<?=SITE_URL?>/oyuncular">Oyuncular</a></li>
        <li><a href="<?=SITE_URL?>/dunyalar">Dunyalar</a></li>
        <li><a href="<?=SITE_URL?>/galeri">Galeri</a></li>
        <li><a href="<?=SITE_URL?>/iletisim">Iletisim</a></li>
      </ul>
    </div>
    <div>
      <div class="foot-col-title">Magaza</div>
      <ul class="foot-links">
        <li><a href="<?=SITE_URL?>/magaza?kat=rankler">Rankler</a></li>
        <li><a href="<?=SITE_URL?>/magaza?kat=esyalar">Esyalar</a></li>
        <li><a href="<?=SITE_URL?>/magaza?kat=paketler">Paketler</a></li>
        <li><a href="<?=SITE_URL?>/magaza">Tum Urunler</a></li>
      </ul>
    </div>
    <div>
      <div class="foot-col-title">Sunucu</div>
      <div style="background:rgba(46,125,50,.065);border:1px solid rgba(46,125,50,.16);border-radius:var(--r);padding:15px;margin-bottom:12px">
        <div style="display:flex;align-items:center;gap:7px;margin-bottom:6px">
          <span class="nav-dot" style="width:6px;height:6px"></span>
          <span style="font-family:'Fira Code',monospace;font-size:.84rem;color:var(--cim-l)"><?=e(setting('server_ip','play.mcsite.net'))?></span>
        </div>
        <div style="font-size:.7rem;color:var(--text-3)">Versiyon <?=e(setting('server_version','1.20.4'))?></div>
      </div>
      <button onclick="copyIP('<?=e(setting('server_ip','play.mcsite.net'))?>')" class="btn btn-outline btn-sm btn-fw">📋 IP Kopyala</button>
      <?php if(!isLoggedIn()):?>
      <a href="<?=SITE_URL?>/kayit" class="btn btn-cim btn-sm btn-fw" style="margin-top:9px">⚡ Hemen Kaydol</a>
      <?php endif;?>
    </div>
  </div>
  <div style="border-top:1px solid var(--border);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <span style="font-size:.74rem;color:var(--text-3)">© <?=date('Y')?> <?=e(setting('site_name','MCsite.net'))?> — Tum haklari saklidir.</span>
    <span style="font-size:.72rem;color:var(--text-3)">Minecraft, Mojang Studios'un tescilli markasidir.</span>
  </div>
</footer>
<div class="toast" id="toast"><span id="toast-msg"></span></div>

<?php
$_nofab = defined('NO_CART_FAB');
if(!$_nofab):
?>
<style>
.g-cfab{
    position:fixed;bottom:28px;right:28px;z-index:700;
    background:linear-gradient(135deg,#f57c00,#ffb74d);
    color:#000;border:none;border-radius:50px;
    padding:13px 24px;font-size:.84rem;font-weight:700;
    cursor:pointer;
    box-shadow:0 6px 28px rgba(255,183,77,.5),0 0 0 1px rgba(255,183,77,.2);
    display:flex;align-items:center;gap:9px;
    transition:all .28s cubic-bezier(.22,1,.36,1);
    font-family:'Inter',sans-serif;
    text-decoration:none;
}
.g-cfab:hover{transform:translateY(-3px) scale(1.04);box-shadow:0 12px 40px rgba(255,183,77,.6)}
.g-cfab:active{transform:scale(.97)}
.g-cbadge{
    background:#000;color:#ffb74d;border-radius:50%;
    min-width:20px;height:20px;padding:0 4px;
    display:none;align-items:center;justify-content:center;
    font-size:.66rem;font-weight:800;
}
.g-cbadge.has-items{display:inline-flex}
</style>
<a href="<?=SITE_URL?>/magaza" class="g-cfab" id="g-cart-fab">
    🛒 Sepet
    <span class="g-cbadge" id="cart-badge"></span>
</a>
<script>
(function(){
    var k='mcs_c';
    try{
        var items=JSON.parse(localStorage.getItem(k)||'[]');
        var cnt=items.reduce(function(s,x){return s+x.qty;},0);
        var b=document.getElementById('cart-badge');
        if(b && cnt>0){ b.textContent=cnt; b.classList.add('has-items'); }
    }catch(e){}
})();
</script>
<?php endif;?>

<script src="<?=SITE_URL?>/assets/js/script.js"></script>
</body>
</html>
