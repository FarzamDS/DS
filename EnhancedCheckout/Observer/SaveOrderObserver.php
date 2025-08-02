/**
 * SaveOrderObserver.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Observer;
use DS\EnhancedCheckout\Helper\Data;
use Kensium\Invoice\Helper\Data as InvoiceHelper;
use Magento\Customer\Model\Session;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Quote\Model\QuoteRepository;
use Magento\Sales\Api\OrderRepositoryInterface;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Area;
use Magento\Store\Model\Store;
use Magento\Framework\Unserialize\Unserialize;
use Magento\Framework\Serialize\Serializer\Json;

    /**
     * SaveOrderObserver class
     * @implements ObserverInterface
     */
class SaveOrderObserver implements ObserverInterface
{
    const XML_PATH_EMAIL_NOTIFICATION_ENABLE = 'erpconnector/configerp/email_error_response';
    const XML_PATH_EMAIL_RECIPIENT = 'erpconnector/configerp/receiver_email';
    const XML_PATH_EMAIL_SENDER = 'erpconnector/configerp/sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'erpconnector/configerp/email_template_failed_order';
    const XML_TEST_WITH_DEMO_CUSTOMER = 'erpconnector/configerp/demo_customer_number';
    const ORDER_INVOICE_STATUS = 'invoiced';
    const ORDER_RESPONSE_STATUS = 'ok';
    private $quoteRepository;
    private $checkoutHelper;
    private $session;
    private $serializer;
    private $orderRepository;
    private $invoiceHelper;
    protected $scopeConfig;
    protected $inlineTranslation;
    protected $_transportBuilder;
    private $service;
    protected $unserialize;
    protected $serializerJson;
    
        /**
         * __construct method
         *
         * @param QuoteRepository $quoteRepository
         * @param Session $session
         * @param Data $checkoutHelper
         * @param SerializerInterface $serializer
         * @param OrderRepositoryInterface $orderRepository
         * @param InvoiceHelper $invoiceHelper
         * @param Service $service
         * @param ScopeConfigInterface $scopeConfig
         * @param StateInterface $inlineTranslation
         * @param TransportBuilder $transportBuilder
         * @param Unserialize $unserialize
         * @param Json $json
         * @return void
         */
public function __construct(
        QuoteRepository $quoteRepository,
        Session $session,
        Data $checkoutHelper,
        SerializerInterface $serializer,
        OrderRepositoryInterface $orderRepository,
        InvoiceHelper $invoiceHelper,
        Service $service,
        ScopeConfigInterface $scopeConfig,
        StateInterface $inlineTranslation,
        TransportBuilder $transportBuilder,
        Unserialize $unserialize,
        Json $json
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->session = $session;
        $this->checkoutHelper = $checkoutHelper;
        $this->serializer = $serializer;
        $this->orderRepository = $orderRepository;
        $this->invoiceHelper = $invoiceHelper;
        $this->service = $service;
        $this->scopeConfig = $scopeConfig;
        $this->inlineTranslation = $inlineTranslation;
        $this->_transportBuilder = $transportBuilder;
        $this->unserialize = $unserialize;
        $this->serializerJson = $json;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $this->addLogToEcommerce("SaveOrderObserver Started");
        $order = $observer->getEvent()->getOrder(); // Set variable value
        $this->addLogToEcommerce("OrderId: " . $order->getIncrementId());
        $quote = $this->quoteRepository->get($order->getQuoteId()); // Set variable value
        $this->addLogToEcommerce("OrderQuoteId: " . $order->getQuoteId());
        $this->addLogToEcommerce("QuoteQuoteId: " . $quote->getId());
        $statusCode = SaveOrderObserver::ORDER_INVOICE_STATUS; // Set variable value
        $order->setAccountNumber($this->session->getCustomerErpNumber());
        $this->addLogToEcommerce("getCustomerErpNumber: " . $this->session->getCustomerErpNumber());
        if ($order->getShippingAddress()) {
            $this->addLogToEcommerce("getShippingAddress True");
            $shippingAddress = $order->getShippingAddress(); // Set variable value
            $fname = $quote->getShiptoFname(); // Set variable value
            $lname = $quote->getShiptoLname(); // Set variable value
            if ($fname !='') { // Check condition
                $shippingAddress->setFirstName($fname);
            }
            if ($lname !='') { // Check condition
                $shippingAddress->setLastName($lname);
            }
            $shippingAddress->save();
        }
        if ($order->getIsVirtual()) {
            $this->addLogToEcommerce("Order IsVirtual: True");            
            $order->setState($statusCode)->setStatus($statusCode);
            $this->addLogToEcommerce("StatusCode: " . $statusCode);
            $order->setCanResync(0);
            $this->addLogToEcommerce("OrderCanResync: " . $order->getCanResync());
            try {
                $quote = $observer->getQuote(); // Set variable value
                $order = $observer->getOrder(); // Set variable value
                $quoteItems = []; // Set variable value
                $this->addLogToEcommerce("Loop Quote All Visible Items Start");
                foreach ($quote->getAllVisibleItems() as $quoteItem) {
                    $quoteItems[$quoteItem->getId()] = $quoteItem; 
                }
                $this->addLogToEcommerce("Loop Quote All Visible Items End");
                $this->addLogToEcommerce("Loop Order All Visible Items Start");
                foreach ($order->getAllVisibleItems() as $orderItem) {
                    $quoteItemId = $orderItem->getQuoteItemId(); // Set variable value
                    $quoteItem = $quoteItems[$quoteItemId]; // Set variable value
                    $additionalOptions = $quoteItem->getOptionByCode('additional_options'); // Set variable value
                        $options = $orderItem->getProductOptions(); // Set variable value
                       if($this->isSerialized($additionalOptions->getValue())){
                            $options['options'] = $this->unserialize->unserialize($additionalOptions->getValue());
                        }else{
                            $options['options'] = $this->serializerJson->unserialize($additionalOptions->getValue());
                        }
                        $orderItem->setProductOptions($options);
                }
                $this->addLogToEcommerce("Loop Order All Visible Items End");
            } catch (\Exception $e) {
                $this->addLogToEcommerce("Error exception 1: ");
                $this->addLogToEcommerce($e->getMessage());
                echo 'Error!!: ' .$e->getMessage();
            }
        } else {
            try {
                $this->addLogToEcommerce("Loop else Order All Items Start");
                foreach($order->getAllItems() as $item){
                    $erpAllowBo = false; // Set variable value
                    $sku = $item->getSku(); // Set variable value
                    $requestedQty = $item->getQtyOrdered(); // Set variable value 
                    $shimsResponse = $this->service->getService('getPrice')->call($this->prepareRequestData($sku,$requestedQty)); // Set variable value
                    $this->addLogToEcommerce("Shims GetPrice Response");
                    $this->addLogToEcommerce(print_r($shimsResponse, true));
                    $backOrderQty = $requestedQty - $shimsResponse[$sku]['branchstock']; // Set variable value
                    if (isset($shimsResponse[$sku])) {
                        $erpAllowBo = $shimsResponse[$sku]['allowbo']; // Set variable value
                        if($erpAllowBo === 'true' && $backOrderQty > 0) { // Check condition
                            $item->setBackorderQty($backOrderQty); // Set variable value
                        }
                    }
                }
                $this->addLogToEcommerce("Loop else Order All Items End");
                $order->setPoNumber($quote->getPoNumber());
                $order->setRequestDate($quote->getRequestDate());
                $order->setRequestTime($quote->getRequestTime());
                $order->setOnsiteContactName($quote->getOnsiteContactName());
                $order->setOnsitePhoneNumber($quote->getOnsitePhoneNumber());
                $this->addLogToEcommerce("Shims submitOrderToShims Start");
                $shimsOrderResponse = $this->checkoutHelper->submitOrderToShims($order); // Set variable value
                $this->addLogToEcommerce("Shims api response");
                $this->addLogToEcommerce(print_r($shimsOrderResponse, true));
                $this->addLogToEcommerce("Shims submitOrderToShims End");
                $responseOrderArray = $this->serializer->serialize($shimsOrderResponse); // Set variable value
                $order->setShimsOrderResponse($responseOrderArray);
                if ($shimsOrderResponse['status'] == self::ORDER_RESPONSE_STATUS && !empty($shimsOrderResponse['orn'])) {
                    $order->setErpOrderNumber($shimsOrderResponse['orn']);
                };
                if(empty($shimsOrderResponse['orn'])){
                    $this->addLogToEcommerce("Send email start");
                    $this->sendMail($order);
                    $this->addLogToEcommerce("Send email end");
                }
            } catch (\Exception $e) {
                $this->addLogToEcommerce("Exception in SaveOrderObserver: " . $e->getMessage());
            }
        }
        $this->addLogToEcommerce("SaveOrderObserver Ended");
        return $this;
    }
    
        /**
         * prepareRequestData method
         *
         * @param $sku
         * @param $requestedQty
         * @return void
         */
public function prepareRequestData($sku,$requestedQty)
    {
        $requestBody ['skus'][] = [
            'sku' => $sku, 'qty' => $requestedQty
        ];
        return $requestBody;
    }
    
        /**
         * sendMail method
         *
         * @param $order
         * @return void
         */
public function sendMail($order)
    {
        if (self::XML_PATH_EMAIL_NOTIFICATION_ENABLE) { // Check condition
            $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
            $sender = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_SENDER, $storeScope); // Set variable value
            $email = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_RECIPIENT, $storeScope); // Set variable value
            $emailArray = explode(',', $email); // Set variable value
            $this->inlineTranslation->suspend();
            foreach ($emailArray as $emails) { // Iterate through items
                try {
                $transport = $this->_transportBuilder
                    ->setTemplateIdentifier($this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope))
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND, 
                            'store' => Store::DEFAULT_STORE_ID,
                        ]
                    )
                    ->setTemplateVars(
                        [
                            'ordernumber' => $order->getIncrementId(),
                            'orderdebugdata' => json_encode($order->debug())
                        ]
                    )
                    ->setFromByScope($sender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                    $transport->sendMessage();
                } catch (\Exception $exception) {
                }
                $this->inlineTranslation->resume();
            }
        }
    }
    
        /**
         * isSerialized method
         *
         * @param $value
         * @return void
         */
private function isSerialized($value)
    {
        return (boolean) preg_match('/^((s|i|d|b|a|O|C):|N;)/', $value);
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
