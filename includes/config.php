<?php
define('DB_HOST',    'localhost');
define('DB_NAME',    'mcsite');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

$_proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host  = preg_replace('/[^a-zA-Z0-9\.\-\:]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
define('SITE_URL',    $_proto . '://' . $_host);
define('BASE_PATH',   realpath(__DIR__ . '/..'));
define('UPLOADS_DIR', BASE_PATH . '/assets/uploads/');
define('UPLOADS_URL', SITE_URL . '/assets/uploads/');
define('SESSION_LIFETIME',   3600 * 24 * 7);
define('SESSION_NAME',       'mcs_sess');
define('MAX_ATTEMPTS',       5);
define('LOCKOUT_SEC',        900);

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name(SESSION_NAME);
    session_start();
}

function db(): PDO {
    static $p = null;
    if ($p !== null) return $p;
    try {
        $p = new PDO(
            'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET,
            DB_USER, DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        die('<div style="font-family:monospace;padding:30px;background:#0f172a;color:#ef4444;border:2px solid #ef444455;margin:40px auto;max-width:700px;border-radius:8px">
            <h2 style="margin-bottom:10px">Veritabani Baglanti Hatasi</h2>
            <p style="margin-bottom:8px"><b>Hata:</b> '.htmlspecialchars($e->getMessage()).'</p>
            <p style="color:#64748b">includes/config.php icinde DB_USER ve DB_PASS satirlarini guncelle.</p>
        </div>');
    }
    return $p;
}

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES|ENT_HTML5, 'UTF-8'); }
function eJs(string $s): string { return json_encode($s, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT); }
function redirect(string $u): never { header('Location: '.$u, true, 302); exit; }
function isLoggedIn(): bool { return !empty($_SESSION['uid']) && is_int($_SESSION['uid']); }
function isAdmin(): bool    { return isLoggedIn() && ($_SESSION['urank'] ?? '') === 'admin'; }
function isMod(): bool      { return isLoggedIn() && in_array($_SESSION['urank'] ?? '', ['admin','moderator'], true); }
function requireLogin(): void  { if (!isLoggedIn()) { $_SESSION['after'] = substr($_SERVER['REQUEST_URI'] ?? '/', 0, 200); redirect(SITE_URL.'/login'); } }
function requireAdmin(): void  { if (!isAdmin()) redirect(SITE_URL.'/'); }
function requireMod(): void    { if (!isMod())   redirect(SITE_URL.'/'); }

function setting(string $k, string $d = ''): string {
    static $c = [];
    $k = preg_replace('/[^a-z_]/', '', $k);
    if (!isset($c[$k])) {
        try {
            $s = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
            $s->execute([$k]);
            $c[$k] = (string)($s->fetchColumn() ?: $d);
        } catch (Throwable) { return $d; }
    }
    return $c[$k];
}

function csrf(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrfCheck(): void {
    $t = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals($_SESSION['csrf_token'] ?? '', $t)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json'); die('{"ok":false,"msg":"Gecersiz istek."}');
        }
        http_response_code(403); die('Gecersiz istek.');
    }
}

function rateLimit(string $key, int $max, int $window): bool {
    $k = 'rl_'.md5($key);
    $now = time();
    if (!isset($_SESSION[$k])) $_SESSION[$k] = ['h'=>0,'r'=>$now+$window];
    if ($now > $_SESSION[$k]['r']) $_SESSION[$k] = ['h'=>0,'r'=>$now+$window];
    $_SESSION[$k]['h']++;
    return $_SESSION[$k]['h'] <= $max;
}

function sanitizeInt(mixed $v, int $min = 0, int $max = PHP_INT_MAX): int {
    return max($min, min($max, (int)filter_var($v, FILTER_SANITIZE_NUMBER_INT)));
}
function sanitizeStr(mixed $v, int $maxLen = 255): string {
    return mb_substr(strip_tags(trim((string)($v ?? ''))), 0, $maxLen);
}

function timeAgo(string $dt): string {
    $d = time() - strtotime($dt);
    if ($d < 60)    return $d.'s';
    if ($d < 3600)  return floor($d/60).'dk';
    if ($d < 86400) return floor($d/3600).'sa';
    return floor($d/86400).'g';
}
function rankBadge(string $r): string {
    $m = ['admin'=>['ADMIN','#ef4444'],'moderator'=>['MOD','#a855f7'],'uye'=>['UYE','#22c55e'],'misafir'=>['MISAFIR','#6b7280']];
    [$l,$c] = $m[$r] ?? ['?','#6b7280'];
    return "<span style='background:{$c}20;color:{$c};border:1px solid {$c}44;padding:2px 8px;border-radius:4px;font-size:.62rem;font-weight:700;letter-spacing:.06em'>".e($l)."</span>";
}
function formatMoney(float $n): string { return number_format($n, 2, ',', '.').' ₺'; }
function slugify(string $s): string {
    $t = ['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç',' '];
    $e = ['i','g','u','s','o','c','i','g','u','s','o','c','-'];
    $s = strtolower(str_replace($t, $e, $s));
    $s = preg_replace('/[^a-z0-9\-]/', '', $s);
    return trim(preg_replace('/-+/', '-', $s), '-');
}

function doLogin(string $user, string $pass, bool $rem = false): array {
    if (!rateLimit('login_'.($_SERVER['REMOTE_ADDR']??''), 10, 300)) {
        return ['success'=>false,'msg'=>'Cok fazla deneme. 5 dakika bekleyin.'];
    }
    $user = sanitizeStr($user, 150);
    if (empty($user) || empty($pass)) return ['success'=>false,'msg'=>'Alanlar bos birakilamaz.'];
    $s = db()->prepare('SELECT id,username,email,password,rank,avatar,is_active FROM users WHERE (username=? OR email=?) LIMIT 1');
    $s->execute([$user, $user]);
    $u = $s->fetch();
    if (!$u || !$u['is_active']) {
        password_verify($pass, '$2y$12$dummyhashtopreventtimingattackxxxxxxxxxxxxxxxxxxxxxxxxx');
        return ['success'=>false,'msg'=>'Kullanici adi veya sifre hatali.'];
    }
    if (!password_verify($pass, $u['password'])) {
        return ['success'=>false,'msg'=>'Kullanici adi veya sifre hatali.'];
    }
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['uid']    = (int)$u['id'];
    $_SESSION['uname']  = $u['username'];
    $_SESSION['urank']  = $u['rank'];
    $_SESSION['uavatar']= $u['avatar'];
    $_SESSION['ua']     = md5($_SERVER['HTTP_USER_AGENT'] ?? '');
    db()->prepare('UPDATE users SET last_login=NOW() WHERE id=?')->execute([$u['id']]);
    if ($rem) {
        $tok = bin2hex(random_bytes(32));
        $hash = hash('sha256', $tok);
        db()->prepare('UPDATE users SET remember_token=? WHERE id=?')->execute([$hash, $u['id']]);
        setcookie('rm_token', $tok, time()+SESSION_LIFETIME, '/', '', false, true);
    }
    return ['success'=>true];
}

function doLogout(): void {
    if (!empty($_COOKIE['rm_token'])) {
        try { db()->prepare('UPDATE users SET remember_token=NULL WHERE id=?')->execute([$_SESSION['uid']??0]); } catch (Throwable) {}
        setcookie('rm_token', '', time()-3600, '/');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-3600, $p['path']);
    }
    session_destroy();
}

function checkRememberToken(): void {
    if (isLoggedIn() || empty($_COOKIE['rm_token'])) return;
    $tok = preg_replace('/[^a-f0-9]/', '', $_COOKIE['rm_token']);
    if (strlen($tok) !== 64) return;
    $hash = hash('sha256', $tok);
    try {
        $s = db()->prepare('SELECT id,username,rank,avatar FROM users WHERE remember_token=? AND is_active=1 LIMIT 1');
        $s->execute([$hash]);
        $u = $s->fetch();
        if ($u) {
            session_regenerate_id(true);
            $_SESSION['uid']    = (int)$u['id'];
            $_SESSION['uname']  = $u['username'];
            $_SESSION['urank']  = $u['rank'];
            $_SESSION['uavatar']= $u['avatar'];
            $_SESSION['ua']     = md5($_SERVER['HTTP_USER_AGENT'] ?? '');
        }
    } catch (Throwable) {}
}
checkRememberToken();

if (isLoggedIn() && ($_SESSION['ua'] ?? '') !== md5($_SERVER['HTTP_USER_AGENT'] ?? '')) {
    doLogout();
}
