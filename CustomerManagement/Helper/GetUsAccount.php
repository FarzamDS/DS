/**
 * GetUsAccount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory;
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
use Magento\Directory\Model\CountryFactory;
use Magento\Directory\Model\Region;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\App\ResourceConnection;

    /**
     * GetUsAccount class
     *
     * @extends AbstractHelper
     */
class GetUsAccount extends AbstractHelper
{
    const ERP_SANDBOX_URL = 'erpconnector/configerp/sandboxurl';
    const ERP_SANDBOX_USERNAME = 'erpconnector/configerp/sandboxusername';
    const ERP_SANDBOX_PASSWORD = 'erpconnector/configerp/sandboxpassword';
    const ERP_REQUEST_PAGE = 'customer_integration/update_customer/request_page';
    const ERP_REQUEST_PAGE_SIZE = 'customer_integration/update_customer/request_page_size';
    const START_DATE = 'customer_integration/customer_cron/startdate';
    const END_DATE = 'customer_integration/customer_cron/enddate';
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    private $logger;
    private $service;
    protected $date;
    protected $resourceConnection;
    
        /**
         * __construct method
         *
         * @param Context                     $context
         * @param StoreManagerInterface       $storeManager
         * @param TransportBuilder            $transportBuilder
         * @param StateInterface              $inlineTranslation
         * @param ScopeConfigInterface        $scopeConfig
         * @param LoggerInterface             $logger
         * @param CountryFactory              $countryFactory
         * @param CollectionFactory           $customerCollection
         * @param TeamInterfaceFactory        $teamFactory
         * @param CustomerRepositoryInterface $customerRepository
         * @param CompanyRepositoryInterface  $companyRepository
         * @param CompanyManagementInterface  $companyManagement
         * @param Region                      $region
         * @param Service                     $service
         * @param TimezoneInterface           $date
         * @param ResourceConnection          $resourceConnection
         * @return void
         */
public function __construct(
        Context                     $context,
        StoreManagerInterface       $storeManager,
        TransportBuilder            $transportBuilder,
        StateInterface              $inlineTranslation,
        ScopeConfigInterface        $scopeConfig,
        LoggerInterface             $logger,
        CountryFactory              $countryFactory,
        CollectionFactory           $customerCollection,
        TeamInterfaceFactory        $teamFactory,
        CustomerRepositoryInterface $customerRepository,
        CompanyRepositoryInterface  $companyRepository,
        CompanyManagementInterface  $companyManagement,
        Region                      $region,
        Service                     $service,
        TimezoneInterface           $date,
        ResourceConnection          $resourceConnection
    )
    {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->logger = $logger;
        $this->countryFactory = $countryFactory;
        $this->getCustomerCollection = $customerCollection;
        $this->region = $region;
        $this->teamFactory = $teamFactory;
        $this->customerRepository = $customerRepository;
        $this->service = $service;
        $this->companyRepository = $companyRepository;
        $this->companyManagement = $companyManagement;
        $this->date = $date;
        $this->resourceConnection = $resourceConnection;
        parent::__construct($context);
    }
    
        /**
         * getCompanyMasterDetails method
         *
         * @param $cid
         * @return void
         */
public function getCompanyMasterDetails($cid)
    {
        $customerData = $this->customerRepository->getById($cid); // Set variable value
        if ($customerData) { // Check condition
            return $customerData;
        } else {
            return false;
        }
    }
    
        /**
         * getMagentoCompanyAdmin method
         *
         * @param $customerId
         * @return void
         */
public function getMagentoCompanyAdmin($customerId)
    {
        return $this->getCompanyMasterDetails($customerId);
    }
    
        /**
         * getAccountResponse method
         *
         * @param $page
         * @return void
         */
public function getAccountResponse($page)
    {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/AccountResposnse.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $requestBody = $this->accountRequestData($page); // Set variable value
        $logger->info($requestBody);
        $shimsResponse = $this->service->getService('getAccount')->call($requestBody); // Set variable value
        $logger->info($shimsResponse);
        $dummyData = $this->getDummyResponse(); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * getUpdatedCustomerRecordsFromShimsErp method
         *
         * @param $page
         * @return void
         */
public function getUpdatedCustomerRecordsFromShimsErp($page)
    {
        return $this->getAccountResponse($page);
    }
    
        /**
         * accountRequestData method
         *
         * @param $page
         * @return void
         */
public function accountRequestData($page)
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        $requestBody = []; // Set variable value
        $erpRequestPage = $page; // Set variable value
        $erpRequestPageSize = $this->scopeConfig->getValue(self::ERP_REQUEST_PAGE_SIZE, $storeScope); // Set variable value
        $endDate = $this->date->date()->format('m/d/y'); // Set variable value
        $startDate = date('m/d/y', strtotime("-1 days")); // Set variable value
        $requestBody['startdate'] = $startDate;
        $requestBody['enddate'] = $endDate;
        $requestBody['page'] = $erpRequestPage;
        $requestBody['pagesize'] = $erpRequestPageSize;
        return $requestBody;
    }
    
        /**
         * getPageSize method
         * @return void
         */
public function getPageSize()
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        return $this->scopeConfig->getValue(self::ERP_REQUEST_PAGE_SIZE, $storeScope);
    }
    
        /**
         * getCustomerId method
         *
         * @param $erpNumber
         * @return void
         */
public function getCustomerId($erpNumber)
    {
        $customerCollection = $this->getCustomerCollection->create()
            ->addAttributeToSelect("*")
            ->load(); // Set variable value
        foreach ($customerCollection as $customer) { // Iterate through items
            if ($customer->getData('customer_erp_number') == $erpNumber) {
                return $customer->getId();
            }
        }
        return 0;
    }
    
        /**
         * getMagentoCompanyAdminIdByShimsId method
         *
         * @param $erpNumber
         * @return void
         */
public function getMagentoCompanyAdminIdByShimsId($erpNumber)
    {
        if (empty($erpNumber)) {
            return null;
        }
        $erpNumber = trim($erpNumber); // Set variable value
        if (empty($erpNumber)) {
            return null;
        }
        $customerCollection = $this->getCustomerCollection->create()
            ->addAttributeToSelect("customer_erp_number")
            ->addAttributeToFilter("customer_erp_number", [
                "eq" => $erpNumber
            ])
            ->load(); // Set variable value
        if (!empty($customerCollection)) {
            foreach ($customerCollection as $customer) { // Iterate through items
                $company = $this->getCompanyFromCustomer($customer); // Set variable value
                if (
                    !empty($company) &&
                    $this->isCustomerAdminOfCompany($customer, $company)
                ) {
                    return $customer->getId();
                }
            }
        }
        return null;
    }
    
        /**
         * isCompanyEmailMatchingShimsCompanyAccountEmail method
         *
         * @param $company
         * @param $shimsCompany
         * @return void
         */
public function isCompanyEmailMatchingShimsCompanyAccountEmail($company, $shimsCompany)
    {
        if (!isset($shimsCompany["account_email"]) || empty($shimsCompany["account_email"])) {
            return false;
        }
        $shimsAccountEmail = trim($shimsCompany["account_email"]); // Set variable value
        return $company->getCompanyEmail() == $shimsAccountEmail;
    }
    
        /**
         * isCustomerAdminOfCompany method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function isCustomerAdminOfCompany($customer, $company)
    {
        return $customer->getId() == $company->getSuperUserId();
    }
    
        /**
         * getCompanyFromCustomer method
         *
         * @param $customer
         * @return void
         */
public function getCompanyFromCustomer($customer)
    {
        $company = null; // Set variable value
        try {
            $company = $this->companyManagement->getByCustomerId($customer->getId()); // Set variable value
        } catch (\Exception $e) {
            $company = null; // Set variable value
        }
        return $company;
    }
    
        /**
         * getSubaccountId method
         *
         * @param $erpNumber
         * @return void
         */
public function getSubaccountId($erpNumber)
    {
        $subaccountCollection = $this->teamFactory->create()->getCollection()
            ->addFieldToFilter('customer_erp_number', $erpNumber); // Set variable value
        foreach ($subaccountCollection as $subaccount) { // Iterate through items
            if ($subaccount->getData('customer_erp_number') == $erpNumber) {
                return $subaccount->getId();
            }
        }
        return 0;
    }
    
        /**
         * getCustomerIdByEmail method
         *
         * @param $email
         * @return void
         */
public function getCustomerIdByEmail($email)
    {
        $email = (string)$email; // Set variable value
        $connection = $this->resourceConnection->getConnection(); // Set variable value
        $customerTable = $connection->getTableName('customer_entity'); // Set variable value
        if ($email != '') { // Check condition
            $getCustomerSql = $connection->select()->from($customerTable)->where('email =?', $email); // Set variable value
            $result = $connection->fetchRow($getCustomerSql); // Set variable value
            if (!empty($result) && array_key_exists('entity_id', $result)) {
                return $result['entity_id'];
            }
        }
        return false;
    }
    
        /**
         * getMagentoCompanyAdminIdByShimsAccountEmail method
         *
         * @param $email
         * @param $shimsCompany
         * @return void
         */
public function getMagentoCompanyAdminIdByShimsAccountEmail($email, $shimsCompany)
    {
        if (empty($email)) {
            return null;
        }
        $email = trim($email); // Set variable value
        if (empty($email)) {
            return null;
        }
        $customerCollection = $this->getCustomerCollection->create()
            ->addFieldToFilter("email", [
                "eq" => $email
            ])
            ->load(); // Set variable value
        if ($customerCollection->getSize()) {
            $customer = $customerCollection->getFirstItem(); // Set variable value
            $company = $this->getCompanyFromCustomer($customer); // Set variable value
            if (
                !empty($company) &&
                $this->isCustomerAdminOfCompany($customer, $company)
            ) {
                return $customer->getId();
            }
        }
        return null;
    }
    
        /**
         * getMagentoCompanyAdminIdByShimsCompanyId method
         *
         * @param $shimsCompanyId
         * @param $shimsCompany
         * @return void
         */
public function getMagentoCompanyAdminIdByShimsCompanyId($shimsCompanyId, $shimsCompany)
    {
        $company = $this->getMagentoCompanyByCompanyId($shimsCompanyId); // Set variable value
        if (!empty($company)) {
            $companyAdminId = $company->getSuperUserId(); // Set variable value
            return $companyAdminId;
        }
        return null;
    }
    
        /**
         * getMagentoCompanyByCompanyId method
         *
         * @param $companyId
         * @return void
         */
public function getMagentoCompanyByCompanyId($companyId)
    {
        $company = null; // Set variable value
        try {
            $company = $this->companyRepository->get($companyId); // Set variable value
        } catch (\Exception $e) {
            $company = null; // Set variable value
        }
        return $company;
    }
    
        /**
         * getMagentoCompanyAdminIdByShimsCustomerId method
         *
         * @param $shimsCustomerId
         * @param $shimsCompany
         * @return void
         */
public function getMagentoCompanyAdminIdByShimsCustomerId($shimsCustomerId, $shimsCompany)
    {
        if (empty($shimsCustomerId)) {
            return null;
        }
        $customerCollection = $this->getCustomerCollection->create()
            ->addFieldToFilter("entity_id", [
                "eq" => $shimsCustomerId
            ])
            ->load(); // Set variable value
        if ($customerCollection->getSize()) {
            $customer = $customerCollection->getFirstItem(); // Set variable value
            $company = $this->getCompanyFromCustomer($customer); // Set variable value
            if (
                !empty($company) &&
                $this->isCustomerAdminOfCompany($customer, $company)
            ) {
                return $customer->getId();
            }
        }
        return null;
    }
    
        /**
         * getSubaccountIdByEmail method
         *
         * @param $email
         * @return void
         */
public function getSubaccountIdByEmail($email)
    {
        $subaccountCollection = $this->teamFactory->create()->getCollection()->addFieldToFilter('email', $email); // Set variable value
        foreach ($subaccountCollection as $subaccount) { // Iterate through items
            if ($subaccount->getData('email') == $email) {
                return $subaccount->getId();
            }
        }
        return 0;
    }
    
        /**
         * getMasterId method
         *
         * @param $subaccountId
         * @return void
         */
public function getMasterId($subaccountId)
    {
        $teamData = $this->teamRepository->get($teamId); // Set variable value
        $customerCollection = $this->getCustomerCollection->create()
            ->addAttributeToSelect("*")
            ->load(); // Set variable value
        foreach ($customerCollection as $customer) { // Iterate through items
            if ($customer->getData('customer_erp_number') == $masterErp) {
                return $customer->getId();
            }
        }
        return 0;
    }
    
        /**
         * getSubaccountByErp method
         *
         * @param $id
         * @return void
         */
public function getSubaccountByErp($id)
    {
        $subaccountCollection = $this->teamFactory->create()->getCollection()->addFieldToFilter('customer_erp_number', $id); // Set variable value
        foreach ($subaccountCollection as $subaccount) { // Iterate through items
            if ($subaccount->getData('customer_erp_number') == $id) {
                return $subaccount->getId();
            }
        }
        return 0;
    }
    
        /**
         * getMagentoTeamsByShimsId method
         *
         * @param $shimsId
         * @return void
         */
public function getMagentoTeamsByShimsId($shimsId)
    {
        return $this->getMagentoTeamsByFieldAndValue("customer_erp_number", $shimsId);
    }
    
        /**
         * getMagentoTeamsByShimsEmail method
         *
         * @param $email
         * @return void
         */
public function getMagentoTeamsByShimsEmail($email)
    {
        if (empty($email)) {
            return null;
        }
        $email = trim($email); // Set variable value
        if (empty($email)) {
            return null;
        }
        return $this->getMagentoTeamsByFieldAndValue("email", $email);
    }
    
        /**
         * getMagentoTeamsByShimsMagentoId method
         *
         * @param $shimsMagentoId
         * @return void
         */
public function getMagentoTeamsByShimsMagentoId($shimsMagentoId)
    {
        return $this->getMagentoTeamsByFieldAndValue("team_id", $shimsMagentoId);
    }
    
        /**
         * getMagentoTeamsByShimsMagentoCustomerId method
         *
         * @param $shimsMagentoCustomerId
         * @return void
         */
public function getMagentoTeamsByShimsMagentoCustomerId($shimsMagentoCustomerId)
    {
        return $this->getMagentoTeamsByFieldAndValue("team_id", $shimsMagentoCustomerId);
    }
    
        /**
         * getMagentoTeamsByFieldAndValue method
         *
         * @param $field
         * @param $value
         * @return void
         */
public function getMagentoTeamsByFieldAndValue($field, $value)
    {
        $subaccountCollection = $this->teamFactory->create()->getCollection()->addFieldToFilter($field, $value); // Set variable value
        return $subaccountCollection->load();
    }
    
        /**
         * getMasterIdByErp method
         *
         * @param $masterErp
         * @return void
         */
public function getMasterIdByErp($masterErp)
    {
        $customerCollection = $this->getCustomerCollection->create()
            ->addAttributeToSelect("*")
            ->load(); // Set variable value
        foreach ($customerCollection as $customer) { // Iterate through items
            if ($customer->getData('customer_erp_number') == $masterErp) {
                return $customer->getId();
            }
        }
        return 0;
    }
    
        /**
         * getMagentoAdminAccountIdByParentShimsId method
         *
         * @param $parentShimsId
         * @return void
         */
public function getMagentoAdminAccountIdByParentShimsId($parentShimsId)
    {
        return $this->getMasterIdByErp($parentShimsId);
    }
    
        /**
         * getCompanyId method
         *
         * @param $masterId
         * @return void
         */
public function getCompanyId($masterId)
    {
        $company = $this->companyManagement->getByCustomerId($masterId); // Set variable value
        if ($company) { // Check condition
            return $company->getId();
        }
        return 0;
    }
    
        /**
         * getCompanyIdByAdminId method
         *
         * @param $adminMagentoId
         * @return void
         */
public function getCompanyIdByAdminId($adminMagentoId)
    {
        return $this->getCompanyId($adminMagentoId);
    }
    
        /**
         * checkSubaccountEmail method
         *
         * @param $email
         * @return void
         */
public function checkSubaccountEmail($email)
    {
        $collection = $this->teamFactory->create()->getCollection()->addFieldToFilter('customer_erp_number', $email); // Set variable value
        foreach ($collection as $data) { // Iterate through items
            $dataId = $data->getId(); // Set variable value
            if (isset($dataId)) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * isSubAccountExistsWithShimsId method
         *
         * @param $shimsId
         * @return void
         */
public function isSubAccountExistsWithShimsId($shimsId)
    {
        return $this->checkSubaccountEmail($shimsId);
    }
    
        /**
         * getDummyResponse method
         * @return void
         */
public function getDummyResponse()
    {
        $dummy = array(
            'customers' =>
                array(
                    0 =>
                        array(
                            'firstname' => 'PAUL',
                            'lastname' => 'LAMORTICELLA',
                            'account_number' => '7409-0006',
                            'account_name' => 'DREAM DESIGNS & MORE INC',
                            'account_addr1' => '255 GREAT ARROW AVENUE',
                            'account_addr2' => ' ',
                            'account_city' => 'BUFFALO',
                            'account_state' => 'NY',
                            'account_zip' => '14207-3027',
                            'billaccount_name' => 'DREAM DESIGNS & MORE INC',
                            'billaccount_addr1' => '255 GREAT ARROW AVENUE',
                            'billaccount_addr2' => ' ',
                            'billaccount_city' => 'BUFFALO',
                            'billaccount_state' => 'NY',
                            'billaccount_zip' => '14207-3027',
                            'is_parent' => 'false',
                            'parent_account_number' => '7409',
                            'magento_customer_id' => '',
                            'account_email' => 'paul@LAMORTICELLA.com',
                            'is_tax_exempt' => 'true',
                            'payment_terms' => 'credit',
                            'shop_truck_shipping_cost' => '25.00',
                            'shop_truck_available' => 'true',
                            'created_date' => '10/31/13',
                            'updated_date' => '02/10/20',
                            'default_branchcode' => '5',
                        ),
                    1 =>
                        array(
                            'firstname' => 'TEST',
                            'lastname' => 'SUBACCOUNT',
                            'account_number' => '7409-0007',
                            'account_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'account_addr1' => '165 HIGH STREET',
                            'account_addr2' => ' ',
                            'account_city' => 'VICTOR',
                            'account_state' => 'NY',
                            'account_zip' => '14564',
                            'billaccount_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'billaccount_addr1' => '165 HIGH STREET',
                            'billaccount_addr2' => ' ',
                            'billaccount_city' => 'VICTOR',
                            'billaccount_state' => 'NY',
                            'billaccount_zip' => '14564',
                            'is_parent' => 'false',
                            'parent_account_number' => '7409',
                            'magento_customer_id' => '',
                            'account_email' => 'test.Subaccount@gmail.com',
                            'is_tax_exempt' => 'true',
                            'payment_terms' => 'credit',
                            'shop_truck_shipping_cost' => '45.00',
                            'shop_truck_available' => 'true',
                            'created_date' => '10/31/13',
                            'updated_date' => '02/10/20',
                            'default_branchcode' => '1',
                        ),
                    2 =>
                        array(
                            'firstname' => 'TEST',
                            'lastname' => 'MASTER ACCOUNT 2',
                            'account_number' => '6666',
                            'account_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'account_addr1' => '165 HIGH STREET',
                            'account_addr2' => ' ',
                            'account_city' => 'VICTOR',
                            'account_state' => 'NY',
                            'account_zip' => '14564',
                            'billaccount_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'billaccount_addr1' => '165 HIGH STREET',
                            'billaccount_addr2' => ' ',
                            'billaccount_city' => 'VICTOR',
                            'billaccount_state' => 'NY',
                            'billaccount_zip' => '14564',
                            'is_parent' => 'true',
                            'parent_account_number' => '',
                            'magento_customer_id' => '',
                            'account_email' => 'test@master.com',
                            'is_tax_exempt' => 'false',
                            'payment_terms' => 'credit',
                            'shop_truck_shipping_cost' => '35.00',
                            'shop_truck_available' => 'true',
                            'created_date' => '10/31/13',
                            'updated_date' => '02/10/20',
                            'default_branchcode' => '1',
                        ),
                    3 =>
                        array(
                            'firstname' => 'TEST',
                            'lastname' => 'SUBACCOUNT 2',
                            'account_number' => '7409-0011',
                            'account_name' => 'ASDF',
                            'account_addr1' => '165 HIGH STREET',
                            'account_addr2' => ' ',
                            'account_city' => 'VICTOR',
                            'account_state' => 'NY',
                            'account_zip' => '14564',
                            'billaccount_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'billaccount_addr1' => '165 HIGH STREET',
                            'billaccount_addr2' => ' ',
                            'billaccount_city' => 'VICTOR',
                            'billaccount_state' => 'NY',
                            'billaccount_zip' => '14564',
                            'is_parent' => 'false',
                            'parent_account_number' => '7409',
                            'magento_customer_id' => '',
                            'account_email' => 'test@master.com',
                            'is_tax_exempt' => 'false',
                            'payment_terms' => 'credit',
                            'shop_truck_shipping_cost' => '35.00',
                            'shop_truck_available' => 'true',
                            'created_date' => '10/31/13',
                            'updated_date' => '02/10/20',
                            'default_branchcode' => '1',
                        ),
                    4 =>
                        array(
                            'firstname' => 'TEST',
                            'lastname' => 'SUBACCOUNT 3',
                            'account_number' => '7409-0012',
                            'account_name' => 'ASDF',
                            'account_addr1' => '165 HIGH STREET',
                            'account_addr2' => ' ',
                            'account_city' => 'VICTOR',
                            'account_state' => 'NY',
                            'account_zip' => '14564',
                            'billaccount_name' => 'DEPOSIT-KIM JOSEPH-VOSS',
                            'billaccount_addr1' => '165 HIGH STREET',
                            'billaccount_addr2' => ' ',
                            'billaccount_city' => 'VICTOR',
                            'billaccount_state' => 'NY',
                            'billaccount_zip' => '14564',
                            'is_parent' => 'false',
                            'parent_account_number' => '7409',
                            'magento_customer_id' => '',
                            'account_email' => 'test+2@master.com',
                            'is_tax_exempt' => 'false',
                            'payment_terms' => 'credit',
                            'shop_truck_shipping_cost' => '15.00',
                            'shop_truck_available' => 'true',
                            'created_date' => '10/31/13',
                            'updated_date' => '02/10/20',
                            'default_branchcode' => '1',
                        )
                )
        ); // Set variable value
        $dummyCustomer = $dummy['customers']; // Set variable value
        return $dummy;
    }
}
