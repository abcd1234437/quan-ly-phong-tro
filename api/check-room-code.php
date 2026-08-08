<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();
$code = strtoupper(trim((string)($_GET['code'] ?? '')));
$ignore = (int)($_GET['ignore_id'] ?? 0);
$stmt = db()->prepare('SELECT COUNT(*) FROM rooms WHERE code=? AND id<>?');
$stmt->execute([$code,$ignore]);
json_response(['success'=>true,'exists'=>(bool)$stmt->fetchColumn()]);
