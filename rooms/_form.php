<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Mã phòng</label><input class="form-control" id="roomCode" name="code" value="<?= e((string) old('code', $room['code'] ?? '')) ?>" required><div id="codeFeedback" class="form-text"></div></div>
    <div class="col-md-8"><label class="form-label">Tên phòng</label><input class="form-control" name="name" value="<?= e((string) old('name', $room['name'] ?? '')) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Tầng</label><input class="form-control" type="number" min="1" name="floor" value="<?= e((string) old('floor', $room['floor'] ?? 1)) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Diện tích (m²)</label><input class="form-control" type="number" min="1" step="0.1" name="area" value="<?= e((string) old('area', $room['area'] ?? '')) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Trạng thái</label><select class="form-select" name="status">
        <?php foreach (['available'=>'Phòng trống','reserved'=>'Đã đặt','maintenance'=>'Đang sửa chữa'] as $value=>$label): ?>
            <option value="<?= $value ?>" <?= old('status', $room['status'] ?? 'available') === $value ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
        <?php if (($room['status'] ?? '') === 'occupied'): ?><option value="occupied" selected>Đang thuê</option><?php endif; ?>
    </select></div>
    <div class="col-md-6"><label class="form-label">Giá thuê/tháng</label><input class="form-control" type="number" min="0" name="monthly_price" value="<?= e((string) old('monthly_price', $room['monthly_price'] ?? '')) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Tiền cọc</label><input class="form-control" type="number" min="0" name="deposit" value="<?= e((string) old('deposit', $room['deposit'] ?? '0')) ?>" required></div>
    <div class="col-12"><label class="form-label">Mô tả</label><textarea class="form-control" name="description" rows="4"><?= e((string) old('description', $room['description'] ?? '')) ?></textarea></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('roomCode');
    const feedback = document.getElementById('codeFeedback');
    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            if (!input.value.trim()) return;
            try {
                const id = <?= json_encode((int)($room['id'] ?? 0)) ?>;
                const data = await apiFetch(`api/check-room-code.php?code=${encodeURIComponent(input.value)}&ignore_id=${id}`);
                feedback.className = `form-text ${data.exists ? 'text-danger' : 'text-success'}`;
                feedback.textContent = data.exists ? 'Mã phòng đã tồn tại.' : 'Mã phòng có thể sử dụng.';
            } catch (error) { feedback.textContent = ''; }
        }, 350);
    });
});
</script>
