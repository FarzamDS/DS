/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\PaymentTerms\Helper;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\QuoteFactory;
use Magento\Quote\Api\CartRepositoryInterface;
use Kensium\Customer\Helper\Account;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const XML_PATH_VIRTUAL_PRODUCT_ID = 'invoice/invoice_general_settings/virtual_product_id';
    const XML_PATH_OVERAGE_PRODUCT_SKUS = 'open_order/orderoverage/virtual_order_payment_product';
    protected $customerSession;
    protected $customerRepository;
    protected $scopeConfig;
    protected $checkoutSession;
    protected $quoteFactory;
    protected $quoteRepository;
    protected $account;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param \Magento\Customer\Model\Session $customerSession
         * @param ScopeConfigInterface $scopeConfig
         * @param CheckoutSession $checkoutSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param QuoteFactory $quoteFactory
         * @param CartRepositoryInterface $quoteRepository
         * @param Account $account
         * @return void
         */
public function __construct(
        Context $context,
        \Magento\Customer\Model\Session $customerSession,
        ScopeConfigInterface $scopeConfig,
        CheckoutSession $checkoutSession,
        CustomerRepositoryInterface $customerRepository,
        QuoteFactory $quoteFactory,
        CartRepositoryInterface $quoteRepository,
        Account $account
    ) {
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->checkoutSession = $checkoutSession;
        $this->scopeConfig = $scopeConfig;
        $this->quoteFactory = $quoteFactory;
        $this->quoteRepository = $quoteRepository;
        $this->account = $account;
        parent::__construct($context);
    }
    
        /**
         * getCustomerHasTermPlan method
         * @return void
         */
public function getCustomerHasTermPlan()
    {
        $returnData = false; // Set variable value        
        if (!$this->customerSession->getCustomer()->getId()) {
            return true;
        }
        if ($this->customerSession->getCustomer()->getId()) {
            if ($this->hasInvoiceProduct() || $this->hasDepositProduct()) {
                return true;
            }
            $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
            $masterAccountId = $this->account->getMasterAccount($customerId); // Set variable value
            if(!empty($masterAccountId)){
                $customer = $this->customerRepository->getById($masterAccountId); // Set variable value
            } else {
               $customer = $this->customerRepository->getById($customerId); // Set variable value 
            }
            if ($customer->getCustomAttribute('term_code') && $customer->getCustomAttribute('term_code')->getValue() !=2) {
                $returnData = true; // Set variable value
            }
        }
        return $returnData;
    }
    
        /**
         * getNoPaymentMessage method
         * @return void
         */
public function getNoPaymentMessage()
    {
        $paymentMessage = $this->scopeConfig->getValue('paymentterms/payment/message'); // Set variable value
        return $paymentMessage;
    }
    
        /**
         * hasVirtualProduct method
         * @return void
         */
public function hasVirtualProduct() {
        $sharedStoreIds = array(1); // Set variable value
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        if ($customerId) { // Check condition
            try {
                $quoteFactory = $this->quoteFactory->create()->getCollection()->addFieldToFilter('customer_id',$customerId); // Set variable value
                if($quoteFactory->getSize()){
                }else{
                    return false;
                }
            } catch (Exception $e) {
                return false;
            }
        } else {
            return false;
        }
        $virtualProductIds =  $this->scopeConfig->getValue(
            self::XML_PATH_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $virtualProductSkus = explode(",", $virtualProductIds); // Set variable value
        $orderOverageProducts =  $this->scopeConfig->getValue(
            self::XML_PATH_OVERAGE_PRODUCT_SKUS,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $orderOverageSkus = explode(",", $orderOverageProducts); // Set variable value
        $items = $this->checkoutSession->getQuote()->getAllVisibleItems(); // Set variable value
        $authorizePaymnetOnly = false; // Set variable value
        foreach($items as $item) { // Iterate through items
            if (in_array($item->getSku(), $virtualProductSkus) || in_array($item->getSku(), $orderOverageSkus) ) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * hasInvoiceProduct method
         * @return void
         */
public function hasInvoiceProduct()
    {
        $invoiceProductId =  $this->scopeConfig->getValue(
            self::XML_PATH_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $invoiceProductSku = explode(",", $invoiceProductId); // Set variable value
        $items = $this->checkoutSession->getQuote()->getAllVisibleItems(); // Set variable value
        $authorizePaymnetOnly = false; // Set variable value
        foreach($items as $item) { // Iterate through items
            if (in_array($item->getSku(), $invoiceProductSku) ) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * hasDepositProduct method
         * @return void
         */
public function hasDepositProduct()
    {
        $depositProductId =  $this->scopeConfig->getValue(
            self::XML_PATH_OVERAGE_PRODUCT_SKUS,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $depositProductSku = explode(",", $depositProductId); // Set variable value
        $items = $this->checkoutSession->getQuote()->getAllVisibleItems(); // Set variable value
        $authorizePaymnetOnly = false; // Set variable value
        foreach($items as $item) { // Iterate through items
            if (in_array($item->getSku(), $depositProductSku) ) {
                return true;
            }
        }
        return false;
    }
}
