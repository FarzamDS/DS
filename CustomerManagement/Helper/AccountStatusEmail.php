/**
 * AccountStatusEmail.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Magento\Framework\Exception\NoSuchEntityException;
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
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Session;

    /**
     * AccountStatusEmail class
     *
     * @extends AbstractHelper
     */
class AccountStatusEmail extends AbstractHelper
{
    const CUSTOMER_STATUS_EMAIL_RECIPIENT = 'customer_integration/customer_status/customer_status_email_recipient';
    const CUSTOMER_STATUS_EMAIL_SENDER = 'customer_integration/customer_status/customer_status_sender_email_identity';
    const XML_PATH_EMAIL_DELETE= 'customer_integration/customer_status/customer_status_email_template';
    const XML_PATH_EMAIL_PERMANENT_DELETE = 'customer_integration/customer_status/customer_parmanentdelete_email_template';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param StoreManagerInterface $storeManager
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param ScopeConfigInterface $scopeConfig
         * @param LoggerInterface $logger
         * @param CountryFactory $countryFactory
         * @param Region $region
         * @param CustomerRepositoryInterface $customerRepository
         * @param Customer $customer
         * @param Session $customerSession
         * @return void
         */
public function __construct(
        Context $context,
        StoreManagerInterface $storeManager,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        ScopeConfigInterface $scopeConfig,
        LoggerInterface $logger,
        CountryFactory $countryFactory,
        Region $region,
        CustomerRepositoryInterface $customerRepository,
        Customer $customer,
        Session $customerSession
    ) {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->countryFactory = $countryFactory;
        $this->region = $region;
        $this->customerRepository = $customerRepository;
        $this->customer = $customer;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }
    
        /**
         * sendMail method
         *
         * @param $customerData
         * @param $accStatus
         * @return void
         */
public function sendMail($customerData,$accStatus)
    {
        if($this->customerSession->getCustomer()->getId()){
            $customer= $this->customerRepository->getById( $this->customerSession->getCustomer()->getId()); // Set variable value
        }
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::CUSTOMER_STATUS_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::CUSTOMER_STATUS_EMAIL_SENDER, $storeScope); // Set variable value
        $this->inlineTranslation->suspend();
        if($accStatus == 'delete'){ // Check condition
            $email = $emailAddress.','.$customer->getEmail(); // Set variable value
            $isActive = $customerData->getExtensionAttributes()->getCompanyAttributes()->getStatus(); // Set variable value
            if($isActive =='1'){ // Check condition
                $isActive = 'Active'; // Set variable value
            }
            else{
                $isActive = 'InActive'; // Set variable value
            }
            $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_DELETE, $storeScope); // Set variable value
            $emailTemplateVariables = array(); // Set variable value
            $emailTemplateVariables['job_title'] = $customerData->getExtensionAttributes()->getCompanyAttributes()->getJobTitle();
            $emailTemplateVariables['firstname'] = $customerData->getFirstname();
            $emailTemplateVariables['lastname'] = $customerData->getLastname();
            $emailTemplateVariables['email'] = $customerData->getEmail();
            $emailTemplateVariables['telephone'] = $customerData->getExtensionAttributes()->getCompanyAttributes()->getTelephone();
            $emailTemplateVariables['status'] = $isActive;
            $emailTemplateVariables['structur_id'] = $customerData->getCustomAttribute('customer_erp_number')->getValue();
        }else{
            $email = $emailAddress.','.$customerData['email'].','.$customer->getEmail(); // Set variable value
            $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_PERMANENT_DELETE, $storeScope); // Set variable value
            $emailTemplateVariables = array(); // Set variable value
            $emailTemplateVariables['firstname'] = $customerData['firstName'];
            $emailTemplateVariables['lastname'] = $customerData['lastName'];
            $emailTemplateVariables['email'] = $customerData['email'];
        }
        $emailArray = explode(',', $email); // Set variable value
        foreach ($emailArray as $emails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $emailTemplate
            )->setTemplateOptions(
                [
                    'area' => Area::AREA_FRONTEND,
                    'store' => $this->getStoreId()
                ]
            )->setTemplateVars(
                $emailTemplateVariables
            )->setFromByScope(
                $emailSender
            )->addTo(
                $emails
            )->getTransport(); // Set variable value
            try {
                $transport->sendMessage();
            } catch (\Exception $exception) {
                $this->logger->critical($exception->getMessage());
            }
            $this->inlineTranslation->resume();
        }
        return $this;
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
        try {
            return $this->storeManager->getStore();
        } catch (NoSuchEntityException $e) {
        }
    }
}
