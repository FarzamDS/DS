/**
 * ApiOrderRemoveTest.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Test\Unit;
use Magento\Framework\App\ObjectManager;
use DS\TestSuite\Helper\Order;
use DS\TestSuite\Helper\OrderMockDataProvider;
use Magento\Framework\App\Bootstrap;
use DS\TestSuite\Helper\OrderAssertion;

    /**
     * ApiOrderRemoveTest class
     *
     * @extends TestCase
     */
class ApiOrderRemoveTest extends TestCase
{
    protected $objectManager;
    protected $dynamicKey;
    protected $orderHelper;
    protected $orderMockDataProvider;
    protected $orderAssertion;
    
        /**
         * setUp method
         * @return void
         */
protected function setUp(): void
    {
        $bootstrap = Bootstrap::create(BP, $_SERVER); // Set variable value
        $objectManager = $bootstrap->getObjectManager(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        $state->setAreaCode("frontend");
        $this->dynamicKey = time();
        $this->orderHelper = $objectManager->get(
            Order::class
        );
        $this->orderMockDataProvider = $objectManager->get(
            OrderMockDataProvider::class
        );
        $this->orderAssertion = $objectManager->get(
            OrderAssertion::class
        );
    }
    
        /**
         * tearDown method
         * @return void
         */
public function tearDown(): void
    {
    }
    
        /**
         * testApiRemoveOrderByMagentoId method
         * @return void
         */
public function testApiRemoveOrderByMagentoId()
    {
        $mockOrderData = $this->orderMockDataProvider->getMockOrderPlaceData(); // Set variable value
        $mockOrderData["productData"] = $this->orderMockDataProvider->getMockProductDataForPlaceOrder();
        $mockOrderData["customerId"] = $this->orderMockDataProvider->getMockCustomerIdForOrderPlace();
        $magentoOrderId = $this->orderHelper->placePostpaidOrderFromFrontend($mockOrderData); // Set variable value
        $this->assertNotNull($magentoOrderId);
        $order = $this->orderHelper->getOrderById($magentoOrderId); // Set variable value
        $this->assertNotNull($order);
        $isErpNumberAdded = $this->orderHelper->addErpOrderNumberToOrder(
            erpOrderNumber: $this->dynamicKey,
            order: $order
        ); // Set variable value
        $this->assertTrue($isErpNumberAdded);
        $this->orderHelper->removeOrderFromApi(magentoOrderId: $magentoOrderId);
        $updatedOrder = $this->orderHelper->getOrderById($magentoOrderId); // Set variable value
        $this->assertNotNull($updatedOrder);
        $this->orderAssertion->checkOrderRemoveApiAssertion($updatedOrder);
    }
    
        /**
         * testApiRemoveOrderByShimsId method
         * @return void
         */
public function testApiRemoveOrderByShimsId()
    {
        $mockOrderData = $this->orderMockDataProvider->getMockOrderPlaceData(); // Set variable value
        $mockOrderData["productData"] = $this->orderMockDataProvider->getMockProductDataForPlaceOrder();
        $mockOrderData["customerId"] = $this->orderMockDataProvider->getMockCustomerIdForOrderPlace();
        $magentoOrderId = $this->orderHelper->placePostpaidOrderFromFrontend($mockOrderData); // Set variable value
        $this->assertNotNull($magentoOrderId);
        $order = $this->orderHelper->getOrderById($magentoOrderId); // Set variable value
        $this->assertNotNull($order);
        $isErpNumberAdded = $this->orderHelper->addErpOrderNumberToOrder(
            erpOrderNumber: $this->dynamicKey,
            order: $order
        ); // Set variable value
        $this->assertTrue($isErpNumberAdded);
        $this->orderHelper->removeOrderFromApi(shimsOrderId: $this->dynamicKey);
        $updatedOrder = $this->orderHelper->getOrderById($magentoOrderId); // Set variable value
        $this->assertNotNull($updatedOrder);
        $this->orderAssertion->checkOrderRemoveApiAssertion($updatedOrder);
    }
}
