<?php
require_once __DIR__.'/../includes/config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || !isAdmin()) { echo json_encode(['success'=>false,'msg'=>'Yetkisiz']); exit; }

csrfCheck();

$action = $_POST['action'] ?? '';
$db = db();

switch($action) {
    case 'update_rank':
        $uid  = (int)($_POST['uid'] ?? 0);
        $rank = $_POST['rank'] ?? '';
        if (!in_array($rank,['misafir','uye','moderator','admin'])) { echo json_encode(['success'=>false,'msg'=>'Gecersiz rank']); exit; }
        $db->prepare('UPDATE users SET rank=? WHERE id=?')->execute([$rank,$uid]);
        echo json_encode(['success'=>true]);
        break;

    case 'toggle_ban':
        $uid = (int)($_POST['uid'] ?? 0);
        if ($uid === (int)$_SESSION['uid']) { echo json_encode(['success'=>false,'msg'=>'Kendinizi banlayamazsiniz']); exit; }
        $cur = $db->prepare('SELECT is_active FROM users WHERE id=?');
        $cur->execute([$uid]);
        $cur = $cur->fetchColumn();
        $db->prepare('UPDATE users SET is_active=? WHERE id=?')->execute([$cur?0:1, $uid]);
        echo json_encode(['success'=>true, 'new_state'=>$cur?0:1]);
        break;

    case 'update_order':
        $oid    = (int)($_POST['oid'] ?? 0);
        $status = $_POST['status'] ?? '';
        if (!in_array($status,['bekliyor','odendi','tamamlandi','iptal'])) { echo json_encode(['success'=>false]); exit; }
        $db->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$status,$oid]);
        echo json_encode(['success'=>true]);
        break;

    case 'toggle_product':
        $pid = (int)($_POST['pid'] ?? 0);
        $db->prepare('UPDATE products SET is_active = 1 - is_active WHERE id=?')->execute([$pid]);
        echo json_encode(['success'=>true]);
        break;

    case 'toggle_news':
        $nid = (int)($_POST['nid'] ?? 0);
        $db->prepare('UPDATE news SET is_active = 1 - is_active WHERE id=?')->execute([$nid]);
        echo json_encode(['success'=>true]);
        break;

    case 'delete_gallery':
        $gid = (int)($_POST['gid'] ?? 0);
        $db->prepare('DELETE FROM gallery WHERE id=?')->execute([$gid]);
        echo json_encode(['success'=>true]);
        break;

    case 'update_stat':
        $key = preg_replace('/[^a-z_]/', '', $_POST['key'] ?? '');
        $val = (int)($_POST['val'] ?? 0);
        if ($key) $db->prepare("UPDATE server_stats SET $key=? WHERE id=1")->execute([$val]);
        echo json_encode(['success'=>true]);
        break;

    case 'save_product':
        $pid   = (int)($_POST['pid'] ?? 0);
        $name  = trim($_POST['name'] ?? '');
        $desc  = trim($_POST['desc'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $cat   = (int)($_POST['cat'] ?? 0);
        $stock = (int)($_POST['stock'] ?? -1);
        $feat  = (int)(!empty($_POST['featured']));
        $color = preg_replace('/[^#a-fA-F0-9]/', '', $_POST['color'] ?? '#00bcd4');
        if (!$name || $price < 0) { echo json_encode(['success'=>false,'msg'=>'Gecersiz veri']); exit; }
        if ($pid) {
            $db->prepare('UPDATE products SET name=?,description=?,price=?,category_id=?,stock=?,featured=?,color=? WHERE id=?')
               ->execute([$name,$desc,$price,$cat?:null,$stock,$feat,$color,$pid]);
        } else {
            $db->prepare('INSERT INTO products (name,description,price,category_id,stock,featured,color,is_active) VALUES (?,?,?,?,?,?,?,1)')
               ->execute([$name,$desc,$price,$cat?:null,$stock,$feat,$color]);
        }
        echo json_encode(['success'=>true]);
        break;

    case 'save_news':
        $nid    = (int)($_POST['nid'] ?? 0);
        $title  = trim($_POST['title'] ?? '');
        $cont   = trim($_POST['content'] ?? '');
        $cat    = trim($_POST['category'] ?? 'Genel');
        $image  = trim($_POST['image'] ?? '');
        $feat   = (int)(!empty($_POST['featured']));
        $active = (int)($_POST['is_active'] ?? 1);
        $slug   = slugify($title) . '-' . time();
        if (!$title) { echo json_encode(['success'=>false,'msg'=>'Baslik zorunlu']); exit; }
        if ($nid) {
            $db->prepare('UPDATE news SET title=?,content=?,category=?,image=?,featured=?,is_active=? WHERE id=?')
               ->execute([$title,$cont,$cat,$image?:null,$feat,$active,$nid]);
        } else {
            $db->prepare('INSERT INTO news (title,slug,content,category,image,featured,is_active,author_id) VALUES (?,?,?,?,?,?,?,?)')
               ->execute([$title,$slug,$cont,$cat,$image?:null,$feat,$active,$_SESSION['uid']]);
        }
        echo json_encode(['success'=>true]);
        break;

    case 'add_gallery':
        $title = trim($_POST['title'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $cat   = trim($_POST['category'] ?? 'Genel');
        if (!$title || !$image) { echo json_encode(['success'=>false,'msg'=>'Baslik ve gorsel URL zorunlu']); exit; }
        $db->prepare('INSERT INTO gallery (title,image,category,author_id) VALUES (?,?,?,?)')
           ->execute([$title,$image,$cat,$_SESSION['uid']]);
        echo json_encode(['success'=>true]);
        break;

    case 'save_setting':
        $key = preg_replace('/[^a-z_]/', '', $_POST['key'] ?? '');
        $val = trim($_POST['val'] ?? '');
        if ($key) $db->prepare('UPDATE settings SET setting_value=? WHERE setting_key=?')->execute([$val,$key]);
        echo json_encode(['success'=>true]);
        break;

    default:
        echo json_encode(['success'=>false,'msg'=>'Bilinmeyen islem']);
}
