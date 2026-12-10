(function () {
    'use strict';

    if (typeof window.jQuery === 'undefined') {
        return;
    }

    jQuery(function ($) {
        var $form = $('#application-form');

        if ($form.length) {
            $form.on('submit', function (event) {
                var form = this;
                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                }
            });

            $('.error-summary').trigger('focus');
        }

        $('#print-button').on('click', function () {
            window.print();
        });
    });
}());
