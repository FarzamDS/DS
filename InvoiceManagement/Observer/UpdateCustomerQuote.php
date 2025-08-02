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
namespace DS\InvoiceManagement\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Message\ManagerInterface;
use Psr\Log\LoggerInterface as Logger;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Catalog\Model\Product;
use Magento\Quote\Model\ResourceModel\Quote\CollectionFactory as QuoteCollectionFactor;
use Magento\Quote\Model\ResourceModel\Quote\Item\CollectionFactory as QuoteCollection;
use DS\InvoiceManagement\Helper\InvoiceEmail;
use Magento\Sales\Model\OrderFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use DS\InvoiceManagement\Helper\Data as InvoiceData;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use DS\InvoiceManagement\Block\Listing;
use Kensium\PayementTerms\Helper\Data as PaymentTermsHelper;

    /**
     * UpdateCustomerQuote class
     * @implements ObserverInterface
     */
class UpdateCustomerQuote implements ObserverInterface
{
    private $logger;
    private $quoteCollection;
    private $customerSession;
    private $product;
    private $quoteRepository;
    private $quoteFactory;
    private $quoteCollectionFactor;
    private $sendEmail;
    private $scopeConfig;
    private $orderFactory;
    private $invoiceData;
    private $messageManager;
    private $serializer;
    protected $productFactory;
    protected $invoiceListing;
    protected $paymentTermHelper;
    
        /**
         * __construct method
         *
         * @param Logger $logger
         * @param QuoteCollection $quoteCollection
         * @param CustomerSession $customerSession
         * @param Product $product
         * @param CartRepositoryInterface $quoteRepository
         * @param QuoteFactory $quoteFactory
         * @param QuoteCollectionFactor $quoteCollectionFactor
         * @param InvoiceEmail $sendEmail
         * @param ScopeConfigInterface $scopeConfig
         * @param OrderFactory $orderFactory
         * @param InvoiceData $invoiceData
         * @param ManagerInterface $messageManager
         * @param SerializerInterface $serializer
         * @param ProductRepositoryInterface $productFactory
         * @param Listing $invoiceListing
         * @param PaymentTermsHelper $paymentTermHelper
         * @return void
         */
public function __construct
    (
        Logger $logger,
        QuoteCollection $quoteCollection,
        CustomerSession $customerSession,
        Product $product,
        CartRepositoryInterface $quoteRepository,
        QuoteFactory $quoteFactory,
        QuoteCollectionFactor $quoteCollectionFactor,
        InvoiceEmail $sendEmail,
        ScopeConfigInterface $scopeConfig,
        OrderFactory $orderFactory,
        InvoiceData $invoiceData,
        ManagerInterface $messageManager,
        SerializerInterface $serializer,
        ProductRepositoryInterface $productFactory,
        Listing $invoiceListing,
        PaymentTermsHelper $paymentTermHelper
    ) {
        $this->logger = $logger;
        $this->quoteCollection = $quoteCollection;
        $this->customerSession = $customerSession;
        $this->product = $product;
        $this->quoteRepository = $quoteRepository;
        $this->quoteFactory = $quoteFactory;
        $this->quoteCollectionFactor = $quoteCollectionFactor;
        $this->sendEmail = $sendEmail;
        $this->scopeConfig = $scopeConfig;
        $this->orderFactory = $orderFactory;
        $this->invoiceData = $invoiceData;
        $this->messageManager = $messageManager;
        $this->serializer = $serializer;
        $this->productFactory = $productFactory;
        $this->invoiceListing = $invoiceListing;
        $this->paymentTermHelper = $paymentTermHelper;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        $this->addLogToEcommerce("Update Customer Quote Observer Started");
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/RequestFlowLog.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info(get_class($this));        
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/updateCustomerQuote.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $order = $observer->getEvent()->getOrder(); // Set variable value
        $this->addLogToEcommerce("CustomerQuoteObserver Order id: " . $order->getIncrementId());
        $this->addLogToEcommerce("CustomerQuoteObserver Order status: " . $order->getStatus());
        if($order->getStatus() != "pending"){
            return;
        }  
        $productSkus = explode(",", $this->invoiceData->getVirtualProductId()); // Set variable value
        $productIds = []; // Set variable value
        foreach ($productSkus as $productSku) { // Iterate through items
            $product = $this->productFactory->get($productSku); // Set variable value
            $productIds[] = $product->getEntityId();
        }
        $hasInvoice = $this->hasInvoiceProduct($productIds, $order); // Set variable value
        $logger->info("has Invoice");
        $logger->info($hasInvoice);
        $this->addLogToEcommerce("HasInvoice: " . $hasInvoice);
        if($hasInvoice){ // Check condition
            $this->addLogToEcommerce("if hasInvoice execting");
            $emailVar = []; // Set variable value
            $emailhtml = ''; // Set variable value
            $inum = ''; // Set variable value
            $items = $order->getAllVisibleItems(); // Set variable value
            foreach ($items as $item) { // Iterate through items
                $options = $item->getProductOptions(); // Set variable value        
                if (isset($options['options']['invoiceDetails']) && !empty($options['options']['invoiceDetails'])) {   
                    $invnumber = $options['options']['invoiceDetails']['value']; // Set variable value
                    $customerNumber = $options['options']['customernumber']['value']; // Set variable value
                    $invoiceOrderNumber = $options['options']['mupltipleinvoice']['value']; // Set variable value
                    $remainingAmount = $options['options']['remainingAmount']['value']; // Set variable value
                    $this->invoiceListing->getCustomerInvoiceDetails($invnumber);
                    $emailhtml .= '<p class="highlighted-text"><b>Invoice Number : </b>'. $invnumber . '<br/><b>Order Number : </b>' . $invoiceOrderNumber . '<br/><b>Account Number : </b>' . $customerNumber . '<br/><b>Amount : </b>$' . $item->getRowTotal() . '<br/><b>Remaining Amount : </b>$' . $remainingAmount . '</b>'; 
                    $inum .= $invnumber.',';
                }
            }
            $emailVar = ['emailhtml' => $emailhtml,'status' => 'ok','invoice_number' => rtrim($inum)]; // Set variable value
            try{
                $this->addLogToEcommerce("Invoice Email Send Start");        
                $this->sendEmail->sendMail($emailVar);
                $this->addLogToEcommerce("Invoice Email Send End");
            }catch(\Exception $e){
                $this->addLogToEcommerce("Error sending invoice email");
            }
        }
        if ($hasInvoice == true) { // Check condition
            try {
                $this->addLogToEcommerce("HasInvoice == true executing"); // Set variable value
                $parentOrdersToUpdate = []; // Set variable value
                $this->activatedPreviousQuote();
                $this->inactiveCurrentQuote();
                $this->invoiceData->captureAmount($order);
                $items = $order->getAllVisibleItems(); // Set variable value
                $payment = $order->getPayment(); // Set variable value
                $paymentMethod = $payment->getMethodInstance(); // Set variable value
                $methodTitle = $paymentMethod->getTitle(); // Set variable value
                $this->addLogToEcommerce("Invoice Payment Method: " . $methodTitle);
                $responseErpDetails = []; // Set variable value
                foreach ($items as $item) { // Iterate through items
                    $options = $item->getProductOptions(); // Set variable value        
                    if (isset($options['options']['invoiceDetails']) && !empty($options['options']['invoiceDetails'])) {   
                        $invnumber = $options['options']['invoiceDetails']['value']; // Set variable value
                        $customerNumber = $options['options']['customernumber']['value']; // Set variable value
                        $this->addLogToEcommerce("Invoice Number: " . $invnumber);
                        $this->addLogToEcommerce("Customer Number: " . $customerNumber);
                        try{
                            $responseErp = $this->invoiceData->submitInvoiceToERP($item->getRowTotal(), $invnumber, $customerNumber,$methodTitle); // Set variable value
                            $this->addLogToEcommerce("submitInvoiceToERP Response: ");
                            $this->addLogToEcommerce(print_r($responseErp, true));
                        } catch(\Exception $ex) {
                            $this->addLogToEcommerce("Error in submitInvoiceToERP");
                            $this->addLogToEcommerce($ex->getMessage());
                        }
                        $parentOrdersToUpdate[$options['options']['mupltipleinvoice']['value']] = [
                            "remainingamount" => $options['options']['remainingAmount']['value'],
                            "amount_paid" => $item->getRowTotal(),
                            "invoice_id"  => $invnumber,
                            "prepaid_order" => $order->getIncrementId()
                        ];
                        $this->addLogToEcommerce("parentOrdersToUpdate");
                        $this->addLogToEcommerce(print_r($parentOrdersToUpdate, true));
                        $responseErpDetails[] = [
                            'invoice_number' => isset($responseErp['invoice_number']) ? $responseErp['invoice_number'] : '',
                            'customer_number' => $customerNumber,
                            'invoicetotal' => isset($responseErp['invoicetotal']) ? $responseErp['invoicetotal'] : '',
                            'paidamount' => isset($responseErp['paidamount']) ? $responseErp['paidamount'] : $item->getRowTotal(),
                            'remainingamount' => isset($responseErp['remainingamount']) ? $responseErp['remainingamount'] : '',
                            'status' => isset($responseErp['status']) ? $responseErp['status'] : '',
                            'message' => isset($responseErp['message']) ? $responseErp['message'] : '',
                            'username' => isset($responseErp['username']) ? $responseErp['username'] : '',
                            'invoicedate' => isset($responseErp['invoicedate']) ? $responseErp['invoicedate'] : '',
                            'branchlocation' => isset($responseErp['branchlocation']) ? $responseErp['branchlocation'] : '',
                            'invoice_status' => isset($responseErp['invoice_status']) ? $responseErp['invoice_status'] : ''
                        ];
                        $this->addLogToEcommerce("responseErpDetails");
                        $this->addLogToEcommerce(print_r($responseErpDetails, true));
                    }
                }
                $this->updateParentOrders($parentOrdersToUpdate);
                $order->setInvoicePaymentDetails($this->serializer->serialize($responseErpDetails));
                try{
                    $this->addLogToEcommerce("UpdateCustomerQuote Order Save Start");
                    $order->save();
                    $this->addLogToEcommerce("UpdateCustomerQuote Order Save End");                                        
                }
                catch(\Exception $e){
                    $this->addLogToEcommerce("UpdateCustomerQuote Order Save Error");
                    $this->addLogToEcommerce($e->getMessage());                    
                }
                $this->customerSession->setInvoicePrice('');
                $this->customerSession->setInvoiceId('');
                $this->customerSession->setInvoiceAmount('');
                $this->customerSession->setErpOrderId('');
                $this->customerSession->setRemainingAmount('');
                $this->customerSession->setInvoicedate('');
                $this->customerSession->setInvoicetotal('');
                $this->customerSession->setBranchlocation('');
                $this->customerSession->setInvoiceStatus('');
                $this->customerSession->setErpusername('');
                $this->customerSession->setMessage('');
            } catch (\Exception $e) {
                $this->addLogToEcommerce("HasInvoice == true error");
                $this->addLogToEcommerce($e->getMessage());                    
                $this->messageManager->addExceptionMessage($e, __('%1', $e->getMessage()));
            }
        }
        $this->addLogToEcommerce("Update Customer Quote Observer Ended");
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
         * hasInvoiceProduct method
         *
         * @param $productId
         * @param $order = null
         * @return void
         */
private function hasInvoiceProduct($productId, $order = null)
    {
        if(empty($order)){
            $quote = $this->getQuote(); // Set variable value
            $quoteId = $quote->getId(); // Set variable value
        } else {
            $quoteId = $order->getQuoteId(); // Set variable value
        }
        $collection = $this->quoteCollection->create()->addFieldToFilter('quote_id', $quoteId)
            ->addFieldToFilter('product_id', array('in' => $productId)); // Set variable value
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
         * deleteCurrentQuote method
         * @return void
         */
private function deleteCurrentQuote()
    {
        $quote = $this->getQuote(); // Set variable value
        try {
            $quote->delete();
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
    
        /**
         * activatedPreviousQuoteNew method
         * @return void
         */
private function activatedPreviousQuoteNew()
    {
        $prevQuote = $this->getPreviousQuoteNew(); // Set variable value
        if ($prevQuote != false) { // Check condition
            $prevQuoteId = $prevQuote->getId(); // Set variable value
            $quote = $this->quoteFactory->create()->load($prevQuoteId); // Set variable value
            $quote->setIsActive(1);
            try {
                $quote->save();
            } catch (Exception $e) {
            }
        }
        return $this;
    }
    
        /**
         * getPreviousQuoteNew method
         * @return void
         */
private function getPreviousQuoteNew()
    {
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $collection = $this->quoteCollectionFactor->create()
            ->addFieldToFilter('customer_id', $customerId)
            ->setPageSize(1)->setOrder('entity_id'); // Set variable value
        if ($collection->getSize()) {
            return $collection->getLastItem();
        } else {
            return false;
        }
    }
    
        /**
         * deleteNewActivateOldCart method
         * @return void
         */
public function deleteNewActivateOldCart() {
        $this->inactiveCurrentQuote();
        $this->activatedPreviousQuote();
    }
    
        /**
         * updateParentOrders method
         *
         * @param $ordersData
         * @return void
         */
public function updateParentOrders($ordersData){    
        if(!empty($ordersData)){
            foreach($ordersData as $orderId => $invoiceOrder){ // Iterate through items 
                try{     
                    $order = $this->orderFactory->create()->load($orderId, 'erp_order_number'); // Set variable value
                    if(!empty($order)){
                        if(isset($invoiceOrder["remainingamount"]) && $invoiceOrder["remainingamount"] == 0){
                            $order->addCommentToStatusHistory("Invoice payment of amount " . $order->getBaseCurrencyCode() ." ".$invoiceOrder["amount_paid"] . " done, Invoice#: " . $invoiceOrder["invoice_id"] . ", Mage id: " . $invoiceOrder["prepaid_order"],"complete");
                        } else {
                            $order->addCommentToStatusHistory("Invoice payment of amount " . $order->getBaseCurrencyCode() ." ". $invoiceOrder["amount_paid"] . " done, Invoice#: " . $invoiceOrder["invoice_id"] . ", Mage id: " . $invoiceOrder["prepaid_order"]);
                        }
                        $order->save();
                    }
                }
                catch(\Exception $e){
                }
            }
        }
    }
    
        /**
         * addLogToEcommerce method
         *
         * @param $msg = ''
         * @return void
         */
public function addLogToEcommerce($msg = ''){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/ecommerce_flow.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
}
