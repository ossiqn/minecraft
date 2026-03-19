<?php
require_once __DIR__.'/includes/config.php';
$page_title='Iletisim — '.setting('site_name','MCsite.net');

$suc=$err='';
$vals=['name'=>'','email'=>'','topic'=>'Genel Soru','message'=>''];

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfCheck();
    $vals['name']   =trim($_POST['name']??'');
    $vals['email']  =trim($_POST['email']??'');
    $vals['topic']  =trim($_POST['topic']??'Genel Soru');
    $vals['message']=trim($_POST['message']??'');
    if(empty($vals['name'])||empty($vals['email'])||empty($vals['message'])){
        $err='Zorunlu alanlari doldurun.';
    } elseif(!filter_var($vals['email'],FILTER_VALIDATE_EMAIL)){
        $err='Gecerli bir e-posta adresi girin.';
    } elseif(strlen($vals['message'])<10){
        $err='Mesajiniz en az 10 karakter olmalidir.';
    } else {
        $suc='Mesajiniz alindi! En kisa surede size donecegiz.';
        $vals=array_fill_keys(array_keys($vals),'');
        $vals['topic']='Genel Soru';
    }
}

$discord = setting('discord_link');
$youtube = setting('youtube_link');
$twitter = setting('twitter_link');
$srv_ip  = setting('server_ip','play.mcsite.net');
$srv_ver = setting('server_version','1.20.4');

include __DIR__.'/includes/header.php';
?>
<style>
.con-hero{padding:110px 6% 52px;border-bottom:1px solid var(--border);position:relative;z-index:1}
.con-wrap{padding:52px 6%;display:grid;grid-template-columns:1.15fr 1fr;gap:40px;position:relative;z-index:1;align-items:start}
.con-form-wrap{}
.form-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r-l);padding:32px;backdrop-filter:blur(10px)}
.input-anim{transition:border-color .2s,box-shadow .2s,transform .15s}
.input-anim:focus{transform:translateY(-1px)}
.field-wrap{position:relative}
.field-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:.9rem;opacity:.4;pointer-events:none}
.fi-pad{padding-left:38px}
.char-count{font-size:.68rem;color:var(--text-3);text-align:right;margin-top:4px}
.submit-btn{
    width:100%;padding:14px;
    background:linear-gradient(135deg,var(--elmas),#0097a7);
    color:#000;font-weight:700;font-size:.9rem;
    border:none;border-radius:var(--r);cursor:pointer;
    font-family:'Inter',sans-serif;
    transition:all .22s;position:relative;overflow:hidden;
}
.submit-btn::after{content:'';position:absolute;inset:0;background:rgba(255,255,255,.15);transform:translateX(-100%);transition:transform .35s}
.submit-btn:hover::after{transform:translateX(0)}
.submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,188,212,.35)}
.submit-btn:active{transform:translateY(0)}
.con-right{display:flex;flex-direction:column;gap:16px}
.info-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r-l);padding:20px;backdrop-filter:blur(10px);transition:border-color .2s,transform .2s}
.info-card:hover{border-color:rgba(255,255,255,.12);transform:translateY(-2px)}
.info-card-top{display:flex;align-items:center;gap:14px}
.info-icon{
    width:46px;height:46px;border-radius:var(--r);
    display:flex;align-items:center;justify-content:center;
    font-size:1.3rem;flex-shrink:0;
}
.info-title{font-weight:600;font-size:.9rem;color:#fff;margin-bottom:2px}
.info-sub{font-size:.78rem;color:var(--text-2)}
.social-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.social-btn{
    display:flex;flex-direction:column;align-items:center;gap:6px;
    padding:14px 10px;border-radius:var(--r);
    background:rgba(15,23,42,.7);border:1px solid var(--border);
    text-decoration:none;transition:all .18s;text-align:center;
}
.social-btn:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.4)}
.social-btn-icon{font-size:1.6rem}
.social-btn-name{font-size:.68rem;font-weight:600;color:var(--text-2)}
.hours-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);font-size:.82rem}
.hours-row:last-child{border:none;padding-bottom:0}
.server-box{
    background:rgba(46,125,50,.07);border:1px solid rgba(46,125,50,.2);
    border-radius:var(--r);padding:16px;margin-top:4px;
}
.srv-ip-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.srv-ip{font-family:'Fira Code',monospace;font-size:.9rem;color:var(--cim-l);font-weight:600}
.topic-option{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:var(--r);border:1px solid var(--border);cursor:pointer;transition:all .15s;font-size:.82rem;color:var(--text-2)}
.topic-option:hover{border-color:rgba(255,255,255,.18);color:var(--text);background:rgba(255,255,255,.04)}
.topic-option.sel{border-color:var(--elmas);background:rgba(0,188,212,.08);color:var(--elmas-l)}
@media(max-width:960px){.con-wrap{grid-template-columns:1fr}}
@media(max-width:600px){.con-hero{padding:90px 4% 36px}.con-wrap{padding:36px 4%;gap:28px}.social-grid{grid-template-columns:1fr 1fr 1fr}}
</style>

<div class="con-hero">
    <span class="s-label">Destek</span>
    <h1 class="s-title">İLETİŞİM</h1>
    <p style="color:var(--text-2);font-size:.92rem;margin-top:8px;max-width:460px">Sorun, oneri ya da isbirligi icin bize ulasin. Ekibimiz en kisa surede size donecektir.</p>
</div>

<div class="con-wrap">
    <div class="con-form-wrap">
        <?php if($suc):?>
        <div style="background:rgba(46,125,50,.12);border:1px solid rgba(46,125,50,.3);color:#81c784;padding:14px 18px;border-radius:var(--r-l);margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:.85rem">
            <span style="font-size:1.3rem">✅</span><div><strong style="display:block;margin-bottom:2px">Mesajiniz Alindi!</strong><?=e($suc)?></div>
        </div>
        <?php endif;?>
        <?php if($err):?>
        <div style="background:rgba(229,57,53,.12);border:1px solid rgba(229,57,53,.3);color:var(--nether-l);padding:14px 18px;border-radius:var(--r-l);margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:.85rem">
            <span style="font-size:1.3rem">⚠️</span><?=e($err)?>
        </div>
        <?php endif;?>

        <div class="form-card">
            <div style="font-family:'Press Start 2P',monospace;font-size:.58rem;color:var(--text-3);margin-bottom:22px;letter-spacing:.08em">✉️ MESAJ GONDER</div>
            <form method="POST" id="conForm">
                <input type="hidden" name="csrf_token" value="<?=csrf()?>"/>
                <div class="f2">
                    <div class="fr">
                        <label>Adiniz <span class="req">*</span></label>
                        <div class="field-wrap">
                            <span class="field-icon">👤</span>
                            <input type="text" name="name" class="mc-input input-anim fi-pad" placeholder="Adiniz Soyadiniz" value="<?=e($vals['name'])?>" required/>
                        </div>
                    </div>
                    <div class="fr">
                        <label>E-posta <span class="req">*</span></label>
                        <div class="field-wrap">
                            <span class="field-icon">📧</span>
                            <input type="email" name="email" class="mc-input input-anim fi-pad" placeholder="ornek@mail.com" value="<?=e($vals['email'])?>" required/>
                        </div>
                    </div>
                </div>

                <div class="fr">
                    <label>Konu</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <?php
                        $topics=['Genel Soru'=>'❓','Teknik Sorun'=>'🔧','Siparis / Odeme'=>'🛒','Hile Bildirimi'=>'🚨','Isbirligi'=>'🤝','Diger'=>'📝'];
                        foreach($topics as $tp=>$ic):?>
                        <div class="topic-option <?=$vals['topic']===$tp?'sel':''?>" onclick="selTopic(this,'<?=e($tp)?>')" style="user-select:none">
                            <span><?=$ic?></span><span><?=e($tp)?></span>
                        </div>
                        <?php endforeach;?>
                    </div>
                    <input type="hidden" name="topic" id="topicInput" value="<?=e($vals['topic'])?>"/>
                </div>

                <div class="fr">
                    <label>Mesajiniz <span class="req">*</span></label>
                    <textarea name="message" class="mc-input input-anim" id="msgTa" style="min-height:130px;resize:vertical" placeholder="Mesajinizi detayli sekilde yazin..." maxlength="1000" oninput="document.getElementById('charCnt').textContent=this.value.length+'/1000'" required><?=e($vals['message'])?></textarea>
                    <div class="char-count" id="charCnt"><?=strlen($vals['message'])?>/1000</div>
                </div>

                <?php if(isLoggedIn()):?>
                <div style="background:rgba(0,188,212,.06);border:1px solid rgba(0,188,212,.15);border-radius:var(--r);padding:11px 14px;margin-bottom:16px;font-size:.78rem;color:var(--text-2);display:flex;align-items:center;gap:9px">
                    <span>✅</span>
                    Giris yapilmis hesap: <strong style="color:var(--elmas)"><?=e($_SESSION['uname']??'')?></strong>
                </div>
                <?php endif;?>

                <button type="submit" class="submit-btn" id="submitBtn">
                    ⚡ Mesaj Gonder
                </button>
            </form>
        </div>
    </div>

    <div class="con-right">
        <div class="info-card">
            <div style="font-family:'Press Start 2P',monospace;font-size:.55rem;color:var(--text-3);margin-bottom:16px;letter-spacing:.08em">⚡ HIZLI ERİŞİM</div>
            <div class="social-grid">
                <?php if($discord):?>
                <a href="<?=e($discord)?>" target="_blank" class="social-btn" style="border-color:rgba(114,137,218,.2)">
                    <span class="social-btn-icon">💬</span>
                    <span class="social-btn-name" style="color:#7289da">Discord</span>
                </a>
                <?php endif;?>
                <?php if($youtube):?>
                <a href="<?=e($youtube)?>" target="_blank" class="social-btn" style="border-color:rgba(255,0,0,.15)">
                    <span class="social-btn-icon">▶️</span>
                    <span class="social-btn-name" style="color:#ff4444">YouTube</span>
                </a>
                <?php endif;?>
                <?php if($twitter):?>
                <a href="<?=e($twitter)?>" target="_blank" class="social-btn" style="border-color:rgba(29,161,242,.15)">
                    <span class="social-btn-icon">🐦</span>
                    <span class="social-btn-name" style="color:#1da1f2">Twitter</span>
                </a>
                <?php endif;?>
                <?php if(!$discord&&!$youtube&&!$twitter):?>
                <div style="grid-column:1/-1;text-align:center;color:var(--text-3);font-size:.8rem;padding:16px">Sosyal medya linkleri ayarlardan eklenebilir.</div>
                <?php endif;?>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-top">
                <div class="info-icon" style="background:rgba(0,188,212,.1);border:1px solid rgba(0,188,212,.2)">📧</div>
                <div>
                    <div class="info-title">E-posta</div>
                    <div class="info-sub">destek@<?=strtolower(str_replace(' ','',$_SERVER['HTTP_HOST']??'mcsite.net'))?></div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <div style="font-family:'Press Start 2P',monospace;font-size:.55rem;color:var(--altin);margin-bottom:14px;letter-spacing:.08em">🕐 DESTEK SAATLERİ</div>
            <?php
            $hours=['Pazartesi – Cuma'=>['10:00','22:00',true],'Cumartesi'=>['12:00','22:00',true],'Pazar'=>['14:00','20:00',false]];
            foreach($hours as $g=>[$s,$e,$actv]):
                $now=date('H:i');$isNow=($now>=$s&&$now<=$e);
            ?>
            <div class="hours-row">
                <span style="color:var(--text-2)"><?=$g?></span>
                <div style="display:flex;align-items:center;gap:8px">
                    <strong style="color:var(--cim-l);font-family:'Fira Code',monospace;font-size:.8rem"><?=$s?> – <?=$e?></strong>
                    <?php if($isNow&&$actv):?><span style="width:6px;height:6px;background:var(--cim-l);border-radius:50%;display:inline-block;box-shadow:0 0 6px var(--cim-l)"></span><?php endif;?>
                </div>
            </div>
            <?php endforeach;?>
        </div>

        <div class="info-card">
            <div style="font-family:'Press Start 2P',monospace;font-size:.55rem;color:var(--cim-l);margin-bottom:14px;letter-spacing:.08em">🎮 SUNUCUYA KATIL</div>
            <div class="server-box">
                <div class="srv-ip-row">
                    <div>
                        <div style="font-size:.62rem;color:var(--text-3);margin-bottom:3px;letter-spacing:.06em">SUNUCU IP</div>
                        <div class="srv-ip"><?=e($srv_ip)?></div>
                    </div>
                    <button onclick="copyIP('<?=e($srv_ip)?>')" class="btn btn-cim btn-sm">Kopyala</button>
                </div>
                <div style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap">
                    <div style="font-size:.75rem;color:var(--text-3)">Versiyon: <strong style="color:var(--text-2)"><?=e($srv_ver)?></strong></div>
                    <div style="display:flex;align-items:center;gap:5px;font-size:.75rem;color:var(--text-3)">
                        <span class="nav-dot" style="width:6px;height:6px"></span>
                        <strong style="color:var(--cim-l)"><?php try{echo db()->query('SELECT online_players FROM server_stats LIMIT 1')->fetchColumn()?:'0';}catch(Throwable){echo '0';} ?> Online</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card" style="padding:0;overflow:hidden">
            <div style="padding:16px 20px;font-family:'Press Start 2P',monospace;font-size:.55rem;color:var(--text-3);border-bottom:1px solid var(--border);letter-spacing:.08em">📍 BIZI BULUN</div>
            <div style="background:linear-gradient(135deg,var(--bg3),var(--obsidyen));height:180px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden">
                <div style="text-align:center;position:relative;z-index:1">
                    <div style="font-size:3rem;margin-bottom:8px">🌐</div>
                    <div style="font-family:'Press Start 2P',monospace;font-size:.6rem;color:var(--cim-l)"><?=e($srv_ip)?></div>
                    <div style="font-size:.72rem;color:var(--text-3);margin-top:4px">Turkiye Sunucusu</div>
                </div>
                <div style="position:absolute;inset:0;background-image:radial-gradient(circle at 1px 1px,rgba(46,125,50,.08) 1px,transparent 0);background-size:24px 24px"></div>
            </div>
        </div>
    </div>
</div>

<script>
function selTopic(el,val){
    document.querySelectorAll('.topic-option').forEach(e=>e.classList.remove('sel'));
    el.classList.add('sel');
    document.getElementById('topicInput').value=val;
}
document.getElementById('conForm').addEventListener('submit',function(){
    const btn=document.getElementById('submitBtn');
    btn.textContent='Gonderiliyor...';
    btn.style.opacity='.8';
    btn.disabled=true;
});
</script>
<?php include __DIR__.'/includes/footer.php';?>
