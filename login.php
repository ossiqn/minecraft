<?php
require_once __DIR__.'/includes/config.php';
if(isLoggedIn()) redirect(SITE_URL.'/');
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfCheck();
    $u=trim($_POST['username']??'');
    $p=$_POST['password']??'';
    $rem=!empty($_POST['remember']);
    if(!$u||!$p){$err='Tum alanlari doldurun.';}
    else{
        $r=doLogin($u,$p,$rem);
        if($r['success']){$h=$_SESSION['after']??SITE_URL.'/';unset($_SESSION['after']);redirect($h);}
        else $err=$r['msg'];
    }
}
$page_title='Giris Yap';
include __DIR__.'/includes/header.php';
?>
<section style="min-height:calc(100vh - 62px);display:flex;align-items:center;justify-content:center;padding:60px 20px">
  <div style="width:100%;max-width:420px">
    <div style="text-align:center;margin-bottom:32px">
      <div style="font-size:3rem;margin-bottom:10px">🏠</div>
      <h1 style="font-family:'Press Start 2P',monospace;font-size:.82rem;color:#fff;margin-bottom:6px">GIRIS YAP</h1>
      <p style="color:var(--text-2);font-size:.84rem">Hesabina gir, macerana devam et.</p>
    </div>
    <?php if($err):?>
    <div style="background:rgba(229,57,53,.15);border:1px solid rgba(229,57,53,.3);color:var(--nether-l);padding:12px 16px;border-radius:var(--r);margin-bottom:18px;font-size:.84rem">⚠️ <?=e($err)?></div>
    <?php endif;?>
    <div class="card" style="padding:28px">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
        <div class="fr"><label>Kullanici Adi veya E-posta</label><input type="text" name="username" class="mc-input" placeholder="Kullanici adiniz..." autocomplete="username" required/></div>
        <div class="fr"><label>Sifre</label>
          <div style="position:relative">
            <input type="password" name="password" id="pw" class="mc-input" placeholder="••••••••" autocomplete="current-password" required/>
            <button type="button" onclick="var i=document.getElementById('pw');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-3);font-size:.85rem">👁</button>
          </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
          <label class="fcheck"><input type="checkbox" name="remember"/> Beni hatirla</label>
        </div>
        <button type="submit" class="btn btn-cim" style="width:100%;padding:12px">Giris Yap ⚡</button>
      </form>
      <div style="text-align:center;margin-top:18px;font-size:.82rem;color:var(--text-2)">Hesabin yok mu? <a href="<?=SITE_URL?>/kayit" style="color:var(--cim-l)">Kayit Ol →</a></div>
    </div>
  </div>
</section>
<?php include __DIR__.'/includes/footer.php';?>
