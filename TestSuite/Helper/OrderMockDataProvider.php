/**
 * OrderMockDataProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

    /**
     * OrderMockDataProvider class
     *
     * @extends AbstractHelper
     */
class OrderMockDataProvider extends AbstractHelper
{
    
        /**
         * __construct method
         *
         * @param Context $context
         * @return void
         */
public function __construct(
        Context $context
    )
    {
        parent::__construct($context);
    }
    
        /**
         * getMagentoOrderIdForOrderRemove method
         * @return void
         */
public function getMagentoOrderIdForOrderRemove()
    {
        return "699";
    }
    
        /**
         * getMockCustomerIdForOrderPlace method
         * @return void
         */
public function getMockCustomerIdForOrderPlace(){
        return 191;
    }
    
        /**
         * getMockProductDataForPlaceOrder method
         * @return void
         */
public function getMockProductDataForPlaceOrder(){
        return [
            "productId" => 7230,
            "qty" => 1
        ];
    }
    
        /**
         * getMockOrderPlaceData method
         * @return void
         */
public function getMockOrderPlaceData()
    {
        return $orderInfo = [
            'currency_id' => 'USD',
            'address' => [
                'firstname' => 'Test',
                'lastname' => 'Test',
                'prefix' => '',
                'suffix' => '',
                'street' => 'B1 Abcd street',
                'city' => 'Los Angeles',
                'country_id' => 'US',
                'region' => 'California',
                'region_id' => '130', 
                'postcode' => '45454',
                'telephone' => '1234512345',
                'fax' => '12345',
                'save_in_address_book' => 1
            ]
        ]; // Set variable value
    }
}
