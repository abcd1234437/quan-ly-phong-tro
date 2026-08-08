<?php

declare(strict_types=1);

function url(string $path = ''): string
{
    return BASE_URL . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(float|int|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' đ';
}

function old(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        throw new RuntimeException('Phiên làm việc đã hết hạn. Vui lòng thử lại.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = compact('type', 'message');
}

function pull_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_int(string $key, int $default = 0): int
{
    return filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT) ?: $default;
}

function validate_required(array $data, array $fields): array
{
    $errors = [];
    foreach ($fields as $field => $label) {
        if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
            $errors[$field] = "{$label} là bắt buộc.";
        }
    }
    return $errors;
}

function badge_class(string $status): string
{
    return match ($status) {
        'available', 'active', 'paid', 'completed' => 'success',
        'occupied', 'pending', 'processing' => 'primary',
        'reserved', 'unpaid', 'medium' => 'warning',
        'maintenance', 'overdue', 'high', 'cancelled' => 'danger',
        'ended', 'inactive', 'low' => 'secondary',
        default => 'secondary',
    };
}

function status_label(string $status): string
{
    return match ($status) {
        'available' => 'Phòng trống',
        'occupied' => 'Đang thuê',
        'reserved' => 'Đã đặt',
        'maintenance' => 'Đang sửa chữa',
        'active' => 'Đang hiệu lực',
        'ended' => 'Đã kết thúc',
        'cancelled' => 'Đã hủy',
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'overdue' => 'Quá hạn',
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'completed' => 'Hoàn thành',
        'low' => 'Thấp',
        'medium' => 'Trung bình',
        'high' => 'Cao',
        'inactive' => 'Ngừng hoạt động',
        default => ucfirst($status),
    };
}

function generate_code(string $prefix): string
{
    return strtoupper($prefix) . date('ymdHis') . random_int(10, 99);
}

function page_start(string $title): void
{
    $pageTitle = $title;
    $descriptions = [
        'Tổng quan' => 'Theo dõi tình trạng phòng, hợp đồng, hóa đơn và yêu cầu sửa chữa.',
        'Danh sách phòng' => 'Quản lý thông tin phòng, giá thuê và trạng thái sử dụng.',
        'Thêm phòng mới' => 'Nhập thông tin để thêm một phòng mới vào hệ thống.',
        'Cập nhật thông tin phòng' => 'Chỉnh sửa thông tin, giá thuê hoặc trạng thái của phòng.',
        'Danh sách khách thuê' => 'Quản lý thông tin cá nhân và liên hệ của khách thuê.',
        'Thêm khách thuê mới' => 'Tạo hồ sơ cho khách thuê mới.',
        'Cập nhật thông tin khách thuê' => 'Chỉnh sửa thông tin trong hồ sơ khách thuê.',
        'Danh sách hợp đồng' => 'Theo dõi thời hạn thuê, tiền đặt cọc và trạng thái hợp đồng.',
        'Lập hợp đồng mới' => 'Tạo hợp đồng giữa khách thuê và phòng đang còn trống.',
        'Ghi chỉ số điện, nước' => 'Nhập và theo dõi chỉ số điện, nước theo từng tháng.',
        'Danh sách hóa đơn' => 'Tạo hóa đơn, theo dõi công nợ và xác nhận thanh toán.',
        'Chi tiết hóa đơn' => 'Xem các khoản tiền và thông tin thanh toán của hóa đơn.',
        'Danh mục dịch vụ' => 'Quản lý tên dịch vụ, đơn giá và cách tính tiền.',
        'Yêu cầu sửa chữa, bảo trì' => 'Theo dõi các sự cố và tiến độ xử lý tại từng phòng.',
        'Ghi nhận yêu cầu sửa chữa' => 'Nhập thông tin sự cố cần kiểm tra hoặc sửa chữa.',
    ];
    $description = $descriptions[$title] ?? 'Quản lý thông tin phòng trọ rõ ràng và thuận tiện.';

    require dirname(__DIR__) . '/includes/header.php';
    require dirname(__DIR__) . '/includes/sidebar.php';

    echo '<main class="app-main">';
    echo '<header class="app-topbar">';
    echo '<div class="topbar-left">';
    echo '<button class="menu-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Mở menu"><i class="bi bi-list"></i></button>';
    echo '<div class="breadcrumb-line"><span>Nhà Trọ 360</span><i class="bi bi-chevron-right"></i><strong>' . e($title) . '</strong></div>';
    echo '</div>';
    echo '<div class="topbar-actions">';
    echo '<span class="today-chip"><i class="bi bi-calendar3"></i>' . date('d/m/Y') . '</span>';
    echo '<a class="topbar-shortcut d-none d-sm-inline-flex" href="' . url('invoices/index.php') . '"><i class="bi bi-receipt"></i> Xem hóa đơn</a>';
    echo '</div>';
    echo '</header>';

    echo '<div class="workspace-content">';
    echo '<section class="page-heading">';
    echo '<div><span class="eyebrow">Hệ thống quản lý phòng trọ</span><h1>' . e($title) . '</h1><p>' . e($description) . '</p></div>';
    echo '<div class="heading-decoration" aria-hidden="true"><span></span><span></span><span></span></div>';
    echo '</section>';

    foreach (pull_flashes() as $flash) {
        echo '<div class="alert app-alert alert-' . e($flash['type']) . ' alert-dismissible fade show" role="alert"><i class="bi bi-info-circle-fill me-2"></i>' . e($flash['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

function page_end(): void
{
    echo '</div></main>';
    require dirname(__DIR__) . '/includes/footer.php';
}
