/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Config\ConfigResource\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Config\Model\ResourceModel\Config\Data\CollectionFactory;
use Magento\Framework\App\PageCache\Version;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Cache\Frontend\Pool;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const CUSTOMER_EMAIL = "jbelik1020@gmail.com";
    const PRODUCT_ID     = "77911";
    const PRODUCT_QTY    = "1";
    const PAYMENT_TYPE   = "purchaseorder";
    const PAYMENT_TYPE_CC = "authnetcim";
    const ORDER_CODE     = "C";
    const ORDER_STATUS   = "complete";
    const ORDER_REMAINING_AMOUNT = "100";
    protected $config;
    protected $scopeConfig;
    protected $storeManager;
    protected $configCollection;
    protected $cardRepository;
    protected $searchCriteria;
    protected $cacheTypeList;
    protected $cacheFrontendPool;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Customer\Model\CustomerFactory $customerFactory
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Quote\Model\QuoteFactory $quote
         * @param \Magento\Quote\Model\QuoteManagement $quoteManagement
         * @param \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender
         * @param \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
         * @param \Magento\Customer\Model\SessionFactory $session
         * @param ConfigInterface $config
         * @param ScopeConfigInterface $scopeConfig
         * @param CollectionFactory $configCollection
         * @param \ParadoxLabs\TokenBase\Api\CardRepositoryInterface $cardRepository
         * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
         * @param TypeListInterface $cacheTypeList
         * @param Pool $cacheFrontendPool
         * @return void
         */
public function __construct(
        Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\CustomerFactory $customerFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Quote\Model\QuoteFactory $quote,
        \Magento\Quote\Model\QuoteManagement $quoteManagement,
        \Magento\Sales\Model\Order\Email\Sender\OrderSender $orderSender,
        \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate,
        \Magento\Customer\Model\SessionFactory $session,
        ConfigInterface $config,
        ScopeConfigInterface $scopeConfig,
        CollectionFactory $configCollection,
        \ParadoxLabs\TokenBase\Api\CardRepositoryInterface $cardRepository,
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria,
        TypeListInterface $cacheTypeList, 
        Pool $cacheFrontendPool
    ) {
        $this->storeManager = $storeManager;
        $this->customerFactory = $customerFactory;
        $this->productRepository = $productRepository;
        $this->customerRepository = $customerRepository;
        $this->quote = $quote;
        $this->quoteManagement = $quoteManagement;
        $this->orderSender = $orderSender;
        $this->paymentUpdate = $paymentUpdate;
        $this->session = $session;
        $this->config = $config;
        $this->scopeConfig = $scopeConfig;
        $this->configCollection = $configCollection;
        $this->cardRepository = $cardRepository;
        $this->searchCriteria = $searchCriteria;
        $this->cacheTypeList = $cacheTypeList;
        $this->cacheFrontendPool = $cacheFrontendPool;
        parent::__construct($context);
    }
    
        /**
         * getInvoiceData method
         * @return void
         */
public function getInvoiceData(){
        $param = []; // Set variable value
        $param["amount_to_pay"] = 100;
        $param["remaining_amount_to_pay"] = 2311.84;
        $param["customer_id"] = 81556;
        $param["invoice_id"] = 123456;
        $param["order_id"] = 5752944;
        $param["full_payment"] = ""; 
        return $param;
    }
    
        /**
         * getPaymentData method
         *
         * @param $paymentType
         * @return void
         */
public function getPaymentData($paymentType){
        if($paymentType == "authnetcim"){ // Check condition
            return [
                'method' => 'authnetcim',
                'cc_status' => '2',
                'cc_exp_year' => '2027',
                'cc_type' => 'VI',
                'cc_cid_status' => 'P',
                'cc_last_4' => '0027',
                'cc_approval' => '000000',
                'cc_exp_month' => '02',
                'cvv' => '000',
                'cc_cid' => "123",
                'cc_number' => '4007000000027'
            ]; // Set variable value
        }
    }
    
        /**
         * loginCustomerIntoSession method
         * @return void
         */
public function loginCustomerIntoSession(){
        $session = $this->session->create(); // Set variable value
        $store = $this->storeManager->getStore(); // Set variable value
        $storeId = $store->getStoreId(); // Set variable value
        $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
        $customer = $this->customerFactory->create(); // Set variable value
        $customer->setWebsiteId($websiteId);
        $customer->loadByEmail(Self::CUSTOMER_EMAIL);
        $session->setCustomerAsLoggedIn($customer);
    }
    
        /**
         * loginCustomer method
         *
         * @param $customerId
         * @return void
         */
public function loginCustomer($customerId){
        $session = $this->session->create(); // Set variable value
        $store = $this->storeManager->getStore(); // Set variable value
        $storeId = $store->getStoreId(); // Set variable value
        $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
        $customer = $this->customerFactory->create(); // Set variable value
        $customer->setWebsiteId($websiteId);
        $customer->load($customerId);
        $session->setCustomerAsLoggedIn($customer);
    }
    
        /**
         * setPostOrderId method
         *
         * @param $orderNum
         * @return void
         */
public function setPostOrderId($orderNum){
        $this->config->saveConfig('kensium/testsuite/kensium_order', $orderNum, 'default', 0);
    }
    
        /**
         * getPostOrderId method
         * @return void
         */
public function getPostOrderId()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium/testsuite/kensium_order"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * setPostOrderRemainingAmount method
         *
         * @param $remainingAmount
         * @return void
         */
public function setPostOrderRemainingAmount($remainingAmount){
        $this->config->saveConfig('kensium/testsuite/kensium_order_remainingamount', $remainingAmount, 'default', 0);
    }
    
        /**
         * getPostOrderRemainingAmount method
         * @return void
         */
public function getPostOrderRemainingAmount()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium/testsuite/kensium_order_remainingamount"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * getCardDetails method
         *
         * @param $customerId
         * @return void
         */
public function getCardDetails($customerId){
        $results = $this->cardRepository->getList($this->searchCriteria); // Set variable value
        if(!empty($results)){
            return $results->getItems();
        }
        return null;
    }
    
        /**
         * getCustomerShopShipping method
         * @return void
         */
    public function getCustomerShopShipping(){
        $session = $this->session->create(); // Set variable value
        return $this->session->getCustomer()->getData();
    }
    
        /**
         * isGlobalShippingAvailable method
         * @return void
         */
public function isGlobalShippingAvailable()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/active"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * getGlobalShippingCost method
         * @return void
         */
public function getGlobalShippingCost()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/shipping_fees"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * setGlobalShippingCost method
         *
         * @param $cost
         * @return void
         */
public function setGlobalShippingCost($cost){
        $this->config->saveConfig('kensium_shipping/global_shipping/shipping_fees', $cost, 'default', 0);
    }
    
        /**
         * setGlobalShippingAvailable method
         *
         * @param $flag
         * @return void
         */
public function setGlobalShippingAvailable($flag){
        $this->config->saveConfig('kensium_shipping/global_shipping/active', $flag, 'default', 0);
    }
    
        /**
         * flushConfigCache method
         * @return void
         */
public function flushConfigCache()
    {
        $_types = [
                'config',
                'layout',
                'block_html',
                'collections',
                'reflection',
                'db_ddl',
                'eav',
                'config_integration',
                'config_integration_api',
                'full_page',
                'translate',
                'config_webservice'
                ]; // Set variable value
        foreach ($_types as $type) { // Iterate through items
            $this->cacheTypeList->cleanType($type);
        }
        foreach ($this->cacheFrontendPool as $cacheFrontend) { // Iterate through items
            $cacheFrontend->getBackend()->clean();
        }
    }
    
        /**
         * getCustomerByEmail method
         *
         * @param $email
         * @return void
         */
public function getCustomerByEmail($email){
        $websiteId = $this->storeManager->getStore()->getWebsiteId(); // Set variable value
        $customer = $this->customerFactory->create()->setWebsiteId($websiteId); // Set variable value
        $customer->loadByEmail($email, $websiteId);
        return $customer->getId()?$customer:null;
    }
}
