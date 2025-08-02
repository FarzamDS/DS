/**
 * SalesRepHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\Area;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Directory\Model\CountryFactory;
use Magento\Directory\Model\Region;
use Amasty\Storelocator\Model\ResourceModel\Location\CollectionFactory as LocationCollectionFactory;
use Magento\Framework\App\RequestInterface;
use Kensium\ERPConnector\Helper\Service;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Promise;
use GuzzleHttp\Promise\Utils;
use DS\CustomerManagement\Helper\MultiCurlShimsHelper;
use Magento\Framework\Math\Random;
use Amasty\Geoip\Model\Geolocation;
use Magento\Framework\HTTP\PhpEnvironment\Request;
use Magento\Customer\Model\Session;
use Magento\Directory\Model\RegionFactory;

    /**
     * SalesRepHelper class
     *
     * @extends AbstractHelper
     */
class SalesRepHelper extends AbstractHelper
{
    const DEFAULT_SALES_REPRESENTATIVE = 'erpconnector/connectsalesperson/default_sales_person';
    const DEFAULT_BRANCH_LOCATION = 'erpconnector/branch_location/default_branch_location';
    private $locationCollectionFactory;
    private $request;
    private $service;
    protected $scopeConfig;
    protected $client;
    protected $promise;
    protected $multiCurlShimsHelper;
    private $mathRandom;
    private $min = 1111111; // Set variable value
    private $max = 9999999; // Set variable value
    private $geolocation;
    protected $httpRequest;
    private $regionFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param LocationCollectionFactory $locationCollectionFactory
         * @param RequestInterface $request
         * @param Service $service
         * @param ScopeConfigInterface $scopeConfig
         * @param MultiCurlShimsHelper $multiCurlShimsHelper
         * @param Random $mathRandom
         * @param Geolocation $geolocation
         * @param Request $httpRequest
         * @param Session $customerSession
         * @param RegionFactory $regionFactory
         * @return void
         */
public function __construct(
        Context $context,
        LocationCollectionFactory $locationCollectionFactory,
        RequestInterface $request,
        Service $service,
        ScopeConfigInterface $scopeConfig,
        MultiCurlShimsHelper $multiCurlShimsHelper,
        Random $mathRandom,
        Geolocation $geolocation,
        Request $httpRequest,
        Session $customerSession,
        RegionFactory $regionFactory
    ) {
        parent::__construct($context);
        $this->locationCollectionFactory = $locationCollectionFactory;
        $this->request = $request;
        $this->service = $service;
        $this->scopeConfig = $scopeConfig;
        $this->client = new Client();
        $this->promise = new Promise();
        $this->multiCurlShimsHelper = $multiCurlShimsHelper;
        $this->mathRandom = $mathRandom;
        $this->geolocation = $geolocation;
        $this->httpRequest = $httpRequest;
        $this->customerSession = $customerSession;
        $this->regionFactory = $regionFactory;
    }
    
        /**
         * findShimsAccountForCustomer method
         *
         * @param $customerData
         * @return void
         */
public function findShimsAccountForCustomer($customerData){
        $requestBody   = $this->accountRequestData("account_email", $customerData['email']); // Set variable value
        $shimsAccount = []; // Set variable value
         try{
             $requestBody   = $this->accountRequestData("account_email", $customerData['email']); // Set variable value
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL BODY START===========================");
            $this->addLogToEcommerce(print_r($requestBody, true));
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL BODY END===========================");
            $shimsResponse = $this->service->getService('getAccount')->call($requestBody); // Set variable value
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL RESPONSE START===========================");
            $this->addLogToEcommerce(print_r($shimsResponse, true));
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL RESPONSE END===========================");
            if(isset($shimsResponse['customers']) && !empty($shimsResponse['customers'])){
                $shimsAccount = $shimsResponse['customers'][0]; // Set variable value
                if($shimsAccount["account_email"] != $customerData["email"]){ // Check condition
                    $shimsAccount = []; // Set variable value
                }
            }
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL SELECTED ACCOUNT START===========================");
            $this->addLogToEcommerce(print_r($shimsAccount, true));
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL SELECTED ACCOUNT END===========================");
        } catch(\Exception $e){
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL RESPONSE ERR START===========================");
            $this->addLogToEcommerce($e->getMessage());
            $this->addLogToEcommerce("======SHIMS ACCOUNT EMAIL RESPONSE ERR END===========================");
        }
        if(empty($shimsAccount)){
            try{
                $requestBody   = $this->accountRequestData("admin_email", $customerData['email']); // Set variable value
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL BODY START===========================");
                $this->addLogToEcommerce(print_r($requestBody, true));
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL BODY END===========================");
                $shimsResponse = $this->service->getService('getAccount')->call($requestBody); // Set variable value
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL RESPONSE START===========================");
                $this->addLogToEcommerce(print_r($shimsResponse, true));
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL RESPONSE END===========================");
                if(isset($shimsResponse['customers']) && !empty($shimsResponse['customers'])){
                    $shimsAccount = $shimsResponse['customers'][0]; // Set variable value
                    if($shimsAccount["admin_email"] != $customerData["email"]){ // Check condition
                        $shimsAccount = []; // Set variable value
                    }
                }
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL SELECTED ACCOUNT START===========================");
                $this->addLogToEcommerce(print_r($shimsAccount, true));
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL SELECTED ACCOUNT END===========================");
            } catch(\Exception $e){
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL RESPONSE ERR START===========================");
                $this->addLogToEcommerce($e->getMessage());
                $this->addLogToEcommerce("======SHIMS ADMIN EMAIL RESPONSE ERR END===========================");
            }
        }
        if(empty($shimsAccount)){
            try{
                $requestBody   = $this->accountRequestData("phone", $customerData['company']['telephone']); // Set variable value
                $this->addLogToEcommerce("======SHIMS PHONE BODY START===========================");
                $this->addLogToEcommerce(print_r($requestBody, true));
                $this->addLogToEcommerce("======SHIMS PHONE BODY END===========================");
                $shimsAccount  = $this->findAccountMultiple($requestBody); // Set variable value
                $this->addLogToEcommerce("======SHIMS PHONE RESPONSE START===========================");
                $this->addLogToEcommerce(print_r($shimsAccount, true));
                $this->addLogToEcommerce("======SHIMS PHONE RESPONSE END===========================");
                if(isset($shimsAccount['phone']) && !empty($shimsAccount['phone'])){
                    if($shimsAccount["phone"] != $customerData['company']['telephone']){ // Check condition
                        $shimsAccount = []; // Set variable value
                    }
                }
                $this->addLogToEcommerce("======SHIMS PHONE SELECTED ACCOUNT START===========================");
                $this->addLogToEcommerce(print_r($shimsAccount, true));
                $this->addLogToEcommerce("======SHIMS PHONE SELECTED ACCOUNT END===========================");
            } catch(\Exception $e){
                $this->addLogToEcommerce("======SHIMS PHONE RESPONSE ERR START===========================");
                $this->addLogToEcommerce($e->getMessage());
                $this->addLogToEcommerce("======SHIMS PHONE RESPONSE ERR END===========================");
            }
        }
        return $shimsAccount;
    }
    
        /**
         * getDefaultSalesRepForFrontend method
         *
         * @param $customerData
         * @param $shimsAccount = []
         * @return void
         */
public function getDefaultSalesRepForFrontend($customerData, $shimsAccount = []){
        if(empty($shimsAccount)){
        }
        $salesRepresentativeId = $this->scopeConfig->getValue(self::DEFAULT_SALES_REPRESENTATIVE , \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $nearestLocation = null; // Set variable value
        if(!empty($shimsAccount) && isset($shimsAccount["default_branchcode"]) && !empty($shimsAccount["default_branchcode"])){
            $nearestLocation = $this->getNearestLocation($shimsAccount["default_branchcode"]); // Set variable value
        }
        if(!empty($nearestLocation) && $nearestLocation->getShopSalesRepId()){
            return $nearestLocation->getShopSalesRepId();
        } else {
            $nearestLocation = $this->getNearestLocation(); // Set variable value
            if(!empty($nearestLocation) && $nearestLocation->getShopSalesRepId()){
                return $nearestLocation->getShopSalesRepId();
            } else {
                return $salesRepresentativeId;
            }
        }
        return $salesRepresentativeId;
    }
    
        /**
         * getNearestLocation method
         *
         * @param $branchId = null
         * @return void
         */
public function getNearestLocation($branchId = null){
        $locationCollection = $this->locationCollectionFactory->create(); // Set variable value
        if(!empty($branchId)){
            $locationCollection->addFieldToFilter("shop_branch_id", ["eq" => $branchId]);
        } else {
            $locationCollection->applyDefaultFilters();
        }
        $locationCollection->setCurPage(1);
        $locationCollection->setPageSize(1);
        $location =  $locationCollection->getFirstItem(); // Set variable value
        if(!empty($location)) {
            return $location;
        }
        return null;
    }
    
        /**
         * accountRequestData method
         *
         * @param $param
         * @param $value
         * @return void
         */
public function accountRequestData($param, $value)
    {
        $requestBody = []; // Set variable value
        $erpRequestPage = 1; // Set variable value
        $erpRequestPageSize = 1; // Set variable value
        $requestBody['page'] = $erpRequestPage;
        $requestBody['pagesize'] = $erpRequestPageSize;
        $requestBody[$param] = $value;
        return $requestBody;
    }
    
        /**
         * addLogToEcommerce method
         *
         * @param $msg
         * @return void
         */
public function addLogToEcommerce($msg){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/kensium_customer_account_createpost.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
    
        /**
         * addLogToMultiCurlResp method
         *
         * @param $msg
         * @return void
         */
public function addLogToMultiCurlResp($msg){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/multicurl_resp_getaccount.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
    
        /**
         * getDefaultSalesRepForUpdateCron method
         *
         * @param $companyObj
         * @param $customerData
         * @return void
         */
public function getDefaultSalesRepForUpdateCron($companyObj, $customerData){
        $currentSalesRepId = $companyObj->getSalesRepresentativeId(); // Set variable value
        $location = $this->getNearestLocation($customerData["default_branchcode"]); // Set variable value
        if(!empty($location) && !empty($location->getShopSalesRepId())){
            if($currentSalesRepId != $location->getShopSalesRepId()){
                return $location->getShopSalesRepId();
            }
        }
        $kensiumRepresentativeId = $this->scopeConfig->getValue(self::DEFAULT_SALES_REPRESENTATIVE , \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        return $kensiumRepresentativeId;
    }
    
        /**
         * getKensiumSalesRep method
         * @return void
         */
public function getKensiumSalesRep(){
        return $this->scopeConfig->getValue(self::DEFAULT_SALES_REPRESENTATIVE , \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * findAccountMultiple method
         *
         * @param $requestBody
         * @return void
         */
public function findAccountMultiple($requestBody){
        $phone = preg_replace("/[^0-9]/", "", $requestBody["phone"]); // Set variable value
        $this->addLogToMultiCurlResp("STARTING FIND MULTIPLE ACCOUNTS");
        $formattedPhone = $this->getPhoneFormats($phone); // Set variable value
        $this->addLogToMultiCurlResp("Phones formats");
        $this->addLogToMultiCurlResp(print_r($formattedPhone,true));
        $shimsConfig = $this->multiCurlShimsHelper->getAuth(); // Set variable value
        $client = $this->client; // Set variable value
        $promises = []; // Set variable value
        $this->addLogToMultiCurlResp("STARTING LOOP FOR FORMATTED PHONES");
        if(!empty($formattedPhone)){
            foreach($formattedPhone as $phone){ // Iterate through items
                $this->addLogToMultiCurlResp("Phone: " . $phone);    
                $data = [
                    "headers" => [
                        MultiCurlShimsHelper::X_ZGATEWAY_PASSWORD => $shimsConfig["auth"][1]
                    ],
                    "json" => [
                        "action" => "getcustaccount",
                        "transactionid" => $this->mathRandom::getRandomNumber($this->min, $this->max),
                        "batch" => $this->mathRandom::getRandomNumber($this->min, $this->max),
                        "page" => "1",
                        "pagesize" => "5",
                        "option" => "both",
                        "phone" => $phone 
                    ]
                ]; // Set variable value
                $this->addLogToMultiCurlResp("Data: ");
                $this->addLogToMultiCurlResp(print_r($data, true));
                $this->addLogToMultiCurlResp("Url: ");
                $this->addLogToMultiCurlResp($shimsConfig['base_url']);
                $promises[] = $client->postAsync($shimsConfig['base_url'], $data);
            }
        }
        $this->addLogToMultiCurlResp("ENDING LOOP FOR FORMATTED PHONES");
        $this->addLogToMultiCurlResp("Starting wait for calls");
        $responses = Utils::settle($promises)->wait(); // Set variable value
        $this->addLogToMultiCurlResp("Ending wait for calls");
        $this->addLogToMultiCurlResp("Starting loop for response");
        foreach ($responses as $response) { // Iterate through items
            if ($response['state'] === 'fulfilled') { // Check condition
                $response = $response['value']; // Set variable value
                $body = $response->getBody()->getContents(); // Set variable value
                $this->addLogToMultiCurlResp("Response Body: ");
                $this->addLogToMultiCurlResp($body);    
                $jsonData = json_decode($body, true); // Set variable value
                $this->addLogToMultiCurlResp("Response decoded: ");
                $this->addLogToMultiCurlResp(print_r($jsonData, true));
                if(isset($jsonData["customers"]) && !empty($jsonData["customers"])){
                    $this->addLogToMultiCurlResp("SHIMS ACCOUNT FOUND, Returning account");
                    return $jsonData["customers"][0];
                }
            } else {
                $this->addLogToMultiCurlResp('Error from a response');
                $this->addLogToMultiCurlResp('Error: ' . $response['reason']);
            }
        }
        $this->addLogToMultiCurlResp("Ending loop for response");
        $this->addLogToMultiCurlResp("SHims account not found, returning empty");
        return [];    
    }
    
        /**
         * getPhoneFormats method
         *
         * @param $phone
         * @return void
         */
public function getPhoneFormats($phone){
        $phoneFormats = []; // Set variable value
        try{
            $phoneFormats[] = substr($phone, 0, 4) . ' ' . substr($phone, 4, 3) . ' ' . substr($phone, 7);
        }
        catch(\Exception $e){
        }
        try{
            $phoneFormats[] = substr($phone, 0, 4) . '.' . substr($phone, 4, 4) . '.' . substr($phone, 8);
        }
        catch(\Exception $e){
        }
        try{
            $phoneFormats[] = $phone;
        }
        catch(\Exception $e){
        }
        try{
            $phoneFormats[] = substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }
        catch(\Exception $e){
        }
        try{
            $phoneFormats[] = '1' . $phone;
        }
        catch(\Exception $e){
        }
        try{
            $phoneFormats[] = '1-' . substr($phone, 0, 4) . '-' . substr($phone, 4, 3) . '-' . substr($phone, 7);
        }
        catch(\Exception $e){
        }
        if(empty($phoneFormats)){
            $phoneFormats[] = $phone;
        }
        return $phoneFormats;        
    }
    
        /**
         * getNearestLocationByIp method
         * @return void
         */
public function getNearestLocationByIp(){
        $nearestLocation = $this->getNearestLocation(); // Set variable value
        return $nearestLocation;
    }
    
        /**
         * getDefaultBranch method
         *
         * @param $customerData
         * @param $shimsAccount = []
         * @return void
         */
public function getDefaultBranch($customerData, $shimsAccount = []){
        $nearestLocation = null; // Set variable value
        if(!empty($shimsAccount) && isset($shimsAccount["default_branchcode"]) && !empty($shimsAccount["default_branchcode"])){
            $nearestLocation = $this->getNearestLocation($shimsAccount["default_branchcode"]); // Set variable value
        }
        if(!empty($nearestLocation) && $nearestLocation->getShopSalesRepId()){
            return $nearestLocation;
        }
        return null;
    }
    
        /**
         * getLoggedInCustomer method
         * @return void
         */
public function getLoggedInCustomer(){
        return $this->customerSession->getCustomer();
    }
    
        /**
         * getDefaultBranchLocationWarehouseId method
         * @return void
         */
public function getDefaultBranchLocationWarehouseId(){
        return $this->scopeConfig->getValue(self::DEFAULT_BRANCH_LOCATION , \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getStateNameByStateId method
         *
         * @param $stateId
         * @return void
         */
public function getStateNameByStateId($stateId){
        try{
            $state = $this->regionFactory->create()->load($stateId); // Set variable value
            if(!empty($state)){
                return $state->getName();
            }
        } catch(\Exception $e){
        }
        return null;
    }
}
