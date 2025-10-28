<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toast Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<script>
    // Toast
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right", // Options: toast-top-right, toast-bottom-right, etc.
        "timeOut": "5000", // Duration in milliseconds
    };

    @if (session('success'))
        toastr.success("{{ session('success.message') }}");
    @endif

    @if (session('error'))
        toastr.error("{{ session('error.message') }}");
    @endif

    $(document).ready(function () {
        // DataTable
        $("[data-table='dataTable']").dataTable({
            scrollX: true
        })
    })
</script>