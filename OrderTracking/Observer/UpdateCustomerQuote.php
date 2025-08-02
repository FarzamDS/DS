/**
 * UpdateCustomerQuote.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Message\ManagerInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Catalog\Model\Product;
use Magento\Quote\Model\ResourceModel\Quote\CollectionFactory as QuoteCollectionFactor;
use Magento\Quote\Model\ResourceModel\Quote\Item\CollectionFactory as QuoteCollection;
use DS\OrderTracking\Helper\PaydepositEmail;
use Magento\Sales\Model\OrderFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use DS\OrderTracking\Helper\Data as HelperData;
use DS\OrderTracking\Helper\Paydeposit;
use Kensium\OrderPayment\Helper\Data as PaymentHelper;
use Magento\Framework\Serialize\SerializerInterface;
use Kensium\PayementTerms\Helper\Data as PaymentTermsHelper;
use DS\OrderTracking\Block\Listing;

    /**
     * UpdateCustomerQuote class
     * @implements ObserverInterface
     */
class UpdateCustomerQuote implements ObserverInterface
{
    private $quoteCollection;
    private $customerSession;
    private $product;
    private $quoteRepository;
    private $quoteFactory;
    private $quoteCollectionFactor;
    private $sendEmail;
    private $scopeConfig;
    private $orderFactory;
    private $helperData;
    private $paymentHelper;
    private $payDepositeHelper;
    private $messageManager;
    private $serializer;
    protected $paymentTermHelper;
    protected $orderListing;
    protected $logger;
    
        /**
         * __construct method
         *
         * @param QuoteCollection $quoteCollection
         * @param CustomerSession $customerSession
         * @param Product $product
         * @param CartRepositoryInterface $quoteRepository
         * @param QuoteFactory $quoteFactory
         * @param QuoteCollectionFactor $quoteCollectionFactor
         * @param ScopeConfigInterface $scopeConfig
         * @param OrderFactory $orderFactory
         * @param HelperData $helperData
         * @param PaymentHelper $paymentHelper
         * @param PaydepositEmail $sendEmail
         * @param ManagerInterface $messageManager
         * @param SerializerInterface $serializer
         * @param Listing $orderListing
         * @param Paydeposit $payDepositeHelper
         * @param PaymentTermsHelper $paymentTermHelper
         * @param \Psr\Log\LoggerInterface $logger
         * @return void
         */
public function __construct(
        QuoteCollection $quoteCollection,
        CustomerSession $customerSession,
        Product $product,
        CartRepositoryInterface $quoteRepository,
        QuoteFactory $quoteFactory,
        QuoteCollectionFactor $quoteCollectionFactor,
        ScopeConfigInterface $scopeConfig,
        OrderFactory $orderFactory,
        HelperData $helperData,
        PaymentHelper $paymentHelper,
        PaydepositEmail $sendEmail,
        ManagerInterface $messageManager,
        SerializerInterface $serializer,
        Listing $orderListing,
        Paydeposit $payDepositeHelper,
        PaymentTermsHelper $paymentTermHelper,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->quoteCollection = $quoteCollection;
        $this->customerSession = $customerSession;
        $this->product = $product;
        $this->quoteRepository = $quoteRepository;
        $this->quoteFactory = $quoteFactory;
        $this->quoteCollectionFactor = $quoteCollectionFactor;
        $this->scopeConfig = $scopeConfig;
        $this->sendEmail = $sendEmail;
        $this->orderFactory = $orderFactory;
        $this->helperData = $helperData;
        $this->payDepositeHelper = $payDepositeHelper;
        $this->messageManager = $messageManager;
        $this->serializer = $serializer;
        $this->paymentHelper = $paymentHelper;
        $this->orderListing = $orderListing;
        $this->paymentTermHelper = $paymentTermHelper;
        $this->logger = $logger;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        if($this->payDepositeHelper->hasDepositProduct()) {
            $order = $observer->getEvent()->getOrder(); // Set variable value
            $customerId = $order->getCustomerId(); // Set variable value
            $customerNumber = $this->payDepositeHelper->getErpNumber($customerId); // Set variable value
            $emailVar = []; // Set variable value
            $emailhtml = ''; // Set variable value
            $inum = ''; // Set variable value
            $items = $order->getAllVisibleItems(); // Set variable value
            foreach ($items as $item) { // Iterate through items
                $options = $item->getProductOptions(); // Set variable value    
                if (isset($options['options']['parentErpNumber']) && !empty($options['options']['parentErpNumber'])) { 
                    $orderNumber = $options['options']['parentErpNumber']['value']; // Set variable value
                    $this->payDepositeHelper->getCustomerOrderDetails($orderNumber);
                    $rmn = $this->customerSession->getRemainingAmount() - $item->getRowTotal(); // Set variable value
                    $inum .= $this->customerSession->getOrderId().',';
                }
            }
            $emailVar = [
                'order_number' => $this->customerSession->getOrderId(),
                'customer_number' => $customerNumber,
                'paidamount' => $order->getGrandTotal(),
                'erp_order_number' => $this->customerSession->getErpOrderId(),
                'remainingamount' => $this->customerSession->getRemainingAmount() - $order->getGrandTotal(),
                'order_date' => $this->customerSession->getOrderdate(),
                'ordertotal' => $this->customerSession->getOrdertotal(),
                'branchlocation' => $this->customerSession->getBranchlocation(),
                'order_status' => $this->customerSession->getOrderStatus(),
                'username' => $this->customerSession->getErpusername(),
                'message' => $this->customerSession->getMessage(),
                'status' => 'ok'
            ]; // Set variable value
            try {
                $this->activatedPreviousQuote();
                $this->inactiveCurrentQuote();
                $this->paymentHelper->captureAmount($order);
                $items = $order->getAllVisibleItems(); // Set variable value
                $responseErpDetails = []; // Set variable value
                $emailhtmlfail = ''; // Set variable value
                $inumfail = ''; // Set variable value
                $responseErp = []; // Set variable value
                foreach ($items as $item) { // Iterate through items
                    $options = $item->getProductOptions(); // Set variable value        
                    if (isset($options['options']['parentErpNumber']) && !empty($options['options']['parentErpNumber'])) {   
                        $orderNumber = $options['options']['parentErpNumber']['value']; // Set variable value
                        $this->payDepositeHelper->getCustomerOrderDetails($orderNumber);
                        $responseErp = $this->payDepositeHelper->submitPaydepositToERP($order,$item->getRowTotal()); // Set variable value
                        $order_number_var = isset($responseErp['order_number']) ? $responseErp['order_number'] : $this->customerSession->getOrderId(); // Set variable value
                        $customer_number_var = isset($responseErp['customer_number']) ? $responseErp['customer_number'] : $customerNumber; // Set variable value
                        $ordertotal_var = isset($responseErp['ordertotal']) ? $responseErp['ordertotal'] : $this->customerSession->getOrdertotal(); // Set variable value
                        $paidamount_var = isset($responseErp['paidamount']) ? $responseErp['paidamount'] : $item->getRowTotal(); // Set variable value
                        $remainingamount_var = isset($responseErp['remainingamount']) ? $responseErp['remainingamount'] : $this->customerSession->getRemainingAmount() - $order->getGrandTotal(); // Set variable value
                        $message_var = isset($responseErp['message']) ? $responseErp['message'] : $this->customerSession->getMessage(); // Set variable value
                        $erp_order_number_var = $this->customerSession->getErpOrderId(); // Set variable value
                        $username_var = isset($responseErp['username']) ? $responseErp['username'] : $this->customerSession->getErpusername(); // Set variable value
                        $orderdate_var = isset($responseErp['order_date']) ? $responseErp['order_date'] : $this->customerSession->getOrderdate(); // Set variable value
                        $branchlocation_var = isset($responseErp['branchlocation']) ? $responseErp['branchlocation'] : $this->customerSession->getBranchlocation(); // Set variable value
                        $order_status_var = isset($responseErp['order_status']) ? $responseErp['order_status'] : $this->customerSession->getOrderStatus(); // Set variable value
                        $status_var = isset($responseErp['status']) ? $responseErp['status'] : ''; // Set variable value
                        $responseErpDetails[] = [
                            'order_number' => $order_number_var,
                            'customer_number' => $customer_number_var,
                            'ordertotal' => $ordertotal_var,
                            'paidamount' => $paidamount_var,
                            'remainingamount' => $remainingamount_var,
                            'status' => $status_var,
                            'message' => $message_var,
                            'erp_order_number' => $erp_order_number_var,
                            'username' => $username_var,
                            'order_date' => $orderdate_var,
                            'branchlocation' => $branchlocation_var,
                            'order_status' => $order_status_var
                        ];
                    }
                }
                $order->setAccountNumber($customerNumber);
                $order->setPaydepositPaymentDetails($this->serializer->serialize($responseErpDetails));
                $parentMageOrderId = $this->payDepositeHelper->getParentMageOrderId(); // Set variable value
                $order->setParentMageOrder($parentMageOrderId);
                $order->setParentErpOrder($this->customerSession->getOrderId());
                $paidAmount = $order->getGrandTotal(); // Set variable value
                $paidAmount = $this->payDepositeHelper->getFormattedPrice($paidAmount); // Set variable value
                $parentOrderId = $this->customerSession->getOrderId(); // Set variable value
                $orderComment = __("Order payment made with %1 Amount. Parent Order Number  is %2", [$paidAmount, $parentOrderId]); // Set variable value
                $order->addStatusHistoryComment($orderComment);
                $depositOrderNumber = $order->getIncrementId(); // Set variable value
                $this->payDepositeHelper->addOrderCommentToParentOrder($depositOrderNumber);
                if($this->payDepositeHelper->hasDepositProduct()) {
                    $this->sendEmail->sendMail($emailVar);
                }
                $this->customerSession->setOrderPrice('');
                $this->customerSession->setOrderId('');
                $this->customerSession->setOrderAmount('');
                $this->customerSession->setErpOrderId('');
                $this->customerSession->setRemainingAmount('');
                $this->customerSession->setOrderdate('');
                $this->customerSession->setOrdertotal('');
                $this->customerSession->setBranchlocation('');
                $this->customerSession->setOrderStatus('');
                $this->customerSession->setErpusername('');
                $this->customerSession->setMessage('');
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('%1', $e->getMessage()));
            }
        }
    }
    
        /**
         * getQuote method
         * @return void
         */
private function getQuote()
    {
        $sharedStoreIds = array(1); // Set variable value
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        if ($customerId) { // Check condition
            $quotes = $this->quoteRepository->getForCustomer($customerId, $sharedStoreIds); // Set variable value
            return $quotes;
        }
    }
    
        /**
         * hasPaydepositProduct method
         *
         * @param $productSku
         * @return void
         */
private function hasPaydepositProduct($productSku)
    {
        $quote = $this->getQuote(); // Set variable value
        $quoteId = $quote->getId(); // Set variable value
        $collection = $this->quoteCollection->create()->addFieldToFilter('quote_id', $quoteId)
            ->addFieldToFilter('sku', array('in' => $productSku)); // Set variable value
        if ($collection->getSize()) {
            return true;
        }
        return false;
    }
    
        /**
         * inactiveCurrentQuote method
         * @return void
         */
private function inactiveCurrentQuote()
    {
        $quote = $this->getQuote(); // Set variable value
        try {
            $quote->setIsActive(0);
            $quote->save();
        } catch (Exception $e) {
        }
        return $this;
    }
    
        /**
         * activatedPreviousQuote method
         * @return void
         */
private function activatedPreviousQuote()
    {
        $prevQuote = $this->getPreviousQuote(); // Set variable value
        if ($prevQuote) { // Check condition
            $prevQuote->setIsActive(1);
            $prevQuote->save();
        }
    }
    
        /**
         * getPreviousQuote method
         * @return void
         */
private function getPreviousQuote()
    {
        if ($this->customerSession->getPreviusQuote()) {
            return $this->quoteFactory->create()->load($this->customerSession->getPreviusQuote());
        }
        return false;
    }
}
