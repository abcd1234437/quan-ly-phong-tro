<?php

declare(strict_types=1);

const APP_NAME = 'Nhà Trọ 360';
const BASE_URL = '/quan-ly-phong-tro';
const APP_TIMEZONE = 'Asia/Ho_Chi_Minh';

date_default_timezone_set(APP_TIMEZONE);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
