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
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const REGISTRATION_EMAIL_RECIPIENT = 'customer_integration/email_section/registration_email_recipient';
    const REGISTRATION_EMAIL_SENDER = 'customer_integration/email_section/sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'customer_integration/email_section/email_template';
    const REGISTRATION_MESSAGE = 'customer_integration/registration_message/registration_message_text';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $countryFactory;
    private $region;
    private $remoteAddress;
    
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
         * @param RemoteAddress $remoteAddress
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
        RemoteAddress $remoteAddress
    ) {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->countryFactory = $countryFactory;
        $this->region = $region;
        $this->remoteAddress = $remoteAddress;
        parent::__construct($context);
    }
    
        /**
         * sendMail method
         *
         * @param $customerData
         * @param $customerId
         * @return void
         */
public function sendMail($customerData, $customerId)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::REGISTRATION_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::REGISTRATION_EMAIL_SENDER, $storeScope); // Set variable value
        $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $email = $emailAddress; // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $this->inlineTranslation->suspend();
        $storeId = $this->getStoreId(); // Set variable value
        $emailTemplateVariables = array(); // Set variable value
        if ($customerData['company']['is_tax_exempt'] == 1) { // Check condition
            $emailTemplateVariables['is_tax_exempt'] = "Yes";
        } else {
            $emailTemplateVariables['is_tax_exempt'] = "No";
        }
        $emailTemplateVariables['customer_id'] = $customerId;
        $emailTemplateVariables['companyid'] = $customerData['company']['companyid'];
        $emailTemplateVariables['email'] = $customerData['email'];
        $emailTemplateVariables['firstname'] = $customerData['firstname'];
        $emailTemplateVariables['lastname'] = $customerData['lastname'];
        $emailTemplateVariables['company_name'] = $customerData['company']['company_name'];
        $emailTemplateVariables['legal_name'] = $customerData['company']['legal_name'];
        if(isset($customerData['company']['vat_tax_id'])){
            $emailTemplateVariables['vat_tax_id'] = $customerData['company']['vat_tax_id'];
        }
        if(isset($customerData['company']['reseller_id'])){
            $emailTemplateVariables['reseller_id'] = $customerData['company']['reseller_id'];
        }
        $emailTemplateVariables['company_email'] = $customerData['company']['company_email'];
        $emailTemplateVariables['company_sales_contact'] = $customerData['company']['company_sales_contact'];
        $emailTemplateVariables['company_credit_contact'] = $customerData['company']['company_credit_contact'];
        $emailTemplateVariables['street1'] = $customerData['company']['street'][0];
        $emailTemplateVariables['street2'] = $customerData['company']['street'][1];
        $emailTemplateVariables['city'] = $customerData['company']['city'];
        if(isset($customerData['company']['shims_street']) && !empty($customerData['company']['shims_street'])){
            $emailTemplateVariables['shims_street'] = $customerData['company']['shims_street'][0] .", " . $customerData['company']['shims_street'][1];
        }
        $countryName = $this->getCountryName($customerData['company']['country_id']); // Set variable value
        $emailTemplateVariables['country_id'] = $countryName;
        if(isset($customerData['company']['email_region_id']) && !empty($customerData['company']['email_region_id'])){
            $regionName = $customerData['company']['email_region_id']; // Set variable value
        } else {
            $regionName = $this->regionName($customerData['company']['region_id']); // Set variable value
        }
        $emailTemplateVariables['region_id'] = $regionName;
        $emailTemplateVariables['postcode'] = $customerData['company']['postcode'];
        $emailTemplateVariables['telephone'] = $customerData['company']['telephone'];
        if(isset($customerData['company']['fax'])){
            $emailTemplateVariables['fax'] = $customerData['company']['fax'];
        }
        if(isset($customerData['gender'])){
            $emailTemplateVariables['gender'] = $customerData['gender'];
        }
        if(isset($customerData['customer_number']) && !empty($customerData['customer_number'])){
            $emailTemplateVariables['customer_number'] = $customerData['customer_number'];
        }
        try{
            if(!empty($this->getVisitorIp())){
                $emailTemplateVariables['customer_ip'] = $this->getVisitorIp();
            }
        } catch (\Exception $e){
        }   
        foreach ($emailArray as $emails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $emailTemplate
            )->setTemplateOptions(
                [
                    'area' => Area::AREA_FRONTEND,
                    'store' => $storeId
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
    
        /**
         * getMessage method
         * @return void
         */
public function getMessage()
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $message = $this->scopeConfig->getValue(self::REGISTRATION_MESSAGE, $storeScope); // Set variable value
        return $message;
    }
    
        /**
         * getVisitorIp method
         * @return void
         */
public function getVisitorIp(){
        return $this->remoteAddress->getRemoteAddress();
    }
}
