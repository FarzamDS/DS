/**
 * OrderAssertion.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Bootstrap;
use DS\TestSuite\Helper\Customer;
use Kensium\SalesOrder\Model\OrderRemove;

    /**
     * OrderAssertion class
     *
     * @extends AssertHelper
     */
class OrderAssertion extends AssertHelper
{
    protected $customerHelper;
    protected $companyAssertion;
    protected $customerAssertion;
    
        /**
         * checkOrderRemoveApiAssertion method
         *
         * @param $order
         * @return void
         */
public function checkOrderRemoveApiAssertion($order)
    {
        $this->assertEquals(
            OrderRemove::ORDER_STATUS_HOLD,
            $order->getStatus()
        );
    }
}
