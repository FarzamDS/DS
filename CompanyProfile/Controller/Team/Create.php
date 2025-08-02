/**
 * Create.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CompanyProfile\Controller\Team;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\App\Area;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Request\InvalidRequestException;
class Create extends \Magento\Framework\App\Action\Action implements CsrfAwareActionInterface{
    protected $customerSession;
    protected $messageManager;
    protected $region;
    protected $scopeConfig;
    protected $transportBuilder;
    const SUBACCOUNT_EMAIL_RECIPIENT = 'customer_integration/subaccount_registration/subaccount_email_recipient';
    const SUBACCOUNT_EMAIL_SENDER = 'customer_integration/subaccount_registration/subaccount_sender_email_identity';
    const COMPANY_SUBACCOUNT_EMAIL_TEMPLATE_TO_CUSTOMER = 'companyupdaterequest/subaccount/email_template';
    const COMPANY_SUBACCOUNT_EMAIL_TEMPLATE_To_VpSUPPLY = 'customer_integration/subaccount_registration/subaccount_email_template';
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param StoreManagerInterface $storeManager
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param ScopeConfigInterface $scopeConfig
         * @param TransportBuilder $transportBuilder
         * @param \Magento\Directory\Model\Region $region
         * @param \Magento\Customer\Model\Session $customerSession
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        StoreManagerInterface $storeManager,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        ScopeConfigInterface $scopeConfig,
        TransportBuilder $transportBuilder,
        \Magento\Directory\Model\Region $region,
        \Magento\Customer\Model\Session $customerSession
    ) {
        $this->customerSession = $customerSession;
        $this->messageManager = $messageManager;
        $this->transportBuilder = $transportBuilder;
        $this->scopeConfig = $scopeConfig;
        $this->region = $region;
        $this->storeManager = $storeManager;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $request = $this->getRequest(); // Set variable value
        $requestparams = $this->getRequest()->getPostValue(); // Set variable value
        $this->writeLog('Request Params: ');
        $this->writeLog(print_r($requestparams,true));
        $requestparams['companyparenterpnumber']  =  $this->customerSession->getCustomerErpNumber();
        $requestparams['customerid']  =  $this->customerSession->getCustomerId();
        $requestparams['customername']  =  $this->customerSession->getCustomer()->getName();
        $requestparams['region_id']= $this->region->load($requestparams['region_id'])->getName();
        if ($this->sendSubAccountEmailToCustomer($requestparams)) {
            $message = $this->scopeConfig->getValue('companyupdaterequest/subaccount/success',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            $this->messageManager->addSuccessMessage($message);
        } else {
            $message = $this->scopeConfig->getValue('companyupdaterequest/subaccount/failure',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            $this->messageManager->addNoticeMessage($message);
        }
        if ($this->sendSubAccountEmail($requestparams)) {
            $message = $this->scopeConfig->getValue('companyupdaterequest/subaccount/success',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            $this->messageManager->addSuccessMessage($message);
        } else {
            $message = $this->scopeConfig->getValue('companyupdaterequest/subaccount/failure',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            $this->messageManager->addNoticeMessage($message);
        }
        return $this->resultRedirectFactory->create()->setUrl('/company');
    }
    
        /**
         * sendSubAccountEmail method
         *
         * @param $subaccountDetails
         * @return void
         */
protected function sendSubAccountEmail ($subaccountDetails){
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE; // Set variable value
        $emailAddress = $this->scopeConfig->getValue(self::SUBACCOUNT_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::SUBACCOUNT_EMAIL_SENDER, $storeScope); // Set variable value
        $accountownersname = $this->scopeConfig->getValue('trans_email/ident_sales/name',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $accountemail = $this->scopeConfig->getValue('trans_email/ident_sales/email',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $emailArray = explode(',', $emailAddress); // Set variable value
        $this->writeLog('Subaccount emails: ');
        $this->writeLog(print_r($emailArray,true));
        foreach ($emailArray as $emails) { // Iterate through items
            try {
                $transport = $this->transportBuilder
                    ->setTemplateIdentifier($this->scopeConfig->getValue(self::COMPANY_SUBACCOUNT_EMAIL_TEMPLATE_To_VpSUPPLY))
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND, 
                            'store' => Store::DEFAULT_STORE_ID,
                        ]
                    )
                    ->setTemplateVars(
                        $subaccountDetails
                    )
                    ->setFrom($emailSender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                try {
                    $transport->sendMessage();                    
                } catch (\Exception $exception) {
                    return $exception->getMessage();
                }
            } catch (\Exception $e) {
                return $e->getMessage();
            }
        }
        return true;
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
         * sendSubAccountEmailToCustomer method
         *
         * @param $subaccountDetails
         * @return void
         */
protected function sendSubAccountEmailToCustomer ($subaccountDetails){
        $accountownersname = $this->scopeConfig->getValue('trans_email/ident_sales/name',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $accountemail = $this->scopeConfig->getValue('trans_email/ident_sales/email',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $customerEmail = $this->customerSession->getCustomer()->getEmail(); // Set variable value
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE; // Set variable value
        $emailSender = $this->scopeConfig->getValue(self::SUBACCOUNT_EMAIL_SENDER, $storeScope); // Set variable value
        $this->writeLog("Send email to customer: ");
        $this->writeLog($customerEmail);
        try {
            $transport = $this->transportBuilder
                ->setTemplateIdentifier($this->scopeConfig->getValue(self::COMPANY_SUBACCOUNT_EMAIL_TEMPLATE_TO_CUSTOMER))
                ->setTemplateOptions(
                    [
                        'area' => Area::AREA_FRONTEND, 
                        'store' => Store::DEFAULT_STORE_ID,
                    ]
                )
                ->setTemplateVars(
                    $subaccountDetails
                )->setFromByScope(
                    $emailSender
                )->addTo($customerEmail)
                ->getTransport(); // Set variable value
            try {
                $transport->sendMessage();
                return true;
            } catch (\Exception $exception) {
                $this->writeLog($exception->getMessage());
                return $exception->getMessage();
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    
        /**
         * createCsrfValidationException method
         *
         * @param RequestInterface $request
         * @return void
         */
public function createCsrfValidationException(RequestInterface $request): ? InvalidRequestException
    {
        return null;
    }
    
        /**
         * validateForCsrf method
         *
         * @param RequestInterface $request
         * @return void
         */
public function validateForCsrf(RequestInterface $request): ?bool
    {
        return true;
    }
    
        /**
         * writeLog method
         *
         * @param $msg
         * @return void
         */
public function writeLog($msg){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/AddSubaccountLogs.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
}
