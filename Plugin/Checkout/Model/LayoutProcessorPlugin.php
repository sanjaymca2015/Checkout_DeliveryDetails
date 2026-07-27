<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Plugin\Checkout\Model;

use KiaanTech\DeliveryDetails\Helper\Data;
use Magento\Checkout\Block\Checkout\LayoutProcessor;

/**
 * Class LayoutProcessorPlugin
 *
 * Adds delivery details fields to the checkout shipping address form.
 */
class LayoutProcessorPlugin
{
    /**
     * @var Data
     */
    private Data $helper;

    /**
     * LayoutProcessorPlugin constructor.
     *
     * @param Data $helper
     */
    public function __construct(Data $helper)
    {
        $this->helper = $helper;
    }

    /**
     * After plugin for LayoutProcessor::process
     *
     * @param LayoutProcessor $subject
     * @param array $jsLayout
     * @return array
     */
    public function afterProcess(LayoutProcessor $subject, array $jsLayout): array
    {
        $shippingFields = &$jsLayout['components']['checkout']['children']['steps']['children']
            ['shipping-step']['children']['shippingAddress']['children']
            ['shipping-address-fieldset']['children'];

        $shippingFields['delivery_date'] = [
            'component' => 'Magento_Ui/js/form/element/date',
            'config' => [
                'customScope' => 'shippingAddress.custom_attributes',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/date',
                'id' => 'delivery_date',
                'options' => [
                    'dateFormat' => 'yy-MM-dd',
                    'minDate' => 0,
                    'changeMonth' => true,
                    'changeYear' => true,
                    'showButtonPanel' => true,
                ],
            ],
            'provider' => 'checkoutProvider',
            'dataScope' => 'shippingAddress.custom_attributes.delivery_date',
            'label' => __('Delivery Date'),
            'placeholder' => __('Select Delivery Date'),
            'formElement' => 'date',
            'dataType' => 'text',
            'visible' => true,
            'sortOrder' => 250,
            'validation' => [
                'required-entry' => true,
            ],
        ];

        $shippingFields['delivery_time_slot'] = [
            'component' => 'Magento_Ui/js/form/element/select',
            'config' => [
                'customScope' => 'shippingAddress.custom_attributes',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/select',
                'id' => 'delivery_time_slot',
            ],
            'dataScope' => 'shippingAddress.custom_attributes.delivery_time_slot',
            'label' => __('Delivery Time Slot'),
            'provider' => 'checkoutProvider',
            'visible' => true,
            'validation' => [
                'required-entry' => true,
            ],
            'options' => $this->helper->getTimeSlotOptions(),
            'sortOrder' => 260,
            'id' => 'delivery_time_slot',
        ];

        $shippingFields['delivery_instructions'] = [
            'component' => 'Magento_Ui/js/form/element/textarea',
            'config' => [
                'customScope' => 'shippingAddress.custom_attributes',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/textarea',
                'id' => 'delivery_instructions',
            ],
            'provider' => 'checkoutProvider',
            'dataScope' => 'shippingAddress.custom_attributes.delivery_instructions',
            'label' => __('Delivery Instructions'),
            'visible' => true,
            'validation' => [
                'required-entry' => false,
            ],
            'sortOrder' => 270,
        ];

        return $jsLayout;
    }
}
