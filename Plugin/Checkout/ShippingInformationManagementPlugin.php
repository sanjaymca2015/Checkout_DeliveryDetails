<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Plugin\Checkout;

use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Model\ShippingInformationManagement;
use Magento\Quote\Api\CartRepositoryInterface;

/**
 * Class ShippingInformationManagementPlugin
 *
 * Saves delivery details from checkout shipping address extension attributes onto the quote.
 */
class ShippingInformationManagementPlugin
{
    private CartRepositoryInterface $quoteRepository;

    /**
     * ShippingInformationManagementPlugin constructor.
     */
    public function __construct(CartRepositoryInterface $quoteRepository)
    {
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * Before plugin for ShippingInformationManagement::saveAddressInformation
     *
     * @param ShippingInformationManagement $subject
     * @param int $cartId
     * @param ShippingInformationInterface $addressInformation
     * @return array
     */
    public function beforeSaveAddressInformation(
        ShippingInformationManagement $subject,
        int $cartId,
        ShippingInformationInterface $addressInformation
    ): array {
        $shippingAddress = $addressInformation->getShippingAddress();
        $extensionAttributes = $shippingAddress->getExtensionAttributes();

        if ($extensionAttributes === null) {
            return [$cartId, $addressInformation];
        }

        $quote = $this->quoteRepository->getActive($cartId);
        $quote->setDeliveryDate($extensionAttributes->getDeliveryDate());
        $quote->setDeliveryTimeSlot($extensionAttributes->getDeliveryTimeSlot());
        $quote->setDeliveryInstructions($extensionAttributes->getDeliveryInstructions());
        $this->quoteRepository->save($quote);

        return [$cartId, $addressInformation];
    }
}
