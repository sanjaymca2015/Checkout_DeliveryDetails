define([
    'mage/utils/wrapper',
    'Magento_Checkout/js/model/quote'
], function (wrapper, quote) {
    'use strict';

    function getCustomAttributeValue(customAttributes, code) {

        if (!customAttributes) {
            return '';
        }

            if (customAttributes[code]) {
            return customAttributes[code].value || customAttributes[code];
        }

            if (Array.isArray(customAttributes)) {
            for (var i = 0; i < customAttributes.length; i++) {
                if (customAttributes[i].attribute_code === code) {
                    return customAttributes[i].value;
                }
            }
        }

        return '';
    }

    return function (setShippingInformationAction) {

        return wrapper.wrap(setShippingInformationAction, function (originalAction) {

            var shippingAddress = quote.shippingAddress();

            if (!shippingAddress.extension_attributes) {
                shippingAddress.extension_attributes = {};
            }

            shippingAddress.extension_attributes.delivery_date =
                getCustomAttributeValue(
                    shippingAddress.customAttributes,
                    'delivery_date'
                );

            shippingAddress.extension_attributes.delivery_time_slot =
                getCustomAttributeValue(
                    shippingAddress.customAttributes,
                    'delivery_time_slot'
                );

            shippingAddress.extension_attributes.delivery_instructions =
                getCustomAttributeValue(
                    shippingAddress.customAttributes,
                    'delivery_instructions'
                );

            return originalAction();
        });
    };
});
