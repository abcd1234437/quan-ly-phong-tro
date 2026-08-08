<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();
$errors = [];
$room = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $data = array_map(fn($v) => is_string($v) ? trim($v) : $v, $_POST);
        $errors = validate_required($data, ['code'=>'Mã phòng','name'=>'Tên phòng','floor'=>'Tầng','area'=>'Diện tích','monthly_price'=>'Giá thuê','deposit'=>'Tiền cọc']);
        if ((float)($data['area'] ?? 0) <= 0) $errors['area'] = 'Diện tích phải lớn hơn 0.';
        if (!$errors) {
            $stmt = db()->prepare('INSERT INTO rooms(code,name,floor,area,monthly_price,deposit,status,description) VALUES(?,?,?,?,?,?,?,?)');
            $stmt->execute([strtoupper($data['code']),$data['name'],(int)$data['floor'],(float)$data['area'],(float)$data['monthly_price'],(float)$data['deposit'],$data['status'] ?? 'available',$data['description'] ?: null]);
            flash('success','Đã thêm phòng mới.');
            redirect('rooms/index.php');
        }
    } catch (PDOException $e) {
        $errors['code'] = $e->getCode() === '23000' ? 'Mã phòng đã tồn tại.' : 'Không thể lưu dữ liệu.';
    } catch (Throwable $e) { $errors['general'] = $e->getMessage(); }
}
page_start('Thêm phòng mới');
?>
<div class="card"><div class="card-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?><?php require __DIR__ . '/_form.php'; ?><div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Lưu phòng</button><a class="btn btn-light" href="<?= url('rooms/index.php') ?>">Hủy</a></div></form>
</div></div>
<?php page_end(); ?>
