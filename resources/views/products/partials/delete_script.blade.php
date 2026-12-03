@push('scripts')
    <script>
        document.querySelectorAll('.delete-product-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (window.Swal) {
                    window.Swal.fire({
                        title: @json(__('store.delete_confirm_title')),
                        text: @json(__('store.delete_confirm_text')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: @json(__('store.delete_confirm_yes')),
                        cancelButtonText: @json(__('store.delete_confirm_cancel'))
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else if (window.confirm(@json(__('store.delete_confirm_text')))) {
                    form.submit();
                }
            });
        });
    </script>
@endpush
