/**
 * KensiumOrderUpdate.php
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

    /**
     * KensiumOrderUpdate class
     *
     * @extends Command
     */
class KensiumOrderUpdate extends Command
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
        \Kensium\OrderPayment\Api\Data\RequestInterface $request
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
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:order-update')->setDescription('Update order payment');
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
        $requestData = [
            "request" => [
                "order_number" => "5752943",
                "order_status" => "Received",
                "remainingamount" => "22.51",
                "order_code" => "B",
                "order_items"=> [
                    [
                        "originalquantity" => "1",
                        "quantity" => "1",
                        "itemname" => "188626"
                    ]
                ]
            ]
        ]; // Set variable value
        $this->request->setOrderNumber("5752943");
        $this->request->setOrderStatus("Received");
        $this->request->setRemainingAmount("22.51");
        $this->request->setOrderCode("B");
        $this->request->setOrderItems([
            [
                "originalquantity" => "1",
                "quantity" => "1",
                "itemname" => "188626"
            ]
        ]);
        $orderData = $this->paymentUpdate($this->request->getData()); // Set variable value
        $output->writeln("Order Data: " . print_r($orderData->getData(),true));
        $output->writeln("Success!!!");
        return;
    }
    
        /**
         * paymentUpdate method
         *
         * @param $requestData
         * @return void
         */
public function paymentUpdate($requestData){
        return $this->paymentUpdate->getPaymentUpdateDetails($requestData);
    }
}
