/**
 * CreatePost.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Account;
use DS\CustomerManagement\Cookie\RegistrationCookie;
use DS\CustomerManagement\Helper\Data;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Company\Model\Action\Validator\Captcha;
use Magento\Company\Model\Create\Session;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\Data\CustomerInterfaceFactory;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use DS\CustomerManagement\Helper\DocuSignConfig;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Amasty\Storelocator\Block\Location;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Amasty\Storelocator\Model\ResourceModel\Location\CollectionFactory;
use Kensium\ERPConnector\Helper\Service;
use DS\CustomerManagement\Helper\SalesRepHelper;
use Magento\Directory\Model\RegionFactory;

    /**
     * CreatePost class
     *
     * @extends Action
     * @implements HttpPostActionInterface
     */
class CreatePost extends Action implements HttpPostActionInterface
{
    const CUSTOMER_GENDER = 10;
    const DEFAULT_SALES_REPRESENTATIVE = 'erpconnector/connectsalesperson/default_sales_person';
    private $formId = 'company_create'; // Set variable value
    private $objectHelper;
    private $formKeyValidator;
    private $captchaValidator;
    private $userContext;
    private $customerAccountManagement;
    private $customerDataFactory;
    private $cookie;
    private $logger;
    private $companyCreateSession;
    private $sendRegistartion;
    private $request;
    private $transportBuilder;
    private $storeManager;
    private $docuSignConfig;
    private $companyRepository;
    private $locationBlock;
    private $scopeConfig;
    private $service;
    private $salesRepHelper;
    private $region;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param UserContextInterface $userContext
         * @param LoggerInterface $logger
         * @param DataObjectHelper $objectHelper
         * @param Validator $formKeyValidator
         * @param Captcha $captchaValidator
         * @param AccountManagementInterface $customerAccountManagement
         * @param Data $sendRegistartion
         * @param Http $request
         * @param TransportBuilder $transportBuilder
         * @param StoreManagerInterface $storeManager
         * @param CustomerInterfaceFactory $customerDataFactory
         * @param RegistrationCookie $cookie
         * @param Session $companyCreateSession
         * @param DocuSignConfig $docuSignConfig
         * @param CompanyManagementInterface $companyRepository
         * @param Location $locationBlock
         * @param ScopeConfigInterface $scopeConfig
         * @param Service $service
         * @param SalesRepHelper $salesRepHelper
         * @param RegionFactory $region
         * @return void
         */
public function __construct(
        Context $context,
        UserContextInterface $userContext,
        LoggerInterface $logger,
        DataObjectHelper $objectHelper,
        Validator $formKeyValidator,
        Captcha $captchaValidator,
        AccountManagementInterface $customerAccountManagement,
        Data $sendRegistartion,
        Http $request,
        TransportBuilder $transportBuilder,
        StoreManagerInterface $storeManager,
        CustomerInterfaceFactory $customerDataFactory,
        RegistrationCookie $cookie,
        Session $companyCreateSession,
        DocuSignConfig $docuSignConfig,
        CompanyManagementInterface $companyRepository,
        Location $locationBlock,
        ScopeConfigInterface $scopeConfig,
        Service $service,
        SalesRepHelper $salesRepHelper,
        RegionFactory $region
    ) {
        parent::__construct($context);
        $this->userContext = $userContext;
        $this->logger = $logger;
        $this->objectHelper = $objectHelper;
        $this->formKeyValidator = $formKeyValidator;
        $this->captchaValidator = $captchaValidator;
        $this->customerAccountManagement = $customerAccountManagement;
        $this->sendRegistartion = $sendRegistartion;
        $this->request = $request;
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
        $this->customerDataFactory = $customerDataFactory;
        $this->cookie = $cookie;
        $this->companyCreateSession = $companyCreateSession;
        $this->docuSignConfig = $docuSignConfig;
        $this->companyRepository = $companyRepository;
        $this->locationBlock = $locationBlock;
        $this->scopeConfig = $scopeConfig;
        $this->service = $service;
        $this->salesRepHelper = $salesRepHelper;
        $this->region = $region;
    }
    
        /**
         * execute method
         *
         * @param $testFlag = false
         * @return void
         */
public function execute($testFlag = false)
    {
        $request = $this->getRequest(); // Set variable value
        $resultRedirect = $this->resultRedirectFactory->create()->setPath('*/account/create'); // Set variable value
        if (!$testFlag && !$this->validateRequest()) {
            return $resultRedirect;
        }
        try {
            $customer = $this->customerDataFactory->create(); // Set variable value
            $customerData = $request->getParams(); // Set variable value
            if (isset($customerData['company']['status'])) {
                unset($customerData['company']['status']);
            }
            $customerData['gender'] = self::CUSTOMER_GENDER;
            if(isset($customerData['email'])){
                $customerData['company']['company_email'] = $customerData['email'];
                $customerData['company']['company_sales_contact'] = $customerData['email'];
                $customerData['company']['company_credit_contact'] = $customerData['email'];
            }
            $customerData['company']['is_tax_exempt'] = 0;
            $customerData['company']['street'] = [
                "3445 Winton Place",
                ""
            ];
            $customerData['company']["city"]       = "Rochester";
            $customerData['company']["country_id"] = "US";
            $customerData['company']['region_id']  = "130";
            $customerData['company']['postcode']   = '14623';
            try{
                $shimsAccount = []; // Set variable value
            }catch(\Exception $e){
                $shimsAccount = []; // Set variable value
            }
            try{
               $customerData['company']['sales_representative_id'] = $this->salesRepHelper->getDefaultSalesRepForFrontend($customerData, $shimsAccount);
            } catch (\Exception $e){
            }
            if(!isset($customerData['extension_attributes'])){
                $customerData['extension_attributes'] = [];
            }
            $customerData['extension_attributes']['assistance_allowed'] = '2';
            $request->setPostValue($customerData);
            $this->objectHelper->populateWithArray(
                $customer,
                $customerData,
                CustomerInterface::class
            );
            $customer = $this->customerAccountManagement->createAccount($customer); // Set variable value
            $this->companyCreateSession->setCustomerId($customer->getId());
            $company = $this->companyRepository->getByCustomerId($customer->getId()); // Set variable value
            $customerData['company']['companyid'] = $company->getId();
            try {
                    $this->addLogToEcommerce("Ip Location based address found");
                    $ipLocation = $this->salesRepHelper->getNearestLocationByIp(); // Set variable value
                    if(!empty($ipLocation) && !empty($ipLocation->getId())){
                        $customerData['company']['street'] = [
                                $ipLocation->getAddress(),
                                ""
                        ];
                        $customerData['company']["city"]       = $ipLocation->getCity();
                        $customerData['company']["country_id"] = $ipLocation->getCountry();
                        $customerData['company']['email_region_id']  = $this->getRegionName($ipLocation->getState());
                        $customerData['company']['postcode']   = $ipLocation->getZip();
                        $this->addLogToEcommerce("Customer Updated Data");
                        $this->addLogToEcommerce(print_r($customerData, true));
                    }
                $this->sendRegistartion->sendMail($customerData, $customer->getId());
            } catch(\Exception $e){
                $this->addLogToEcommerce($e->getMessage());
            }
            if ($customerData['company']['is_tax_exempt'] && $customer->getId()) {
                $recipientName = $customerData['firstname'] . ' ' . $customerData['lastname']; // Set variable value
                $recipientEmail = $customerData['email']; // Set variable value
                try {
                    $this->docuSignConfig->createEnvelope($recipientName, $recipientEmail);
                } catch (\Exception $e) {
                    $this->messageManager->addErrorMessage(
                        __($e->getMessage())
                    );
                }
            }
            $this->cookie->set($customer->getId(), 3600);
            $this->messageManager->addSuccessMessage(
                __($this->sendRegistartion->getMessage())
            );
            $resultRedirect->setPath('*');
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(
                __('An error occurred on the server. Your changes have not been saved.')
            );
            $this->logger->critical($e);
        }
        return $resultRedirect;
    }
    
        /**
         * validateRequest method
         * @return void
         */
private function validateRequest()
    {
        if (!$this->getRequest()->isPost()) {
            return false;
        }
        if (!$this->formKeyValidator->validate($this->getRequest())) {
            return false;
        }
        if (!$this->captchaValidator->validate($this->formId, $this->getRequest())) {
            $this->messageManager->addErrorMessage(__('Incorrect CAPTCHA'));
            return false;
        }
        return true;
    }
    
        /**
         * setRequestObject method
         *
         * @param $request
         * @return void
         */
public function setRequestObject($request){
        $this->_request = $request;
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
         * getRegionName method
         *
         * @param $regionId
         * @return void
         */
public function getRegionName($regionId){
        $region = $this->region->create()->load($regionId); // Set variable value
        if(!empty($region)){
            return $region->getName();
        }
        return "";
    }
}
