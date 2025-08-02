/**
 * KensiumShippingTest5.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Command;
use Symfony\Component\Console\Command\Command;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use DS\TestSuite\Helper\Data as TestSuiteHelper;

    /**
     * KensiumShippingTest5 class
     *
     * @extends Command
     */
class KensiumShippingTest5 extends Command
{
    private $cartManagement;
    private $cartRepository;
    private $customerRepository;
    private $productRepository;
    private $state;
    private $orderRepository;
    private $helper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param CartManagementInterface $cartManagement
         * @param CartRepositoryInterface $cartRepository
         * @param CustomerRepositoryInterface $customerRepository
         * @param ProductRepositoryInterface $productRepository
         * @param OrderRepositoryInterface $orderRepository
         * @param TestSuiteHelper $helper
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        CartManagementInterface $cartManagement,
        CartRepositoryInterface $cartRepository,
        CustomerRepositoryInterface $customerRepository,
        ProductRepositoryInterface $productRepository,
        OrderRepositoryInterface $orderRepository,
        TestSuiteHelper $helper
    ) {
        parent::__construct();
        $this->cartManagement = $cartManagement;
        $this->cartRepository = $cartRepository;
        $this->customerRepository = $customerRepository;
        $this->productRepository = $productRepository;
        $this->state = $state;
        $this->orderRepository = $orderRepository;
        $this->helper = $helper;
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:shipping-test5')->setDescription('Place order using Pay on account');
        parent::configure();
    }
    
        /**
         * execute method
         *
         * @param \Symfony\Component\Console\Input\InputInterface $input
         * @param \Symfony\Component\Console\Output\OutputInterface $output
         * @return void
         */
protected function execute(\Symfony\Component\Console\Input\InputInterface $input, \Symfony\Component\Console\Output\OutputInterface $output)
    {
        $this->state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        $orderInfo =[
            'currency_id'  => 'USD',
            'address' =>[
                'firstname'    => 'JENIE',
                'lastname'     => 'BELIK',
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
        $customerId = 233; // Set variable value 
        $storeId = 1; // Set variable value 
        $customer = $this->customerRepository->getById($customerId); // Set variable value
        $customer->setCustomAttribute('customer_truck_shipping_flag', false);
        $customer->setCustomAttribute('customer_truck_shipping_cost', 50);
        $this->customerRepository->save($customer);
        $this->helper->setGlobalShippingCost(20);
        $this->helper->setGlobalShippingAvailable(false);
        $this->helper->flushConfigCache();
        $this->helper->loginCustomer($customerId);
        $cartId = $this->cartManagement->createEmptyCart(); // Set variable value
        $cart = $this->cartRepository->get($cartId); // Set variable value
        $cart->setStoreId($storeId);
        $cart->setCustomer($customer);
        $cart->setCustomerIsGuest(0);
        $productId = 7230; // Set variable value 
        $qty = 1; // Set variable value
        $product = $this->productRepository->getById($productId); // Set variable value
        $cart->addProduct($product, $qty);
        $shippingAddress = $cart->getShippingAddress(); // Set variable value
        $shippingAddress->addData($orderInfo['address']);
        $billingAddress = $cart->getBillingAddress(); // Set variable value
        $billingAddress->addData($orderInfo['address']);
        $shippingMethod = 'truck_shipping_truck_shipping'; // Set variable value 
        $paymentMethod  = 'purchaseorder'; // Set variable value 
        $cart->getShippingAddress()->setShippingMethod($shippingMethod);
        $cart->getPayment()->setMethod($paymentMethod);
        $payment = $cart->getPayment(); // Set variable value
        $payment->setPoNumber("test");
        $cart->setPayment($payment);
        $cart->setRequestDate(date("Y-m-d") . " 00:00:00");
        $orderId = $this->cartManagement->placeOrder($cart->getId()); // Set variable value
        $order = $this->orderRepository->get($orderId); // Set variable value
        $output->writeln("\n\n\n");
        $output->writeln('Shipping Test Case 5.');
        $output->writeln('Order placed successfully.');
        $output->writeln('Order ID: ' . $orderId);
        $output->writeln('Increment Id: ' . $order->getIncrementId());
        $output->writeln('Erp Order Number: ' . $order->getErpOrderNumber());
        $output->writeln('Order Freight: '    . $order->getShippingAmount());
        $output->writeln("\n");
        $output->writeln('Global Shipping Flag: '    . $this->helper->isGlobalShippingAvailable());
        $output->writeln('Global Shipping Amount: '    . $this->helper->getGlobalShippingCost());
        $output->writeln('Customer Shipping Flag: ' . $customer->getCustomAttribute('customer_truck_shipping_flag')->getValue());
        $output->writeln('Customer Shipping Amount: ' . $customer->getCustomAttribute('customer_truck_shipping_cost')->getValue());
        $output->writeln("\n\n\n");
        $this->helper->setPostOrderId($order->getErpOrderNumber());
        $this->helper->setPostOrderRemainingAmount($order->getTotalDue());
        $output->writeln('Erp order number saved.');
    }
}
