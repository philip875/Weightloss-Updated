$(document).ready(function() {
    // Order status filter handling for dispensary dashboard
    if ($('#ordersTable').length > 0) {
        var ordersTable = $('#ordersTable').DataTable({
            lengthChange: false,
            order: [[1, 'desc']], // Sort by date descending
            paging: true,
            pageLength: 25,
            ordering: true,
            info: true,
            searching: true,
            language: {
                emptyTable: "No orders found",
                zeroRecords: "No matching records found"
            }
        });

        $(".filter-btn").click(function() {
            var status = $(this).attr("data-status");
            $(".filter-btn").removeClass("active");
            $(this).addClass("active");

            if (status === "all") {
                ordersTable.search("").columns().search("").draw();
            } else {
                // Search in column 4 (Status column) - case insensitive
                ordersTable.column(4).search(status, false, false).draw();
            }
        });
    }

    // Auto hide success message after 3 seconds
    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 3000);
});
