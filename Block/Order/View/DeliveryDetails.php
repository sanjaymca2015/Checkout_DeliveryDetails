<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Block\Order\View;

use Magento\Framework\View\Element\Template;
use Magento\Framework\Registry;
use Magento\Sales\Api\Data\OrderInterface;

/**
 * Frontend order view delivery details block.
 */
class DeliveryDetails extends Template
{
    private Registry $registry;

    /**
     * DeliveryDetails constructor.
     */
    public function __construct(
        Template\Context $context,
        Registry $registry,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->registry = $registry;
    }

    /**
     * Get current order
     */
    public function getOrder(): ?OrderInterface
    {
        return $this->registry->registry('current_order');
    }
}
