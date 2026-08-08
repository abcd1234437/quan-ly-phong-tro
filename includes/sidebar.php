<?php

declare(strict_types=1);

$currentPath = trim(str_replace(BASE_URL, '', parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? ''), '/');
$currentPath = $currentPath === '' ? 'index.php' : $currentPath;

$groups = [
    'Chức năng chung' => [
        ['index.php', 'bi-grid-1x2', 'Tổng quan'],
    ],
    'Quản lý phòng trọ' => [
        ['rooms/index.php', 'bi-houses', 'Phòng'],
        ['tenants/index.php', 'bi-person-vcard', 'Khách thuê'],
        ['contracts/index.php', 'bi-file-earmark-check', 'Hợp đồng'],
        ['meters/index.php', 'bi-lightning-charge', 'Điện, nước'],
    ],
    'Thu chi và hỗ trợ' => [
        ['invoices/index.php', 'bi-receipt-cutoff', 'Hóa đơn'],
        ['services/index.php', 'bi-toggles', 'Dịch vụ'],
        ['maintenance/index.php', 'bi-wrench-adjustable-circle', 'Sửa chữa, bảo trì'],
    ],
];

function sidebar_active(string $currentPath, string $target): bool
{
    if ($target === 'index.php') {
        return $currentPath === 'index.php';
    }

    return str_starts_with($currentPath, dirname($target) . '/');
}

$userName = (string) (user()['full_name'] ?? 'Quản trị viên');
$initial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($userName, 0, 1));
?>
<aside class="app-sidebar d-none d-lg-flex flex-column">
    <div class="sidebar-head">
        <a class="brand" href="<?= url('index.php') ?>" aria-label="Về trang tổng quan">
            <span class="brand-symbol"><i class="bi bi-buildings-fill"></i></span>
            <span class="brand-copy">
                <strong>NHÀ TRỌ <span>360</span></strong>
                <small>Hệ thống quản lý phòng trọ</small>
            </span>
        </a>
    </div>

    <div class="property-switcher">
        <span class="property-icon"><i class="bi bi-geo-alt"></i></span>
        <span class="property-copy">
            <small>Khu trọ đang quản lý</small>
            <strong>Nhà Trọ 360</strong>
        </span>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($groups as $group => $items): ?>
            <div class="nav-caption"><?= e($group) ?></div>
            <?php foreach ($items as [$path, $icon, $label]): ?>
                <a class="nav-link <?= sidebar_active($currentPath, $path) ? 'active' : '' ?>" href="<?= url($path) ?>">
                    <span class="nav-icon"><i class="bi <?= e($icon) ?>"></i></span>
                    <span><?= e($label) ?></span>
                    <?php if (sidebar_active($currentPath, $path)): ?><span class="active-dot"></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-note mt-auto">
        <div class="note-mark"><i class="bi bi-stars"></i></div>
        <div>
            <strong>Thông tin tập trung</strong>
            <small>Phòng, khách thuê, hợp đồng và hóa đơn được quản lý tại một nơi.</small>
        </div>
    </div>

    <div class="sidebar-user">
        <span class="user-avatar"><?= e($initial) ?></span>
        <span class="user-copy">
            <strong><?= e($userName) ?></strong>
            <small><?= (user()['role'] ?? '') === 'admin' ? 'Quản trị viên' : 'Nhân viên quản lý' ?></small>
        </span>
        <a class="logout-button" href="<?= url('auth/logout.php') ?>" title="Đăng xuất"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</aside>

<div class="offcanvas offcanvas-start mobile-sidebar" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <a class="brand brand-dark" href="<?= url('index.php') ?>">
            <span class="brand-symbol"><i class="bi bi-buildings-fill"></i></span>
            <span class="brand-copy"><strong>NHÀ TRỌ <span>360</span></strong><small>Hệ thống quản lý phòng trọ</small></span>
        </a>
        <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Đóng"></button>
    </div>
    <div class="offcanvas-body p-3">
        <nav class="sidebar-nav">
            <?php foreach ($groups as $group => $items): ?>
                <div class="nav-caption"><?= e($group) ?></div>
                <?php foreach ($items as [$path, $icon, $label]): ?>
                    <a class="nav-link <?= sidebar_active($currentPath, $path) ? 'active' : '' ?>" href="<?= url($path) ?>">
                        <span class="nav-icon"><i class="bi <?= e($icon) ?>"></i></span><span><?= e($label) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <a class="nav-link logout-mobile" href="<?= url('auth/logout.php') ?>"><span class="nav-icon"><i class="bi bi-box-arrow-right"></i></span>Đăng xuất</a>
        </nav>
    </div>
</div>
