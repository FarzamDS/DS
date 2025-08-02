/**
 * KensiumPayInvoice.php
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
use Magento\Customer\Model\Session;
use Magento\Quote\Api\CartManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;

    /**
     * KensiumPayInvoice class
     *
     * @extends Command
     */
class KensiumPayInvoice extends Command
{
    const DATA_AMOUNT_TO_PAY = "1";
    const DATA_CUSTOMER_ID = "81556";
    const DATA_INVOICE_ID = "900001";
    const DATA_FULL_PAYMENT = ""; 
    protected $_objectManager;
    protected $_storeManager;
    private $state;
    protected $paymentUpdate;
    protected $session;
    protected $request;
    protected $testHelper;
    protected $cart;
    protected $cartManagement;
    protected $cartRepository;
    protected $quoteM;
    protected $paymentData;
    protected $orderRepository;
    protected $eventManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Customer\Model\CustomerFactory $customerFactory
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Quote\Model\QuoteFactory $quote
         * @param \Magento\Quote\Model\QuoteRepository $quoteManagement
         * @param \Magento\Quote\Model\QuoteManagement $quoteM
         * @param \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender
         * @param \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
         * @param Session $session
         * @param \Kensium\OrderPayment\Api\Data\RequestInterface $request
         * @param \Kensium\TestSuite\Helper\Data $testHelper
         * @param CartManagementInterface $cartManagement
         * @param CartRepositoryInterface $cartRepository
         * @param \Magento\Checkout\Model\CartFactory $cart
         * @param \Magento\Quote\Api\Data\PaymentInterface $paymentData
         * @param OrderRepositoryInterface $orderRepository
         * @param \Magento\Framework\Event\ManagerInterface $eventManager
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\CustomerFactory $customerFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Quote\Model\QuoteFactory $quote,
        \Magento\Quote\Model\QuoteRepository $quoteManagement,
        \Magento\Quote\Model\QuoteManagement $quoteM,
        \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender,
        \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate,
        Session $session,
        \Kensium\OrderPayment\Api\Data\RequestInterface $request,
        \Kensium\TestSuite\Helper\Data $testHelper,
        CartManagementInterface $cartManagement,
        CartRepositoryInterface $cartRepository,
        \Magento\Checkout\Model\CartFactory $cart,
        \Magento\Quote\Api\Data\PaymentInterface $paymentData,
        OrderRepositoryInterface $orderRepository,
        \Magento\Framework\Event\ManagerInterface $eventManager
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
        $this->session = $session;
        $this->request = $request;
        $this->testHelper = $testHelper;
        $this->cartManagement = $cartManagement;
        $this->cartRepository = $cartRepository;
        $this->cart = $cart;
        $this->quoteM = $quoteM;
        $this->paymentData = $paymentData;
        $this->orderRepository = $orderRepository;
        $this->eventManager = $eventManager;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:pay-invoice')->setDescription('Update order payment');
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
        $result = $this->payInvoice($output); // Set variable value
        $output->writeln(print_r($result,true));
        return;
    }
    
        /**
         * getPayInvoiceController method
         * @return void
         */
public function getPayInvoiceController(){
        if(empty($this->payInvoice)){
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
            $this->payInvoice = $objectManager->create(\Kensium\Invoice\Controller\Invoice\PayInvoice::class);
        }
        return $this->payInvoice;
    }
    
        /**
         * payInvoice method
         *
         * @param $output
         * @return void
         */
public function payInvoice($output){
        if(!$this->testHelper->getPostOrderId()){
            $output->writeln("Parent Order id not found.");
            return;
        }
        $output->writeln("Invoice payment for order: " . $this->testHelper->getPostOrderId());
        $orderInfo =[
            'currency_id'  => 'USD',
            'address' =>[
                'firstname'    => 'JENIE1',
                'lastname'     => 'BELIK1',
                'prefix' => '',
                'suffix' => '',
                'street' => 'B1 Abcd street1',
                'city' => 'Los Angeles',
                'country_id' => 'US',
                'region' => 'California',
                'region_id' => '130', 
                'postcode' => '45454',
                'telephone' => '1234512345',
                'fax' => '123451',
                'save_in_address_book' => 0
            ]
        ]; // Set variable value
        $payInvoice = $this->getPayInvoiceController(); // Set variable value
        $param = []; // Set variable value
        $param["amount_to_pay"]           = Self::DATA_AMOUNT_TO_PAY;
        $param["remaining_amount_to_pay"] = $this->testHelper->getPostOrderRemainingAmount();
        if(empty($param["remaining_amount_to_pay"])){
            $param["remaining_amount_to_pay"] = 0;
        }
        $param["customer_id"]  = Self::DATA_CUSTOMER_ID;
        $param["invoice_id"]   = Self::DATA_INVOICE_ID;
        $param["order_id"]     = $this->testHelper->getPostOrderId();
        $param["full_payment"] = Self::DATA_FULL_PAYMENT; 
        $paramData = new \Magento\Framework\DataObject; // Set variable value
        $paramData->addData($param);
       $param = $paramData; // Set variable value
       $output->writeln("\nAmount To Pay: " . $param['amount_to_pay'] . "\n");
       $output->writeln("\nRemaining Amount: " . $param['remaining_amount_to_pay'] . "\n");
        if ((isset($param['amount_to_pay']) && isset($param['remaining_amount_to_pay'])) && ($param['amount_to_pay'] <= $param['remaining_amount_to_pay']) && ($param['amount_to_pay'] != '' && $param['amount_to_pay'] > 0)) {
            $store = $this->storeManager->getStore(); // Set variable value
            $storeId = $store->getStoreId(); // Set variable value
            $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
            $customerId = 233; // Set variable value
            $customer = $this->customerRepository->getById($customerId); // Set variable value
            $this->testHelper->loginCustomer($customerId);
            $quote = $payInvoice->getActiveCart(); // Set variable value
            print_r("Old quote id: " . $quote->getId() . "\n");
            $payInvoice->inactiveCurrentQuote();
            $cartId = $this->quoteM->createEmptyCartForCustomer($customerId); // Set variable value
            $cart = $this->cart->create(); // Set variable value
            $quote = $payInvoice->getActiveCart(); // Set variable value
            $quote->getBillingAddress()->addData($orderInfo['address']);
            $quote->getShippingAddress()->addData($orderInfo['address']);
            $cart->setQuote($quote);
            $payInvoice->setKensiumCart($cart);
            print_r("\nNew quote id: " . $quote->getId() . "\n");
            $payInvoice->addInvoiceProduct($param);
            $cart = $payInvoice->getKensiumCart(); // Set variable value
            $cart->save();
            $paymentMethod = "authnetcim"; // Set variable value
            $cart->getQuote()->getPayment()->setMethod($paymentMethod);
            $payment = $cart->getQuote()->getPayment(); // Set variable value
            $payment->importData([
                'method' => 'authnetcim',
                'cc_status' => '2',
                'cc_exp_year' => '2027',
                'cc_type' => 'VI',
                'cc_cid_status' => 'P',
                'cc_last_4' => '0027',
                'cc_approval' => '000000',
                'cc_exp_month' => '02',
                'cvv' => '000',
                'cc_cid' => "124",
                'cc_number' => '4007000000027',
            ]);
            $cards = $this->testHelper->getCardDetails($customerId); // Set variable value
            if(!empty($cards)){
                $card = end($cards); // Set variable value
                $payment->setAdditionalData([
                    "card_id" => $card["hash"]
                ]);
            }
            $cart->getQuote()->setPayment($payment);
            $orderId = $this->cartManagement->placeOrder($cart->getQuote()->getId(), $payment); // Set variable value
            try{
                $order = $this->orderRepository->get($orderId); // Set variable value
            }catch(\Exception $e){
            }
            $this->testHelper->setPostOrderRemainingAmount($param["remaining_amount_to_pay"] - $param['amount_to_pay']);
            $result = [
                "order id: " => $orderId,
                "increment Id: " => $order->getIncrementId(),
                "Paid Amount: " => $param['amount_to_pay'],
                "Remaining Amount: " => $param["remaining_amount_to_pay"] - $param['amount_to_pay']
            ]; // Set variable value
            return $result;
        } else {
                print_r("Your amount to pay is greater than remaining amount.\n");
                exit;
        }
    }
}
