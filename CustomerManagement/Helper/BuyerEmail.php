/**
 * BuyerEmail.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use DS\CustomerManagement\Helper\Account;
use Magento\Company\Api\RoleRepositoryInterface;
use Magento\Company\Model\ResourceModel\Company\CollectionFactory;
use Magento\Customer\Model\Session;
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
use Magento\Customer\Api\CustomerRepositoryInterface;

    /**
     * BuyerEmail class
     *
     * @extends AbstractHelper
     */
class BuyerEmail extends AbstractHelper
{
    const BUYER_EMAIL_ADMIN = 'trans_email/ident_general/email';
    const BUYER_NAME_ADMIN = 'trans_email/ident_general/name';
    const XML_PATH_EMAIL_TEMPLATE = 'customer_integration/email_section/buyer_email_template';
    const REGISTRATION_EMAIL_RECIPIENT = 'customer_integration/email_section/registration_email_recipient';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $customerSession;
    private $roleRepository;
    private $helperAccount;
    private $companyCollection;
    private $customerRepository;
    
        /**
         * __construct method
         *
         * @param Context                     $context
         * @param StoreManagerInterface       $storeManager
         * @param TransportBuilder            $transportBuilder
         * @param StateInterface              $inlineTranslation
         * @param ScopeConfigInterface        $scopeConfig
         * @param LoggerInterface             $logger
         * @param Session                     $customerSession
         * @param RoleRepositoryInterface     $roleRepository
         * @param Account                     $helperAccount
         * @param CollectionFactory           $companyCollection
         * @param CustomerRepositoryInterface $customerRepository
         * @return void
         */
public function __construct(
        Context                     $context,
        StoreManagerInterface       $storeManager,
        TransportBuilder            $transportBuilder,
        StateInterface              $inlineTranslation,
        ScopeConfigInterface        $scopeConfig,
        LoggerInterface             $logger,
        Session                     $customerSession,
        RoleRepositoryInterface     $roleRepository,
        Account                     $helperAccount,
        CollectionFactory           $companyCollection,
        CustomerRepositoryInterface $customerRepository
    )
    {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->customerSession = $customerSession;
        $this->roleRepository = $roleRepository;
        $this->helperAccount = $helperAccount;
        $this->companyCollection = $companyCollection;
        $this->customerRepository = $customerRepository;
        parent::__construct($context);
    }
    
        /**
         * sendMail method
         *
         * @param $customerData
         * @param $request
         * @return void
         */
public function sendMail($customerData, $request)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $customerSession = $this->customerSession->getCustomer(); // Set variable value
        $emailSender = [
            'name' => $customerSession->getFirstname(),
            'email' => $customerSession->getEmail()
        ]; // Set variable value
        $this->inlineTranslation->suspend();
        $storeId = $this->getStoreId(); // Set variable value
        $role = $this->roleRepository->get($request['role']); // Set variable value
        $isActive = $customerData->getExtensionAttributes()->getCompanyAttributes()->getStatus(); // Set variable value
        if ($isActive == '1') { // Check condition
            $isActive = 'Active'; // Set variable value
        } else {
            $isActive = 'InActive'; // Set variable value
        }
        $emailAddress = $this->scopeConfig->getValue(self::REGISTRATION_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailArray = explode(',', $emailAddress); // Set variable value
        $emailTemplateVariables = array(); // Set variable value
        $emailTemplateVariables['job_title'] = $customerData->getExtensionAttributes()->getCompanyAttributes()->getJobTitle();
        $emailTemplateVariables['user_role'] = $role->getRoleName();
        $emailTemplateVariables['firstname'] = $customerData->getFirstname();
        $emailTemplateVariables['lastname'] = $customerData->getLastname();
        $emailTemplateVariables['email'] = $customerData->getEmail();
        $emailTemplateVariables['telephone'] = $customerData->getExtensionAttributes()->getCompanyAttributes()->getTelephone();
        $emailTemplateVariables['status'] = $isActive;
        $array = array($this->customerSession->getCustomer()->getCustomerErpNumber()); // Set variable value
        $erpDatas = array_merge($array, $request['erpAccount']); // Set variable value
        $erpData = array_unique($erpDatas); // Set variable value
        $erpNumber = implode(',', $erpData); // Set variable value
        $emailTemplateVariables['structur_id'] = $erpNumber;
        $emailTemplate = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope); // Set variable value
        try {
            foreach ($emailArray as $emails) { // Iterate through items
                $transport = $this->transportBuilder
                    ->setTemplateIdentifier($emailTemplate)
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND,
                            'store' => $this->getStoreId()
                        ])
                    ->setTemplateVars($emailTemplateVariables)
                    ->setFromByScope($emailSender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                    $transport->sendMessage();
                $this->inlineTranslation->resume();
            }
        } catch (\Exception $exception) {
            $this->logger->critical($exception->getMessage());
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
}
