define([
    'jquery',
    'mage/calendar'
], function ($) {
    'use strict';

    return function () {
        $(document).ready(function () {
            $(document).on('focus', 'input[name="custom_attributes[delivery_date]"]', function () {
                if (!$(this).hasClass('hasDatepicker')) {
                    $(this).calendar({
                        dateFormat: 'yy-mm-dd',
                        minDate: 0,
                        changeMonth: true,
                        changeYear: true
                    });
                }
            });
        });
    };
});
