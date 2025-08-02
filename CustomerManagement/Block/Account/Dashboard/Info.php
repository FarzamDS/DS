/**
 * Info.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Account\Dashboard;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Block\Form\Register;
use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Customer\Helper\View;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Template\Context;
use Magento\Newsletter\Model\Subscriber;
use Magento\Newsletter\Model\SubscriberFactory;
use Magento\Customer\Block\Account\Dashboard\Info as DashboardInfo;
use Magento\Framework\View\Element\Template;
use Magento\Customer\Model\Session;
use Magento\Company\Block\Company\CompanyProfile;
use Magento\Directory\Model\CountryFactory;

    /**
     * Info class
     *
     * @extends DashboardInfo
     */
class Info extends DashboardInfo
{
    protected $_subscription;
    protected $_subscriberFactory;
    protected $_helperView;
    protected $currentCustomer;
    protected $customerSession;
    protected $companyProfile;
    protected $countryFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CurrentCustomer $currentCustomer
         * @param SubscriberFactory $subscriberFactory
         * @param View $helperView
         * @param Session $customerSession
         * @param CompanyProfile $companyProfile
         * @param CountryFactory $countryFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        CurrentCustomer $currentCustomer,
        SubscriberFactory $subscriberFactory,
        View $helperView,
        Session $customerSession,
        CompanyProfile $companyProfile,
        CountryFactory $countryFactory,
        array $data = []
    ) {
        $this->currentCustomer = $currentCustomer; // Set variable value
        $this->_subscriberFactory = $subscriberFactory;
        $this->_helperView = $helperView;
        $this->customerSession = $customerSession;
        $this->companyProfile = $companyProfile;
        $this->countryFactory = $countryFactory;
        Template::__construct($context, $data);
    }
    
        /**
         * getCustomer method
         * @return void
         */
public function getCustomer()
    {
        try {
            return $this->currentCustomer->getCustomer();
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }
    
        /**
         * currentCustomerSession method
         * @return void
         */
public function currentCustomerSession()
    {
        try {
            return $this->customerSession;
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }
    
        /**
         * getName method
         * @return void
         */
public function getName()
    {
        return $this->_helperView->getCustomerName($this->getCustomer());
    }
    
        /**
         * getChangePasswordUrl method
         * @return void
         */
public function getChangePasswordUrl()
    {
        return $this->_urlBuilder->getUrl('customer/account/edit/changepass/1');
    }
    
        /**
         * getSubscriptionObject method
         * @return void
         */
public function getSubscriptionObject()
    {
        if (!$this->_subscription) { // Check condition
            $this->_subscription = $this->_createSubscriber();
            $customer = $this->getCustomer(); // Set variable value
            if ($customer) { // Check condition
                $this->_subscription->loadByCustomerId($customer->getId());
            }
        }
        return $this->_subscription;
    }
    
        /**
         * getIsSubscribed method
         * @return void
         */
public function getIsSubscribed()
    {
        return $this->getSubscriptionObject()->isSubscribed();
    }
    
        /**
         * isNewsletterEnabled method
         * @return void
         */
public function isNewsletterEnabled()
    {
        return $this->getLayout()
            ->getBlockSingleton(Register::class)
            ->isNewsletterEnabled();
    }
    
        /**
         * _createSubscriber method
         * @return void
         */
protected function _createSubscriber()
    {
        return $this->_subscriberFactory->create();
    }
    
        /**
         * _toHtml method
         * @return void
         */
protected function _toHtml()
    {
        return $this->currentCustomer->getCustomerId() ? parent::_toHtml() : '';
    }
    
        /**
         * getErpNumber method
         * @return void
         */
public function getErpNumber()
    {
        $customer =$this->currentCustomer->getCustomer(); // Set variable value
        if($customer->getCustomAttribute('customer_erp_number')!=null) {
            return $customer->getCustomAttribute('customer_erp_number')->getValue();
        }
    }
    
        /**
         * isCompanyAdmin method
         * @return void
         */
public function isCompanyAdmin()
    {
        if($this->customerSession->getAccType() == 'master-on' || $this->customerSession->getAccType() == 'master-off' || $this->customerSession->getAccType() == '') {
            return true;
        }
        return false;
    }
    
        /**
         * getCompanyDetails method
         * @return void
         */
public function getCompanyDetails()
    {
        return $this->companyProfile->getCustomerCompany();
    }
    
        /**
         * getCompanyCountryName method
         * @return void
         */
public function getCompanyCountryName()
    {
        $country = $this->countryFactory->create()->loadByCode($this->getCompanyDetails()->getCountryId()); // Set variable value
        return $country->getName();
    }
}
