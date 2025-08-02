/**
 * Sender.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Email;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Company\Model\Config\EmailTemplate as EmailTemplateConfig;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\CustomerNameGenerationInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Company\Model\Email\Transporter;
use Magento\Company\Model\Email\CustomerData;
use Magento\Customer\Model\CustomerFactory;
class Sender extends \Magento\Company\Model\Email\Sender
{
    private $xmlPathRegisterEmailIdentity = 'customer/create_account/email_identity'; // Set variable value
    private $storeManager;
    private $scopeConfig;
    private $transporter;
    private $customerViewHelper;
    private $customerData;
    private $emailTemplateConfig;
    private $companyRepository;
    private $customerFactory;
    
        /**
         * __construct method
         *
         * @param StoreManagerInterface $storeManager
         * @param ScopeConfigInterface $scopeConfig
         * @param Transporter $transporter
         * @param CustomerNameGenerationInterface $customerViewHelper
         * @param CustomerData $customerData
         * @param EmailTemplateConfig $emailTemplateConfig
         * @param CompanyRepositoryInterface $companyRepository
         * @param CustomerFactory $customerFactory
         * @return void
         */
public function __construct(
        StoreManagerInterface $storeManager,
        ScopeConfigInterface $scopeConfig,
        Transporter $transporter,
        CustomerNameGenerationInterface $customerViewHelper,
        CustomerData $customerData,
        EmailTemplateConfig $emailTemplateConfig,
        CompanyRepositoryInterface $companyRepository,
        CustomerFactory $customerFactory
    ) {
        $this->storeManager = $storeManager;
        $this->scopeConfig = $scopeConfig;
        $this->transporter = $transporter;
        $this->customerViewHelper = $customerViewHelper;
        $this->customerData = $customerData;
        $this->emailTemplateConfig = $emailTemplateConfig;
        $this->companyRepository = $companyRepository;
        $this->customerFactory = $customerFactory;
        parent::__construct(
            $storeManager,
            $scopeConfig,
            $transporter,
            $customerViewHelper,
            $customerData,
            $emailTemplateConfig,
            $companyRepository
        );
    }
    
        /**
         * sendCompanyStatusChangeNotificationEmail method
         *
         * @param CustomerInterface $customer
         * @param $companyId
         * @param $templatePath
         * @return void
         */
public function sendCompanyStatusChangeNotificationEmail(CustomerInterface $customer, $companyId, $templatePath)
    {
        $storeId = $customer->getStoreId(); // Set variable value
        if (!$storeId) { // Check condition
            $storeId = $this->getWebsiteStoreId($customer); // Set variable value
        }
        $copyTo = $this->emailTemplateConfig->getCompanyStatusChangeCopyTo(ScopeInterface::SCOPE_STORE); // Set variable value
        $copyMethod = $this->emailTemplateConfig->getCompanyStatusChangeCopyMethod(ScopeInterface::SCOPE_STORE); // Set variable value
        $sendTo = []; // Set variable value
        if ($copyTo && $copyMethod == 'copy') { // Check condition
            $sendTo = explode(',', $copyTo); // Set variable value
        }
        array_unshift($sendTo, $customer->getEmail());
        $customerEmailData = $this->customerData->getDataObjectByCustomer($customer, $companyId); // Set variable value
        if(!empty($customer->getId())){
            $customarObject = $this->customerFactory->create()->load($customer->getId()); // Set variable value
            if(!empty($customarObject) && $customarObject->getId()){
                $customerEmailData["rp_token"] = $customarObject->getRpToken();
            }
        }
        if ($customerEmailData !== null) { // Check condition
            foreach ($sendTo as $recipient) { // Iterate through items
                $this->sendEmailTemplate(
                    $recipient,
                    $this->customerViewHelper->getCustomerName($customer),
                    $this->scopeConfig->getValue($templatePath, ScopeInterface::SCOPE_STORE, $storeId),
                    $this->xmlPathRegisterEmailIdentity,
                    ['customer' => $customerEmailData],
                    $storeId,
                    ($copyTo && $copyMethod == 'bcc') ? explode(',', $copyTo) : []
                ); // Set variable value
            }
        }
        return $this;
    }
    
        /**
         * sendEmailTemplate method
         *
         * @param $customerEmail
         * @param $customerName
         * @param $templateId
         * @param $sender
         * @param array $templateParams = []
         * @param $storeId = null
         * @param array $bcc = []
         * @return void
         */
private function sendEmailTemplate(
        $customerEmail,
        $customerName,
        $templateId,
        $sender,
        array $templateParams = [],
        $storeId = null,
        array $bcc = []
    ) {
        $from = $sender; // Set variable value
        if (is_string($sender)) {
            $from = $this->scopeConfig->getValue($sender, ScopeInterface::SCOPE_STORE, $storeId); // Set variable value
        }
        $this->transporter->sendMessage(
            $customerEmail,
            $customerName,
            $from,
            $templateId,
            $templateParams,
            $storeId,
            $bcc
        );
    }
}
