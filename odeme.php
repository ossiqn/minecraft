<?php
require_once __DIR__.'/includes/config.php';
requireLogin();
define('NO_CART_FAB', true);
$page_title = 'Odeme — '.setting('site_name','MCsite.net');
include __DIR__.'/includes/header.php';
?>
<style>
.odm-wrap{max-width:960px;margin:0 auto;padding:100px 5% 60px;display:grid;grid-template-columns:1fr 380px;gap:28px;align-items:start;position:relative;z-index:1}
.odm-left{}
.odm-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r-l);padding:28px;margin-bottom:18px}
.odm-sec-title{font-family:'Press Start 2P',monospace;font-size:.56rem;color:#fff;margin-bottom:22px;letter-spacing:.05em;display:flex;align-items:center;gap:9px}
.odm-sec-step{width:24px;height:24px;border-radius:50%;background:var(--cim);color:#fff;font-family:'Inter',sans-serif;font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.method-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.method-opt{
    border:2px solid var(--border-m);border-radius:var(--r);padding:16px 12px;
    text-align:center;cursor:pointer;transition:all .24s var(--ease-spring);
    background:transparent;
}
.method-opt:hover{border-color:rgba(46,125,50,.4);background:rgba(46,125,50,.06)}
.method-opt.sel{border-color:var(--cim);background:rgba(46,125,50,.1);box-shadow:0 0 20px rgba(46,125,50,.2)}
.method-opt input{display:none}
.method-ico{font-size:1.8rem;display:block;margin-bottom:7px}
.method-label{font-size:.76rem;font-weight:600;color:var(--text)}
.method-sub{font-size:.66rem;color:var(--text-3);margin-top:2px}
.odm-summary{background:var(--card);border:1px solid var(--border);border-radius:var(--r-l);padding:24px;position:sticky;top:82px}
.sum-title{font-family:'Press Start 2P',monospace;font-size:.54rem;color:#fff;margin-bottom:18px}
.sum-item{display:flex;align-items:center;gap:11px;padding:11px 0;border-bottom:1px solid var(--border)}
.sum-item:last-of-type{border:none}
.sum-ico{width:36px;height:36px;background:rgba(255,183,77,.09);border:1px solid rgba(255,183,77,.14);border-radius:var(--r);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.sum-name{font-size:.8rem;font-weight:600;color:#fff;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-bottom:1px}
.sum-qty{font-size:.68rem;color:var(--text-3)}
.sum-price{margin-left:auto;font-family:'Fira Code',monospace;font-size:.82rem;color:var(--altin);white-space:nowrap;flex-shrink:0}
.sum-divider{border:none;border-top:1px solid var(--border);margin:14px 0}
.sum-total-row{display:flex;justify-content:space-between;align-items:center;padding:4px 0}
.empty-cart-msg{grid-column:1/-1;text-align:center;padding:80px 20px}
@media(max-width:860px){.odm-wrap{grid-template-columns:1fr}.odm-summary{position:static}}
@media(max-width:560px){.method-grid{grid-template-columns:1fr 1fr}.odm-wrap{padding:90px 4% 48px}}
</style>

<div class="odm-wrap" id="odm-wrap">
  <div class="odm-left">
    <div class="odm-card aos">
      <div class="odm-sec-title"><span class="odm-sec-step">1</span>Kullanici Bilgileri</div>
      <div style="display:flex;align-items:center;gap:14px;padding:14px;background:rgba(46,125,50,.07);border:1px solid rgba(46,125,50,.16);border-radius:var(--r)">
        <img src="https://crafatar.com/avatars/<?=e($_SESSION['uname']??'Steve')?>?size=42&overlay" style="width:42px;height:42px;border-radius:6px;image-rendering:pixelated" onerror="this.src='https://crafatar.com/avatars/Steve?size=42'"/>
        <div>
          <div style="font-weight:600;font-size:.9rem"><?=e($_SESSION['uname']??'')?></div>
          <div style="font-size:.74rem;color:var(--text-2);margin-top:2px">Giris yapilmis hesap · Urunler bu hesaba teslim edilecek</div>
        </div>
        <span class="badge bg-g" style="margin-left:auto">✓ Dogrulandi</span>
      </div>
    </div>

    <div class="odm-card aos" data-d="60">
      <div class="odm-sec-title"><span class="odm-sec-step">2</span>Odeme Yontemi</div>
      <div class="method-grid" id="method-grid">
        <label class="method-opt sel" onclick="selMethod('kredi','Kredi/Banka Karti')">
          <input type="radio" name="method" value="kredi" checked/>
          <span class="method-ico">💳</span>
          <div class="method-label">Kredi Karti</div>
          <div class="method-sub">Visa / Mastercard</div>
        </label>
        <label class="method-opt" onclick="selMethod('havale','Havale/EFT')">
          <input type="radio" name="method" value="havale"/>
          <span class="method-ico">🏦</span>
          <div class="method-label">Havale / EFT</div>
          <div class="method-sub">Aninda onay</div>
        </label>
        <label class="method-opt" onclick="selMethod('bakiye','Bakiye')">
          <input type="radio" name="method" value="bakiye"/>
          <span class="method-ico">💰</span>
          <div class="method-label">Site Bakiyesi</div>
          <div class="method-sub" id="bakiye-sub">Bakiye yukleniyor...</div>
        </label>
      </div>

      <div id="method-detail" style="margin-top:20px">
        <div id="md-kredi">
          <div style="background:rgba(255,255,255,.03);border:1px solid var(--border-m);border-radius:var(--r);padding:20px">
            <div class="fr"><label>Kart Uzerindeki Ad</label><input type="text" class="mc-input" id="card-name" placeholder="AD SOYAD" style="text-transform:uppercase"/></div>
            <div class="fr"><label>Kart Numarasi</label>
              <div style="position:relative">
                <input type="text" class="mc-input" id="card-num" placeholder="0000  0000  0000  0000" maxlength="19" oninput="fmtCard(this)"/>
                <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:1.2rem;opacity:.5">💳</span>
              </div>
            </div>
            <div class="f2">
              <div class="fr"><label>Son Kullanma</label><input type="text" class="mc-input" id="card-exp" placeholder="AA/YY" maxlength="5" oninput="fmtExp(this)"/></div>
              <div class="fr"><label>CVV</label><input type="password" class="mc-input" id="card-cvv" placeholder="•••" maxlength="4"/></div>
            </div>
            <div style="display:flex;align-items:center;gap:7px;font-size:.72rem;color:var(--text-3);margin-top:4px">
              <span>🔒</span>256-bit SSL ile korunuyor · Kart bilgileriniz saklanmaz
            </div>
          </div>
        </div>
        <div id="md-havale" style="display:none">
          <div style="background:rgba(0,188,212,.05);border:1px solid rgba(0,188,212,.15);border-radius:var(--r);padding:20px">
            <div style="font-family:'Press Start 2P',monospace;font-size:.52rem;color:var(--elmas);margin-bottom:14px">HAVALE BILGILERI</div>
            <div style="display:flex;flex-direction:column;gap:10px">
              <?php foreach(['Banka Adi'=>'Ziraat Bankasi','IBAN'=>'TR00 0000 0000 0000 0000 0000 00','Hesap Sahibi'=>setting('site_name','MCsite.net'),'Aciklama'=>'SiparisID-'.rand(10000,99999)] as $k=>$v):?>
              <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid rgba(0,188,212,.1)">
                <span style="font-size:.76rem;color:var(--text-2)"><?=$k?></span>
                <span style="font-family:'Fira Code',monospace;font-size:.78rem;color:#fff"><?=e($v)?></span>
              </div>
              <?php endforeach;?>
            </div>
            <div style="margin-top:14px;font-size:.76rem;color:var(--text-2);line-height:1.7">
              Havaleyi yaptiktan sonra dekontunuzu <a href="<?=SITE_URL?>/iletisim" style="color:var(--elmas)">iletisim sayfasindan</a> gonderin.
            </div>
          </div>
        </div>
        <div id="md-bakiye" style="display:none">
          <div style="background:rgba(46,125,50,.06);border:1px solid rgba(46,125,50,.15);border-radius:var(--r);padding:20px;text-align:center">
            <div style="font-size:2rem;margin-bottom:10px">💰</div>
            <div style="font-family:'Fira Code',monospace;font-size:1.2rem;font-weight:700;color:var(--cim-l)" id="bakiye-display">...</div>
            <div style="font-size:.74rem;color:var(--text-2);margin-top:6px">Mevcut bakiyeniz</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div>
    <div class="odm-summary aos" data-d="40">
      <div class="sum-title">🛒 SİPARİŞ ÖZETİ</div>
      <div id="sum-items">
        <div style="text-align:center;color:var(--text-3);padding:24px;font-size:.8rem">Sepet yukleniyor...</div>
      </div>
      <hr class="sum-divider"/>
      <div class="sum-total-row"><span style="font-size:.8rem;color:var(--text-2)">Ara Toplam</span><span id="sum-subtotal" style="font-family:'Fira Code',monospace;font-size:.9rem;color:var(--text)">—</span></div>
      <div class="sum-total-row"><span style="font-size:.8rem;color:var(--text-2)">KDV (%0)</span><span style="font-family:'Fira Code',monospace;font-size:.9rem;color:var(--text)">0,00 ₺</span></div>
      <div style="border-top:2px solid rgba(46,125,50,.25);margin:14px 0"></div>
      <div class="sum-total-row">
        <span style="font-weight:700;color:#fff">TOPLAM</span>
        <span id="sum-total" style="font-family:'Fira Code',monospace;font-size:1.2rem;font-weight:700;color:var(--altin)">—</span>
      </div>
      <button onclick="doCheckout()" class="btn btn-cim btn-fw btn-lg" style="margin-top:18px;font-size:.88rem" id="pay-btn">
        🔒 Odemeyi Tamamla
      </button>
      <div style="display:flex;align-items:center;justify-content:center;gap:6px;margin-top:12px;font-size:.7rem;color:var(--text-3)">
        <span>🔒</span> Guvenli & sifrelenmis baglanti
      </div>
    </div>
    <div style="margin-top:14px;font-size:.72rem;color:var(--text-3);line-height:1.75;text-align:center">
      Odeme yaparak <a href="#" style="color:var(--elmas)">kullanim kosullarini</a> kabul etmis olursunuz. Dijital urunlerde iade yapilmamaktadir.
    </div>
  </div>
</div>

<div class="overlay" id="success-modal" style="display:none">
  <div class="modal" style="max-width:420px;text-align:center">
    <div class="mbd" style="padding:36px 28px">
      <div style="font-size:4.5rem;margin-bottom:18px">🎉</div>
      <h3 style="font-family:'Press Start 2P',monospace;font-size:.65rem;color:var(--cim-l);margin-bottom:14px">SIPARIS ALINDI!</h3>
      <p style="font-size:.86rem;color:var(--text-2);line-height:1.8;margin-bottom:24px">Siparisini aldik! Urunler hesabina tanimlanacak. Tesekkurler!</p>
      <a href="<?=SITE_URL?>/profil" class="btn btn-cim btn-fw">Profilime Git</a>
      <a href="<?=SITE_URL?>/magaza" class="btn btn-outline btn-fw btn-sm" style="margin-top:8px">Alismaya Devam Et</a>
    </div>
  </div>
</div>

<div class="toast" id="toast"><span id="toast-msg"></span></div>
<script src="<?=SITE_URL?>/assets/js/script.js"></script>
<script>
const _SURL = <?=json_encode(SITE_URL, JSON_HEX_TAG)?>;
let _selMethod = 'kredi';

// CART OBJESİ EKLENDİ (magaza.php'den okuması için gerekli)
const Cart = {
    get: () => JSON.parse(localStorage.getItem('cart') || '[]'),
    save: (c) => localStorage.setItem('cart', JSON.stringify(c)),
    clear: () => localStorage.removeItem('cart'),
    total: () => Cart.get().reduce((a, b) => a + (b.price * b.qty), 0)
};

function selMethod(val, label){
    _selMethod = val;
    document.querySelectorAll('.method-opt').forEach(el=>{
        el.classList.toggle('sel', el.querySelector('input')?.value===val);
    });
    ['kredi','havale','bakiye'].forEach(m=>{
        const el = document.getElementById('md-'+m);
        if(el) el.style.display = m===val ? '' : 'none';
    });
}

function fmtCard(el){
    let v = el.value.replace(/\D/g,'').slice(0,16);
    el.value = v.replace(/(\d{4})/g,'$1  ').trim();
}
function fmtExp(el){
    let v = el.value.replace(/\D/g,'');
    if(v.length>=2) v = v.slice(0,2)+'/'+v.slice(2,4);
    el.value = v;
}

function renderSummary(){
    const items = Cart.get();
    const si = document.getElementById('sum-items');
    const st = document.getElementById('sum-subtotal');
    const tt = document.getElementById('sum-total');
    if(!si) return;
    if(!items.length){
        si.innerHTML = '<div style="text-align:center;color:var(--text-3);padding:24px;font-size:.8rem">Sepet bos</div>';
        if(st) st.textContent = '0,00 ₺';
        if(tt) tt.textContent = '0,00 ₺';
        return;
    }
    si.innerHTML = items.map(it=>`
        <div class="sum-item">
            <div class="sum-ico">💎</div>
            <div style="flex:1;min-width:0">
                <div class="sum-name">${it.name}</div>
                <div class="sum-qty">x${it.qty}</div>
            </div>
            <span class="sum-price">${(it.price*it.qty).toFixed(2).replace('.',',')} ₺</span>
        </div>`).join('');
    const total = Cart.total();
    const fmt   = n => n.toFixed(2).replace('.',',') + ' ₺';
    if(st) st.textContent = fmt(total);
    if(tt) tt.textContent = fmt(total);
}

function loadBakiye(){
    const el = document.getElementById('bakiye-display');
    const sub = document.getElementById('bakiye-sub');
    if(!el) return;
    fetch(_SURL+'/profil?ajax=balance')
        .then(r=>r.json())
        .then(d=>{
            const b = parseFloat(d.balance||0).toFixed(2).replace('.',',');
            el.textContent = b + ' ₺';
            if(sub) sub.textContent = b + ' ₺ bakiye';
        })
        .catch(()=>{ el.textContent = 'Yuklenemedi'; });
}

function doCheckout(){
    const items = Cart.get();
    if(!items.length){ toast('Sepetiniz bos!','warn'); return; }
    if(_selMethod==='kredi'){
        const num = document.getElementById('card-num')?.value.replace(/\s/g,'') || '';
        const exp = document.getElementById('card-exp')?.value || '';
        const cvv = document.getElementById('card-cvv')?.value || '';
        const nm  = document.getElementById('card-name')?.value.trim() || '';
        if(!nm){ toast('Kart sahibi adini girin.','warn'); return; }
        if(num.length < 16){ toast('Gecerli kart numarasi girin.','warn'); return; }
        if(!/^\d{2}\/\d{2}$/.test(exp)){ toast('Gecerli son kullanma tarihi girin.','warn'); return; }
        if(cvv.length < 3){ toast('CVV kodunu girin.','warn'); return; }
    }
    const btn = document.getElementById('pay-btn');
    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;animation:spin .8s linear infinite">⏳</span>&nbsp; Isleniyor...';
    setTimeout(()=>{
        Cart.clear();
        renderSummary();
        openModal('success-modal');
        btn.disabled = false;
        btn.innerHTML = '🔒 Odemeyi Tamamla';
    }, 1800);
}

document.addEventListener('DOMContentLoaded', ()=>{
    renderSummary();
    loadBakiye();
    const items = Cart.get();
    if(!items.length){
        document.getElementById('odm-wrap').innerHTML = `
            <div class="empty-cart-msg">
                <div style="font-size:5rem;margin-bottom:20px;opacity:.28">🛒</div>
                <div style="font-family:'Press Start 2P',monospace;font-size:.68rem;color:var(--text-3);margin-bottom:14px">SEPET BOS</div>
                <p style="color:var(--text-2);font-size:.86rem;margin-bottom:24px">Odeme yapabilmek icin sepetinize urun ekleyin.</p>
                <a href="${_SURL}/magaza" class="btn btn-cim btn-lg">Magazaya Git →</a>
            </div>`;
    }
});
</script>
<?php include __DIR__.'/includes/footer.php';?>