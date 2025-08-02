/**
 * GetAccountResponse.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Console;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use DS\CustomerManagement\Helper\GetUsAccount;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\AddressFactory;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Directory\Model\RegionFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Customer\Api\Data\CustomerInterfaceFactory;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Company\Api\Data\CompanyInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Company\Model\CompanySuperUserGet;
use Magento\Company\Api\Data\CompanyInterfaceFactory;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * GetAccountResponse class
     *
     * @extends Command
     */
class GetAccountResponse extends Command
{
    protected $_logger;
    const DEFAULT_SALES_REPRESENTATIVE = 'erpconnector/connectsalesperson/default_sales_person';
    
        /**
         * __construct method
         *
         * @param GetUsAccount $getUsAccount
         * @param CustomerRepositoryInterface $customerRepository
         * @param CustomerFactory $customerFactory
         * @param AddressFactory $addressFactory
         * @param TeamRepositoryInterface $teamRepository
         * @param TeamInterfaceFactory $teamFactory
         * @param AddressRepositoryInterface $addressRepository
         * @param AddressInterfaceFactory $addressDataFactory
         * @param CompanyRepositoryInterface $companyRepository
         * @param CompanyManagementInterface $companyManagement
         * @param DataObjectHelper $objectHelper
         * @param RegionFactory $regionFactory
         * @param StoreManagerInterface $storeManager
         * @param CustomerInterfaceFactory $customerDataFactory
         * @param AccountManagementInterface $customerAccountManagement
         * @param DataObjectProcessor $dataObjectProcessor
         * @param CompanySuperUserGet $superUser
         * @param CompanyInterfaceFactory $companyDataFactory
         * @param \Magento\Framework\App\State $state
         * @param LoggerInterface $logger
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        GetUsAccount $getUsAccount,
        CustomerRepositoryInterface $customerRepository,
        CustomerFactory $customerFactory,
        AddressFactory $addressFactory,
        TeamRepositoryInterface $teamRepository,
        TeamInterfaceFactory $teamFactory,
        AddressRepositoryInterface $addressRepository,
        AddressInterfaceFactory $addressDataFactory,
        CompanyRepositoryInterface $companyRepository,
        CompanyManagementInterface $companyManagement,
        DataObjectHelper $objectHelper,
        RegionFactory $regionFactory,
        StoreManagerInterface $storeManager,
        CustomerInterfaceFactory $customerDataFactory,
        AccountManagementInterface $customerAccountManagement,
        DataObjectProcessor $dataObjectProcessor,
        CompanySuperUserGet $superUser,
        CompanyInterfaceFactory $companyDataFactory,
        \Magento\Framework\App\State $state,
        LoggerInterface $logger,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->getUsAccount = $getUsAccount;
        $this->customerRepository = $customerRepository;
        $this->customerFactory = $customerFactory;
        $this->addressFactory = $addressFactory;
        $this->teamRepository = $teamRepository;
        $this->teamFactory = $teamFactory;
        $this->regionFactory = $regionFactory;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->companyRepository = $companyRepository;
        $this->companyManagement = $companyManagement;
        $this->objectHelper = $objectHelper;
        $this->storeManager = $storeManager;
        $this->customerDataFactory = $customerDataFactory;
        $this->customerAccountManagement = $customerAccountManagement;
        $this->state = $state;
        $this->dataObjectProcessor = $dataObjectProcessor;
        $this->superUser = $superUser;
        $this->companyDataFactory = $companyDataFactory;
        $this->_logger = $logger;
        $this->scopeConfig = $scopeConfig;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:customer:getAccountResponse');
        $this->setDescription('Get Customer ERP Response');
        parent::configure();
    }
    
        /**
         * execute method
         *
         * @param InputInterface $input
         * @param OutputInterface $output
         * @return void
         */
protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        $counter = 0; // Set variable value
        $customerArr = $this->getUsAccount->getAccountResponse(); // Set variable value
        foreach ($customerArr['customers'] as $customer) { // Iterate through items
            $counter++;
            $this->_logger->debug(print_r($customer,true));
            if ($customer['is_parent'] == "true") { // Check condition
                $this->_logger->debug('Customer is parent');
                $customerId = $customer['magento_customer_id']; // Set variable value
                $customerEmail = $customer['account_email']; // Set variable value
                if ($customerId != "") { // Check condition
                    $this->_logger->debug('Update Customer Information By Customer ID');
                    $customerCollection = $this->customerFactory->create()->load($customerId); // Set variable value
                    $billingAddressId = $customerCollection->getDefaultBilling(); // Set variable value
                    $shippingAddressId = $customerCollection->getDefaultShipping(); // Set variable value
                    if ($customerId != null) { // Check condition
                        $this->_logger->debug('Magento customer id present in response so updating customer');
                        $customer = $this->updateMasterAccount($customerId, $customer, $billingAddressId, $shippingAddressId); // Set variable value
                    } else {
                        $this->_logger->debug('Magento customer id not present in response so creating customer');
                        $this->createMasterAccount($customer,$counter);
                    }
                } 
                elseif ($customer['account_number'] != 0) { // Check condition
                    $erpNumber = (int)$customer['account_number']; // Set variable value
                    $customerId = $this->getUsAccount->getCustomerId($erpNumber); // Set variable value
                    $customerCollection = $this->customerFactory->create()->load($customerId); // Set variable value
                    $billingAddressId = $customerCollection->getDefaultBilling(); // Set variable value
                    $shippingAddressId = $customerCollection->getDefaultShipping(); // Set variable value
                    $this->_logger->debug('Magento account number is is not 0 ');
                    if ($customerId != null) { // Check condition
                        $this->_logger->debug('Magento customer id present in response so updating customer1');
                        $customer = $this->updateMasterAccount($customerId, $customer, $billingAddressId, $shippingAddressId); // Set variable value
                    } else {
                        $customerEmailExist = $this->getUsAccount->getCustomerIdByEmail($customerEmail); // Set variable value
                        if($customerEmailExist) { // Check condition
                            $this->_logger->debug($customerEmail . ' is skippng as already same email id exist with other account number' );
                            $this->_logger->debug($customerEmail . ' is skippng as already same email id exist with other account number' );
                        } else {
                            $this->_logger->debug('Magento customer id not present in response so creating customer1');
                            $this->createMasterAccount($customer,$counter);
                        }
                    }
                } 
                elseif ($customerEmail != "") { // Check condition
                    $this->_logger->debug('Magento account email is not empty');
                    $customerId = $this->getUsAccount->getCustomerIdByEmail($customerEmail); // Set variable value
                    if ($customerId != null) { // Check condition
                        $this->_logger->debug('Magento customer id present in response so updating customer2');
                        $customerCollection = $this->customerFactory->create()->load($customerId); // Set variable value
                        $billingAddressId = $customerCollection->getDefaultBilling(); // Set variable value
                        $shippingAddressId = $customerCollection->getDefaultShipping(); // Set variable value
                        $customer = $this->updateMasterAccount($customerId, $customer, $billingAddressId, $shippingAddressId); // Set variable value
                    } else {
                        $this->_logger->debug('Magento customer id not present in response so creating customer2');
                        $this->createMasterAccount($customer,$counter);
                    }
                }
            } 
            else {
                $subaccountId = $customer['magento_customer_id']; // Set variable value
                $subaccountEmail = $customer['account_email']; // Set variable value
                $masterErpNumber = $customer['parent_account_number']; // Set variable value
                $this->_logger->debug('updating sub account for '.$subaccountEmail);
                if ($subaccountId != null) { // Check condition
                    $this->updateSubaccount($subaccountId, $customer);
                } elseif ($customer['account_number'] != "") { // Check condition
                    $subaccountId = $this->getUsAccount->getSubaccountByErp($customer['account_number']); // Set variable value
                    if ($subaccountId != 0) { // Check condition
                        $this->_logger->debug('updating sub account for '.$customer['account_number']);
                        $this->updateSubaccount($subaccountId, $customer);
                    } else {
                        $masterId = $this->getUsAccount->getMasterIdByErp($masterErpNumber); // Set variable value
                        if ($masterId != 0) { // Check condition
                            $customerEmailExist = $this->getUsAccount->getCustomerIdByEmail($subaccountEmail); // Set variable value
                            if($customerEmailExist) { // Check condition
                                $this->_logger->debug('updating sub account for '.$customer['account_number']);
                                $this->_logger->debug($subaccountEmail . ' is skippng as already same email id exist with other account number' );
                            } else {
                                $this->_logger->debug('updating sub account for '.$customer['account_number']);
                                $this->createSubaccount($masterId, $customer);
                            } 
                        }
                    }
                } elseif ($subaccountEmail != "") { // Check condition
                    $this->_logger->debug('EMail id not empty for sub account');
                    $subaccountId = $this->getUsAccount->getSubaccountIdByEmail($subaccountEmail); // Set variable value
                    if ($subaccountId != 0) { // Check condition
                        $this->_logger->debug('updating sub account:219');
                        $this->updateSubaccount($subaccountId, $customer);
                    } else {
                        $masterId = $this->getUsAccount->getMasterIdByErp($masterErpNumber); // Set variable value
                        if ($masterId != 0) { // Check condition
                            $this->_logger->debug('creating sub account:224');
                            $this->createSubaccount($masterId, $customer);
                        }
                    }
                }
            }
        }
    }
    
        /**
         * updateMasterAccount method
         *
         * @param $id
         * @param $customerData
         * @param $billingAddressId
         * @param $shippingAddressId
         * @return void
         */
public function updateMasterAccount($id, $customerData, $billingAddressId, $shippingAddressId)
    {   try{
            $customer = $this->customerRepository->getById($id); // Set variable value
        } catch (\Exception $e) {
            $this->_logger->debug($e->getMessage());
            return;
        }
        if ($customer->getId()) {
            if ($customerData['shop_truck_available'] == true) { // Check condition
                $vpTruckAvailable = 1; // Set variable value
            } else {
                $vpTruckAvailable = 0; // Set variable value
            }
            if ($customerData['payment_terms'] == "cashonly") { // Check condition
                $termCode = 0; // Set variable value
            } else {
                $termCode = 1; // Set variable value
            }
            if ($customerData['firstname'] != "") { // Check condition
                $customer->setFirstName($customerData['firstname']);
            }
            if ($customerData['lastname'] != "") { // Check condition
                $customer->setLastName($customerData['lastname']);
            }
            if ($customerData['account_email'] != "") { // Check condition
                $formatEmail = str_replace(' ', '', $customerData['account_email']); // Set variable value
                $customer->setEmail($formatEmail);
            }
            $customer->setCustomAttribute('term_code', $termCode);
            $customer->setCustomAttribute('customer_warehouse', $customerData['default_branchcode']);
            $customer->setCustomAttribute('create_date', $customerData['created_date']);
            $customer->setCustomAttribute('update_date', $customerData['updated_date']);
            $customer->setCustomAttribute('customer_truck_shipping_flag', $vpTruckAvailable);
            $customer->setCustomAttribute('customer_truck_shipping_cost', $customerData['shop_truck_shipping_cost']);
            $customer->setCustomAttribute('customer_erp_number',$customerData['account_number']);
            $this->_logger->debug($customerData['account_number'] . ' is updated');
            try {
                $this->customerRepository->save($customer);
            } catch (Exception $e) {
            }
            if ($shippingAddressId != 0) { // Check condition
                $this->updateShippingAddress($shippingAddressId, $customerData, $id);
            } else {
               $this->createShippingAddress($shippingAddressId, $customerData, $id);
            }
            if ($billingAddressId != 0) { // Check condition
                $this->updateBillingAddress($customer, $billingAddressId, $customerData, $id);
            } 
            else {
                $this->createBillingAddress($customer, $billingAddressId, $customerData, $id);
            }
        }
        return true;
    }
    
        /**
         * getRegionId method
         *
         * @param $code
         * @return void
         */
public function getRegionId($code)
    {
        $region = $this->regionFactory->create(); // Set variable value
        $regionId = $region->loadByCode($code, "US")->getId(); // Set variable value
        return $regionId;
    }
    
        /**
         * updateSubaccount method
         *
         * @param $subaccountId
         * @param $requestData
         * @return void
         */
public function updateSubaccount($subaccountId, $requestData)
    {
        $teamData = $this->teamRepository->get($subaccountId); // Set variable value
        $masterId = $this->getUsAccount->getMasterIdByErp($requestData['parent_account_number']); // Set variable value
        $regionId = $this->getRegionId($requestData['account_state']); // Set variable value
        if ($requestData['payment_terms'] == "cashonly") { // Check condition
            $termCode = 0; // Set variable value
        } else {
            $termCode = 1; // Set variable value
        }
        $teamData->setStreet($requestData['account_addr1']);
        $teamData->setCity($requestData['account_city']);
        $teamData->setCountryId('US');
        $teamData->setData('shop_truck_shipping_cost', $requestData['shop_truck_shipping_cost']);
        $teamData->setDefaultBranchcode($requestData['default_branchcode']);
        $teamData->setData('payment_terms', $termCode);
        $teamData->setData('parent_erp_number', $requestData['parent_account_number']);
        $teamData->setData('updated_date', $requestData['updated_date']);
        $teamData->setRegionId($regionId);
        $teamData->setPostcode($requestData['account_zip']);
        $teamData->setData('customer_erp_number', $requestData['account_number']);
        if ($requestData['account_email'] != "") { // Check condition
            $teamData->setEmail($requestData['account_email']);
        }
        if ($requestData['is_tax_exempt'] == "true") { // Check condition
            $teamData->setIsTaxExempt(1);
        } else {
            $teamData->setIsTaxExempt(0);
        }
        if ($requestData['shop_truck_available'] == true) { // Check condition
            $teamData->setVpTruckAvailable(1);
        } else {
            $teamData->setVpTruckAvailable(0);
        }
        if ($masterId != 0) { // Check condition
            $teamData->setData('master_account', $masterId);
        }
        $this->_logger->debug($requestData['account_number'] . ' is updated');
        return $this->teamRepository->save($teamData);
    }
    
        /**
         * createSubaccount method
         *
         * @param $masterId
         * @param $subaccountData
         * @return void
         */
public function createSubaccount($masterId, $subaccountData)
    {
        $subaccountAvailablity = $this->getUsAccount->checkSubaccountEmail($subaccountData['account_email']); // Set variable value
        $companyId = $this->getUsAccount->getCompanyId($masterId); // Set variable value
        if ($subaccountAvailablity != true) { // Check condition
            $this->_logger->debug($subaccountData['account_email'] . ' not exist');
            $formData = array("name" => $subaccountData['firstname'] . " " . $subaccountData['lastname']); // Set variable value
            if ($companyId != 0) { // Check condition
                $team = $this->teamFactory->create(); // Set variable value
                $this->objectHelper->populateWithArray(
                    $team,
                    $formData,
                    \Magento\Company\Api\Data\TeamInterface::class
                );
                $this->teamRepository->create($team, $companyId);
                try {
                    $this->updateSubaccount($team->getId(), $subaccountData);
                } catch (Exception $e) {
                }
            }
        } else {
             $this->_logger->debug($subaccountData['account_email'] . ' already exist');
        }
        return true;
    }
    
        /**
         * createMasterAccount method
         *
         * @param $customerData
         * @param $counter
         * @return void
         */
public function createMasterAccount($customerData,$counter)
    {
        $shippingAddressId = 0; // Set variable value
        $billingAddressId = 0; // Set variable value
        try {
            $customer = $this->customerDataFactory->create(); // Set variable value
            $formData = $this->formatData($customerData,$counter); // Set variable value
            $this->objectHelper->populateWithArray(
                $customer,
                $formData,
                CustomerInterface::class
            );
            $customer = $this->customerAccountManagement->createAccount($customer); // Set variable value
            $customerId = $customer->getId(); // Set variable value
            $this->updateMasterAccount($customerId, $customerData, $billingAddressId, $shippingAddressId);
            $company = $this->companyDataFactory->create(); // Set variable value
            $this->setCompanyRequestData($company, $formData);
            $company->setSuperUserId($customer->getId());
            $this->_logger->debug('master account created');
            $this->companyRepository->save($company);
        } catch (Exception $e) {
            $this->_logger->debug($e->getMessage());
        }
        return true;
    }
    
        /**
         * setCompanyRequestData method
         *
         * @param CompanyInterface $company
         * @param array $data
         * @return void
         */
public function setCompanyRequestData(CompanyInterface $company, array $data)
    {
        $this->objectHelper->populateWithArray(
            $company,
            $data,
            CompanyInterface::class
        );
        return $company;
    }
    
        /**
         * formatData method
         *
         * @param $customerData
         * @param $counter
         * @return void
         */
public function formatData($customerData,$counter)
    {
    	$regionId = $this->getRegionId($customerData['account_state']); // Set variable value
        if ($regionId == "") { // Check condition
            $regionId = '154'; // Set variable value
        }
        $firstname  = ""; // Set variable value
        $lastname = ""; // Set variable value
        $email = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        $customerPhone = "66123"; // Set variable value
        if ($customerData['account_city'] == null) { // Check condition
            $city = "DUMMY CITY"; // Set variable value
        }
        else {
            $city = $customerData['account_city']; // Set variable value
        }
        if ($customerData['account_zip'] == null) { // Check condition
            $account_zip = "12345"; // Set variable value
        }
        else {
            $account_zip = $customerData['account_zip']; // Set variable value
        }
        if ($customerData['firstname'] != "") { // Check condition
            $firstname =  $customerData['firstname']; // Set variable value
        }
        else {
             $firstname =  "dummyfname"; // Set variable value
        }
        if ($customerData['lastname'] != "") { // Check condition
            $lastname =  $customerData['lastname']; // Set variable value
        }
        else {
             $lastname =  "dummylname"; // Set variable value
        }
        if ($customerData['account_email'] != "") { // Check condition
            $email = str_replace(' ', '', $customerData['account_email']); // Set variable value
        }
        else {
            $email = 'test+'.$counter.'@test.com'; // Set variable value
        } 
        if ($customerData['account_addr1'] == null) { // Check condition
            $add1 = "address 1 dummy"; // Set variable value
        }  
        else
        {
            $add1 = $customerData['account_addr1']; // Set variable value
        }
        if ($customerData['account_addr2'] == null) { // Check condition
            $add2 = "address 2 dummy"; // Set variable value
        }  
        else
        {
            $add2 = $customerData['account_addr1']; // Set variable value
        }
        $salesRepresentativeId = $this->scopeConfig->getValue(self::DEFAULT_SALES_REPRESENTATIVE , \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $formData = array (
			  'company_name' => 'compnay '.$counter,
			  'reject_reason' => '',
			  'company_email' => 'company+'.$counter.'@compant.com',
			  'sales_representative_id' => $salesRepresentativeId,
			  'status' => '1',
			  'legal_name' => 'compnay'.$counter,
			  'vat_tax_id' => '',
			  'reseller_id' => '',
			  'comment' => '',
			  'street' => 
			  array (
			    0 => $add1,
			    1 => $add2,
			  ),
			  'city' => $city,
			  'region' => '',
			  'postcode' => $account_zip,
			  'telephone' => '213123',
			  'country_id' => 'US',
			  'region_id' => $regionId,
			  'job_title' => '',
			  'prefix' => '',
			  'firstname' => $firstname,
			  'middlename' => '',
			  'lastname' => $lastname,
			  'suffix' => '',
			  'gender' => '1',
			  'website_id' => '1',
			  'email' => $email,
			  'customer_group_id' => '1',
			); // Set variable value
        return $formData;
    }
    
        /**
         * updateShippingAddress method
         *
         * @param $shippingAddressId
         * @param $customerData
         * @param $id
         * @return void
         */
public function updateShippingAddress($shippingAddressId, $customerData, $id)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        $regionId = $this->getRegionId($customerData['account_state']); // Set variable value
        $customerPhone = "66123"; // Set variable value
        if ($customerData['account_city'] == null) { // Check condition
            $city = "DUMMY CITY"; // Set variable value
        }
        else {
            $city = $customerData['account_city']; // Set variable value
        }
        if ($customerData['account_zip'] == null) { // Check condition
            $account_zip = "12345"; // Set variable value
        }
        else {
            $account_zip = $customerData['account_zip']; // Set variable value
        }
        if ($customerData['account_addr1'] == null) { // Check condition
            $streetArr ="DUMMY STREET"; // Set variable value
        }
        else
        {
            $streetArr = $customerData['account_addr1']; // Set variable value
        }
        if ($customerData['firstname']) { // Check condition
            $customerFirstName = $customerData['firstname']; // Set variable value
        } else {
            $customerFirstName = "test"; // Set variable value
        }
        if ($customerData['firstname'] != "") { // Check condition
            $customerLastName = $customerData['firstname']; // Set variable value
        } else {
            $customerLastName = "test"; // Set variable value
        }
        $shippingAddress = $this->addressFactory->create()->load($shippingAddressId); // Set variable value
        $shippingAddress->setCustomerId($id)
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId('US')
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($customerPhone)
            ->setStreet($streetArr)
            ->setIsDefaultShipping('1');
        try {
            $shippingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * createShippingAddress method
         *
         * @param $shippingAddressId
         * @param $customerData
         * @param $id
         * @return void
         */
public function createShippingAddress($shippingAddressId, $customerData, $id)
    {
        $regionId = $this->getRegionId($customerData['account_state']); // Set variable value
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($customerData['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', "DUMMY STREET"); // Set variable value
        }
        else {
            $streetArr = explode(',', $customerData['account_addr1']); // Set variable value
        }
        if ($customerData['account_city'] == null) { // Check condition
            $city = "DUMMY CITY"; // Set variable value
        }
        else {
            $city = $customerData['account_city']; // Set variable value
        }
        if ($customerData['account_zip'] == null) { // Check condition
            $account_zip = "12345"; // Set variable value
        }
        else {
            $account_zip = $customerData['account_zip']; // Set variable value
        }
        if ($customerData['firstname']) { // Check condition
            $customerFirstName = $customerData['firstname']; // Set variable value
        } else {
            $customerFirstName = "test"; // Set variable value
        }
        if ($customerData['firstname'] != "") { // Check condition
            $customerLastName = $customerData['firstname']; // Set variable value
        } else {
            $customerLastName = "test"; // Set variable value
        }
        $customerPhone = "66123"; // Set variable value
        $shippingAddress = $this->addressFactory->create(); // Set variable value
        $shippingAddress->setCustomerId($id)
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId('US')
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($customerPhone)
            ->setStreet($streetArr)
            ->setIsDefaultShipping('1');
        try {
            $shippingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * updateBillingAddress method
         *
         * @param $customer
         * @param $billingAddressId
         * @param $customerData
         * @param $id
         * @return void
         */
public function updateBillingAddress($customer, $billingAddressId, $customerData, $id)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($customerData['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', "DUMMY STREET"); // Set variable value
        }
        else {
            $streetArr = explode(',', $customerData['account_addr1']); // Set variable value
        }
        if ($customerData['account_city'] == null) { // Check condition
            $city = "DUMMY CITY"; // Set variable value
        }
        else {
            $city = $customerData['account_city']; // Set variable value
        }
        if ($customerData['account_zip'] == null) { // Check condition
            $account_zip = "12345"; // Set variable value
        }
        else {
            $account_zip = $customerData['account_zip']; // Set variable value
        }
        if ($customerData['firstname']) { // Check condition
            $customerFirstName = $customerData['firstname']; // Set variable value
        } else {
            $customerFirstName = "test"; // Set variable value
        }
        if ($customerData['firstname'] != "") { // Check condition
            $customerLastName = $customerData['firstname']; // Set variable value
        } else {
            $customerLastName = "test"; // Set variable value
        }
        $regionId = $this->getRegionId($customerData['account_state']); // Set variable value
        $billingPhone = "123132"; // Set variable value
        $billingCountry = 'US'; // Set variable value
        $billingAddress = $this->addressFactory->create()->load($billingAddressId); // Set variable value
        $billingAddress->setCustomerId($id)
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId($billingCountry)
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($billingPhone)
            ->setStreet($streetArr)
            ->setIsDefaultBilling('1');
        try {
            $billingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * createBillingAddress method
         *
         * @param $customer
         * @param $billingAddressId
         * @param $customerData
         * @param $id
         * @return void
         */
public function createBillingAddress($customer, $billingAddressId, $customerData, $id)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($customerData['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', "DUMMY STEEEST"); // Set variable value
        }
        else {
            $streetArr = explode(',', $customerData['account_addr1']); // Set variable value
        }
        if ($customerData['account_city'] == null) { // Check condition
            $city = "DUMMY CITY"; // Set variable value
        }
        else {
            $city = $customerData['account_city']; // Set variable value
        }
        if ($customerData['account_zip'] == null) { // Check condition
            $account_zip = "12345"; // Set variable value
        }
        else {
            $account_zip = $customerData['account_zip']; // Set variable value
        }
        if ($customerData['firstname']) { // Check condition
            $customerFirstName = $customerData['firstname']; // Set variable value
        } else {
            $customerFirstName = "test"; // Set variable value
        }
        if ($customerData['firstname'] != "") { // Check condition
            $customerLastName = $customerData['firstname']; // Set variable value
        } else {
            $customerLastName = "test"; // Set variable value
        }
        $regionId = $this->getRegionId($customerData['account_state']); // Set variable value
        $billingPhone = "123132"; // Set variable value
        $billingCountry = 'US'; // Set variable value
        $address = $this->addressFactory->create(); // Set variable value
        $address->setCustomerId($id)
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId($billingCountry)
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($billingPhone)
            ->setStreet($streetArr)
            ->setIsDefaultBilling('1');
        try {
            $address->save();
        } catch (Exception $e) {
        }
        return true;
    }
}