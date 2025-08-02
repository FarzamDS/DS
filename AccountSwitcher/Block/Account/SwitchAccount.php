/**
 * SwitchAccount.php
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Block\Account;
use Magento\Customer\Model\Context;
use Magento\Customer\Block\Account\SortLinkInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\View\Element\Html\Link;
Class SwitchAccount extends Link implements SortLinkInterface
{
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    const PARENT_ERP_NUMBER = 'parent_erp_number';
    const SWITCH_ACCOUNT_MENU = 'Switch To Account';
    const MASTER_USER_MENU = 'Back To Master';
    const SUPER_USER_ID = 'super_user_id';
    protected $httpContext;
    protected $_customerUrl;
    protected $_postDataHelper;
    protected $messageManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Framework\App\Http\Context $httpContext
         * @param \Magento\Customer\Model\Url $customerUrl
         * @param \Magento\Framework\Data\Helper\PostHelper $postDataHelper
         * @param \Magento\Customer\Model\Session $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
         * @param \Kensium\SwitchAccount\Helper\Account $helperAccount
         * @param \Magento\Company\Model\Company $companyCollection
         * @param \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollectionFactory
         * @param \Magento\Customer\Model\Customer $customer
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Customer\Model\Url $customerUrl,
        \Magento\Framework\Data\Helper\PostHelper $postDataHelper,
        \Magento\Customer\Model\Session $customerSession,
        CustomerRepositoryInterface $customerRepository,
        \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory,
        \Kensium\SwitchAccount\Helper\Account $helperAccount,
        \Magento\Company\Model\Company $companyCollection,
        \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollectionFactory,
        \Magento\Customer\Model\Customer $customer,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->httpContext = $httpContext;
        $this->_customerUrl = $customerUrl;
        $this->_postDataHelper = $postDataHelper;
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->teamFactory = $teamFactory;
        $this->helperAccount = $helperAccount;
        $this->companyCollection = $companyCollection;
        $this->companyCollectionFactory = $companyCollectionFactory;
        $this->customer = $customer;
        $this->messageManager = $messageManager;
    }
    
        /**
         * getLabel method
         * @return void
         */
public function getLabel()
    {
        return self::SWITCH_ACCOUNT_MENU;
    }
    
        /**
         * masterLogin method
         * @return void
         */
public function masterLogin()
    {
        $master = $this->companyCollectionFactory->create()->addFieldToFilter(
            SELF::SUPER_USER_ID, $this->customerSession->getCustomer()->getId())->load(); // Set variable value
        if ($master->getSize()) {
            return true;
        }
        return false;
    }
    
        /**
         * getPostParams method
         * @return void
         */
public function getPostParams()
    {
        return $this->_postDataHelper->getPostData($this->getHref());
    }
    
        /**
         * isLoggedIn method
         * @return void
         */
public function isLoggedIn()
    {
        return $this->httpContext->getValue(Context::CONTEXT_AUTH);
    }
    
        /**
         * getSortOrder method
         * @return void
         */
public function getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }
    
        /**
         * getMasterUser method
         * @return void
         */
public function getMasterUser()
    {
        $data = array(); // Set variable value
        $customer = $this->customerSession->getCustomer(); // Set variable value
        $customerRepo = $this->customerRepository->getById($customer->getId()); // Set variable value
        $erpNumbers = explode(",", $customerRepo->getCustomAttribute(
            self::CUSTOMER_ERP_NUMBER)->getValue()); // Set variable value
        foreach ($erpNumbers as $erpNumber) { // Iterate through items
            $customerRepository = $this->customer->getCollection()->addFieldToFilter(
                'customer_erp_number', $erpNumber)->load(); // Set variable value
            if ($customerRepository->getSize()) {
                foreach ($customerRepository as $masterUser) { // Iterate through items
                    if ($masterUser->getId() == $this->customerSession->getId()) {
                        if ($this->customerSession->getCustomerErpNumber() == $customerRepo->getCustomAttribute(
                                self::CUSTOMER_ERP_NUMBER)->getValue()) {
                            $data['master-on'] = 'My Account ( ' . $this->customerSession->getCustomerErpNumber() . ' )';
                        } else {
                            $data['master-off'] = 'My Account ( ' . $customerRepo->getCustomAttribute(
                                    self::CUSTOMER_ERP_NUMBER)->getValue() . ' )';
                        }
                    } else {
                        if($customerRepo->getCustomAttribute(self::PARENT_ERP_NUMBER)) {
                            if ($this->customerSession->getCustomerErpNumber() == $customerRepo->getCustomAttribute(
                                    self::PARENT_ERP_NUMBER)->getValue()) {
                                $data['master-on'] = 'My Account ( ' . $this->customerSession->getCustomerErpNumber() . ' )';
                            } else {
                                $data['master-off'] = 'My Account ( ' . $customerRepo->getCustomAttribute(
                                        self::PARENT_ERP_NUMBER)->getValue() . ' )';
                            }
                        } else {
                        }
                    }
                }
            }
        }
        return $data;
    }
    
        /**
         * getSubAccount method
         * @return void
         */
public function getSubAccount()
    {
        $data = array(); // Set variable value
        $customer = $this->customerSession->getCustomer(); // Set variable value
        $customerRepo = $this->customerRepository->getById($customer->getId()); // Set variable value
        $masterLogin = $this->masterLogin(); // Set variable value
        $erpNumbers = explode(",", $customerRepo->getCustomAttribute(
            self::CUSTOMER_ERP_NUMBER)->getValue() . ""); // Set variable value
        foreach ($erpNumbers as $erpNumber) { // Iterate through items
            if ($masterLogin) { // Check condition
                $teamCollection = $this->teamFactory->create()->getCollection()
                    ->addFieldToFilter('parent_erp_number', $erpNumber); // Set variable value
                foreach ($teamCollection as $team) { // Iterate through items
                    if ($team->getStatus() == '1') {
                        if ($this->customerSession->getCustomerErpNumber() == $team->getCustomerErpNumber()) {
                            $data['subaccount-on'] = $team->getName() . '( ' . $this->customerSession->getCustomerErpNumber() . ' )';
                        } else {
                            $data[$team->getTeamId()] = $team->getName() . '( ' . $team->getCustomerErpNumber() . ' )';
                        }
                    }
                }
            } else {
                $teamCollection = $this->teamFactory->create()->getCollection()
                    ->addFieldToFilter('customer_erp_number', $erpNumber); // Set variable value
                foreach ($teamCollection as $team) { // Iterate through items
                    if ($team->getStatus() == '1') {
                        if ($this->customerSession->getCustomerErpNumber() == $team->getCustomerErpNumber()) {
                            $data['subaccount-on'] = $team->getName() . '( ' . $this->customerSession->getCustomerErpNumber() . ' )';
                        } else {
                            $data[$team->getTeamId()] = $team->getName() . '( ' . $team->getCustomerErpNumber() . ' )';
                        }
                    }
                }
            }
        }
        return $data;
    }
}
