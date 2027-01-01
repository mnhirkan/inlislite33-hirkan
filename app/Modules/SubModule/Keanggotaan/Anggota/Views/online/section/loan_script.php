<script>
    function initLoanTable(tabId) {
        if (tabId === 'active' && !$.fn.DataTable.isDataTable('#tbl_loans_active')) {
            setDataTable('#tbl_loans_active', [0, 7], [4, 'desc'], true);
        }
        if (tabId === 'history' && !$.fn.DataTable.isDataTable('#tbl_loans_history')) {
            setDataTable('#tbl_loans_history', [0, 6], [4, 'desc'], true);
        }
    }

    initLoanTable('active');

    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        initLoanTable($(e.target).attr('href').replace('#', ''));
    });
</script>