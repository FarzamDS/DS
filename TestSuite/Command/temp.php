/**
 * temp.php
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
use Magento\Checkout\Model\Session as CheckoutSession;

    /**
     * KensiumPayInvoice class
     *
     * @extends Command
     */
class KensiumPayInvoice extends Command
{
    const CUSTOMER_EMAIL = "jbelik1020@gmail.com";
    const PRODUCT_ID     = "77911";
    const PRODUCT_QTY    = "1";
    const PAYMENT_TYPE   = "purchaseorder";
    const ORDER_CODE     = "C";
    const ORDER_STATUS   = "complete";
    const ORDER_REMAINING_AMOUNT = "100";
    protected $_objectManager;
    protected $_storeManager;
    private $state;
    protected $paymentUpdate;
    protected $session;
    protected $request;
    protected $testHelper;
    protected $cartManagement;
    protected $checkoutSession;
    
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
         * @param Session $session
         * @param \Kensium\OrderPayment\Api\Data\RequestInterface $request
         * @param \Kensium\TestSuite\Helper\Data $testHelper
         * @param \Magento\Quote\Api\CartManagementInterface $cartManagement
         * @param CheckoutSession $checkoutSession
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
        \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate,
        Session $session,
        \Kensium\OrderPayment\Api\Data\RequestInterface $request,
        \Kensium\TestSuite\Helper\Data $testHelper,
        \Magento\Quote\Api\CartManagementInterface $cartManagement,
        CheckoutSession $checkoutSession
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
        $this->checkoutSession = $checkoutSession;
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
        $result = $this->payInvoice(); // Set variable value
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
         * @return void
         */
public function payInvoice(){
        $payInvoice = $this->getPayInvoiceController(); // Set variable value
        $param = $this->testHelper->getInvoiceData(); // Set variable value
        if ((isset($param['amount_to_pay']) && isset($param['remaining_amount_to_pay'])) && ($param['amount_to_pay'] <= $param['remaining_amount_to_pay']) && ($param['amount_to_pay'] != '' && $param['amount_to_pay'] > 0)) {
            $store = $this->storeManager->getStore(); // Set variable value
            $storeId = $store->getStoreId(); // Set variable value
            $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
            $customer = $this->customerFactory->create(); // Set variable value
            $customer->setWebsiteId($websiteId);
            $customer->loadByEmail(\Kensium\TestSuite\Helper\Data::CUSTOMER_EMAIL);
            $this->session->setCustomerAsLoggedIn($customer);
            $payInvoice->addInvoiceProduct($param);
            $cart = $payInvoice->getKensiumCart(); // Set variable value
            $cart->saveQuote();
            $quote = $cart->getQuote(); // Set variable value
            $quote->getPayment()->importData($this->testHelper->getPaymentData(\Kensium\TestSuite\Helper\Data::PAYMENT_TYPE_CC));
            $quote->collectTotals()->save();
            $cartId = $this->checkoutSession->getQuote()->getId(); // Set variable value
            $paymentMethod = $this->getPaymentForOrder(\Kensium\TestSuite\Helper\Data::PAYMENT_TYPE_CC); // Set variable value
            $orderId = $this->cartManagement->placeOrder($cartId, $paymentMethod); // Set variable value
            if($orderId){ // Check condition
                $result['paymentOrderId']        = $orderId;
            }else{
                $result = ['error'=>true,'msg'=>'Error occurs for Order placed']; // Set variable value
            }
            return $result;
        } else {
                print_r("Your amount to pay is greater than remaining amount.");
                exit;
        }
    }
    
        /**
         * getPaymentForOrder method
         *
         * @param string $paymentMethodCode
         * @return void
         */
public function getPaymentForOrder(string $paymentMethodCode)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $payment = $objectManager->create(\Magento\Quote\Api\Data\PaymentInterface::class); // Set variable value
        $payment->setMethod($paymentMethodCode);
        return $payment;
    }
}
