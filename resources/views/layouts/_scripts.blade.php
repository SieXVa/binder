<script src="{{ asset('sweetalert/sweetalert/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('spark-admin-v1.0.0/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('spark-admin-v1.0.0/assets/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('spark-admin-v1.0.0/assets/js/dashboard.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.table-search-input').forEach(function (input) {
            input.addEventListener('input', function () {
                const wrapper = input.closest('.table-card-custom');
                const table = wrapper ? wrapper.querySelector('.table-custom') : null;
                if (!table) {
                    return;
                }
                const keyword = input.value.toLowerCase();
                table.querySelectorAll('tbody tr').forEach(function (row) {
                    if (row.querySelector('td[colspan]')) {
                        return;
                    }
                    row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
                });
            });
        });
    });

    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed === '1') {
            return;
        }

        event.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi',
            text: form.dataset.confirm,
            showCancelButton: true,
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#072F1F',
            cancelButtonColor: '#6C7E75',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });
</script>
@stack('scripts')
