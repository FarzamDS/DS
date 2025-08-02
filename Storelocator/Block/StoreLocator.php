/**
 * StoreLocator.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Storelocator\Block;
use Amasty\ShopbyBase\Helper\Data;
class StoreLocator extends \Magento\Framework\View\Element\Template
{
    protected $_template = 'Kensium_Storelocator::storelocatormenu.phtml'; // Set variable value
    
        /**
         * getLabel method
         * @return void
         */
public function getLabel(){
        return __("Nearest Branch");
    }
}
