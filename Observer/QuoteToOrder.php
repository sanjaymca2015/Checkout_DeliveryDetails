<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Observer to copy delivery details from quote to order.
 */
class QuoteToOrder implements ObserverInterface
{
    /**
     * Copy delivery details from the quote to the order.
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $event = $observer->getEvent();

        $quote = $event->getQuote() ?? $observer->getQuote();
        $order = $event->getOrder() ?? $observer->getOrder();

        if ($quote === null || $order === null) {
            return;
        }

        $order->setDeliveryDate($quote->getDeliveryDate());
        $order->setDeliveryTimeSlot($quote->getDeliveryTimeSlot());
        $order->setDeliveryInstructions($quote->getDeliveryInstructions());
    }
}
