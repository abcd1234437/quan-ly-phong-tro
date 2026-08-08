<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();
$id = request_int('id');
$stmt = db()->prepare('SELECT * FROM rooms WHERE id=?'); $stmt->execute([$id]); $room = $stmt->fetch();
if (!$room) { flash('danger','Không tìm thấy phòng.'); redirect('rooms/index.php'); }
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        verify_csrf();
        $data=array_map(fn($v)=>is_string($v)?trim($v):$v,$_POST);
        $errors=validate_required($data,['code'=>'Mã phòng','name'=>'Tên phòng','floor'=>'Tầng','area'=>'Diện tích','monthly_price'=>'Giá thuê','deposit'=>'Tiền cọc']);
        if ($room['status']==='occupied' && ($data['status']??'')!=='occupied') $errors['status']='Phòng đang có hợp đồng hiệu lực, không thể đổi trạng thái thủ công.';
        if (!$errors) {
            $stmt=db()->prepare('UPDATE rooms SET code=?,name=?,floor=?,area=?,monthly_price=?,deposit=?,status=?,description=? WHERE id=?');
            $stmt->execute([strtoupper($data['code']),$data['name'],(int)$data['floor'],(float)$data['area'],(float)$data['monthly_price'],(float)$data['deposit'],$data['status'],$data['description']?:null,$id]);
            flash('success','Đã cập nhật phòng.'); redirect('rooms/index.php');
        }
    } catch (PDOException $e) { $errors['code']='Mã phòng đã tồn tại hoặc dữ liệu không hợp lệ.'; }
}
page_start('Cập nhật thông tin phòng');
?>
<div class="card"><div class="card-body"><?php if($errors):?><div class="alert alert-danger"><?=e(implode(' ',$errors))?></div><?php endif;?><form method="post"><?=csrf_field()?><?php require __DIR__.'/_form.php';?><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Lưu thay đổi</button><a class="btn btn-light" href="<?=url('rooms/index.php')?>">Hủy</a></div></form></div></div>
<?php page_end(); ?>
