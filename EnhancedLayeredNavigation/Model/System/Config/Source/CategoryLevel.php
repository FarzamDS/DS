/**
 * CategoryLevel.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedLayeredNavigation\Model\System\Config\Source;
use Magento\Framework\Data\OptionSourceInterface;

    /**
     * CategoryLevel class
     * @implements OptionSourceInterface
     */
class CategoryLevel implements OptionSourceInterface
{
    
        /**
         * toOptionArray method
         * @return void
         */
public function toOptionArray()
    {
        return [
            [
                'value' => '1',
                'label' => __('1')
            ],
            [
                'value' => '2',
                'label' => __('2')
            ],
            [
                'value' => '3',
                'label' => __('3')
            ],
            [
                'value' => '4',
                'label' => __('4')
            ],
            [
                'value' => '5',
                'label' => __('5')
            ],
            [
                'value' => '6',
                'label' => __('6')
            ],
            [
                'value' => '7',
                'label' => __('7')
            ],
            [
                'value' => '8',
                'label' => __('9')
            ],
            [
                'value' => '9',
                'label' => __('9')
            ],
            [
                'value' => '10',
                'label' => __('10')
            ]
        ];
    }
}
