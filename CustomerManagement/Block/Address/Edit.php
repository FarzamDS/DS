/**
 * Edit.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Address;
use Magento\Customer\Block\Address\Edit as AddressEdit;

    /**
     * Edit class
     *
     * @extends AddressEdit
     */
class Edit extends AddressEdit
{
    
        /**
         * getTitle method
         * @return void
         */
public function getTitle()
    {
        if ($title = $this->getData('title')) {
            return $title; // Set variable value
        }
        if ($this->getAddress()->getId()) {
            $title = __('Edit Address'); // Set variable value
        } else {
            $title = __('Add New Shipping Address'); // Set variable value
        }
        return $title;
    }
}
