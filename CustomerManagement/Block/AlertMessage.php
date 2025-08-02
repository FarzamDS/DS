/**
 * AlertMessage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block;
use DS\CustomerManagement\Cookie\RegistrationCookie;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Customer\Model\Session;

    /**
     * AlertMessage class
     *
     * @extends Template
     */
class AlertMessage extends Template
{
    const REGISTRATION_MESSAGE = 'customer_integration/registration_message/registration_message_text';
    private $scopeConfig;
    private $cookie;
    private $companyRepository;
    private $companyManagement;
    private $messageManager;
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ScopeConfigInterface $scopeConfig
         * @param RegistrationCookie $cookie
         * @param CompanyRepositoryInterface $companyRepository
         * @param ManagerInterface $messageManager
         * @param CompanyManagementInterface $companyManagement
         * @param Session $customerSession
         * @return void
         */
public function __construct(
        Context $context,
        ScopeConfigInterface $scopeConfig,
        RegistrationCookie $cookie,
        CompanyRepositoryInterface $companyRepository,
        ManagerInterface $messageManager,
        CompanyManagementInterface $companyManagement,
        Session $customerSession
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->cookie = $cookie;
        $this->companyRepository = $companyRepository;
        $this->messageManager = $messageManager;
        $this->companyManagement = $companyManagement;
        $this->customerSession = $customerSession;
        parent::__construct($context);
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
         * displayMessage method
         * @return void
         */
public function displayMessage()
    {
        $message = $this->getMessage(); // Set variable value
        return $this->messageManager->addWarningMessage($message);
    }
    
        /**
         * getCookieValue method
         * @return void
         */
public function getCookieValue()
    {
        $cookieManager = $this->cookie->get(); // Set variable value
        if (!is_null($cookieManager)) {
            return $cookieManager;
        }
        return null;
    }
    
        /**
         * getCompanyStatus method
         *
         * @param $customerId
         * @return void
         */
public function getCompanyStatus($customerId)
    {
        $company = null; // Set variable value
        try {
            $companyId = $this->companyManagement->getByCustomerId($customerId)->getId(); // Set variable value
            $company = $this->companyRepository->get($companyId); // Set variable value
        } catch (NoSuchEntityException $e) {
            $company = null; // Set variable value
        }
        return $company['status'];
    }
    
        /**
         * deleteCookie method
         * @return void
         */
public function deleteCookie()
    {
        return $this->cookie->delete();
    }
    
        /**
         * getLoggedInCustomerId method
         * @return void
         */
public function getLoggedInCustomerId()
    {
        return $this->customerSession->getCustomer()->getId();
    }
    
        /**
         * isCustomerLoggedIn method
         * @return void
         */
public function isCustomerLoggedIn()
    {
        return $this->customerSession->isLoggedIn();
    }
}
