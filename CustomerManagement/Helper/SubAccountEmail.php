/**
 * SubAccountEmail.php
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
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Session;

    /**
     * SubAccountEmail class
     *
     * @extends AbstractHelper
     */
class SubAccountEmail extends AbstractHelper
{
    const SUBACCOUNT_EMAIL_RECIPIENT = 'customer_integration/subaccount_registration/subaccount_email_recipient';
    const SUBACCOUNT_EMAIL_SENDER = 'customer_integration/subaccount_registration/subaccount_sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'customer_integration/subaccount_registration/subaccount_email_template';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $region;
    private $customerRepository;
    private $customer;
    private $customerSession;
    private $countryFactory;
    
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
         * @return void
         */
public function sendMail($customerData)
    {
        if ($this->customerSession->getCustomer()->getId()) {
            $customer = $this->customerRepository->getById($this->customerSession->getCustomer()->getId()); // Set variable value
        } else {
            $customer = $this->customerRepository->getById($customerData['customer_id']); // Set variable value
        }
        if(empty($customerData['name'])) {
            return $this;
        }
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::SUBACCOUNT_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::SUBACCOUNT_EMAIL_SENDER, $storeScope); // Set variable value
        $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $email = $emailAddress . ',' . $customer->getEmail(); // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $this->inlineTranslation->suspend();
        $emailTemplateVariables = []; // Set variable value
        $emailTemplateVariables['company_admin_email'] = $customer->getEmail();
        $emailTemplateVariables['team_title'] = $customerData['name'];
        $emailTemplateVariables['description'] = $customerData['description'];
        $emailTemplateVariables['job'] = $customerData['job_location_name'];
        $emailTemplateVariables['po_number'] = $customerData['po_number'];
        $emailTemplateVariables['street'] = $customerData['street'];
        $emailTemplateVariables['city'] = $customerData['city'];
        if (isset($customerData["team_id"])) {
            $emailTemplateVariables['team_id'] = $customerData['team_id'];
        }
        $countryName = $this->getCountryName($customerData['country_id']); // Set variable value
        $emailTemplateVariables['country_id'] = $countryName;
        if (!isset($customerData['region_id'])) {
            $region = ['region_id' => '']; // Set variable value
            $customerData = array_merge($customerData, $region); // Set variable value
        }
        if ($customerData['region_id'] !== "") { // Check condition
            $regionName = $this->regionName($customerData['region_id']); // Set variable value
            $emailTemplateVariables['region_id'] = $regionName;
        } else {
            $emailTemplateVariables['region_id'] = $customerData['region'];
        }
        if ($customerData['region_id'] !== "") { // Check condition
            $regionName = $this->regionName($customerData['region_id']); // Set variable value
            $emailTemplateVariables['region_id'] = $regionName;
        } else {
            $emailTemplateVariables['region_id'] = $customerData['region'];
        }
        $emailTemplateVariables['postcode'] = $customerData['postcode'];
        $emailTemplateVariables['email'] = $customerData['email'];
        $emailTemplateVariables['telephone'] = $customerData['telephone'];
        $emailTemplateVariables['fax'] = $customerData['fax'];
        $emailTemplateVariables['contact_name'] = $customerData['contact_name'];
        $emailTemplateVariables['contact_phone'] = $customerData['contact_phone'];
        if (isset($customerData['customer_erp_number'])) {
            $emailTemplateVariables['customer_erp_number'] = $customerData['customer_erp_number'];
        } else {
            $emailTemplateVariables['customer_erp_number'] = '-';
        }
        if ($customerData['is_tax_exempt'] == 1) { // Check condition
            $emailTemplateVariables['is_tax_exempt'] = "Yes";
        } else {
            $emailTemplateVariables['is_tax_exempt'] = "No";
        }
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
        return $this->storeManager->getStore();
    }
    
        /**
         * getCountryName method
         *
         * @param $countryCode
         * @return void
         */
public function getCountryName($countryCode)
    {
        $country = $this->countryFactory->create()->loadByCode($countryCode); // Set variable value
        return $country->getName();
    }
    
        /**
         * regionName method
         *
         * @param $regionId
         * @return void
         */
public function regionName($regionId)
    {
        $region = $this->region->load($regionId); // Set variable value
        return $region->getName();
    }
}
