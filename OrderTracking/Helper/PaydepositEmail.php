/**
 * PaydepositEmail.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Helper;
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
use Kensium\Customer\Helper\Account;
use Magento\Customer\Model\CustomerFactory;
use DS\OrderTracking\Helper\Paydeposit as HelperData;
use Magento\Customer\Model\Session as CustomerSession;

    /**
     * PaydepositEmail class
     *
     * @extends AbstractHelper
     */
class PaydepositEmail extends AbstractHelper
{
    const PAYDEPOSIT_EMAIL_RECIPIENT = 'open_order/orderoverage/email_receipent';
    const PATDEPOSIT_EMAIL_SENDER = 'open_order/orderoverage/email_sender_identity';
    const XML_PATH_SUCCESS_EMAIL_TEMPLATE = 'open_order/orderoverage/paydeposit_email_success_template';
    const XML_PATH_FAIL_EMAIL_TEMPLATE = 'open_order/orderoverage/paydeposit_email_fail_template';
    const XML_PATH_SUCCESS_EMAIL_TEMPLATE_ADMIN = 'open_order/orderoverage/paydeposit_email_success_template_admin';
    const XML_PATH_FAIL_EMAIL_TEMPLATE_ADMIN = 'open_order/orderoverage/paydeposit_email_fail_template_admin';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $customerRepository;
    private $helperData;
    private $customerSession;
    private $account;
    private $customerFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param StoreManagerInterface $storeManager
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param ScopeConfigInterface $scopeConfig
         * @param LoggerInterface $logger
         * @param CustomerRepositoryInterface $customerRepository
         * @param Account $account
         * @param CustomerFactory $customerFactory
         * @param HelperData $helperData
         * @param CustomerSession $customerSession
         * @return void
         */
public function __construct(
        Context $context,
        StoreManagerInterface $storeManager,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        ScopeConfigInterface $scopeConfig,
        LoggerInterface $logger,
        CustomerRepositoryInterface $customerRepository,
        Account $account,
        CustomerFactory $customerFactory,
        HelperData $helperData,
        CustomerSession $customerSession
    ) {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->customerRepository = $customerRepository;
        $this->account = $account;
        $this->customerFactory = $customerFactory;
        $this->helperData = $helperData;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }
    
        /**
         * sendMail method
         *
         * @param $responseErp
         * @return void
         */
public function sendMail($responseErp)
    {  
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $masterAccountId = $this->account->getMasterAccount($this->customerSession->getCustomer()->getId()); // Set variable value
        $masterData = $this->customerFactory->create()->load($masterAccountId); // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::PAYDEPOSIT_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender =  $this->scopeConfig->getValue(self::PATDEPOSIT_EMAIL_SENDER, $storeScope); // Set variable value
        $customerEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_FAIL_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $adminEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_FAIL_EMAIL_TEMPLATE_ADMIN, $storeScope); // Set variable value
        if($responseErp['status'] =='ok'){ // Check condition
            $customerEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_SUCCESS_EMAIL_TEMPLATE, $storeScope); // Set variable value
            $adminEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_SUCCESS_EMAIL_TEMPLATE_ADMIN, $storeScope); // Set variable value
        }
        $email = $this->customerSession->getCustomer()->getEmail().','.$masterData->getEmail(); // Set variable value
        $customerEmailArray = explode(',', $email); // Set variable value
        $adminEmailArray = explode(',', $emailAddress); // Set variable value
        $this->inlineTranslation->suspend();
        $emailTemplateVariables = array(); // Set variable value
        $paidAmount = $responseErp['paidamount']; // Set variable value
        $paidAmount = $this->helperData->getFormattedPrice($paidAmount); // Set variable value
        $emailTemplateVariables['order'] = $responseErp['order_number'];
        $emailTemplateVariables['account'] = $responseErp['customer_number'];
        $emailTemplateVariables['amount'] = $paidAmount;
        foreach ($customerEmailArray as $emails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $customerEmailTemplate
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
        $this->inlineTranslation->suspend();
        foreach ($adminEmailArray as $adminemails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $adminEmailTemplate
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
                $adminemails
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
         * sendFailedMail method
         *
         * @param $responseErp
         * @return void
         */
public function sendFailedMail($responseErp)
    {  
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $masterAccountId = $this->account->getMasterAccount($this->customerSession->getCustomer()->getId()); // Set variable value
        $masterData = $this->customerFactory->create()->load($masterAccountId); // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::PAYDEPOSIT_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender =  $this->scopeConfig->getValue(self::PATDEPOSIT_EMAIL_SENDER, $storeScope); // Set variable value
        $customerEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_FAIL_EMAIL_TEMPLATE, $storeScope); // Set variable value
        $adminEmailTemplate = $this->scopeConfig->getValue(self::XML_PATH_FAIL_EMAIL_TEMPLATE_ADMIN, $storeScope); // Set variable value 
        $email = $this->customerSession->getCustomer()->getEmail().','.$masterData->getEmail(); // Set variable value
        $customerEmailArray = explode(',', $email); // Set variable value       
        $adminEmailArray = explode(',', $emailAddress); // Set variable value
        $this->inlineTranslation->suspend();
        $emailTemplateVariables = array(); // Set variable value
        $paidAmount = $responseErp['paidamount']; // Set variable value
        $paidAmount = $this->helperData->getFormattedPrice($paidAmount); // Set variable value
        $emailTemplateVariables['order'] = $responseErp['order_number'];
        $emailTemplateVariables['account'] = $responseErp['customer_number'];
        $emailTemplateVariables['amount'] = $paidAmount;
        foreach ($customerEmailArray as $emails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $customerEmailTemplate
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
        $this->inlineTranslation->suspend();
        foreach ($adminEmailArray as $adminemails) { // Iterate through items
            $transport = $this->transportBuilder->setTemplateIdentifier(
                $adminEmailTemplate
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
                $adminemails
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
}
