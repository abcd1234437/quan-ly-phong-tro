<?php

declare(strict_types=1);

function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('auth/login.php');
    }
}

function require_admin(): void
{
    require_login();
    if ((user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Bạn không có quyền thực hiện thao tác này.');
    }
}
