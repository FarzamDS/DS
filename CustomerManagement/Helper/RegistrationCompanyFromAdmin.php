/**
 * RegistrationCompanyFromAdmin.php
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

    /**
     * RegistrationCompanyFromAdmin class
     *
     * @extends AbstractHelper
     */
class RegistrationCompanyFromAdmin extends AbstractHelper
{
    const REGISTRATION_EMAIL_RECIPIENT = 'customer_integration/email_section/registration_email_recipient';
    const REGISTRATION_EMAIL_SENDER = 'customer_integration/email_section/sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'customer_integration/email_section/email_template';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $countryFactory;
    private $region;
    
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
        Region $region
    ) {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->countryFactory = $countryFactory;
        $this->region = $region;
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
        $emailTemplateVariables['is_tax_exempt'] = "No";
        $emailTemplateVariables['customer_id'] = $customerId;
        $emailTemplateVariables['email'] = $customerData['company_admin']['email'];
        $emailTemplateVariables['firstname'] = $customerData['company_admin']['firstname'];
        $emailTemplateVariables['lastname'] = $customerData['company_admin']['lastname'];
        $emailTemplateVariables['company_name'] = $customerData['general']['company_name'];
        $emailTemplateVariables['legal_name'] = $customerData['information']['legal_name'];
        $emailTemplateVariables['vat_tax_id'] = $customerData['information']['vat_tax_id'];
        $emailTemplateVariables['reseller_id'] = $customerData['information']['reseller_id'];
        $emailTemplateVariables['company_email'] = $customerData['general']['company_email'];
        $emailTemplateVariables['company_sales_contact'] = $customerData['general']['sales_representative_id'];
        $emailTemplateVariables['company_credit_contact'] = $customerData['general']['sales_representative_id'];
        $emailTemplateVariables['street1'] = $customerData['address']['street'][0];
        $emailTemplateVariables['street2'] = $customerData['address']['street'][1];
        $emailTemplateVariables['city'] = $customerData['address']['city'];
        $countryName = $this->getCountryName($customerData['address']['country_id']); // Set variable value
        $emailTemplateVariables['country_id'] = $countryName;
        $regionName = $this->regionName($customerData['address']['region_id']); // Set variable value
        $emailTemplateVariables['region_id'] = $regionName;
        $emailTemplateVariables['postcode'] = $customerData['address']['postcode'];
        $emailTemplateVariables['telephone'] = $customerData['address']['telephone'];
        $emailTemplateVariables['fax'] = '';
        $emailTemplateVariables['gender'] = $customerData['company_admin']['gender'];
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
}
