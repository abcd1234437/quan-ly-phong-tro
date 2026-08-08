<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'message'=>'Phương thức không hợp lệ.'],405);
try{verify_csrf();$id=(int)($_GET['id']??0);$stmt=db()->prepare("SELECT r.code, EXISTS(SELECT 1 FROM contracts c WHERE c.room_id=r.id AND c.status='active') AS has_contract FROM rooms r WHERE r.id=?");$stmt->execute([$id]);$room=$stmt->fetch();if(!$room)throw new RuntimeException('Không tìm thấy phòng.');if($room['has_contract'])throw new RuntimeException('Phòng đang có hợp đồng hiệu lực nên không thể xóa.');$stmt=db()->prepare('DELETE FROM rooms WHERE id=?');$stmt->execute([$id]);json_response(['success'=>true,'message'=>'Đã xóa phòng '.$room['code'].'.']);}catch(Throwable $e){json_response(['success'=>false,'message'=>$e->getMessage()],422);}
