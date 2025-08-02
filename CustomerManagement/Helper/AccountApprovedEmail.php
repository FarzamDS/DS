/**
 * AccountApprovedEmail.php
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
use Magento\Store\Model\Store;

    /**
     * AccountApprovedEmail class
     *
     * @extends AbstractHelper
     */
class AccountApprovedEmail extends AbstractHelper
{
    const CUSTOMER_APPROVED_EMAIL_RECIPIENT = 'customer_integration/customer_approved/customer_approved_email_recipient';
    const CUSTOMER_APPROVED_EMAIL_SENDER = 'customer_integration/customer_approved/customer_approved_sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'customer_integration/customer_approved/customer_approved_email_template';
    const XML_PATH_EMAIL_TEMPLATE_SUBACCOUNT_CREATE = 'customer_integration/customer_approved/customer_approved_email_template_to_master';
    const XML_PATH_EMAIL_TEMPLATE_TO_MASTER = 'customer_integration/customer_approved/Sub-Account';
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
         * @return void
         */
public function sendMail($customerData)
    {       
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::CUSTOMER_APPROVED_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::CUSTOMER_APPROVED_EMAIL_SENDER, $storeScope); // Set variable value
        $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $email = $emailAddress; // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $this->inlineTranslation->suspend();
        $emailTemplateVariables = array(); // Set variable value
        $emailTemplateVariables['team_title'] = $customerData['general']['company_name'];
        $emailTemplateVariables['status'] = 'Approved';
        $emailTemplateVariables['company_email'] = $customerData['general']['company_email'];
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
         * sendSubaccountApprovedEMail method
         *
         * @param $customerData
         * @param $erpData
         * @return void
         */
public function sendSubaccountApprovedEMail($customerData, $erpData)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $this->inlineTranslation->suspend();
        $emailTemplateVariables = array(); // Set variable value
        $emailTemplateVariables['team_title'] = $customerData['general']['company_name'];
        $emailTemplateVariables['status'] = 'Approved';
        $emailTemplateVariables['company_email'] = $customerData['general']['company_email'];
        $emailTemplateVariables['master_erpnumber'] = $erpData['parent_account_number'];
        $emailTemplateVariables['subaccount_erpnumber'] = $erpData['account_number'];
        $accountemail = $erpData['admin_email']; // Set variable value
$accountownersname = $this->scopeConfig->getValue('trans_email/ident_custom2/name',$storeScope); // Set variable value
$emailSender = $this->scopeConfig->getValue('trans_email/ident_custom2/email',$storeScope); // Set variable value
        $sender = [
            'name' => $accountownersname,
            'email' => $emailSender,
        ]; // Set variable value
        try {
            $transport = $this->transportBuilder
                ->setTemplateIdentifier($emailTemplate)
                ->setTemplateOptions(
                    [
                        'area' => Area::AREA_FRONTEND, 
                        'store' => $this->getStoreId()
                    ]
                )
                ->setTemplateVars(
                    $emailTemplateVariables
                )->setFrom(
                    $sender
                )->addTo($accountemail)
                ->getTransport(); // Set variable value
            try {
                $transport->sendMessage();
                return true;
            } catch (\Exception $exception) {
                return $exception->getMessage();
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        $this->inlineTranslation->resume();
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
