/**
 * Onepage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AccountSwitcher\Block;
class Onepage extends \Magento\Framework\View\Element\Template
{
    protected $formKey;
    protected $_isScopePrivate = false; // Set variable value
    protected $jsLayout;
    protected $configProvider;
    protected $layoutProcessors;
    private $serializer;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Framework\Data\Form\FormKey $formKey
         * @param \Magento\Checkout\Model\CompositeConfigProvider $configProvider
         * @param array $layoutProcessors
         * @param array $data
         * @param \Magento\Framework\Serialize\Serializer\Json $serializer
         * @param \Magento\Framework\Serialize\SerializerInterface $serializerInterface
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Kensium\SwitchAccount\Helper\Account $helperAccount
         * @param \Kensium\SwitchAccount\Model\Session $masterSession
         * @param \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Customer\Model\CustomerFactory $customerFactory
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Data\Form\FormKey $formKey,
        \Magento\Checkout\Model\CompositeConfigProvider $configProvider,
        array $layoutProcessors,
        array $data,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \Magento\Framework\Serialize\SerializerInterface $serializerInterface,
        \Magento\Customer\Model\Session $customerSession,
        \Kensium\SwitchAccount\Helper\Account $helperAccount,
        \Kensium\SwitchAccount\Model\Session $masterSession,
        \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Customer\Model\CustomerFactory $customerFactory
    ) {
        parent::__construct($context, $data);
        $this->formKey = $formKey;
        $this->_isScopePrivate = true;
        $this->jsLayout = isset($data['jsLayout']) && is_array($data['jsLayout']) ? $data['jsLayout'] : [];
        $this->configProvider = $configProvider;
        $this->layoutProcessors = $layoutProcessors;
        $this->serializer = $serializerInterface ?: \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Magento\Framework\Serialize\Serializer\JsonHexTag::class);
        $this->customerSession = $customerSession;
        $this->helperAccount = $helperAccount;
        $this->masterSession = $masterSession;
        $this->teamFactory = $teamFactory;
        $this->storeManager = $storeManager;
        $this->customerFactory = $customerFactory;
    }
    
        /**
         * getJsLayout method
         * @return void
         */
public function getJsLayout()
    {
        foreach ($this->layoutProcessors as $processor) { // Iterate through items
            $this->jsLayout = $processor->process($this->jsLayout);
        }
        return $this->serializer->serialize($this->jsLayout);
    }
    
        /**
         * getFormKey method
         * @return void
         */
public function getFormKey()
    {
        return $this->formKey->getFormKey();
    }
    
        /**
         * getCheckoutConfig method
         * @return void
         */
public function getCheckoutConfig()
    {
        return $this->configProvider->getConfig();
    }
    
        /**
         * getBaseUrl method
         * @return void
         */
public function getBaseUrl()
    {
        return $this->_storeManager->getStore()->getBaseUrl();
    }
    
        /**
         * getSerializedCheckoutConfig method
         * @return void
         */
public function getSerializedCheckoutConfig()
    {
        return  $this->serializer->serialize($this->getCheckoutConfig());
    }
    
        /**
         * masterLogin method
         * @return void
         */
public function masterLogin(){
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $masterLogin = $this->helperAccount->getMasterAccount($customerId); // Set variable value
        if($masterLogin){ // Check condition
            return true;
        }
        return false;
    }
    
        /**
         * getLabel method
         * @return void
         */
public function getLabel()
    {   
        $masterSession = $this->masterSession->getMasterSession(); // Set variable value
        if($this->masterLogin()){
            return 'Switch To Account';
        }
        if($masterSession){ // Check condition
            return 'Back to Master';
        }
        return false;
    }
    
        /**
         * getSubAccount method
         * @return void
         */
public function getSubAccount()
    {
        $data = array(); // Set variable value
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $teamCollection = $this->teamFactory->create()->getCollection()
                    ->addFieldToFilter('master_account',$customerId ); // Set variable value
        foreach($teamCollection as $team){ // Iterate through items
            $websiteId = $this->storeManager->getWebsite()->getWebsiteId(); // Set variable value
            $customerRepo = $this->customerFactory->create(); // Set variable value
            $customerRepo->setWebsiteId($websiteId);
            if($customerRepo->loadByEmail($team->getEmail())){
                if($customerRepo->getPasswordHash()){
                    $data[$customerRepo->getId()]=$team->getName();
                }
            }
        }
        if(!empty($data)){
            return $data;
        }
        return false;
    }
    
        /**
         * getMasterUser method
         * @return void
         */
public function getMasterUser(){
        $customer= $this->customerSession->getCustomer(); // Set variable value
        return $customer;
    }
    
        /**
         * MasterSession method
         * @return void
         */
public function MasterSession()
    {   
        $masterSession = $this->masterSession->getMasterSession(); // Set variable value
        if(!$masterSession){ // Check condition
            $masterSession ='0'; // Set variable value
        }
        return $masterSession;   
    }
}
