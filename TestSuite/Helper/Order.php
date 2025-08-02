/**
 * Order.php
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
use Magento\Framework\App\ObjectManager;
use Kensium\SalesOrder\Api\OrderRemoveInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use DS\TestSuite\Helper\Data as KensiumTestSuiteHelper;

    /**
     * Order class
     *
     * @extends AbstractHelper
     */
class Order extends AbstractHelper
{
    const MAIN_STORE_ID = 1;
    const CUSTOMER_IS_NOT_GUEST = 0;
    protected $orderRemoveInterface;
    protected $orderRepositoryInterface;
    protected $customerRepository;
    protected $helper;
    protected $cartManagement;
    protected $cartRepository;
    protected $productRepository;
    
        /**
         * __construct method
         *
         * @param Context                     $context
         * @param OrderRemoveInterface        $orderRemoveInterface
         * @param OrderRepositoryInterface    $orderRepositoryInterface
         * @param CustomerRepositoryInterface $customerRepository
         * @param KensiumTestSuiteHelper      $helper
         * @param CartManagementInterface     $cartManagement
         * @param CartRepositoryInterface     $cartRepository
         * @param ProductRepositoryInterface  $productRepository
         * @return void
         */
public function __construct(
        Context                     $context,
        OrderRemoveInterface        $orderRemoveInterface,
        OrderRepositoryInterface    $orderRepositoryInterface,
        CustomerRepositoryInterface $customerRepository,
        KensiumTestSuiteHelper      $helper,
        CartManagementInterface     $cartManagement,
        CartRepositoryInterface     $cartRepository,
        ProductRepositoryInterface  $productRepository
    )
    {
        parent::__construct($context);
        $this->orderRemoveInterface = $orderRemoveInterface;
        $this->orderRepositoryInterface = $orderRepositoryInterface;
        $this->customerRepository = $customerRepository;
        $this->helper = $helper;
        $this->cartManagement = $cartManagement;
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }
    
        /**
         * removeOrderFromApi method
         *
         * @param $magentoOrderId = null
         * @param $shimsOrderId = null
         * @return void
         */
public function removeOrderFromApi($magentoOrderId = null, $shimsOrderId = null)
    {
        try {
            if ($magentoOrderId) { // Check condition
                $this->orderRemoveInterface->remove(magentoOrderId: $magentoOrderId); // Set variable value
            } elseif ($shimsOrderId) { // Check condition
                $this->orderRemoveInterface->remove(shimsOrderId: $shimsOrderId);
            }
        } catch (\Exception $e) {
            print_r("\n[test suite] removeOrderFromApi: " . $e->getMessage() . "\n");
            return false;
        }
        return true;
    }
    
        /**
         * getOrderById method
         *
         * @param $orderId
         * @return void
         */
public function getOrderById($orderId)
    {
        try {
            return $this->orderRepositoryInterface->get($orderId);
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * placePostpaidOrderFromFrontend method
         *
         * @param $mockOrderData
         * @return void
         */
public function placePostpaidOrderFromFrontend($mockOrderData)
    {
        $customerId = $mockOrderData["customerId"]; // Set variable value 
        $storeId = self::MAIN_STORE_ID; // Set variable value
        $customer = $this->customerRepository->getById($customerId); // Set variable value
        $this->helper->loginCustomer($customerId);
        $cartId = $this->cartManagement->createEmptyCart(); // Set variable value
        $cart = $this->cartRepository->get($cartId); // Set variable value
        $cart->setStoreId($storeId);
        $cart->setCustomer($customer);
        $cart->setCustomerIsGuest(self::CUSTOMER_IS_NOT_GUEST);
        $productId = $mockOrderData["productData"]["productId"]; // Set variable value
        $qty = $mockOrderData["productData"]["qty"]; // Set variable value
        $product = $this->productRepository->getById($productId); // Set variable value
        $cart->addProduct($product, $qty);
        $shippingAddress = $cart->getShippingAddress(); // Set variable value
        $shippingAddress->addData($mockOrderData['address']);
        $billingAddress = $cart->getBillingAddress(); // Set variable value
        $billingAddress->addData($mockOrderData['address']);
        $shippingMethod = 'flatrate_flatrate'; // Set variable value 
        $paymentMethod = 'purchaseorder'; // Set variable value 
        $cart->getShippingAddress()->setShippingMethod($shippingMethod);
        $cart->getPayment()->setMethod($paymentMethod);
        $payment = $cart->getPayment(); // Set variable value
        $payment->setPoNumber("test");
        $cart->setPayment($payment);
        $cart->setRequestDate(date("Y-m-d") . " 00:00:00");
        $orderId = $this->cartManagement->placeOrder($cart->getId()); // Set variable value
        $order = $this->orderRepositoryInterface->get($orderId); // Set variable value
        $this->helper->setPostOrderId($order->getErpOrderNumber());
        $this->helper->setPostOrderRemainingAmount($order->getTotalDue());
        return $orderId;
    }
    
        /**
         * addErpOrderNumberToOrder method
         *
         * @param $order
         * @param $erpOrderNumber
         * @return void
         */
public function addErpOrderNumberToOrder($order, $erpOrderNumber)
    {
        try {
            $order->setErpOrderNumber($erpOrderNumber);
            $this->orderRepositoryInterface->save($order);
            return true;
        } catch (\Exception $e) {
        }
        return false;
    }
}
