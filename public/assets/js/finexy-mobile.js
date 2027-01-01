/* =========================================================
   Finexy Mobile UI helpers  (assets/js/finexy-mobile.js)
   Progressive enhancement untuk halaman Laporan:
   - .filter-section   -> accordion (mobile) + badge "Aktif"
   - .columns-section  -> checkbox kolom tampil sebagai chips + tombol Reset
   Aman dipanggil di semua halaman: bila elemen tidak ada, tidak terjadi apa-apa.
   ========================================================= */
(function ($) {
    'use strict';

    function syncChips() {
        $('.columns-section').each(function () {
            $(this).find('input[type="checkbox"]').each(function () {
                var $cb = $(this);
                var $box = $cb.closest('.form-check');
                if ($box.length) {
                    $box.toggleClass('chip-active', $cb.is(':checked'));
                }
            });
        });
    }

    function updateAccordionBadges() {
        $('.filter-acc').each(function () {
            var $sec = $(this);
            var hasValue = false;
            $sec.find('.filter-acc-body').find('input, select, textarea').each(function () {
                var v = $(this).val();
                if (v !== null && String(v).trim() !== '') {
                    hasValue = true;
                }
            });
            $sec.toggleClass('filter-active', hasValue);
        });
    }

    function initAccordions() {
        // Hanya filter di dalam .filters-container (layout laporan standar).
        // Halaman lain (mis. Laporan Buku Tamu) memakai .filter-section untuk
        // show/hide date-month-year, sehingga TIDAK boleh dijadikan accordion.
        $('.filters-container .filter-section').each(function () {
            var $sec = $(this);
            if ($sec.data('finexyAcc')) return;

            var $h = $sec.children('h6').first();
            if (!$h.length) return;

            $sec.data('finexyAcc', 1).addClass('filter-acc');

            if (!$h.hasClass('filter-acc-head')) {
                $h.addClass('filter-acc-head').attr({ tabindex: 0, role: 'button' });
                $h.append('<i class="fas fa-chevron-down acc-chevron"></i>' +
                    '<span class="acc-active-badge">Aktif</span>');
            }

            if (!$sec.children('.filter-acc-body').length) {
                var $body = $('<div class="filter-acc-body"></div>');
                $sec.children().not($h).appendTo($body);
                $sec.append($body);
            }
        });

        $(document).off('click.finexyAcc', '.filter-acc-head')
            .on('click.finexyAcc', '.filter-acc-head', function () {
                $(this).closest('.filter-acc').toggleClass('open');
            });

        $(document).off('keydown.finexyAcc', '.filter-acc-head')
            .on('keydown.finexyAcc', '.filter-acc-head', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(this).closest('.filter-acc').toggleClass('open');
                }
            });
    }

    $(function () {
        initAccordions();
        syncChips();
        updateAccordionBadges();

        // Sinkronkan tampilan chips setiap checkbox kolom berubah (class apa pun)
        $(document).on('change.finexyChips', '.columns-section input[type="checkbox"]', function () {
            syncChips();
        });

        // "Pilih Semua Kolom"
        $(document).off('change.finexyAll', '#select_all_columns')
            .on('change.finexyAll', '#select_all_columns', function () {
                var checked = $(this).is(':checked');
                $('.columns-section input[type="checkbox"]').not(this).prop('checked', checked);
                syncChips();
            });

        // Tombol "Reset" pilihan kolom
        $(document).off('click.finexyReset', '#reset_columns')
            .on('click.finexyReset', '#reset_columns', function () {
                $('.columns-section input[type="checkbox"]').prop('checked', false);
                $('#select_all_columns').prop('checked', false).prop('indeterminate', false);
                syncChips();
            });

        // Badge "Aktif" ikut berubah saat user mengisi/mengosongkan filter
        $(document).on(
            'change.finexyBadge keyup.finexyBadge input.finexyBadge',
            '.filter-acc .filter-acc-body input, .filter-acc .filter-acc-body select, .filter-acc .filter-acc-body textarea',
            function () {
                updateAccordionBadges();
            }
        );

        // Expose ke global agar clearAllFilters() tiap view bisa memakainya
        window.finexySyncChips = syncChips;
        window.finexyUpdateBadges = updateAccordionBadges;
        window.syncChips = window.syncChips || syncChips;
        window.updateAccordionBadges = window.updateAccordionBadges || updateAccordionBadges;
    });
})(window.jQuery);
