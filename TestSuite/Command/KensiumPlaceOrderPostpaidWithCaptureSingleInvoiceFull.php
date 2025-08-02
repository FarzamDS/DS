/**
 * KensiumPlaceOrderPostpaidWithCaptureSingleInvoiceFull.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Command;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\ObjectManagerInterface;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * KensiumPlaceOrderPostpaidWithCaptureSingleInvoiceFull class
     *
     * @extends Command
     */
class KensiumPlaceOrderPostpaidWithCaptureSingleInvoiceFull extends Command
{
    const CUSTOMER_EMAIL = "farzammoeen1993+1@gmail.com";
    const PRODUCT_ID     = "77911";
    const PRODUCT_QTY    = "1";
    const PAYMENT_TYPE   = "purchaseorder";
    const ORDER_CODE = "C";
    const ORDER_STATUS = "complete";
    const ORDER_REMAINING_AMOUNT = "100";
    protected $_objectManager;
    protected $_storeManager;
    private $state;
    protected $paymentUpdate;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Customer\Model\CustomerFactory $customerFactory
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Quote\Model\QuoteFactory $quote
         * @param \Magento\Quote\Model\QuoteManagement $quoteManagement
         * @param \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender
         * @param \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\CustomerFactory $customerFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Quote\Model\QuoteFactory $quote,
        \Magento\Quote\Model\QuoteManagement $quoteManagement,
        \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender,
        \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
    ) {
        $this->storeManager = $storeManager;
        $this->customerFactory = $customerFactory;
        $this->productRepository = $productRepository;
        $this->customerRepository = $customerRepository;
        $this->quote = $quote;
        $this->quoteManagement = $quoteManagement;
        $this->orderSender = $orderSender;
        $this->state = $state;
        $this->paymentUpdate = $paymentUpdate;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:placeorder-postpaid-singleinvoice-full')->setDescription('Place order using Pay on account using single invoice full');
        parent::configure();
    }
    
        /**
         * execute method
         *
         * @param InputInterface $input
         * @param OutputInterface $output
         * @return void
         */
protected function execute(InputInterface $input, OutputInterface $output)
    {   
        $this->state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        $orderInfo =[
            'currency_id'  => 'USD',
            'email'        => Self::CUSTOMER_EMAIL, 
            'requested_date' => date("Y-m-d") . " 00:00:00",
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
            ],
            'items'=>
                [
                    ['product_id'=> Self::PRODUCT_ID,'qty'=> Self::PRODUCT_QTY], 
                ]
        ]; // Set variable value
        $orderData = $this->createOrder($orderInfo); // Set variable value
        $output->writeln("Order Data: " . print_r($orderData,true));
        $this->updatePayment($orderData);
        $output->writeln("Success!!!");
        return;
    }
    
        /**
         * createOrder method
         *
         * @param $orderInfo
         * @return void
         */
public function createOrder($orderInfo) {
        $store = $this->storeManager->getStore(); // Set variable value
        $storeId = $store->getStoreId(); // Set variable value
        $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
        $customer = $this->customerFactory->create(); // Set variable value
        $customer->setWebsiteId($websiteId);
        $customer->loadByEmail($orderInfo['email']);
        if(!$customer->getId()){
            $customer->setWebsiteId($websiteId)
                    ->setStore($store)
                    ->setFirstname($orderInfo['address']['firstname'])
                    ->setLastname($orderInfo['address']['lastname'])
                    ->setEmail($orderInfo['email'])
                    ->setPassword($orderInfo['email']);
            $customer->save();
        }
        $quote = $this->quote->create(); // Set variable value 
        $quote->setStore($store); 
        $customer= $this->customerRepository->getById($customer->getId()); // Set variable value
        $quote->setCurrency();
        $quote->assignCustomer($customer); 
        foreach($orderInfo['items'] as $item){ // Iterate through items
            $product=$this->productRepository->getById($item['product_id']); // Set variable value
            if(!empty($item['super_attribute']) ) {
                $buyRequest = new \Magento\Framework\DataObject($item); // Set variable value
                $quote->addProduct($product,$buyRequest);
            } else {
                $quote->addProduct($product,intval($item['qty']));
            }
        }
        $quote->getBillingAddress()->addData($orderInfo['address']);
        $quote->getShippingAddress()->addData($orderInfo['address']);
        $shippingAddress=$quote->getShippingAddress(); // Set variable value
        $shippingAddress->setCollectShippingRates(true)
                        ->collectShippingRates()
                        ->setShippingMethod('flatrate_flatrate'); 
        $quote->setPaymentMethod(Self::PAYMENT_TYPE); 
        $quote->setInventoryProcessed(false); 
        $quote->save(); 
        $quote->getPayment()->importData($this->getPaymentData(Self::PAYMENT_TYPE));
        $quote->collectTotals()->save();
        $order = $this->quoteManagement->submit($quote); // Set variable value
        $order->setErpOrderNumber(time());
        $order->save();
        $this->orderSender->send($order);
        $orderId = $order->getIncrementId(); // Set variable value
        $erpOrderNumber = $order->getErpOrderNumber(); // Set variable value
        if($orderId){ // Check condition
            $result['success']        = $orderId;
            $result['erpOrderNumber'] = $erpOrderNumber;
        }else{
            $result = ['error'=>true,'msg'=>'Error occurs for Order placed']; // Set variable value
        }
        return $result;
    }
    
        /**
         * updatePayment method
         *
         * @param $order
         * @return void
         */
public function updatePayment($order){
        $request = [
            "order_code"      => Self::ORDER_CODE,
            "order_number"    => $order["erpOrderNumber"],
            "order_status"    => Self::ORDER_STATUS,
            "remainingamount" => Self::ORDER_REMAINING_AMOUNT,
            "order_items" => [
                [
                    "originalquantity" => Self::PRODUCT_QTY,
                    "quantity" => Self::PRODUCT_QTY,
                    "itemname" => Self::PRODUCT_ID
                ]
            ]
        ]; // Set variable value
        $this->paymentUpdate->getPaymentUpdateDetails($request);
        return;
    }
    
        /**
         * getPaymentData method
         *
         * @param $paymentType
         * @return void
         */
public function getPaymentData($paymentType){
        if($paymentType == "authnetcim"){ // Check condition
            return [
                'method' => 'authnetcim',
                'cc_status' => '2',
                'cc_exp_year' => '2027',
                'cc_type' => 'VI',
                'cc_cid_status' => 'P',
                'cc_last_4' => '0027',
                'cc_approval' => '000000',
                'cc_exp_month' => '02',
                'cvv' => '000',
                'cc_cid' => "123",
                'cc_number' => '4007000000027'
            ]; // Set variable value
        } else{
            return [
                'method' => $paymentType,
                'po_number' => time()
            ];
        }
    }
}
