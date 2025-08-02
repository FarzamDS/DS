/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\CollectionFactory;
use Magento\Framework\Mail\Template\TransportBuilder;
use Psr\Log\LoggerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\Store;
use Magento\Framework\App\Area;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\DB\TransactionFactory;
use Magento\Sales\Model\Service\InvoiceService;
use Magento\Sales\Model\Order;
use Kensium\BillTrustSso\Helper\Data as SsoHelperData;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const XML_PATH_INVOICE_ENABLED = 'invoice/invoice_general_settings/enabled';
    const XML_PATH_INVOICE_PAGINATION = 'invoice/invoice_general_settings/pagination';
    const XML_PATH_VIRTUAL_PRODUCT_ID = 'invoice/invoice_general_settings/virtual_product_id';
    const XML_PATH_INVOICE_STATUS = 'invoice/invoice_general_settings/invoice_status';
    const XML_PATH_PAYMENT_CODE = 'invoice/invoice_general_settings/payment_method';
    const XML_PATH_BALANCE_INVOICE_EMAIL_FAIL_TEMPLATE = 'invoice/invoice_general_settings/balance_invoice_email_fail_template';
    const XML_PATH_BALANCE_INVOICE_EMAIL_SUCCESS_TEMPLATE = 'invoice/invoice_general_settings/balance_invoice_email_success_template';
    const XML_PATH_SENDER_IDENTITY = 'invoice/invoice_general_settings/email_sender_identity';
    const XML_PATH_EMAIL_RECIPIENTS = 'invoice/invoice_general_settings/email_receipent';
    const TRAN_START_LIMIT = 11111;
    const TRAN_END_LIMIT = 99999;
    protected $toRecipientEmails;
    private $logger;
    private $collectionFactory;
    private $customerSession;
    private $service;
    private $request;
    private $transportBuilder;
    private $currency;
    private $customerRepository;
    protected $invoiceService;
    protected $transactionFactory;
    protected $billtrustSsoHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param LoggerInterface $logger
         * @param CollectionFactory $collectionFactory
         * @param ScopeConfigInterface $scopeConfig
         * @param Session $customerSession
         * @param Service $service
         * @param RequestInterface $request
         * @param TransportBuilder $transportBuilder
         * @param PriceCurrencyInterface $currency
         * @param CustomerRepositoryInterface $customerRepository
         * @param InvoiceService $invoiceService
         * @param TransactionFactory $transactionFactory
         * @param SsoHelperData $billtrustSsoHelper
         * @return void
         */
public function __construct(
        Context $context,
        LoggerInterface $logger,
        CollectionFactory $collectionFactory,
        ScopeConfigInterface $scopeConfig,
        Session $customerSession,
        Service $service,
        RequestInterface $request,
        TransportBuilder $transportBuilder,
        PriceCurrencyInterface $currency,
        CustomerRepositoryInterface $customerRepository,
        InvoiceService $invoiceService,
        TransactionFactory $transactionFactory,
        SsoHelperData $billtrustSsoHelper
    ) {
        $this->logger = $logger;
        $this->collectionFactory = $collectionFactory;
        $this->scopeConfig = $scopeConfig;
        $this->customerSession = $customerSession;
        $this->service = $service;
        $this->request = $request;
        $this->transportBuilder = $transportBuilder;
        $this->currency = $currency;
        $this->firstResponse = '1000';
        $this->customerRepository = $customerRepository;
        $this->invoiceService = $invoiceService;
        $this->transactionFactory = $transactionFactory;
        $this->billtrustSsoHelper = $billtrustSsoHelper;
        parent::__construct($context);
    }
    
        /**
         * isEnabled method
         * @return void
         */
public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_INVOICE_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getLimitInvoiceList method
         * @return void
         */
public function getLimitInvoiceList()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_INVOICE_PAGINATION,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getVirtualProductId method
         * @return void
         */
public function getVirtualProductId()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setEmailRecipient method
         * @return void
         */
public function setEmailRecipient()
    {
        $recipients = $this->scopeConfig
            ->getValue(
                self::XML_PATH_EMAIL_RECIPIENTS,
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
        if (strpos($recipients, ',') !== false) {
            $this->toRecipientEmails = explode(',', $recipients);
        } else {
            $this->toRecipientEmails = $recipients;
        }
        return $this->toRecipientEmails;
    }
    
        /**
         * sendEmailTemplate method
         *
         * @param $invoiceId
         * @return void
         */
public function sendEmailTemplate($invoiceId)
    {
        $template = $this->scopeConfig->getValue(
            self::XML_PATH_BALANCE_INVOICE_EMAIL_FAIL_TEMPLATE,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $senderEmail = $this->scopeConfig->getValue(
            self::XML_PATH_SENDER_IDENTITY,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $emailReceipt = $this->setEmailRecipient(); // Set variable value
        $emailSubject = "Balance Invoice #" . $invoiceId; // Set variable value
        $transport = $this->transportBuilder->setTemplateIdentifier(
            $template
        )->setTemplateOptions(
            [
                'area' => Area::AREA_FRONTEND,
                'store' => Store::DEFAULT_STORE_ID
            ]
        )->setTemplateVars(
            [
                'invoice_log' => $invoiceId,
                'subject' => $emailSubject
            ]
        )->setFromByScope($senderEmail
        )->addTo(
            $emailReceipt
        )->getTransport(); // Set variable value
        $transport->sendMessage();
        return $this;
    }
    
        /**
         * getInvoiceResponse method
         *
         * @param $type
         * @param $page
         * @param $responseSize
         * @param $pagination
         * @param $pastdays
         * @param $openorder = false
         * @return void
         */
public function getInvoiceResponse($type,$page,$responseSize,$pagination,$pastdays, $openorder = false)
    {
        if($responseSize == '') { // Check condition
            $responseSize = $this->getResponseSize($type); // Set variable value
        }
        if($pagination == 'pagination') { // Check condition
            $page = 1; // Set variable value
        }
        if($page == 1) { // Check condition
            $responseSize = $this->firstResponse; // Set variable value
        }
        $requestBody = $this->invoiceRequestData($type, $responseSize, $page,$pastdays); // Set variable value
        if ($openorder) { // Check condition
            $requestBody["openorder"] = true;
        }
        $shimsResponse = $this->service->getService('getInvoice')->call($requestBody); // Set variable value
        try{
            if ($shimsResponse['is_successful']) { // Check condition
                $shimsResponse['invoices'];
            } else {
                $shimsResponse['invoices'] = [];
            }
        }catch(\Exception $e){
            $shimsResponse['invoices'] = [];
        }
        return $shimsResponse['invoices'];
    }
    
        /**
         * invoiceRequestData method
         *
         * @param $type
         * @param $limit
         * @param $pageNumber
         * @param $pastdays
         * @return void
         */
private function invoiceRequestData($type, $limit, $pageNumber,$pastdays)
    {
        $requestBody = []; // Set variable value
        $startDate = ''; // Set variable value
        $endDate = date('m/d/y'); // Set variable value
        if ($type == 'current') { // Check condition
            $startDate = date('m/d/y', strtotime("-90 days")); // Set variable value
        } elseif ($type == 'lastyear') { // Check condition
            if ($pastdays) { // Check condition
                $startDate = date('m/d/y', strtotime("-".$pastdays." days")); // Set variable value
            } else {
                $startDate = date('m/d/y', strtotime("-365 days")); // Set variable value
            }
        }
        $requestBody ['startdate'] = $startDate;
        $requestBody ['enddate'] = $endDate;
        $requestBody ['limit'] = $limit;
        $requestBody ['pageno'] = $pageNumber;
        $requestBody ['weborders'] = "false";
        $requestBody ['subaccountorders'] = "true";
        if ($this->customerSession->getSortBy()) {
            $requestBody ['sortfield1'] = $this->customerSession->getSortBy();
            if ($this->customerSession->getSorttype()) {
                $requestBody ['sorttype1'] = $this->customerSession->getSorttype();
            } else {
                $requestBody ['sorttype1'] = 'd';
            }
        }
        if ($this->customerSession->getInvoiceFromDate()) {
            $requestBody ['startdate'] = $this->customerSession->getInvoiceFromDate();
        }
        if ($this->customerSession->getInvoiceToDate()) {
            $requestBody ['enddate'] = $this->customerSession->getInvoiceToDate();
        }
        if ($this->customerSession->getInvoiceAccountNumber()) {
            $requestBody ['customer_number'] = $this->customerSession->getInvoiceAccountNumber();
        }
        if ($this->customerSession->getOrdNumber()) {
            $requestBody ['order_number'] = $this->customerSession->getOrdNumber();
        }
        if ($this->customerSession->getInvoiceNumber()) {
            $requestBody ['invoice_number'] = $this->customerSession->getInvoiceNumber();
        }
        if ($this->customerSession->getPoNumber()) {
            $requestBody ['po_number'] = $this->customerSession->getPoNumber();
        }
        if ($this->customerSession->getInvStatus()) {
            $requestBody ['status'] = $this->customerSession->getInvStatus();
        }
        return $requestBody;
    }
    
        /**
         * getResponseSize method
         *
         * @param $type
         * @return void
         */
private function getResponseSize($type)
    {
        $shimsResponse = []; // Set variable value
        try {
            $limit = $this->getLimitInvoiceList(); // Set variable value
        } catch (\Exception $exception) {
            $this->logger->info($this->logger->info($exception->getMessage()));
        }
        return $limit;
    }
    
        /**
         * getInvoiceDetail method
         * @return void
         */
public function getInvoiceDetail()
    {
        $requestBody = []; // Set variable value
        $requestBody ['invoice_number'] = $this->request->getParam('invoice_id');
        $shimsResponse = $this->service->getService('getInvoiceDetail')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * getInvoiceDetailFromList method
         *
         * @param $invoiceNumber
         * @return void
         */
public function getInvoiceDetailFromList($invoiceNumber)
    {
        $requestBody = []; // Set variable value
        if(!empty($invoiceNumber)) {
            $invoiceNumber = $invoiceNumber; // Set variable value 
        } else {
            $invoiceNumber = $this->request->getParam('invoice_id'); // Set variable value
        }
        $requestBody ['invoice_number'] = $invoiceNumber;
        $shimsResponse = $this->service->getService('getInvoiceDetail')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * submitInvoiceToERP method
         *
         * @param $paidAmount
         * @param $invnumber
         * @param $customerNumber
         * @param $methodTitle
         * @return void
         */
public function submitInvoiceToERP($paidAmount, $invnumber, $customerNumber, $methodTitle)
    {
        $tranId1 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId2 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId = $tranId1.$tranId2; // Set variable value
        $requestBody = []; // Set variable value
        $requestBody ['invoice_number'] = $invnumber;
        if($methodTitle == "ACH") { // Check condition
            $requestBody ['payment_method'] = "POR-ACH"; // Set variable value
        } else if($methodTitle == "Credit Card") { // Check condition
            $requestBody ['payment_method'] = "POR-CC"; // Set variable value
        } else {
            $requestBody ['payment_method'] = "";
        }
        $requestBody ['paidamount'] = $paidAmount;
        $requestBody ['authorize_date'] = date('m/d/y');
        $requestBody ['customer_number'] = $customerNumber;
        $requestBody ['transactionid'] = $tranId;
        $shimsResponse = $this->service->getService('payInvoice')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * getAmountManually method
         *
         * @param $amount
         * @return void
         */
public function getAmountManually($amount)
    {
        $this->customerSession->setInvoicePrice($amount);
        return true;
    }
    
        /**
         * fullPayment method
         *
         * @param $invoiceId
         * @return void
         */
public function fullPayment($invoiceId)
    {
        $requestBody = []; // Set variable value
        $requestBody ['invoice_number'] = $invoiceId;
        $shimsResponse = $this->service->getService('getInvoiceDetail')->call($requestBody); // Set variable value
        $this->customerSession->setInvoicePrice($shimsResponse['invoicetotal']);
        return true;
    }
    
        /**
         * getFormattedPrice method
         *
         * @param $amount
         * @return void
         */
public function getFormattedPrice($amount)
    {
        return $this->currency->convertAndFormat($amount);
    }
    
        /**
         * getErpNumber method
         *
         * @param $customerId
         * @return void
         */
public function getErpNumber($customerId)
    {
        $customer = $this->customerRepository->getById($customerId); // Set variable value
        return $customer->getCustomAttribute('customer_erp_number')->getValue();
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
            $items = $order->getAllVisibleItems(); // Set variable value
            $itemData = []; // Set variable value
            if(!empty($items)){
                foreach($items as $item){ // Iterate through items
                    $itemData[$item->getId()] = 1;
                }
            }
            try{
                $invoice = $this->invoiceService->prepareInvoice($order); // Set variable value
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
                'error' => __("Order amount is already captured")
            ];
        }
    }
    
        /**
         * getInvoiceStatus method
         * @return void
         */
public function getInvoiceStatus()
    {
        $status =  $this->scopeConfig->getValue(
            self::XML_PATH_INVOICE_STATUS,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return  explode(',', $status);
    }
    
        /**
         * getCustomerRelations method
         *
         * @param $customer
         * @return void
         */
public function getCustomerRelations($customer){
        $accounts = []; // Set variable value
        if(!empty($customer->getCustomerErpNumber())){
            $accounts[] = $customer->getCustomerErpNumber();
        }
        if(!empty($customer->getBilltrustAccountNumbers())){
            $btAccounts = explode(",", $customer->getBilltrustAccountNumbers()); // Set variable value
            if(!empty($btAccounts)){
                $accounts = array_merge($accounts, $btAccounts); // Set variable value
            }
        }
        if($customer->getBilltrustAutolinkShimsAccount() === "" || $customer->getBilltrustAutolinkShimsAccount() == Boolean::VALUE_YES){
            $responseAccounts = []; // Set variable value
            if(!empty($accounts)){
                foreach($accounts as $accountId){ // Iterate through items
                    $requestBody = []; // Set variable value
                    $requestBody["id"] = $accountId;
                    $shimsResponse = $this->service->getService('GetCustomerRelations')->call($requestBody); // Set variable value
                    if(!empty($shimsResponse) && !empty($shimsResponse["accounts"])){
                        foreach ($shimsResponse["accounts"] as $relation) { // Iterate through items
                            if($relation["id"] == $accountId){ // Check condition
                                if($relation["type"] == "account"){ // Check condition
                                    foreach($shimsResponse["accounts"] as $tempAccount){ // Iterate through items
                                        $responseAccounts[] = $tempAccount["id"];
                                    }
                                    break;
                                } elseif($relation["type"] == "shipTo"){ // Check condition
                                    $responseAccounts[] = $relation["id"];
                                    break;
                                }
                            }
                        }
                    }
                }
                return $responseAccounts;
            }
        } else {
            return $accounts;
        }
        return [];
    }
}
