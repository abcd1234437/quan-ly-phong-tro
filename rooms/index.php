<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_login();
page_start('Danh sách phòng');
?>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
        <div class="d-flex flex-wrap gap-2 flex-grow-1">
            <input id="roomSearch" class="form-control" style="max-width:320px" placeholder="Nhập mã hoặc tên phòng">
            <select id="roomStatus" class="form-select" style="max-width:220px"><option value="">Tất cả trạng thái</option><option value="available">Phòng trống</option><option value="occupied">Đang thuê</option><option value="reserved">Đã đặt</option><option value="maintenance">Đang sửa chữa</option></select>
        </div>
        <a class="btn btn-primary" href="<?= url('rooms/create.php') ?>"><i class="bi bi-plus-lg me-1"></i>Thêm phòng mới</a>
    </div>
    <div id="roomTable"><div class="text-center py-5"><div class="spinner-border text-primary"></div></div></div>
</div></div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('roomSearch');
    const status = document.getElementById('roomStatus');
    const target = document.getElementById('roomTable');
    let timer;
    const load = async (page = 1) => {
        target.style.opacity = '.55';
        try {
            const response = await fetch(`${window.APP_URL}/api/rooms.php?q=${encodeURIComponent(search.value)}&status=${encodeURIComponent(status.value)}&page=${page}`);
            target.innerHTML = await response.text();
        } finally { target.style.opacity = '1'; }
    };
    search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => load(), 300); });
    status.addEventListener('change', () => load());
    target.addEventListener('click', event => { const link = event.target.closest('[data-page]'); if (link) { event.preventDefault(); load(link.dataset.page); } });
    load();
});
</script>
<?php page_end(); ?>
