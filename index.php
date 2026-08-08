<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$pdo = db();
$pdo->exec("UPDATE invoices SET status = 'overdue' WHERE status = 'unpaid' AND due_date < CURDATE()");

$stats = [
    'rooms' => (int) $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
    'available' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'available'")->fetchColumn(),
    'occupied' => (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'occupied'")->fetchColumn(),
    'revenue' => (float) $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM invoices WHERE status = 'paid' AND YEAR(paid_at) = YEAR(CURDATE()) AND MONTH(paid_at) = MONTH(CURDATE())")->fetchColumn(),
    'unpaid' => (int) $pdo->query("SELECT COUNT(*) FROM invoices WHERE status IN ('unpaid', 'overdue')")->fetchColumn(),
    'expiring' => (int) $pdo->query("SELECT COUNT(*) FROM contracts WHERE status = 'active' AND end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)")->fetchColumn(),
];

$occupancyRate = $stats['rooms'] > 0 ? (int) round(($stats['occupied'] / $stats['rooms']) * 100) : 0;
$recentInvoices = $pdo->query("SELECT i.id, i.code, i.total_amount, i.status, i.due_date, r.code AS room_code, t.full_name FROM invoices i JOIN contracts c ON c.id=i.contract_id JOIN rooms r ON r.id=c.room_id JOIN tenants t ON t.id=c.tenant_id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();
$maintenance = $pdo->query("SELECT m.id, m.code, m.title, m.priority, m.status, r.code AS room_code FROM maintenance_requests m JOIN rooms r ON r.id=m.room_id WHERE m.status <> 'completed' ORDER BY FIELD(m.priority, 'high','medium','low'), m.reported_at DESC LIMIT 5")->fetchAll();

page_start('Tổng quan');
?>
<section class="dashboard-hero mb-4">
    <div class="hero-grid">
        <div class="hero-copy">
            <span class="hero-kicker">Thông tin tổng hợp hôm nay</span>
            <h2>Xin chào <?= e(user()['full_name'] ?? 'bạn') ?>, đây là tình hình quản lý phòng trọ hôm nay.</h2>
            <p>Theo dõi phòng, hợp đồng, hóa đơn và các yêu cầu sửa chữa ngay tại trang tổng quan.</p>
            <div class="hero-actions">
                <a class="hero-button" href="<?= url('invoices/index.php') ?>"><i class="bi bi-receipt"></i> Xem hóa đơn</a>
                <a class="hero-button secondary" href="<?= url('contracts/create.php') ?>"><i class="bi bi-file-earmark-plus"></i> Tạo hợp đồng</a>
            </div>
        </div>
        <div class="hero-meter">
            <div class="occupancy-ring">
                <div><strong><?= $occupancyRate ?>%</strong><span>Tỷ lệ phòng đang thuê</span></div>
            </div>
        </div>
    </div>
</section>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Tổng số phòng', $stats['rooms'], 'bi-houses', 'Số phòng đã được khai báo'],
        ['Phòng còn trống', $stats['available'], 'bi-key', 'Có thể tiếp nhận khách thuê mới'],
        ['Phòng đang thuê', $stats['occupied'], 'bi-person-check', 'Có hợp đồng đang hiệu lực'],
        ['Doanh thu tháng này', money($stats['revenue']), 'bi-wallet2', 'Tổng hóa đơn đã thanh toán'],
    ];
    foreach ($cards as [$label, $value, $icon, $foot]): ?>
        <div class="col-sm-6 col-xl-3">
            <article class="card metric-card h-100">
                <div class="card-body">
                    <div class="metric-top">
                        <div><div class="metric-label"><?= e($label) ?></div><div class="metric-value"><?= e((string) $value) ?></div></div>
                        <span class="metric-icon"><i class="bi <?= e($icon) ?>"></i></span>
                    </div>
                    <div class="metric-foot"><strong>•</strong> <?= e($foot) ?></div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <section class="card h-100">
            <div class="card-body">
                <div class="section-card-header">
                    <div><h2>Doanh thu 6 tháng gần đây</h2><p>Dữ liệu được tính từ các hóa đơn đã thanh toán.</p></div>
                    <span class="badge text-bg-warning">Dữ liệu hệ thống</span>
                </div>
                <canvas id="revenueChart" height="105"></canvas>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card attention-panel">
            <div class="card-body">
                <div class="section-card-header">
                    <div><h2>Công việc cần xử lý</h2><p>Các nội dung cần được kiểm tra hoặc cập nhật.</p></div>
                    <i class="bi bi-arrow-up-right"></i>
                </div>
                <a class="attention-row" href="<?= url('invoices/index.php') ?>">
                    <span class="attention-icon"><i class="bi bi-receipt"></i></span>
                    <span class="attention-copy"><strong>Hóa đơn chưa thanh toán</strong><small>Theo dõi các khoản còn phải thu</small></span>
                    <span class="attention-count"><?= $stats['unpaid'] ?></span>
                </a>
                <a class="attention-row" href="<?= url('contracts/index.php') ?>">
                    <span class="attention-icon"><i class="bi bi-calendar2-x"></i></span>
                    <span class="attention-copy"><strong>Hợp đồng sắp hết hạn</strong><small>Trong vòng 30 ngày tới</small></span>
                    <span class="attention-count"><?= $stats['expiring'] ?></span>
                </a>
                <a class="attention-row" href="<?= url('maintenance/index.php') ?>">
                    <span class="attention-icon"><i class="bi bi-wrench-adjustable"></i></span>
                    <span class="attention-copy"><strong>Yêu cầu sửa chữa chưa xong</strong><small>Các yêu cầu đang chờ hoặc đang xử lý</small></span>
                    <span class="attention-count"><?= count($maintenance) ?></span>
                </a>
            </div>
        </section>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <section class="card h-100">
            <div class="card-body">
                <div class="section-card-header">
                    <div><h2>Hóa đơn gần đây</h2><p>Theo dõi nhanh trạng thái các khoản thu mới nhất.</p></div>
                    <a class="section-link" href="<?= url('invoices/index.php') ?>">Xem tất cả <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Mã hóa đơn</th><th>Phòng</th><th>Khách thuê</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                        <tbody>
                        <?php if (!$recentInvoices): ?>
                            <tr><td colspan="5"><div class="empty-state">Chưa có hóa đơn để hiển thị.</div></td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentInvoices as $invoice): ?>
                            <tr>
                                <td><a href="<?= url('invoices/view.php?id=' . $invoice['id']) ?>"><?= e($invoice['code']) ?></a></td>
                                <td><?= e($invoice['room_code']) ?></td>
                                <td><?= e($invoice['full_name']) ?></td>
                                <td class="fw-semibold"><?= money($invoice['total_amount']) ?></td>
                                <td><span class="badge text-bg-<?= badge_class($invoice['status']) ?>"><?= status_label($invoice['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <div class="col-xl-5">
        <section class="card h-100">
            <div class="card-body">
                <div class="section-card-header">
                    <div><h2>Yêu cầu sửa chữa gần đây</h2><p>Các sự cố đang chờ hoặc đang được xử lý.</p></div>
                    <a class="section-link" href="<?= url('maintenance/index.php') ?>">Xem tất cả <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="activity-list">
                    <?php if (!$maintenance): ?><div class="empty-state">Không có yêu cầu bảo trì đang mở.</div><?php endif; ?>
                    <?php foreach ($maintenance as $item): ?>
                        <div class="activity-item">
                            <span class="activity-symbol"><i class="bi bi-wrench-adjustable"></i></span>
                            <span class="activity-copy"><strong><?= e($item['title']) ?></strong><small><?= e($item['room_code']) ?> · Mức độ <?= function_exists('mb_strtolower') ? mb_strtolower(status_label($item['priority']), 'UTF-8') : strtolower(status_label($item['priority'])) ?></small></span>
                            <span class="badge text-bg-<?= badge_class($item['status']) ?>"><?= status_label($item['status']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const data = await apiFetch('api/dashboard.php');
        const canvas = document.getElementById('revenueChart');
        const context = canvas.getContext('2d');
        const gradient = context.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(249, 115, 22, .22)');
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0)');

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Doanh thu',
                    data: data.values,
                    borderColor: '#f97316',
                    backgroundColor: gradient,
                    pointBackgroundColor: '#121212',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    borderWidth: 3,
                    tension: .38,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false }, tooltip: { displayColors: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#747474', font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#ecece8' },
                        ticks: { color: '#747474', font: { size: 10 }, callback: value => new Intl.NumberFormat('vi-VN', { notation: 'compact' }).format(value) + ' đ' }
                    }
                }
            }
        });
    } catch (error) {
        console.error(error);
    }
});
</script>
<?php page_end(); ?>
