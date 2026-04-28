<footer class="page-footer">
    <p class="mb-0">Copyright © 2025 My Weight Loss Centre. All Rights Reserved</p>
</footer>
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    @if(env('PUSHER_APP_KEY'))
    Pusher.logToConsole = {{ config('app.debug') ? 'true' : 'false' }};

    var pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
        cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
        encrypted: true
    });
    var customerChannel = pusher.subscribe('customer-channel');
    customerChannel.bind('order-update', function(data) {
        if (window.customerUtils && window.customerUtils.showNotification) {
            window.customerUtils.showNotification(data.message, 'info');
        }
    });
    customerChannel.bind('order-status-changed', function(data) {
        if (window.customerUtils && window.customerUtils.updateOrderStatus) {
            window.customerUtils.updateOrderStatus(data);
        }
    });
    @endif
</script>

<!-- Plugins -->
<script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/plugins/chartjs/js/Chart.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-knob/jquery.knob.js') }}"></script>

<!-- DataTables Core - SINGLE INSTANCE ONLY -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Buttons and Dependencies - SINGLE INSTANCE ONLY -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<!-- COMMENT OUT OR REPLACE THIS IF IT HAS CONFLICTING DATATABLE CODE
 <script src="{{ asset('assets/js/superadmin/datatable.js') }}"></script>

<!-- Knob Initialization -->
<script>
    $(function() {
        $(".knob").knob();
    });
</script>

<!-- Custom Scripts -->
<script src="{{ asset('assets/js/index.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
