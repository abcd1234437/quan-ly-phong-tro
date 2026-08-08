<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();

$stmt = db()->query("SELECT DATE_FORMAT(paid_at, '%Y-%m') AS month_key, SUM(total_amount) AS revenue FROM invoices WHERE status='paid' AND paid_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) GROUP BY DATE_FORMAT(paid_at, '%Y-%m')");
$found = [];
foreach ($stmt->fetchAll() as $row) {
    $found[$row['month_key']] = (float) $row['revenue'];
}

$labels = [];
$values = [];
for ($i = 5; $i >= 0; $i--) {
    $date = new DateTimeImmutable("first day of -{$i} month");
    $key = $date->format('Y-m');
    $labels[] = 'Tháng ' . $date->format('m/Y');
    $values[] = $found[$key] ?? 0;
}

json_response(['success' => true, 'labels' => $labels, 'values' => $values]);
