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
namespace DS\OrderTracking\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\CollectionFactory;
use Psr\Log\LoggerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use WeltPixel\SocialLogin\lib\Google\Exception;
use Magento\Sales\Model\Order;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Kensium\ERPProvider\Helper\Order as KensiumERPOrderHelper;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const XML_PATH_OVERAGE_PRODUCT_SKUS = 'open_order/orderoverage/virtual_order_payment_product';
    const XML_PATH_ORDER_ENABLED = 'open_order/order_general_settings/enabled';
    const XML_PATH_ORDER_PAGINATION = 'open_order/order_general_settings/pagination';
    const XML_PATH_PAYMENT_CODE = 'open_order/orderoverage/payment_method';
    private $logger;
    private $collectionFactory;
    private $customerSession;
    private $service;
    private $request;
    private $shimsResponse;
    private $firstResponse;
    private $customerRepository;
    protected $invoiceService;
    protected $transactionFactory;
    private $currency;
    protected $orderCollectionFactory;
    protected $erpOrderHelper;
    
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
         * @param CustomerRepositoryInterface $customerRepository
         * @param KensiumERPOrderHelper $erpOrderHelper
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
        CustomerRepositoryInterface $customerRepository,
        KensiumERPOrderHelper $erpOrderHelper
    ) {
        $this->logger = $logger;
        $this->collectionFactory = $collectionFactory;
        $this->scopeConfig = $scopeConfig;
        $this->customerSession = $customerSession;
        $this->service = $service;
        $this->request = $request;
        $this->firstResponse = '1000';
        $this->customerRepository = $customerRepository;
        $this->erpOrderHelper = $erpOrderHelper;
        parent::__construct($context);
    }
    
        /**
         * isEnabled method
         * @return void
         */
public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ORDER_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getLimitOrderList method
         * @return void
         */
public function getLimitOrderList()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ORDER_PAGINATION,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getOrderResponse method
         *
         * @param $type
         * @param $page
         * @param $responseSize
         * @param $pagination
         * @param $pastdays =''
         * @return void
         */
public function getOrderResponse($type,$page,$responseSize,$pagination,$pastdays ='')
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
        $requestBody = $this->orderRequestData($type, $responseSize, $page,$pastdays); // Set variable value
        $shimsResponse = $this->service->getService('getOrder')->call($requestBody); // Set variable value
        if ($shimsResponse['is_successful']) { // Check condition
            $shimsResponse['Orders'];
        } else {
            $shimsResponse['Orders'] = 0;
        }
        return $shimsResponse['Orders'];
    }
    
        /**
         * getOrderCount method
         *
         * @param $type
         * @param $page
         * @param $responseSize
         * @param $pagination
         * @param $pastdays =''
         * @return void
         */
public function getOrderCount($type,$page,$responseSize,$pagination,$pastdays ='')
    {
        $requestBody = $this->orderRequestData($type, $responseSize, $page,$pastdays); // Set variable value
        $shimsResponse = $this->service->getService('getOrder')->call($requestBody); // Set variable value
        if ($shimsResponse['is_successful']) { // Check condition
            return $shimsResponse['totalrecords'];
        } 
        return 0;
    }
    
        /**
         * orderRequestData method
         *
         * @param $type
         * @param $limit
         * @param $pageNumber
         * @param $pastdays=''
         * @return void
         */
private function orderRequestData($type, $limit, $pageNumber, $pastdays='')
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
        if ($this->customerSession->getFromDate()) {
            $requestBody ['startdate'] = $this->customerSession->getFromDate();
        }
        if ($this->customerSession->getToDate()) {
            $requestBody ['enddate'] = $this->customerSession->getToDate();
        }
        if ($this->customerSession->getAccountNumber()) {
            $requestBody ['customer_number'] = $this->customerSession->getAccountNumber();
        }
        if ($this->customerSession->getOrdNumber()) {
            $requestBody ['order_number'] = $this->customerSession->getOrdNumber();
        }
        if ($this->customerSession->getOrderStatus()) {
            $requestBody ['status'] = $this->customerSession->getOrderStatus();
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
        $limit = 5; // Set variable value
        try {
            $limit = $this->getLimitOrderList(); // Set variable value
        } catch (\Exception $exception) {
            $this->logger->info($this->logger->info($exception->getMessage()));
        }
        return $limit;
    }
    
        /**
         * getOrderDetail method
         * @return void
         */
public function getOrderDetail()
    {
        try {
            $erpOrderNumber = $this->request->getParam('order_id'); // Set variable value
            return $this->erpOrderHelper->getOrderDetail($erpOrderNumber);
        } catch (\Exception $exception) {
            $this->logger->info($this->logger->info($exception->getMessage()));
        }
        return '';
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
