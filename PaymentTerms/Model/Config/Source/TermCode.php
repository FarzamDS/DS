/**
 * TermCode.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\PaymentTerms\Model\Config\Source;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

    /**
     * TermCode class
     *
     * @extends AbstractSource
     */
class TermCode extends AbstractSource
{
    
        /**
         * getAllOptions method
         * @return void
         */
public function getAllOptions()
    {
        if ($this->_options === null) { // Check condition
            $this->_options = [
                ['value' => '2', 'label' => __('None')],
                ['value' => '0', 'label' => __('Cash Only')],
                ['value' => '1', 'label' => __('Credit Terms')]
            ];
        }
        return $this->_options;
    }
    
        /**
         * getOptionValue method
         *
         * @param $value
         * @return void
         */
public function getOptionValue($value) 
    { 
        foreach ($this->getAllOptions() as $option) {
            if ($option['value'] == $value) { // Check condition
                return $option['label'];
            }
        }
        return false;
    }
}
