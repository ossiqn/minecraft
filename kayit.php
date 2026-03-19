<?php
require_once __DIR__.'/includes/config.php';
if(isLoggedIn()) redirect(SITE_URL.'/');
$err=$suc='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfCheck();
    $un=trim($_POST['username']??'');
    $em=trim($_POST['email']??'');
    $mc=trim($_POST['minecraft_username']??'');
    $pw=$_POST['password']??'';
    $pw2=$_POST['password2']??'';
    if(!$un||!$em||!$pw) $err='Zorunlu alanlari doldurun.';
    elseif(strlen($un)<3||strlen($un)>20) $err='Kullanici adi 3-20 karakter olmali.';
    elseif(!filter_var($em,FILTER_VALIDATE_EMAIL)) $err='Gecerli bir e-posta girin.';
    elseif(strlen($pw)<6) $err='Sifre en az 6 karakter olmali.';
    elseif($pw!==$pw2) $err='Sifreler eslesmiyor.';
    elseif(!preg_match('/^[a-zA-Z0-9_]+$/',$un)) $err='Kullanici adi sadece harf, rakam ve _ icermelidir.';
    else{
        $s=db()->prepare('SELECT id FROM users WHERE username=? OR email=?');
        $s->execute([$un,$em]);
        if($s->fetchColumn()) $err='Bu kullanici adi veya e-posta zaten kullaniliyor.';
        else{
            $hash=password_hash($pw,PASSWORD_BCRYPT,['cost'=>12]);
            db()->prepare('INSERT INTO users (username,email,password,minecraft_username) VALUES (?,?,?,?)')->execute([$un,$em,$hash,$mc?:null]);
            $uid=db()->lastInsertId();
            db()->prepare('INSERT INTO player_stats (user_id) VALUES (?)')->execute([$uid]);
            $suc='Kayit basarili! Giris yapabilirsiniz.';
        }
    }
}
$page_title='Kayit Ol';
include __DIR__.'/includes/header.php';
?>
<section style="min-height:calc(100vh - 62px);display:flex;align-items:center;justify-content:center;padding:60px 20px">
  <div style="width:100%;max-width:480px">
    <div style="text-align:center;margin-bottom:32px">
      <div style="font-size:3rem;margin-bottom:10px">⚡</div>
      <h1 style="font-family:'Press Start 2P',monospace;font-size:.82rem;color:#fff;margin-bottom:6px">KAYIT OL</h1>
      <p style="color:var(--text-2);font-size:.84rem">Ucretsiz hesap olustur, hemen oynamaya basla!</p>
    </div>
    <?php if($err):?><div style="background:rgba(229,57,53,.15);border:1px solid rgba(229,57,53,.3);color:var(--nether-l);padding:12px 16px;border-radius:var(--r);margin-bottom:18px;font-size:.84rem">⚠️ <?=e($err)?></div><?php endif;?>
    <?php if($suc):?><div style="background:rgba(46,125,50,.15);border:1px solid rgba(46,125,50,.3);color:#81c784;padding:12px 16px;border-radius:var(--r);margin-bottom:18px;font-size:.84rem">✅ <?=e($suc)?> <a href="<?=SITE_URL?>/login" style="color:var(--cim-l)">Giris Yap →</a></div><?php endif;?>
    <div class="card" style="padding:28px">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
        <div class="f2">
          <div class="fr"><label>Kullanici Adi <span class="req">*</span></label><input type="text" name="username" class="mc-input" placeholder="OyuncuAdi" pattern="[a-zA-Z0-9_]+" maxlength="20" required/></div>
          <div class="fr"><label>E-posta <span class="req">*</span></label><input type="email" name="email" class="mc-input" placeholder="ornek@mail.com" required/></div>
        </div>
        <div class="fr"><label>Minecraft Kullanici Adi</label><input type="text" name="minecraft_username" class="mc-input" placeholder="Minecraft nickiniz (opsiyonel)"/></div>
        <div class="f2">
          <div class="fr"><label>Sifre <span class="req">*</span></label><input type="password" name="password" class="mc-input" placeholder="Min 6 karakter" minlength="6" required/></div>
          <div class="fr"><label>Sifre Tekrar <span class="req">*</span></label><input type="password" name="password2" class="mc-input" placeholder="Tekrar girin" required/></div>
        </div>
        <div style="background:rgba(46,125,50,.07);border:1px solid rgba(46,125,50,.18);border-radius:var(--r);padding:12px;margin-bottom:18px;font-size:.78rem;color:var(--text-2)">
          🎁 Kayit olunca: <strong style="color:var(--altin)">Starter Pack</strong> + 1000 coin hediye!
        </div>
        <button type="submit" class="btn btn-cim" style="width:100%;padding:12px">Hesap Olustur ⚡</button>
      </form>
      <div style="text-align:center;margin-top:18px;font-size:.82rem;color:var(--text-2)">Hesabin var mi? <a href="<?=SITE_URL?>/login" style="color:var(--cim-l)">Giris Yap →</a></div>
    </div>
  </div>
</section>
<?php include __DIR__.'/includes/footer.php';?>
