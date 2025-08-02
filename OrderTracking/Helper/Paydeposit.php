/**
 * Paydeposit.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Helper;
use Psr\Log\LoggerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Sales\Model\OrderFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Checkout\Model\Session as CheckoutSession;
use Kensium\ERPConnector\Helper\Service;

    /**
     * Paydeposit class
     *
     * @extends AbstractHelper
     */
class Paydeposit extends AbstractHelper
{
    const XML_PATH_OVERAGE_PRODUCT_SKUS = 'open_order/orderoverage/virtual_order_payment_product';
    const XML_PATH_INVOICE_PRODUCT_SKUS = 'invoice/invoice_general_settings/virtual_product_id';
    const PAYDEPOSIT_EMAIL_RECIPIENT = 'open_order/orderoverage/email_receipent';
    const PATDEPOSIT_EMAIL_SENDER = 'open_order/orderoverage/email_sender_identity';
    const XML_PATH_SUCCESS_EMAIL_TEMPLATE = 'open_order/orderoverage/paydeposit_email_success_template';
    const XML_PATH_FAIL_EMAIL_TEMPLATE = 'open_order/orderoverage/paydeposit_email_fail_template';
    const XML_PATH_SUCCESS_EMAIL_TEMPLATE_ADMIN = 'open_order/orderoverage/paydeposit_email_success_template_admin';
    const XML_PATH_FAIL_EMAIL_TEMPLATE_ADMIN = 'open_order/orderoverage/paydeposit_email_fail_template_admin';
    const XML_PATH_PAYMENT_CODE = 'open_order/orderoverage/payment_method';
    const TRAN_START_LIMIT = 11111;
    const TRAN_END_LIMIT = 99999;
    private $storeManager;
    protected $scopeConfig;
    private $customerSession;
    protected $orderFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param StoreManagerInterface $storeManager
         * @param ScopeConfigInterface $scopeConfig
         * @param CheckoutSession $checkoutSession
         * @param CustomerSession $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param OrderFactory $orderFactory
         * @param Service $service
         * @param PriceCurrencyInterface $currency
         * @return void
         */
public function __construct(
        Context $context,
        StoreManagerInterface $storeManager,
        ScopeConfigInterface $scopeConfig,
        CheckoutSession $checkoutSession,
        CustomerSession $customerSession,
        CustomerRepositoryInterface $customerRepository,
        OrderFactory $orderFactory,
        Service $service,
        PriceCurrencyInterface $currency
    ) {
        $this->storeManager = $storeManager;
        $this->scopeConfig = $scopeConfig;
        $this->checkoutSession = $checkoutSession;
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->service = $service;
        $this->currency = $currency;
        $this->orderFactory = $orderFactory;
        parent::__construct($context);
    }
    
        /**
         * getDepositeProductSkus method
         * @return void
         */
public function getDepositeProductSkus()
    {
        $depositProductSkus =  $this->scopeConfig->getValue(self::XML_PATH_OVERAGE_PRODUCT_SKUS, ScopeInterface::SCOPE_STORE); // Set variable value
        return explode(",", $depositProductSkus);
    }
    
        /**
         * getInvoiceProductSkus method
         * @return void
         */
public function getInvoiceProductSkus()
    {
        $invoiceProductSkus =  $this->scopeConfig->getValue(
            self::XML_PATH_INVOICE_PRODUCT_SKUS,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return explode(",", $invoiceProductSkus);
    }
    
        /**
         * getEmailRecipient method
         * @return void
         */
public function getEmailRecipient()
    {
        return $this->scopeConfig->getValue(self::PAYDEPOSIT_EMAIL_RECIPIENT, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getEmailSender method
         * @return void
         */
public function getEmailSender()
    {
        return $this->scopeConfig->getValue(SELF::PATDEPOSIT_EMAIL_SENDER, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getSuccessEmailTemplate method
         * @return void
         */
public function getSuccessEmailTemplate()
    {
        return $this->scopeConfig->getValue(SELF::XML_PATH_SUCCESS_EMAIL_TEMPLATE, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getFailEmailTemplate method
         * @return void
         */
public function getFailEmailTemplate()
    {
        return $this->scopeConfig->getValue(SELF::XML_PATH_FAIL_EMAIL_TEMPLATE, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getAdminEmailTemplate method
         * @return void
         */
public function getAdminEmailTemplate()
    {
        return $this->scopeConfig->getValue(SELF::XML_PATH_SUCCESS_EMAIL_TEMPLATE_ADMIN, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getAdminFailEmailTemplate method
         * @return void
         */
public function getAdminFailEmailTemplate()
    {
        return $this->scopeConfig->getValue(SELF::XML_PATH_FAIL_EMAIL_TEMPLATE_ADMIN, ScopeInterface::SCOPE_STORE);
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
         * hasDepositProduct method
         * @return void
         */
public function hasDepositProduct()
    {
        $skus = $this->getDepositeProductSkus(); // Set variable value
        $items = $this->checkoutSession->getQuote()->getAllVisibleItems(); // Set variable value
        foreach($items as $item) { // Iterate through items
            if (in_array($item->getSku(), $skus) ) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * hasStoredQuote method
         * @return void
         */
public function hasStoredQuote()
    {
        if($this->customerSession->getPreviusQuote()) {
            return true;
        }
        return false;
    }
    
        /**
         * getOrderByErpNumber method
         *
         * @param $erpOrderNumber
         * @return void
         */
public function getOrderByErpNumber($erpOrderNumber)
    {
        return $this->orderFactory->create()->load($erpOrderNumber, 'erp_order_number');
    }
    
        /**
         * getAmountManually method
         *
         * @param $amount
         * @return void
         */
public function getAmountManually($amount)
    {
         $this->customerSession->setPaydepositPrice($amount);
         return true;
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
         * submitPaydepositToERP method
         *
         * @param $order
         * @param $paidAmount
         * @return void
         */
public function submitPaydepositToERP($order, $paidAmount)
    {
        $payment = $order->getPayment(); // Set variable value
        $method = $payment->getMethodInstance(); // Set variable value
        $methodTitle = $method->getTitle(); // Set variable value
        $tranId1 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId2 = rand(self::TRAN_START_LIMIT, self::TRAN_END_LIMIT); // Set variable value
        $tranId = $tranId1.$tranId2; // Set variable value
        $requestBody = []; // Set variable value
        $requestBody ['order_number'] = $this->customerSession->getOrderId();
        $requestBody ['payment_method'] = $this->scopeConfig->getValue(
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
        if(!empty($paidAmount)){
            $payAmount = $paidAmount; // Set variable value
        } else {
            $payAmount = $order->getGrandTotal(); // Set variable value
        }
        $requestBody ['paidamount'] = $paidAmount;
        $requestBody ['authorize_date'] = date('m/d/y');
        $requestBody ['customer_number'] = $this->customerSession->getCustomerErpNumber();
        $requestBody ['transactionid'] = $tranId;
        $shimsResponse = $this->service->getService('payDeposit')->call($requestBody); // Set variable value
        return $shimsResponse;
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
         * addOrderCommentToParentOrder method
         *
         * @param $depositOrderNumber = ''
         * @return void
         */
public function addOrderCommentToParentOrder($depositOrderNumber = '')
    {
        $paidamount = $this->customerSession->getPaydepositPrice(); // Set variable value
        $paidamountFormated = $this->getFormattedPrice($paidamount); // Set variable value
        $orderObject = $this->getOrderByErpNumber($this->customerSession->getOrderId()); // Set variable value
        $orderComment = __("Order payment made with %1 Amount. with reference order number %2", [$paidamountFormated, $depositOrderNumber]); // Set variable value
        $orderObject->addStatusHistoryComment($orderComment);
        $orderOverage = $orderObject->getOverageAmount() - $paidamount; // Set variable value
        $orderObject->setOverageAmount($orderOverage);
        $orderObject->save();
        return $orderObject;
    }
    
        /**
         * getParentMageOrderId method
         * @return void
         */
public function getParentMageOrderId()
    {
        if($this->customerSession){ // Check condition
            $orderObject = $this->getOrderByErpNumber($this->customerSession->getOrderId()); // Set variable value
            return $orderObject->getIncrementId();
        }
    }
    
        /**
         * getOrderDetailFromList method
         *
         * @param $orderNumber
         * @return void
         */
public function getOrderDetailFromList($orderNumber)
    {
        $requestBody = []; // Set variable value
        if(!empty($orderNumber)) {
            $orderNumber = $orderNumber; // Set variable value 
        } else {
            $orderNumber = $this->request->getParam('order_id'); // Set variable value
        }
        $requestBody ['order_number'] = $orderNumber;
        $shimsResponse = $this->service->getService('getOrderDetail')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * getCustomerOrderDetails method
         *
         * @param $orderNumber
         * @return void
         */
public function getCustomerOrderDetails($orderNumber)
    {
        try {
            $orderDetail = $this->getOrderDetailFromList($orderNumber); // Set variable value
            $this->customerSession->setOrderAmount(isset($orderDetail['ordertotal'])? $orderDetail['ordertotal'] : 0 );
            $this->customerSession->setOrderId($orderDetail['order_number']);
            $this->customerSession->setErpOrderId($orderDetail['order_number']);
            $this->customerSession->setRemainingAmount($orderDetail['remainingamount']);
            $this->customerSession->setOrderdate($orderDetail['order_date']);
            $this->customerSession->setOrdertotal($orderDetail['ordertotal']);
            $this->customerSession->setBranchlocation($orderDetail['branchlocation']);
            $this->customerSession->setOrderStatus($orderDetail['order_status']);
            $this->customerSession->setErpusername($orderDetail['username']);
            $this->customerSession->setMessage($orderDetail['message']); 
            return $orderDetail;
        } catch (Exception $e) {
            return $this;
        }
    }
}
