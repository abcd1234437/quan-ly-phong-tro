<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            throw new RuntimeException('Vui lòng nhập đầy đủ email và mật khẩu.');
        }

        $stmt = db()->prepare('SELECT id, full_name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $account = $stmt->fetch();

        if (!$account || !password_verify($password, $account['password'])) {
            throw new RuntimeException('Email hoặc mật khẩu không chính xác.');
        }

        unset($account['password']);
        session_regenerate_id(true);
        $_SESSION['user'] = $account;
        flash('success', 'Đăng nhập thành công.');
        redirect('index.php');
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập · <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="login-page">
<div class="login-shell">
    <section class="login-visual">
        <a class="brand login-brand" href="#">
            <span class="brand-symbol"><i class="bi bi-buildings-fill"></i></span>
            <span class="brand-copy"><strong>NHÀ TRỌ <span>360</span></strong><small>Hệ thống quản lý phòng trọ</small></span>
        </a>

        <div class="login-message">
            <span>Quản lý thuận tiện và rõ ràng</span>
            <h1>Quản lý phòng trọ trên một hệ thống duy nhất.</h1>
            <p>Theo dõi phòng, khách thuê, hợp đồng, điện nước, hóa đơn và yêu cầu sửa chữa trong cùng một hệ thống.</p>
        </div>

        <div class="login-proof">
            <div><strong>09</strong><small>nhóm chức năng</small></div>
            <div><strong>AJAX</strong><small>cập nhật không tải lại trang</small></div>
            <div><strong>PHP</strong><small>mã nguồn PHP thuần</small></div>
        </div>
    </section>

    <main class="login-form-side">
        <div class="login-panel">
            <span class="panel-tag">Đăng nhập hệ thống</span>
            <h2>Chào mừng bạn quay lại</h2>
            <p>Đăng nhập để tiếp tục quản lý thông tin phòng trọ.</p>

            <div class="login-form-card">
                <?php if ($error): ?>
                    <div class="alert alert-danger app-alert"><i class="bi bi-exclamation-circle-fill me-2"></i><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="email">Địa chỉ email</label>
                        <div class="input-wrap">
                            <i class="bi bi-envelope"></i>
                            <input id="email" class="form-control" type="email" name="email" value="<?= e((string) old('email', 'admin@nhatro360.vn')) ?>" autocomplete="username" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Mật khẩu</label>
                        <div class="input-wrap">
                            <i class="bi bi-shield-lock"></i>
                            <input id="password" class="form-control" type="password" name="password" value="Admin@123" autocomplete="current-password" required>
                        </div>
                    </div>
                    <button class="btn btn-primary login-submit" type="submit">Đăng nhập <i class="bi bi-arrow-right ms-1"></i></button>
                </form>

                <div class="demo-account">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Tài khoản demo: admin@nhatro360.vn · Admin@123</span>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
