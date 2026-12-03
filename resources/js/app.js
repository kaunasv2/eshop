import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';

window.bootstrap = bootstrap;
window.Swal = Swal;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.delete-product-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const title = form.dataset.confirmTitle || '';
            const text = form.dataset.confirmText || '';
            const confirmButtonText = form.dataset.confirmYes || 'OK';
            const cancelButtonText = form.dataset.confirmCancel || 'Cancel';

            if (window.Swal) {
                window.Swal.fire({
                    title,
                    text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText,
                    cancelButtonText,
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else if (window.confirm(text)) {
                form.submit();
            }
        });
    });
});
