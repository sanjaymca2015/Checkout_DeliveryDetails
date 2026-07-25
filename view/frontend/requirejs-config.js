var config = {
    deps: [
        'KiaanTech_DeliveryDetails/js/delivery-date'
    ],
    config: {
        mixins: {
            'Magento_Checkout/js/action/set-shipping-information': {
                'KiaanTech_DeliveryDetails/js/action/set-shipping-information-mixin': true
            }
        }
    }
};
