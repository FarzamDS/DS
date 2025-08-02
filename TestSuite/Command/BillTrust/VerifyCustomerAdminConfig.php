/**
 * VerifyCustomerAdminConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Command\BillTrust;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\ObjectManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Customer\Model\Session;
use Kensium\BillTrustSso\Helper\Data;
use Symfony\Component\Console\Input\InputOption;

    /**
     * VerifyCustomerAdminConfig class
     *
     * @extends Command
     */
class VerifyCustomerAdminConfig extends Command
{
    const CUSTOMER_EMAIL = 'email';
    protected $_objectManager;
    protected $_storeManager;
    private $state;
    protected $paymentUpdate;
    protected $session;
    protected $request;
    protected $testHelper;
    protected $eventManager;
    protected $orderinterface;
    private $ssoHelper;
    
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
         * @param \Magento\Framework\Event\ManagerInterface $eventManager
         * @param \Magento\Sales\Api\Data\OrderInterface $orderinterface
         * @param Data $ssoHelper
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
        \Magento\Framework\Event\ManagerInterface $eventManager,
        \Magento\Sales\Api\Data\OrderInterface $orderinterface,
        Data $ssoHelper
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
        $this->eventManager = $eventManager;
        $this->orderinterface = $orderinterface;
        $this->ssoHelper = $ssoHelper;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:billtrust-customer-config')->setDescription('Verify Customer Admin Config');
        $this->addOption(
            self::CUSTOMER_EMAIL,
            null,
            InputOption::VALUE_REQUIRED,
            self::CUSTOMER_EMAIL
        );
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
        $output->writeln("Start\n");
        $email = $input->getOption(self::CUSTOMER_EMAIL); // Set variable value
        $emailEmpty = false; // Set variable value
        if(empty($email)){
            $email = 'jbelik@shop.com'; // Set variable value
            $emailEmpty = true; // Set variable value
        }
        $customer = $this->testHelper->getCustomerByEmail($email); // Set variable value
        if(empty($customer)){
            print_r("Customer not found for provided email: " . $email);
            return;
        }
        print_r("Email: " . $email . "\n");
        print_r("Mage CustomerId: " . $customer->getId() . "\n");
        print_r("Customer Level Attributes: \n");
        print_r("AN: " . $this->ssoHelper->convertAccountNumToStr($this->ssoHelper->getBilltrustAccountNumbers($customer)) . "\n");
        print_r("EN: " . $customer->getBilltrustEmailNotify() . "\n");
        print_r("EC: " . $customer->getBilltrustEmailConfirmations() . "\n");
        print_r("MP: " . $customer->getBilltrustMakePaymentsPrivilege() . "\n");
        print_r("DD: " . $customer->getBilltrustDownloadData() . "\n");
        print_r("Attributes Sent to BT: \n");
        print_r("AN: " . $this->ssoHelper->convertAccountNumToStr($this->ssoHelper->getBilltrustAccountNumbers($customer)) . "\n");
        print_r("EN: " . $this->ssoHelper->getBilltrustEmailNotificationSetting($customer) . "\n");
        print_r("EC: " . $this->ssoHelper->getBilltrustEmailConfirmation($customer) . "\n");
        print_r("MP: " . $this->ssoHelper->getBilltrustMakePaymentsPrivilege($customer) . "\n");
        print_r("DD: " . $this->ssoHelper->getBilltrustDownloadData($customer) . "\n");
        $output->writeln("\nFinish");
        return;
    }
}
