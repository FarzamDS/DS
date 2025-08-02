/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Controller\Account;
class Index extends \Magento\Framework\App\Action\Action
{
    const TABLE_NAME = 'customer_address_entity';
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    protected $region;
    protected $countryFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Customer\Model\CustomerFactory $customerFactory
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Checkout\Model\Session $checkoutSessionMaster
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface
         * @param \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Checkout\Model\Cart $cart
         * @param \Magento\Customer\Api\AddressRepositoryInterface $addressRepository
         * @param \Magento\Customer\Api\Data\AddressInterfaceFactory $addressDataFactory
         * @param \Magento\Framework\App\ResourceConnection $resourceConnection
         * @param \Magento\Customer\Model\AddressFactory $addressFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory $addressCollection
         * @param \Magento\Framework\App\Response\RedirectInterface $redirect
         * @param \Magento\Customer\Model\Customer $customer
         * @param \Magento\Directory\Model\Region $region
         * @param \Magento\Directory\Model\CountryFactory $countryFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Customer\Model\CustomerFactory $customerFactory,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Checkout\Model\Session $checkoutSessionMaster,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface,
        \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Customer\Api\AddressRepositoryInterface $addressRepository,
        \Magento\Customer\Api\Data\AddressInterfaceFactory $addressDataFactory,
        \Magento\Framework\App\ResourceConnection $resourceConnection,
        \Magento\Customer\Model\AddressFactory $addressFactory,
        \Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory $addressCollection,
        \Magento\Framework\App\Response\RedirectInterface $redirect,
        \Magento\Customer\Model\Customer $customer,
        \Magento\Directory\Model\Region $region,
        \Magento\Directory\Model\CountryFactory $countryFactory,
        array $data = []
    ) {
        $this->customerFactory = $customerFactory; // Set variable value
        $this->customerSession = $customerSession;
        $this->checkoutSessionMaster = $checkoutSessionMaster;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
        $this->teamFactory = $teamFactory;
        $this->storeManager = $storeManager;
        $this->cart = $cart;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->resourceConnection = $resourceConnection;
        $this->addressFactory = $addressFactory;
        $this->addressCollection = $addressCollection;
        $this->redirect = $redirect;
        $this->customer = $customer;
        $this->region = $region;
        $this->countryFactory = $countryFactory;
        return parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->customerSession->unsPastDays();
        $this->customerSession->unsFromDate();
        $this->customerSession->unsToDate();
        $this->customerSession->unsAccountNumber();
        $this->customerSession->unsOrderStatus();
        $request = $this->getRequest()->getParams(); // Set variable value
        $customerData = $this->customerRepositoryInterface->getById($this->customerSession->getCustomer()->getId()); // Set variable value
        $customerSessionData = $this->getMasterData($customerData->getCustomAttribute('customer_erp_number')->getValue()); // Set variable value
        $customer = $this->customerRepositoryInterface->getById($customerSessionData); // Set variable value
        $this->customerSession->setAccType($request['subacc']);
        if ($request['subacc'] == 'master-on') { // Check condition
            return $this->resultRedirectFactory->create()->setPath($this->redirect->getRefererUrl());
        } else if ($request['subacc'] == 'master-off') { // Check condition
            $this->customerSession->setCustomerErpNumber($customer
                ->getCustomAttribute('customer_erp_number')
                ->getValue());
            $this->customerSession->setVpTruckAvailable($customer
                ->getCustomAttribute('customer_truck_shipping_flag')
                ->getValue());
            $this->customerSession->setVpTruckShippingCost(null);
            $this->customerSession->setDefaultBranchcode($customer
                ->getCustomAttribute('customer_warehouse')
                ->getValue());
            $this->customerSession->setPaymentTerms($customer
                ->getCustomAttribute('term_code')->getValue());
        } else if ($request['subacc'] == 'subaccount-on') { // Check condition
            return $this->resultRedirectFactory->create()->setPath($this->redirect->getRefererUrl());
        } else {
            $cartObject = $this->cart->truncate(); // Set variable value
            $cartObject->saveQuote();
            $teamCollection = $this->teamFactory->create()->getCollection()
                ->addFieldToFilter('team_id', $request['subacc']); // Set variable value
            foreach ($teamCollection as $teams) { // Iterate through items
                $this->customerSession->setCustomerErpNumber($teams->getCustomerErpNumber());
                $this->customerSession->setVpTruckAvailable($teams->getVpTruckAvailable());
                $this->customerSession->setVpTruckShippingCost(null);
                $this->customerSession->setDefaultBranchcode($teams->getDefaultBranchcode());
                $this->customerSession->setPaymentTerms($teams->getPaymentTerms());
                $this->customerSession->setJobLocationName($teams->getJobLocationName());
                $this->customerSession->setPoNumber($teams->getPoNumber());
                $this->customerSession->setStreet($teams->getStreet());
                $this->customerSession->setCity($teams->getCity());
                if(!empty($teams->getCountryId())){
                    $country = $this->countryFactory->create()->loadByCode($teams->getCountryId()); // Set variable value
                    $this->customerSession->setCountryName($country->getName());
                }
                if(!empty($teams->getRegionId())){
                    $stateName = $this->region->load($teams->getRegionId()); // Set variable value
                    $this->customerSession->setStateName($stateName->getName());
                }
                $this->customerSession->setPostCode($teams->getPostCode());
                $this->customerSession->setTelephone($teams->getTelephone());
                $this->customerSession->setFax($teams->getFax());
                $this->customerSession->setContactName($teams->getContactName());
                $this->customerSession->setContactPhone($teams->getContactPhone());
                $isTaxExempt = $teams->getIsTaxExempt() == 1 ? 'Yes' : 'No'; // Set variable value
                $this->customerSession->setIsTaxExempt($isTaxExempt);
            }
        }
        $this->messageManager->addSuccessMessage(
            __('You have switch to account  %1.', $this->customerSession->getCustomerErpNumber())
        );
        return $this->resultRedirectFactory->create()->setPath($this->redirect->getRefererUrl());
    }
    
        /**
         * setSubaccountAddress method
         *
         * @param $customer
         * @param $teamId
         * @return void
         */
public function setSubaccountAddress($customer, $teamId)
    {
        $flagAddress = 'false'; // Set variable value
        $customerAddress = $customer->getAddresses(); // Set variable value
        foreach ($customerAddress as $address) { // Iterate through items
            if ($address->getCustomAttribute(self::CUSTOMER_ERP_NUMBER)) {
                if ($address->getCustomAttribute(self::CUSTOMER_ERP_NUMBER)->getValue() == $this->customerSession->getCustomerErpNumber()) {
                    $flagAddress = 'true'; // Set variable value
                }
            }
        }
        if ($flagAddress == 'false') { // Check condition
            $teamCollection = $this->teamFactory->create()->getCollection()
                ->addFieldToFilter('team_id', $teamId); // Set variable value
            foreach ($teamCollection as $team) { // Iterate through items
                $address = $this->addressDataFactory->create(); // Set variable value
                $address->setFirstname($team->getName());
                $address->setLastname($team->getName());
                $address->setTelephone($team->getTelephone());
                $street[] = $team->getStreet();
                $address->setStreet($street);
                $regionId = $team->getRegionId(); // Set variable value
                $address->setCity($team->getCity());
                $address->setCountryId($team->getCountryId());
                $address->setPostcode($team->getPostcode());
                $address->setRegionId($team->getRegionId());
                $address->setIsDefaultShipping(0);
                $address->setIsDefaultBilling(0);
                $address->setCustomerId($customer->getId());
                $address->setCustomAttribute(self::CUSTOMER_ERP_NUMBER, $this->customerSession->getCustomerErpNumber());
                $this->addressRepository->save($address);
            }
        }
    }
    
        /**
         * getMasterData method
         *
         * @param $erpNumber
         * @return void
         */
public function getMasterData($erpNumber)
    {
        $dataErpNumber = explode(",", $erpNumber); // Set variable value
        if (isset($dataErpNumber[0])) {
            foreach ($dataErpNumber as $erp) { // Iterate through items
                $customerRepository = $this->customer->getCollection()
                    ->addFieldToFilter('customer_erp_number', $erp)->load(); // Set variable value
                if ($customerRepository->getSize()) {
                    foreach ($customerRepository as $custrepo) { // Iterate through items
                        return $custrepo->getId();
                    }
                }
            }
        }
        return false;
    }
}
