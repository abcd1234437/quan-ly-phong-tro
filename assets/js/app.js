(() => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    window.apiFetch = async (path, options = {}) => {
        const response = await fetch(`${window.APP_URL}/${path.replace(/^\//, '')}`, {
            ...options,
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                ...(options.headers || {}),
            },
        });
        const data = await response.json();
        if (!response.ok || data.success === false) {
            throw new Error(data.message || 'Không thể xử lý yêu cầu.');
        }
        return data;
    };

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-ajax-action]');
        if (!button) return;

        event.preventDefault();
        const result = await Swal.fire({
            title: button.dataset.confirmTitle || 'Xác nhận thao tác?',
            text: button.dataset.confirmText || 'Dữ liệu sẽ được cập nhật ngay.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy',
        });
        if (!result.isConfirmed) return;

        try {
            button.disabled = true;
            const data = await apiFetch(button.dataset.ajaxAction, { method: 'POST' });
            await Swal.fire('Thành công', data.message, 'success');
            location.reload();
        } catch (error) {
            Swal.fire('Không thành công', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
})();
