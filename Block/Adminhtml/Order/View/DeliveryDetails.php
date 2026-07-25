<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Block\Adminhtml\Order\View;

use Magento\Backend\Block\Template;
use Magento\Framework\Registry;
use Magento\Sales\Api\Data\OrderInterface;

/**
 * Adminhtml order view delivery details block.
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
     * Get the current order.
     */
    public function getOrder(): ?OrderInterface
    {
        return $this->registry->registry('current_order');
    }
}
