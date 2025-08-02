/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Helper;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\Area;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Exception\MailException;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Sales\Model\Order;
use Magento\Framework\DB\TransactionFactory;
use Magento\Sales\Model\Service\InvoiceService;
use Magento\Customer\Model\Session;
use Magento\Framework\Pricing\Helper\Data as HelperData;
use Magento\Sales\Api\OrderStatusHistoryRepositoryInterface;
use Kensium\ERPConnector\Helper\Service;
use DS\OrderPayment\Model\ModuleConfig;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const OVERAGE_EMAIL_TEMPLATE = 'email_section/overage/email_template';
    const CAPTURE_EMAIL_TEMPLATE = 'email_section/capture/email_template';
    const CAPTURE_FAIL_EMAIL_TEMPLATE = 'email_section/capturefail/email_template';
    const CANCEL_ORDER_EMAIL_TEMPLATE = 'email_section/cancelorder/email_template';
    const EMAIL_SERVICE_ENABLE = 'email_section/sendmail/enabled';
    const XML_PATH_PAYMENT_CODE = 'invoice/invoice_general_settings/payment_method';
    const TRAN_START_LIMIT = 11111;
    const TRAN_END_LIMIT = 99999;
    private $customerSession;
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    protected $priceHelper;
    private $service;
    protected $invoiceService;
    protected $transactionFactory;
    protected $orderStatusRepository;
    protected $moduleConfig;
    protected $shimsLogger;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param StoreManagerInterface $storeManager
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param InvoiceService $invoiceService
         * @param TransactionFactory $transactionFactory
         * @param LoggerInterface $logger
         * @param Session $customerSession
         * @param Service $service
         * @param OrderStatusHistoryRepositoryInterface $orderStatusRepository
         * @param ModuleConfig $moduleConfig
         * @param HelperData $priceHelper
         * @return void
         */
public function __construct(
        Context $context,
        StoreManagerInterface $storeManager,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        InvoiceService $invoiceService,
        TransactionFactory $transactionFactory,
        LoggerInterface $logger,
        Session $customerSession,
        Service $service,
        OrderStatusHistoryRepositoryInterface $orderStatusRepository,
        ModuleConfig $moduleConfig,
        HelperData $priceHelper
    ) {
        $this->customerSession = $customerSession;
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->logger = $logger;
        $this->priceHelper = $priceHelper;
        $this->service = $service;
        $this->invoiceService = $invoiceService;
        $this->transactionFactory = $transactionFactory;
        $this->orderStatusRepository = $orderStatusRepository;
        $this->moduleConfig = $moduleConfig;
        parent::__construct($context);
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/orderupdate-shims.log'); // Set variable value
        $this->shimsLogger = new \Zend_Log();
        $this->shimsLogger->addWriter($writer);
    }
    
        /**
         * orderCancelMail method
         *
         * @param $incrementId
         * @param $customerName
         * @param $customerEmail
         * @param $request
         * @return void
         */
public function orderCancelMail($incrementId , $customerName , $customerEmail, $request)
    {
        if ($this->moduleConfig->isEnable(ModuleConfig::ORDER_CANCEL)) {
            $template = $this->moduleConfig->getEmailTemplate(ModuleConfig::ORDER_CANCEL); // Set variable value
            $ordertotal = $request['ordertotal']; // Set variable value
            $tax = $request['tax']; // Set variable value
            $ordertotal = $this->getFormattedPrice($ordertotal); // Set variable value
            $tax = $this->getFormattedPrice($tax); // Set variable value
            $vars = $request->getData(); // Set variable value
            $vars['customerName'] = $customerName;
            $vars['incrementId'] = $incrementId;
            $vars["ordertotal"] = $ordertotal;
            $vars["tax"] = $tax;
            $sender = $this->moduleConfig->getSender(ModuleConfig::ORDER_CANCEL); // Set variable value
            $this->sendEmail($template, $vars, $sender, $customerEmail);
        }
        return $this;
    }
    
        /**
         * overageAmountMail method
         *
         * @param $incrementId
         * @param $customerName
         * @param $overageAmount
         * @param $customerEmail
         * @param $request
         * @return void
         */
public function overageAmountMail($incrementId , $customerName , $overageAmount , $customerEmail, $request)
    {
        if ($this->moduleConfig->isEnable(ModuleConfig::ORDER_OVERAGE)) {
            $overageAmount = $this->getFormattedPrice($overageAmount); // Set variable value
            $template = $this->moduleConfig->getEmailTemplate(ModuleConfig::ORDER_OVERAGE); // Set variable value
            $baseUrl = $this->storeManager->getStore()->getBaseUrl(); // Set variable value
            $paymentLink = $baseUrl.'sales/order/detail/order_id/'.$request->getOrderNumber().'/paydeposit/1'; // Set variable value
            $ordertotal = $request['ordertotal']; // Set variable value
            $tax = $request['tax']; // Set variable value
            $ordertotal = $this->getFormattedPrice($ordertotal); // Set variable value
            $tax = $this->getFormattedPrice($tax); // Set variable value
            $vars = $request->getData(); // Set variable value
            $vars["customerName"] = $customerName;
            $vars["incrementId"] = $incrementId;
            $vars["overageAmount"] = $overageAmount;
            $vars["paymentLink"] = $paymentLink;
            $vars["ordertotal"] = $ordertotal;
            $vars["tax"] = $tax;
            $this->logger->debug('order request data', array($vars));
            $sender = $this->moduleConfig->getSender(ModuleConfig::ORDER_OVERAGE); // Set variable value
            $this->sendEmail($template, $vars, $sender, $customerEmail);
            if ($this->moduleConfig->isNotifyToAdmin(ModuleConfig::ORDER_OVERAGE)) {
                $template = $this->moduleConfig->getAdminEmailTemplate(ModuleConfig::ORDER_OVERAGE); // Set variable value
                $adminEmails = $this->moduleConfig->getAdminBccEmail(ModuleConfig::ORDER_OVERAGE); // Set variable value
                $adminEmails = explode (",", $adminEmails); // Set variable value
                $this->sendEmail($template, $vars, $sender, $adminEmails[0], $adminEmails);
            }
        }
        return $this;
    }
    
        /**
         * captureSuccessMail method
         *
         * @param $incrementId
         * @param $customerName
         * @param $customerEmail
         * @param $request
         * @param $captureAmount
         * @return void
         */
public function captureSuccessMail($incrementId , $customerName , $customerEmail, $request, $captureAmount)
    {
        if ($this->moduleConfig->isEnable(ModuleConfig::ORDER_CAPTURE)) {
            $template = $this->moduleConfig->getEmailTemplate(ModuleConfig::ORDER_CAPTURE); // Set variable value
            $ordertotal = $request['ordertotal']; // Set variable value
            $tax = $request['tax']; // Set variable value
            $captureAmount = $this->getFormattedPrice($captureAmount); // Set variable value
            $ordertotal = $this->getFormattedPrice($ordertotal); // Set variable value
            $tax = $this->getFormattedPrice($tax); // Set variable value
            $vars = $request->getData(); // Set variable value
            $vars['customerName'] = $customerName;
            $vars['incrementId'] = $incrementId;
            $vars["ordertotal"] = $ordertotal;
            $vars["captureAmount"] = $captureAmount;
            $vars["tax"] = $tax;
            $sender = $this->moduleConfig->getSender(ModuleConfig::ORDER_CAPTURE); // Set variable value
            $this->sendEmail($template, $vars, $sender, $customerEmail);
            if ($this->moduleConfig->isNotifyToAdmin(ModuleConfig::ORDER_CAPTURE)) {
                $template = $this->moduleConfig->getAdminEmailTemplate(ModuleConfig::ORDER_CAPTURE); // Set variable value
                $adminEmails = $this->moduleConfig->getAdminBccEmail(ModuleConfig::ORDER_CAPTURE); // Set variable value
                $adminEmails = explode (",", $adminEmails); // Set variable value
                $this->sendEmail($template, $vars, $sender, $adminEmails[0], $adminEmails);
            }
        }
        return $this;
    }
    
        /**
         * captureFailMail method
         *
         * @param $incrementId
         * @param $customerName
         * @param $customerEmail
         * @return void
         */
public function captureFailMail($incrementId , $customerName , $customerEmail)
    {
        if ($this->moduleConfig->isEnable(ModuleConfig::ORDER_CAPTURE_FAIL)) {
            $template = $this->moduleConfig->getEmailTemplate(ModuleConfig::ORDER_CAPTURE_FAIL); // Set variable value
            $ordertotal = $request['ordertotal']; // Set variable value
            $tax = $request['tax']; // Set variable value
            $ordertotal = $this->getFormattedPrice($ordertotal); // Set variable value
            $tax = $this->getFormattedPrice($tax); // Set variable value
            $vars = $request->getData(); // Set variable value
            $vars['customerName'] = $customerName;
            $vars['incrementId'] = $incrementId;
            $vars["ordertotal"] = $ordertotal;
            $vars["tax"] = $tax;
            $sender = $this->moduleConfig->getSender(ModuleConfig::ORDER_CAPTURE_FAIL); // Set variable value
            $this->sendEmail($template, $vars, $sender, $customerEmail);
            if ($this->moduleConfig->isNotifyToAdmin(ModuleConfig::ORDER_CAPTURE_FAIL)) {
                $template = $this->moduleConfig->getAdminEmailTemplate(ModuleConfig::ORDER_CAPTURE_FAIL); // Set variable value
                $adminEmails = $this->moduleConfig->getAdminBccEmail(ModuleConfig::ORDER_CAPTURE_FAIL); // Set variable value
                $adminEmails = explode (",", $adminEmails); // Set variable value
                $this->sendEmail($template, $vars, $sender, $adminEmails[0], $adminEmails);
            }
        }
        return $this;
    }
    
        /**
         * productUpdatedMail method
         *
         * @param $incrementId
         * @param $customerName
         * @param $customerEmail
         * @param $request
         * @param $originalquantity
         * @param $quantity
         * @param $productName
         * @param $emailTemplate
         * @return void
         */
public function productUpdatedMail($incrementId , $customerName , $customerEmail, $request,$originalquantity, $quantity, $productName, $emailTemplate)
    {
        if ($this->moduleConfig->isEnable(ModuleConfig::PRODUCT_UPDATED)) {
            $template = $this->moduleConfig->getEmailTemplate(ModuleConfig::PRODUCT_UPDATED); // Set variable value
            $ordertotal = $request['ordertotal']; // Set variable value
            $tax = $request['tax']; // Set variable value
            $ordertotal = $this->getFormattedPrice($ordertotal); // Set variable value
            $tax = $this->getFormattedPrice($tax); // Set variable value
            $vars = $request->getData(); // Set variable value
            $vars['customerName'] = $customerName;
            $vars['incrementId'] = $incrementId;
            $vars["ordertotal"] = $ordertotal;
            $vars["tax"] = $tax;
            $vars["product_originalquantity"] = $originalquantity;
            $vars["product_quantity"] = $quantity;
            $vars["product_name"] = $productName;
            $vars["emailTemplate"] = $emailTemplate;
            $sender = $this->moduleConfig->getSender(ModuleConfig::PRODUCT_UPDATED); // Set variable value
            $this->sendEmail($template, $vars, $sender, $customerEmail);
            if ($this->moduleConfig->isNotifyToAdmin(ModuleConfig::PRODUCT_UPDATED)) {
                $template = $this->moduleConfig->getCustomAdminEmailTemplate(ModuleConfig::PRODUCT_UPDATED); // Set variable value
                $adminEmails = $this->moduleConfig->getAdminBccEmail(ModuleConfig::PRODUCT_UPDATED); // Set variable value
                $adminEmails = explode (",", $adminEmails); // Set variable value
                $this->sendEmail($template, $vars, $sender, $adminEmails[0], $adminEmails);
            }
        }
        return $this;
    }
    
        /**
         * sendEmail method
         *
         * @param $template
         * @param $templateVars
         * @param $sender
         * @param $email
         * @param $bccEmails = []
         * @return void
         */
public function sendEmail($template, $templateVars, $sender, $email, $bccEmails = [])
    {
        $this->inlineTranslation->suspend(); // Set variable value
        $transport = $this->transportBuilder->setTemplateIdentifier($template)
            ->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $this->getStoreId()])
            ->setTemplateVars($templateVars)
            ->setFromByScope($sender)
            ->addTo($email)
            ->addBcc($bccEmails)
            ->getTransport(); // Set variable value
        try {
            $transport->sendMessage();
        } catch (\Exception $exception) {
            $this->logger->critical($exception->getMessage());
        }
        $this->inlineTranslation->resume();
    }
    
        /**
         * getStoreId method
         * @return void
         */
public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }
    
        /**
         * getStore method
         * @return void
         */
public function getStore()
    {
        return $this->storeManager->getStore();
    }
    
        /**
         * getFormattedPrice method
         *
         * @param $price
         * @return void
         */
public function getFormattedPrice($price)
    {
        return $this->priceHelper->currency($price, true, false);
    }
    
        /**
         * depositeOrderPayment method
         *
         * @param $order
         * @return void
         */
public function depositeOrderPayment($order)
    {
        $payment = $order->getPayment(); // Set variable value
        $paymentMethod = $payment->getMethodInstance(); // Set variable value
        $methodTitle = $paymentMethod->getTitle(); // Set variable value
        $tranId1 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId2 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId = $tranId1.$tranId2; // Set variable value
        $requestBody = []; // Set variable value
        $requestBody['transactionid'] = $tranId;
        $requestBody['customer_number'] = $order->getAccountNumber();
        $requestBody['order_number'] = $order->getErpOrderNumber();
        $requestBody['payment_method'] = $this->scopeConfig->getValue(
            self::XML_PATH_PAYMENT_CODE,
            ScopeInterface::SCOPE_STORE
        );
        if($methodTitle == "ACH") { // Check condition
            $requestBody ['payment_method'] = "POR-ACH"; // Set variable value
        } else if($methodTitle == "Credit Card") { // Check condition
            $requestBody ['payment_method'] = "POR-CC"; // Set variable value
        } else {
            $requestBody['payment_method'] = "";
        }
        $requestBody['paidamount'] = floatval($order->getGrandTotal());
        $requestBody['authorize_date'] = date('m/d/y');
        $shimsResponse = $this->service->getService('payDeposit')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * captureAmount method
         *
         * @param Order $order
         * @return void
         */
public function captureAmount(Order $order)
    {   
        if(!$order->hasInvoices()) {
            try{
                $invoice = $this->invoiceService->prepareInvoice($order,[]); // Set variable value
                $invoice->setRequestedCaptureCase(\Magento\Sales\Model\Order\Invoice::CAPTURE_ONLINE);
                $invoice->register();
                $invoice->save();
                $invoice->getOrder()->setCustomerNoteNotify(false);
                $invoice->getOrder()->setIsInProcess(true);
                $transactionSave = $this->transactionFactory->create(); // Set variable value
                $transactionSave->addObject($invoice)->addObject($invoice->getOrder());
                $transactionSave->save();
                return [
                    'success' => true,
                    'invoice' => $invoice
                ];
                return $responseData;
            } catch (\Exception $e) {
                return [
                    'success' => false,
                    'error' => $e->getMessage(),
                ];
            }
        } else {
            return [
                'success' => false,
                'error' => __("The Order has been processed already")
            ];
        }
    }
    
        /**
         * addOrderComment method
         *
         * @param $order
         * @param $orderComment
         * @return void
         */
public function addOrderComment($order, $orderComment)
    {
        $orderHistory = null; // Set variable value
        if ($order) { // Check condition
            $addComment = $order->addStatusHistoryComment($orderComment); // Set variable value
            $orderHistory = $this->orderStatusRepository->save($addComment); // Set variable value
        }
        return $orderHistory;
    }
    
        /**
         * addLog method
         *
         * @param $logMessage
         * @return void
         */
public function addLog($logMessage)
    {
        $this->addLogToEcommerce($logMessage);
        if($this->moduleConfig->isLoggedEnable()) {
            $this->shimsLogger->info($logMessage);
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
    
        /**
         * getTermCodeValueLabel method
         *
         * @param $value
         * @return void
         */
private function getTermCodeValueLabel($value){
    }
