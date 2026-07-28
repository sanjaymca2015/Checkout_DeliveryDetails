<?php
declare(strict_types=1);

namespace KiaanTech\DeliveryDetails\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

/**
 * Helper Data
 *
 * Provides configuration helpers for delivery details.
 */
class Data extends AbstractHelper
{
    public const XML_PATH_ENABLE = 'deliverydetails/general/enable';
    public const XML_PATH_TIME_SLOTS = 'deliverydetails/general/time_slots';

    /**
     * Check if module is enabled
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get delivery time slots from admin configuration
     *
     * Admin Format:
     * 9-12|9 AM - 12 PM
     * 12-3|12 PM - 3 PM
     * 3-6|3 PM - 6 PM
     *
     * @return array<int,array<string,string>>
     */
    public function getTimeSlotOptions(): array
    {
        $config = (string)$this->scopeConfig->getValue(
            self::XML_PATH_TIME_SLOTS,
            ScopeInterface::SCOPE_STORE
        );

        $options = [];

        if ($config === '') {
            return $options;
        }

        $rows = preg_split('/\r\n|\r|\n/', trim($config));

        if ($rows === false) {
            return $options;
        }

        foreach ($rows as $row) {
            $row = trim((string)$row);

            if ($row === '') {
                continue;
            }

            $parts = explode('|', $row, 2);

            if (count($parts) !== 2) {
                continue;
            }

            $options[] = [
                'value' => trim($parts[0]),
                'label' => trim($parts[1]),
            ];
        }

        return $options;
    }
}
