/**
 * Status.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Source;
use Magento\Framework\Data\OptionSourceInterface;

    /**
     * Status class
     * @implements OptionSourceInterface
     */
class Status implements OptionSourceInterface
{
    
        /**
         * toOptionArray method
         * @return void
         */
public function toOptionArray()
    {
        return [
            [
                'value' => 1,
                'label' => __('Active')
            ], [
                'value' => 0,
                'label' => __('Inactive')
            ]
        ];
    }
}
