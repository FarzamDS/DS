/**
 * UpdateCustomer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model;
use DS\CustomerManagement\Helper\GetUsAccount as ShimsErpSyncHelper;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Directory\Model\RegionFactory;
use Magento\Customer\Model\AddressFactory;
use Magento\Company\Api\Data\CompanyInterfaceFactory;
use Magento\Company\Api\CompanyRepositoryInterface;
use DS\CustomerManagement\Helper\AccountApprovedEmail;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Company\Api\Data\CompanyInterface;
use DS\CustomerManagement\Helper\AutoHealCustomer;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Company\Api\CompanyHierarchyInterface;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory as CustomerCollectionFactory;
use DS\CustomerManagement\Helper\SalesRepHelper;
use Magento\Company\Api\Data\HierarchyInterface;
use DS\CustomerManagement\Helper\AutoHealHelperLib;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;

    /**
     * UpdateCustomer class
     */
class UpdateCustomer
{
    const LOG_FILE_NAME = "updateCustomerCron.log";
    protected $shimsErpSyncHelper;
    protected $customerFactory;
    protected $timezoneInterface;
    protected $customerRepository;
    protected $regionFactory;
    protected $addressFactory;
    protected $companyDataFactory;
    protected $companyRepository;
    protected $accountApproved;
    protected $objectHelper;
    protected $autoHealCustomerHelper;
    protected $teamRepository;
    protected $teamFactory;
    protected $companyHierarchy;
    protected $customerCollectionFactory;
    protected $salesRepHelper;
    protected $autoHealHelperLib;
    protected $addressRepository;
    protected $addressDataFactory;
    
        /**
         * __construct method
         *
         * @param ShimsErpSyncHelper          $shimsErpSyncHelper
         * @param CustomerFactory             $customerFactory
         * @param TimezoneInterface           $timezoneInterface
         * @param CustomerRepositoryInterface $customerRepository
         * @param RegionFactory               $regionFactory
         * @param AddressFactory              $addressFactory
         * @param CompanyInterfaceFactory     $companyDataFactory
         * @param CompanyRepositoryInterface  $companyRepository
         * @param AccountApprovedEmail        $accountApproved
         * @param DataObjectHelper            $objectHelper
         * @param AutoHealCustomer            $autoHealCustomerHelper
         * @param TeamRepositoryInterface     $teamRepository
         * @param TeamInterfaceFactory        $teamFactory
         * @param CompanyHierarchyInterface   $companyHierarchy
         * @param CustomerCollectionFactory   $customerCollectionFactory
         * @param SalesRepHelper              $salesRepHelper
         * @param AutoHealHelperLib           $autoHealHelperLib
         * @param AddressRepositoryInterface  $addressRepository
         * @param AddressInterfaceFactory     $addressDataFactory
         * @return void
         */
public function __construct(
        ShimsErpSyncHelper          $shimsErpSyncHelper,
        CustomerFactory             $customerFactory,
        TimezoneInterface           $timezoneInterface,
        CustomerRepositoryInterface $customerRepository,
        RegionFactory               $regionFactory,
        AddressFactory              $addressFactory,
        CompanyInterfaceFactory     $companyDataFactory,
        CompanyRepositoryInterface  $companyRepository,
        AccountApprovedEmail        $accountApproved,
        DataObjectHelper            $objectHelper,
        AutoHealCustomer            $autoHealCustomerHelper,
        TeamRepositoryInterface     $teamRepository,
        TeamInterfaceFactory        $teamFactory,
        CompanyHierarchyInterface   $companyHierarchy,
        CustomerCollectionFactory   $customerCollectionFactory,
        SalesRepHelper              $salesRepHelper,
        AutoHealHelperLib           $autoHealHelperLib,
        AddressRepositoryInterface  $addressRepository,
        AddressInterfaceFactory     $addressDataFactory
    )
    {
        $this->shimsErpSyncHelper = $shimsErpSyncHelper;
        $this->customerFactory = $customerFactory;
        $this->timezoneInterface = $timezoneInterface;
        $this->customerRepository = $customerRepository;
        $this->regionFactory = $regionFactory;
        $this->addressFactory = $addressFactory;
        $this->companyDataFactory = $companyDataFactory;
        $this->companyRepository = $companyRepository;
        $this->accountApproved = $accountApproved;
        $this->objectHelper = $objectHelper;
        $this->autoHealCustomerHelper = $autoHealCustomerHelper;
        $this->teamRepository = $teamRepository;
        $this->teamFactory = $teamFactory;
        $this->companyHierarchy = $companyHierarchy;
        $this->customerCollectionFactory = $customerCollectionFactory;
        $this->salesRepHelper = $salesRepHelper;
        $this->autoHealHelperLib = $autoHealHelperLib;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
    }
    
        /**
         * run method
         *
         * @param $shimsCompanies = []
         * @return void
         */
public function run($shimsCompanies = [])
    {
        $currentPage = 1; // Set variable value
        if (empty($shimsCompanies)) {
            $shimsCompanies = $this->getUpdatedCustomersFromShimsErp($currentPage); // Set variable value
        }
        while (!empty($shimsCompanies)) {
            $res = $this->processShimsCompanies($shimsCompanies); // Set variable value
            if (!$res) { // Check condition
                break;
            }
            $currentPage++;
            $shimsCompanies = $this->getUpdatedCustomersFromShimsErp($currentPage); // Set variable value
        }
    }
    
        /**
         * processShimsCompanies method
         *
         * @param $shimsCompanies
         * @return void
         */
public function processShimsCompanies($shimsCompanies)
    {
        if (isset($shimsCompanies["customers"]) && !empty($shimsCompanies["customers"])) {
            foreach ($shimsCompanies["customers"] as $shimsCompany) { // Iterate through items
                try {
                    if ($this->isCompanyUserTypeAdmin($shimsCompany)) {
                        $this->processAdminAccount($shimsCompany);
                    } else {
                        $this->processTeam($shimsCompany);
                    }
                } catch (\Exception $e) {
                    $this->addLog("Unable to process shims sync account: " . print_r($shimsCompany, true) . " " . $e->getMessage());
                }
            }
        } else {
            return false;
        }
        if (isset($shimsCompanies["hasMoreResults"]) && $shimsCompanies["hasMoreResults"] === false) {
            return false;
        }
        return true;
    }
    
        /**
         * processTeam method
         *
         * @param $shimsCompany
         * @return void
         */
public function processTeam($shimsCompany)
    {
        $teams = null; // Set variable value
        if (isset($shimsCompany['account_number']) && !empty($shimsCompany['account_number'])) {
            $teams = $this->getMagentoTeamIdsByShimsId($shimsCompany['account_number']); // Set variable value
        }
        if (!$teams && isset($shimsCompany['account_email']) && !empty($shimsCompany['account_email'])) {
            $teams = $this->shimsErpSyncHelper->getMagentoTeamsByShimsEmail($shimsCompany['account_email']); // Set variable value
        }
        if (!$teams && isset($shimsCompany['magento_id']) && !empty($shimsCompany['magento_id'])) {
            $teams = $this->shimsErpSyncHelper->getMagentoTeamsByShimsMagentoId($shimsCompany['magento_id']); // Set variable value
        }
        if (!$teams && isset($shimsCompany['magento_customer_id']) && !empty($shimsCompany['magento_customer_id'])) {
            $teams = $this->shimsErpSyncHelper->getMagentoTeamsByShimsMagentoCustomerId($shimsCompany['magento_customer_id']); // Set variable value
        }
        if (!empty($teams)) {
            foreach ($teams as $team) { // Iterate through items
                $teamId = $team->getId(); // Set variable value
                if ($teamId) { // Check condition
                    $this->updateTeam($teamId, $shimsCompany);
                }
            }
        }
    }
    
        /**
         * getMagentoTeamIdsByShimsId method
         *
         * @param $shimsId
         * @return void
         */
public function getMagentoTeamIdsByShimsId($shimsId)
    {
        return $this->shimsErpSyncHelper->getMagentoTeamsByShimsId($shimsId);
    }
    
        /**
         * getMagentoAdminAccountIdByParentShimsId method
         *
         * @param $parentShimsId
         * @return void
         */
public function getMagentoAdminAccountIdByParentShimsId($parentShimsId)
    {
        return $this->shimsErpSyncHelper->getMagentoAdminAccountIdByParentShimsId($parentShimsId);
    }
    
        /**
         * createSubaccount method
         *
         * @param $adminMagentoId
         * @param $shimsCompany
         * @return void
         */
public function createSubaccount($adminMagentoId, $shimsCompany)
    {
        if (!$this->isSubAccountExistsWithShimsId($shimsCompany["account_number"])) {
            $formData = [
                "name" => $shimsCompany["firstname"] . " " . $shimsCompany["lastname"]
            ]; // Set variable value
            $companyId = $this->getCompanyIdByAdminId($adminMagentoId); // Set variable value
            if ($companyId != 0) { // Check condition
                $subaccount = $this->teamFactory->create(); // Set variable value
                $this->objectHelper->populateWithArray(
                    $subaccount,
                    $formData,
                    \Magento\Company\Api\Data\TeamInterface::class
                );
                try {
                    $this->teamRepository->create($subaccount, $companyId);
                    $this->sendSubAccountCreateEmailtoAdmin($adminMagentoId, $shimsCompany);
                    $this->updateTeam($subaccount->getId(), $shimsCompany);
                } catch (Exception $e) {
                }
            }
        }
    }
    
        /**
         * sendSubAccountCreateEmailtoAdmin method
         *
         * @param $magentoAdminCustomerId
         * @param $shimsCompany
         * @return void
         */
public function sendSubAccountCreateEmailtoAdmin($magentoAdminCustomerId, $shimsCompany)
    {
        $adminAccount = $this->shimsErpSyncHelper->getMagentoCompanyAdmin($magentoAdminCustomerId); // Set variable value
        $approvedEmailData = []; // Set variable value
        $approvedEmailData["general"] = [
            "company_name" => $adminAccount->getFirstName() . ' ' . $adminAccount->getLastName(),
            "company_email" => $adminAccount->getEmail()
        ];
        $this->accountApproved->sendSubaccountApprovedEMail($approvedEmailData, $shimsCompany);
    }
    
        /**
         * isSubAccountExistsWithShimsId method
         *
         * @param $shimsId
         * @return void
         */
public function isSubAccountExistsWithShimsId($shimsId)
    {
        return $this->shimsErpSyncHelper->isSubAccountExistsWithShimsId($shimsId);
    }
    
        /**
         * getCompanyIdByAdminId method
         *
         * @param $adminMagentoId
         * @return void
         */
public function getCompanyIdByAdminId($adminMagentoId)
    {
        return $this->shimsErpSyncHelper->getCompanyIdByAdminId($adminMagentoId);
    }
    
        /**
         * updateTeam method
         *
         * @param $teamId
         * @param $shimsCompany
         * @return void
         */
public function updateTeam($teamId, $shimsCompany)
    {
        $teamData = $this->teamRepository->get($teamId); // Set variable value
        $adminMagentoId = $this->shimsErpSyncHelper->getMagentoCompanyAdminIdByShimsId($shimsCompany['parent_account_number']); // Set variable value
        $regionId = $this->getRegionId($shimsCompany['account_state']); // Set variable value
        if (empty($teamData->getName())) {
            $teamData->setName($shimsCompany['firstname'] . " " . $shimsCompany['lastname']);
        }
        if (empty($teamData->getStreet())) {
            $teamData->setStreet($shimsCompany['account_addr1']);
        }
        if (empty($teamData->getCity())) {
            $teamData->setCity($shimsCompany['account_city']);
        }
        if (empty($teamData->getCountryId())) {
            $teamData->setCountryId('US');
        }
        if (empty($teamData->getDefaultBranchCode())) {
            $teamData->setDefaultBranchcode($shimsCompany['default_branchcode']);
        }
        if (empty($teamData->getPaymentTerms())) {
            $paymentTerms = $this->autoHealHelperLib->getPaymentTermsFromShimsCompanyCreditTerms($shimsCompany['payment_terms']); // Set variable value
            $teamData->setPaymentTerms($paymentTerms);
        }
        if (empty($teamData->getParentErpNumber())) {
            $teamData->setParentErpNumber($shimsCompany['parent_account_number']);
        }
        if (empty($teamData->getUpdatedDate())) {
            $teamData->setUpdatedDate($shimsCompany['updated_date']);
        }
        if (empty($teamData->getRegionId())) {
            $teamData->setRegionId($regionId);
        }
        if (empty($teamData->getPostcode())) {
            $teamData->setPostcode($shimsCompany['account_zip']);
        }
        if (empty($teamData->getCustomerErpNumber())) {
            $teamData->setCustomerErpNumber($shimsCompany['account_number']);
        }
        if (empty($teamData->getStatus())) {
            $teamData->setStatus(AutoHealHelperLib::TEAM_STATUS_ACTIVE);
        }
        if ($shimsCompany['account_email'] != "") { // Check condition
            $teamData->setEmail($shimsCompany['account_email']);
        }
        if ($shimsCompany['is_tax_exempt'] == "true") { // Check condition
            $teamData->setIsTaxExempt(AutoHealHelperLib::TAX_EXEMPT_YES);
        } else {
            $teamData->setIsTaxExempt(AutoHealHelperLib::TAX_EXEMPT_NO);
        }
        if ($shimsCompany['shop_truck_available'] == true) { // Check condition
            $teamData->setVpTruckAvailable(AutoHealHelperLib::TRUCK_SHIPPING_YES);
        } else {
            $teamData->setVpTruckAvailable(AutoHealHelperLib::TRUCK_SHIPPING_NO);
        }
        if ($adminMagentoId != 0) { // Check condition
            $teamData->setData('master_account', $adminMagentoId);
        }
        $teamData->setData('shop_truck_shipping_cost', AutoHealHelperLib::DEFAULT_TRUCK_SHIPPING_COST);
        return $this->teamRepository->save($teamData);
    }
    
        /**
         * getUpdatedCustomersFromShimsErp method
         *
         * @param $currentPage = 1
         * @return void
         */
public function getUpdatedCustomersFromShimsErp($currentPage = 1)
    {
        return $this->shimsErpSyncHelper->getUpdatedCustomerRecordsFromShimsErp($currentPage); // Set variable value
    }
    
        /**
         * isCompanyUserTypeAdmin method
         *
         * @param $shimsCompany
         * @return void
         */
public function isCompanyUserTypeAdmin($shimsCompany)
    {
        return $shimsCompany["is_parent"] == "true" ? true : false;
    }
    
        /**
         * getMagentoCustomerAccountFromId method
         *
         * @param $magentoCustomerId
         * @return void
         */
public function getMagentoCustomerAccountFromId($magentoCustomerId)
    {
        try {
            return $this->customerFactory->create()->load($magentoCustomerId);
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * processAdminAccount method
         *
         * @param $shimsCompany
         * @return void
         */
public function processAdminAccount($shimsCompany)
    {
        $customerShimsId = $shimsCompany["account_number"]; // Set variable value
        $customerAccountEmail = $shimsCompany["account_email"]; // Set variable value
        $magentoCustomerId = $this->getMagentoCompanyAdminIdFromShimsCompany($shimsCompany); // Set variable value
        if (!$magentoCustomerId) { // Check condition
            $this->addLog("[shims sync] Error ShimsCompanyAdminUserIdNotFoundError (ShimsId: $customerShimsId, CompanyEmail: $customerAccountEmail) - The company account admin user id was not found in magento.");
            return;
        }
        $magentoCustomerAccount = $this->getMagentoCustomerAccountFromId($magentoCustomerId); // Set variable value
        if (empty($magentoCustomerAccount)) {
            $this->addLog("[shims sync] Error ShimsCompanyAdminUserAccountNotFoundError (ShimsId: $customerShimsId, CompanyEmail: $customerAccountEmail, MagentoCustomerId: $magentoCustomerId) - The company account admin user data was not found in magento.");
            return;
        }
        $shippingAddressId = $magentoCustomerAccount->getDefaultShipping(); // Set variable value
        $billingAddressId = $magentoCustomerAccount->getDefaultBilling(); // Set variable value
        $this->updateAdminAccount($magentoCustomerAccount, $shimsCompany, $shippingAddressId, $billingAddressId);
    }
    
        /**
         * getMagentoCompanyAdminIdFromShimsCompany method
         *
         * @param $shimsCompany
         * @return void
         */
public function getMagentoCompanyAdminIdFromShimsCompany($shimsCompany)
    {
        $magentoCustomerId = null; // Set variable value
        if (isset($shimsCompany["account_number"]) && !empty($shimsCompany["account_number"])) {
            $customerShimsId = $shimsCompany["account_number"]; // Set variable value
            $magentoCustomerId = $this->shimsErpSyncHelper->getMagentoCompanyAdminIdByShimsId($customerShimsId); // Set variable value
        }
        if (!$magentoCustomerId && isset($shimsCompany["account_email"]) && !empty($shimsCompany["account_email"])) {
            $customerAccountEmail = $shimsCompany["account_email"]; // Set variable value
            $magentoCustomerId = $this->shimsErpSyncHelper->getMagentoCompanyAdminIdByShimsAccountEmail($customerAccountEmail, $shimsCompany); // Set variable value
        }
        if (!$magentoCustomerId && isset($shimsCompany["magento_id"]) && !empty($shimsCompany["magento_id"])) {
            $shimsCompanyId = $shimsCompany["magento_id"]; // Set variable value
            $magentoCustomerId = $this->shimsErpSyncHelper->getMagentoCompanyAdminIdByShimsCompanyId($shimsCompanyId, $shimsCompany); // Set variable value
        }
        if (!$magentoCustomerId && isset($shimsCompany["magento_customer_id"]) && !empty($shimsCompany["magento_customer_id"])) {
            $shimsCustomerId = $shimsCompany["magento_customer_id"]; // Set variable value
            $magentoCustomerId = $this->shimsErpSyncHelper->getMagentoCompanyAdminIdByShimsCustomerId($shimsCustomerId, $shimsCompany); // Set variable value
        }
        return $magentoCustomerId;
    }
    
        /**
         * updateAdminAccount method
         *
         * @param $magentoCustomerAccount
         * @param $shimsCompany
         * @param $shippingAddressId
         * @param $billingAddressId
         * @return void
         */
public function updateAdminAccount($magentoCustomerAccount, $shimsCompany, $shippingAddressId, $billingAddressId)
    {
        if (!empty($magentoCustomerAccount)) {
            $magentoCustomerDataObject = $magentoCustomerAccount->getDataModel(); // Set variable value
            $magentoCompany = $this->getCompanyFromCustomerOrShimsEmail($magentoCustomerDataObject, $shimsCompany); // Set variable value
            $isCompanyExists = !empty($magentoCompany) && !empty($magentoCompany->getId()); // Set variable value
            $ismagentoCustomerDataObjectExists = !empty($magentoCustomerDataObject); // Set variable value
            $isCustomerAdminOfCompany = $magentoCompany->getSuperUserId() == $magentoCustomerDataObject->getId(); // Set variable value
            if ($isCompanyExists && $ismagentoCustomerDataObjectExists && $isCustomerAdminOfCompany) { // Check condition
                $isCompanyApprovalPending = $this->isMagentoCompanyPendingApproval($magentoCompany); // Set variable value
                $this->setMagentoCustomerApprovals($magentoCustomerDataObject);
                $this->updateCustomerAttributesFromShimsErp($magentoCustomerDataObject, $shimsCompany);
                $this->setDefaultFields($magentoCustomerDataObject, $shimsCompany);
                $this->customerRepository->save($magentoCustomerDataObject);
                $this->updateAddressInformation($magentoCustomerDataObject, $shimsCompany, $shippingAddressId, $billingAddressId);
                $magentoCustomerId = $magentoCustomerAccount->getId(); // Set variable value
                $magentoCustomerAccount = $this->getUpdatedCustomerAccount($magentoCustomerId); // Set variable value
                if (empty($magentoCustomerAccount)) {
                    $this->addLog("[shims sync] Error ShimsUpdateAdminError (MagentoCustomerId: ($magentoCustomerId)), error: Unable to find updated customer after address save.");
                    return;
                }
                $magentoCustomerDataObject = $magentoCustomerAccount->getDataModel(); // Set variable value
                $this->updateAdminCompanyData($magentoCustomerDataObject, $shimsCompany);
                $this->runAutoHealerCodeForCustomer($magentoCustomerDataObject);
                if ($isCompanyApprovalPending) { // Check condition
                    $this->sendApprovalNotificationToCompany($magentoCompany, $magentoCustomerDataObject);
                }
                $this->updateBuyerAccountsOfCompany($magentoCustomerDataObject, $shimsCompany, $magentoCompany);
            } else {
                $this->addLog("[shims sync] Error ShimsCompanyUserNotAdminOfCompany (MagentoCustomerId: $magentoCustomerAccount->getId() ), error: customer is not admin of the company being updated.");
            }
        }
    }
    
        /**
         * setMagentoCustomerApprovals method
         *
         * @param $magentoCustomerDataObject
         * @return void
         */
public function setMagentoCustomerApprovals($magentoCustomerDataObject)
    {
        if (!empty($magentoCustomerDataObject) && !$this->isCustomerAccountApproved($magentoCustomerDataObject)) {
            $magentoCustomerDataObject->setCustomAttribute("status", AutoHealHelperLib::CUSTOMER_STATUS_ACTIVE);
            $magentoCustomerDataObject->setCustomAttribute("erp_sync_approved_on", $this->autoHealHelperLib->getCurrentDateTime());
        }
    }
    
        /**
         * updateBuyerAccountsOfCompany method
         *
         * @param $adminAccount
         * @param $shimsCompany
         * @param $customerCompany
         * @return void
         */
public function updateBuyerAccountsOfCompany($adminAccount, $shimsCompany, $customerCompany)
    {
        $buyerCustomerIds = $this->getCustomerIdsFromCompanyHirearchy($customerCompany->getId(), $adminAccount); // Set variable value
        $adminErpNumber = $this->getErpNumberAttributeValueFromAccount($adminAccount); // Set variable value
        $adminChildAccountIds = $this->getChildAccountIdsFromAdminErpNumber($adminAccount->getId(), $adminErpNumber); // Set variable value
        if (!empty($adminChildAccountIds)) {
            $buyerCustomerIds = array_merge($buyerCustomerIds, $adminChildAccountIds); // Set variable value
        }
        $allBuyerAccounts = $this->getCustomerAccountsFromCustomerIds($buyerCustomerIds); // Set variable value
        if (!empty($allBuyerAccounts)) {
            foreach ($allBuyerAccounts as $buyer) { // Iterate through items
                $buyerDataModel = $buyer->getDataModel(); // Set variable value
                if (!empty($buyerDataModel)) {
                    $this->runAutoHealerCodeForCustomer($buyerDataModel);
                }
            }
        }
    }
    
        /**
         * getCustomerIdsFromCompanyHirearchy method
         *
         * @param $companyId
         * @param $adminAccount
         * @return void
         */
public function getCustomerIdsFromCompanyHirearchy($companyId, $adminAccount)
    {
        $customerIds = []; // Set variable value
        $hierarchy = $this->companyHierarchy->getCompanyHierarchy($companyId); // Set variable value
        if (!empty($hierarchy)) {
            foreach ($hierarchy as $item) { // Iterate through items
                if ($item->getEntityType() == HierarchyInterface::TYPE_CUSTOMER) {
                    if ($adminAccount->getId() != $item->getEntityId()) {
                        $customerIds[] = $item->getEntityId();
                    }
                }
            }
        }
        return $customerIds;
    }
    
        /**
         * getChildAccountIdsFromAdminErpNumber method
         *
         * @param $adminId
         * @param $adminErpNumber
         * @return void
         */
public function getChildAccountIdsFromAdminErpNumber($adminId, $adminErpNumber)
    {
        $allBuyers = null; // Set variable value
        try{
            $customerCollection = $this->customerCollectionFactory->create(); // Set variable value
            $customerCollection->addFieldToFilter("entity_id", [
                "neq" => $adminId
            ])->addFieldToFilter("customer_erp_number", [
                "eq" => $adminErpNumber
            ]);
            $buyerByCustomerErp = $customerCollection->load()->getColumnValues("entity_id"); // Set variable value
            $customerCollection = $this->customerCollectionFactory->create(); // Set variable value
            $customerCollection->addFieldToFilter("entity_id", [
                "neq" => $adminId
            ])->addFieldToFilter("parent_erp_number", [
                "eq" => $adminErpNumber
            ]);
            $buyerByParentErpNumber = $customerCollection->load()->getColumnValues("entity_id"); // Set variable value
            $allBuyers = array_merge($buyerByCustomerErp, $buyerByParentErpNumber); // Set variable value
            if (!empty($allBuyers)) {
                $allBuyers = array_unique($allBuyers); // Set variable value
            }
        }
        catch (\Exception $e) {
            $allBuyers = null; // Set variable value
        }
        return $allBuyers;
    }
    
        /**
         * getCustomerAccountsFromCustomerIds method
         *
         * @param $buyerCustomerIds
         * @return void
         */
public function getCustomerAccountsFromCustomerIds($buyerCustomerIds)
    {
        $customerCollection = $this->customerCollectionFactory->create(); // Set variable value
        $customerCollection->addAttributeToSelect("*");
        $customerCollection->addFieldToFilter("entity_id", [
            "in" => $buyerCustomerIds
        ]);
        return $customerCollection->load();
    }
    
        /**
         * updateAddressInformation method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $shippingAddressId
         * @param $billingAddressId
         * @return void
         */
public function updateAddressInformation($magentoCustomerDataObject, $shimsCompany, $shippingAddressId, $billingAddressId)
    {
        if ($shippingAddressId != 0) { // Check condition
            $this->updateShippingAddress($magentoCustomerDataObject, $shimsCompany, $shippingAddressId);
        } else {
            $this->createShippingAddress($magentoCustomerDataObject, $shimsCompany, $shippingAddressId);
        }
        if ($billingAddressId != 0) { // Check condition
            $this->updateBillingAddress($magentoCustomerDataObject, $shimsCompany, $billingAddressId);
        } 
        else {
            $this->createBillingAddress($magentoCustomerDataObject, $shimsCompany, $billingAddressId);
        }
    }
    
        /**
         * updateShippingAddress method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $shippingAddressId
         * @return void
         */
public function updateShippingAddress($magentoCustomerDataObject, $shimsCompany, $shippingAddressId)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        $regionId = $this->getRegionId($shimsCompany['account_state']); // Set variable value
        $customerPhone = $shimsCompany['phone']; // Set variable value
        if ($shimsCompany['account_city'] == null) { // Check condition
            $city = AutoHealHelperLib::DEFAULT_ADDRESS_CITY; // Set variable value
        } else {
            $city = $shimsCompany['account_city']; // Set variable value
        }
        if ($shimsCompany['account_zip'] == null) { // Check condition
            $account_zip = AutoHealHelperLib::DEFAULT_ADDRESS_ZIP; // Set variable value
        } else {
            $account_zip = $shimsCompany['account_zip']; // Set variable value
        }
        if ($shimsCompany['account_addr1'] == null) { // Check condition
            $streetArr = AutoHealHelperLib::DEFAULT_ADDRESS_STREET; // Set variable value
        } else {
            $streetArr = $shimsCompany['account_addr1']; // Set variable value
        }
        if ($shimsCompany['firstname']) { // Check condition
            $customerFirstName = $shimsCompany['firstname']; // Set variable value
        } else {
            $customerFirstName = AutoHealHelperLib::DEFAULT_ADDRESS_FIRSTNAME; // Set variable value
        }
        if ($shimsCompany['lastname'] != "") { // Check condition
            $customerLastName = $shimsCompany['lastname']; // Set variable value
        } else {
            $customerLastName = AutoHealHelperLib::DEFAULT_ADDRESS_LASTNAME; // Set variable value
        }
        $shippingAddress = $this->addressFactory->create()->load($shippingAddressId); // Set variable value
        $shippingAddress->setCustomerId($magentoCustomerDataObject->getId())
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId('US')
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($customerPhone)
            ->setStreet($streetArr)
            ->setCustomerErpNumber($shimsCompany['account_number'])
            ->setIsDefaultShipping('1')
            ->setDefaultShipping('1');
        try {
            $shippingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * createShippingAddress method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $shippingAddressId
         * @return void
         */
public function createShippingAddress($magentoCustomerDataObject, $shimsCompany, $shippingAddressId)
    {
        $regionId = $this->getRegionId($shimsCompany['account_state']); // Set variable value
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($shimsCompany['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', AutoHealHelperLib::DEFAULT_ADDRESS_STREET); // Set variable value
        } else {
            $streetArr = explode(',', $shimsCompany['account_addr1']); // Set variable value
        }
        if ($shimsCompany['account_city'] == null) { // Check condition
            $city = AutoHealHelperLib::DEFAULT_ADDRESS_CITY; // Set variable value
        } else {
            $city = $shimsCompany['account_city']; // Set variable value
        }
        if ($shimsCompany['account_zip'] == null) { // Check condition
            $account_zip = AutoHealHelperLib::DEFAULT_ADDRESS_ZIP; // Set variable value
        } else {
            $account_zip = $shimsCompany['account_zip']; // Set variable value
        }
        if ($shimsCompany['firstname']) { // Check condition
            $customerFirstName = $shimsCompany['firstname']; // Set variable value
        } else {
            $customerFirstName = AutoHealHelperLib::DEFAULT_ADDRESS_FIRSTNAME; // Set variable value
        }
        if ($shimsCompany['lastname'] != "") { // Check condition
            $customerLastName = $shimsCompany['lastname']; // Set variable value
        } else {
            $customerLastName = AutoHealHelperLib::DEFAULT_ADDRESS_LASTNAME; // Set variable value
        }
        $customerPhone = $shimsCompany['phone']; // Set variable value
        $shippingAddress = $this->addressFactory->create(); // Set variable value
        $shippingAddress->setCustomerId($magentoCustomerDataObject->getId())
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId('US')
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($customerPhone)
            ->setStreet($streetArr)
            ->setCustomerErpNumber($shimsCompany['account_number'])
            ->setIsDefaultShipping('1')
            ->setDefaultShipping('1');
        try {
            $shippingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * updateBillingAddress method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $billingAddressId
         * @return void
         */
public function updateBillingAddress($magentoCustomerDataObject, $shimsCompany, $billingAddressId)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($shimsCompany['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', AutoHealHelperLib::DEFAULT_ADDRESS_STREET); // Set variable value
        } else {
            $streetArr = explode(',', $shimsCompany['account_addr1']); // Set variable value
        }
        if ($shimsCompany['account_city'] == null) { // Check condition
            $city = AutoHealHelperLib::DEFAULT_ADDRESS_CITY; // Set variable value
        } else {
            $city = $shimsCompany['account_city']; // Set variable value
        }
        if ($shimsCompany['account_zip'] == null) { // Check condition
            $account_zip = AutoHealHelperLib::DEFAULT_ADDRESS_ZIP; // Set variable value
        } else {
            $account_zip = $shimsCompany['account_zip']; // Set variable value
        }
        if ($shimsCompany['firstname']) { // Check condition
            $customerFirstName = $shimsCompany['firstname']; // Set variable value
        } else {
            $customerFirstName = AutoHealHelperLib::DEFAULT_ADDRESS_FIRSTNAME; // Set variable value
        }
        if ($shimsCompany['lastname'] != "") { // Check condition
            $customerLastName = $shimsCompany['lastname']; // Set variable value
        } else {
            $customerLastName = AutoHealHelperLib::DEFAULT_ADDRESS_LASTNAME; // Set variable value
        }
        $regionId = $this->getRegionId($shimsCompany['account_state']); // Set variable value
        $billingPhone = $shimsCompany['phone']; // Set variable value
        $billingCountry = 'US'; // Set variable value
        $billingAddress = $this->addressFactory->create()->load($billingAddressId); // Set variable value
        $billingAddress->setCustomerId($magentoCustomerDataObject->getId())
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId($billingCountry)
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($billingPhone)
            ->setStreet($streetArr)
            ->setCustomerErpNumber($shimsCompany['account_number'])
            ->setIsDefaultBilling('1')
            ->setDefaultBilling('1');
        try {
            $billingAddress->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * createBillingAddress method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $billingAddressId
         * @return void
         */
public function createBillingAddress($magentoCustomerDataObject, $shimsCompany, $billingAddressId)
    {
        $streetArr = ""; // Set variable value
        $city = ""; // Set variable value
        $account_zip = ""; // Set variable value
        $customerFirstName = ""; // Set variable value
        $customerLastName = ""; // Set variable value
        if ($shimsCompany['account_addr1'] == null) { // Check condition
            $streetArr = explode(',', AutoHealHelperLib::DEFAULT_ADDRESS_STREET); // Set variable value
        } else {
            $streetArr = explode(',', $shimsCompany['account_addr1']); // Set variable value
        }
        if ($shimsCompany['account_city'] == null) { // Check condition
            $city = AutoHealHelperLib::DEFAULT_ADDRESS_CITY; // Set variable value
        } else {
            $city = $shimsCompany['account_city']; // Set variable value
        }
        if ($shimsCompany['account_zip'] == null) { // Check condition
            $account_zip = AutoHealHelperLib::DEFAULT_ADDRESS_ZIP; // Set variable value
        } else {
            $account_zip = $shimsCompany['account_zip']; // Set variable value
        }
        if ($shimsCompany['firstname']) { // Check condition
            $customerFirstName = $shimsCompany['firstname']; // Set variable value
        } else {
            $customerFirstName = AutoHealHelperLib::DEFAULT_ADDRESS_FIRSTNAME; // Set variable value
        }
        if ($shimsCompany['lastname'] != "") { // Check condition
            $customerLastName = $shimsCompany['lastname']; // Set variable value
        } else {
            $customerLastName = AutoHealHelperLib::DEFAULT_ADDRESS_LASTNAME; // Set variable value
        }
        $regionId = $this->getRegionId($shimsCompany['account_state']); // Set variable value
        $billingPhone = $shimsCompany['phone']; // Set variable value
        $billingCountry = 'US'; // Set variable value
        $address = $this->addressFactory->create(); // Set variable value
        $address->setCustomerId($magentoCustomerDataObject->getId())
            ->setFirstname($customerFirstName)
            ->setLastname($customerLastName)
            ->setCountryId($billingCountry)
            ->setRegionId($regionId)
            ->setPostcode($account_zip)
            ->setCity($city)
            ->setTelephone($billingPhone)
            ->setStreet($streetArr)
            ->setCustomerErpNumber($shimsCompany['account_number'])
            ->setIsDefaultBilling('1')
            ->setDefaultBilling('1');
        try {
            $address->save();
        } catch (Exception $e) {
        }
        return true;
    }
    
        /**
         * updateCustomerAttributesFromShimsErp method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @return void
         */
public function updateCustomerAttributesFromShimsErp($magentoCustomerDataObject, $shimsCompany)
    {
        if (!empty($magentoCustomerDataObject)) {
            if ($shimsCompany["payment_terms"] == "cashonly") { // Check condition
                $termCode = 0; // Set variable value
            } else if ($shimsCompany["payment_terms"] == "credit") { // Check condition
                $termCode = 1; // Set variable value
            } else {
                $termCode = 2; // Set variable value
            }
            $magentoCustomerDataObject->setCustomAttribute("term_code", $termCode);
            $magentoCustomerDataObject->setCustomAttribute("customer_erp_number", $shimsCompany["account_number"]);
            $magentoCustomerDataObject->setCustomAttribute("erp_record_changed_on", $shimsCompany["updated_date"]);
            $magentoCustomerDataObject->setCustomAttribute("customer_warehouse", $shimsCompany["default_branchcode"]);
            if ($shimsCompany["shop_truck_available"] == true) { // Check condition
                $vpTruckAvailable = 1; // Set variable value
            } else {
                $vpTruckAvailable = 0; // Set variable value
            }
            $magentoCustomerDataObject->setCustomAttribute("customer_truck_shipping_flag", $vpTruckAvailable);
        }
    }
    
        /**
         * setDefaultFields method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @return void
         */
public function setDefaultFields($magentoCustomerDataObject, $shimsCompany)
    {
        if (!empty($magentoCustomerDataObject)) {
            $magentoCustomerDataObject->setCustomAttribute("customer_truck_shipping_cost", 0);
            $magentoCustomerDataObject->setCustomAttribute("erp_sync_updated_on", $this->autoHealHelperLib->getCurrentDateTime());
            $magentoCustomerDataObject->setCustomAttribute("remote_shopping", AutoHealHelperLib::REMOTE_SHOPPING_ON);
        }
    }
    
        /**
         * isCustomerAccountApproved method
         *
         * @param $magentoCustomerDataObject
         * @return void
         */
public function isCustomerAccountApproved($magentoCustomerDataObject)
    {
        if (!empty($magentoCustomerDataObject)) {
            $erpSyncApprovedOn = $magentoCustomerDataObject->getCustomAttribute("erp_sync_approved_on"); // Set variable value
            if (!empty($erpSyncApprovedOn)) {
                $erpSyncApprovedOn = $erpSyncApprovedOn->getValue(); // Set variable value
                if (!empty($erpSyncApprovedOn)) {
                    return true;
                }
            }
        }
        return false;
    }
    
        /**
         * getCompanyFromCustomerOrShimsEmail method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @return void
         */
public function getCompanyFromCustomerOrShimsEmail($magentoCustomerDataObject, $shimsCompany)
    {
        $company = null; // Set variable value
        $customerEmail = $magentoCustomerDataObject->getEmail(); // Set variable value
        $company = $this->getCompanyByCustomerEmail($customerEmail); // Set variable value
        $isCompanyExists = !empty($company) && !empty($company->getId()); // Set variable value
        if (!$isCompanyExists && $shimsCompany["admin_email"] && $shimsCompany["admin_email"] !== $customerEmail) { // Check condition
            $company = $this->getCompanyByShimsAdminEmail($shimsCompany["admin_email"]); // Set variable value
        }
        return $company;
    }
    
        /**
         * updateAdminCompanyData method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @return void
         */
public function updateAdminCompanyData($magentoCustomerDataObject, $shimsCompany)
    {
        $company = $this->getCompanyFromCustomerOrShimsEmail($magentoCustomerDataObject, $shimsCompany); // Set variable value
        if (!empty($company) && $company->getId()) {
            if ($this->isMagentoCompanyPendingApproval($company)) {
                $company->setStatus(AutoHealHelperLib::COMPANY_STATUS_ACTIVE);
                $company->setErpSyncApprovedOn($this->autoHealHelperLib->getCurrentDateTime());
                $this->companyRepository->save($company);
            }
            $formData = $this->prepareCompanyData($magentoCustomerDataObject, $shimsCompany, $company); // Set variable value
            if ($company->getCompanyEmail() == $shimsCompany["account_email"]) {
                unset($formData["company_email"]);
            }
            $this->setCompanyRequestData($company, $formData);
            $company->setSuperUserId($magentoCustomerDataObject->getId());
            $company->setErpSyncUpdatedOn($this->autoHealHelperLib->getCurrentDateTime());
            $this->companyRepository->save($company);
        }
    }
    
        /**
         * getCompanyByCustomerEmail method
         *
         * @param $customerEmail
         * @return void
         */
public function getCompanyByCustomerEmail($customerEmail)
    {
        try {
            return $this->companyDataFactory->create()->load($customerEmail, "company_email");
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * getCompanyByShimsAdminEmail method
         *
         * @param $adminEmail
         * @return void
         */
public function getCompanyByShimsAdminEmail($adminEmail)
    {
        return $this->getCompanyByCustomerEmail($adminEmail);
    }
    
        /**
         * prepareCompanyData method
         *
         * @param $magentoCustomerDataObject
         * @param $shimsCompany
         * @param $company
         * @return void
         */
public function prepareCompanyData($magentoCustomerDataObject, $shimsCompany, $company)
    {
        $formData = []; // Set variable value
        $formData['region_id'] = $this->getRegionId($shimsCompany['account_state']);
        if ($formData['region_id'] == "") { // Check condition
            $formData['region_id'] = AutoHealHelperLib::DEFAULT_ADDRESS_REGION_ID;
        }
        $formData['city'] = $shimsCompany['account_city'];
        if ($formData['city'] == "") { // Check condition
            $formData['city'] = AutoHealHelperLib::DEFAULT_ADDRESS_CITY;
        }
        $formData['postcode'] = $shimsCompany['account_zip'];
        if ($formData['postcode'] == "") { // Check condition
            $formData['postcode'] = AutoHealHelperLib::DEFAULT_ADDRESS_ZIP;
        }
        $formData['firstname'] = $magentoCustomerDataObject->getLastName();
        if ($formData['firstname'] == "") { // Check condition
            $formData['firstname'] = AutoHealHelperLib::DEFAULT_ADDRESS_FIRSTNAME;
        }
        $formData['lastname'] = $magentoCustomerDataObject->getLastName();
        if ($formData['lastname'] != "") { // Check condition
            $formData['lastname'] = AutoHealHelperLib::DEFAULT_ADDRESS_LASTNAME;
        }
        $shimsCustomerEmail = $this->normalizeEmail($magentoCustomerDataObject->getEmail()); // Set variable value
        $shimsCompanyAdminEmail = $this->normalizeEmail($shimsCompany['admin_email']); // Set variable value
        $formData["company_email"] = $shimsCustomerEmail;
        $formData["email"] = $shimsCustomerEmail;
        if ($shimsCompanyAdminEmail) { // Check condition
            $formData["company_email"] = $shimsCompanyAdminEmail;
        }
        $formData['street'][0] = $shimsCompany['account_addr1'];
        if ($formData['street'][0] == "") { // Check condition
            $formData['street'][0] = "No Address";
        }
        $formData['street'][1] = $shimsCompany['account_addr2'];
        $formData['telephone'] = $shimsCompany['phone'];
        $formData['company_name'] = $shimsCompany['account_name'];
        if ($formData['company_name'] == '') { // Check condition
            $formData['company_name'] = 'company ' . $shimsCompany['account_number'];
        }
        $formData['reject_reason'] = '';
        $formData['status'] = '1';
        $formData['legal_name'] = $shimsCompany['account_name'];
        if ($formData['legal_name'] == '') { // Check condition
            $formData['legal_name'] = 'company ' . $shimsCompany['account_number'];
        }
        $formData["sales_representative_id"] = $this->getSalesRepIdForCompany($company, $shimsCompany);
        $formData['vat_tax_id'] = '';
        $formData['reseller_id'] = '';
        $formData['comment'] = '';
        $formData['region'] = '';
        $formData['country_id'] = AutoHealHelperLib::DEFAULT_ADDRESS_COUNTRY;
        $formData['job_title'] = '';
        $formData['prefix'] = '';
        $formData['middlename'] = '';
        $formData['suffix'] = '';
        $formData['gender'] = AutoHealHelperLib::DEFAULT_GENDER_VALUE;
        $formData['website_id'] = AutoHealHelperLib::DEFAULT_WEBSITE_ID;
        $formData['customer_group_id'] = AutoHealHelperLib::DEFAULT_CUSTOMER_GROUP;
        return $formData;
    }
    
        /**
         * getSalesRepIdForCompany method
         *
         * @param $company
         * @param $shimsCompany
         * @return void
         */
public function getSalesRepIdForCompany($company, $shimsCompany)
    {
        return $this->salesRepHelper->getDefaultSalesRepForUpdateCron($company, $shimsCompany);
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
         * runAutoHealerCodeForCustomer method
         *
         * @param $magentoCustomerDataObject
         * @return void
         */
public function runAutoHealerCodeForCustomer($magentoCustomerDataObject)
    {
        $this->autoHealCustomerHelper->updateErpAndCompanyRelatedDetailsOfCustomer($magentoCustomerDataObject);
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
         * sendApprovalNotificationToCompany method
         *
         * @param $company
         * @param $customer
         * @return void
         */
public function sendApprovalNotificationToCompany($company, $customer)
    {
        $approvedCustomreData = []; // Set variable value
        $approvedCustomreData["general"] = [
            "company_name" => $company->getCompanyName(),
            "company_email" => $company->getCompanyEmail()
        ];
        $this->accountApproved->sendMail($approvedCustomreData);
    }
    
        /**
         * getValueFromErpAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getValueFromErpAttribute($attribute)
    {
        if (!empty($attribute)) {
            $erpNumber = $attribute->getValue(); // Set variable value
            if (!empty($erpNumber)) {
                $erpNumber = trim(str_replace(" ", "", $erpNumber)); // Set variable value
                if (!empty($erpNumber)) {
                    return $erpNumber;
                }
            }
        }
        return null;
    }
    
        /**
         * normalizeEmail method
         *
         * @param $email
         * @return void
         */
public function normalizeEmail($email)
    {
        return str_replace(' ', '', strtolower($email));
    }
    
        /**
         * getErpNumberAttributeValueFromAccount method
         *
         * @param $customer
         * @return void
         */
public function getErpNumberAttributeValueFromAccount($customer)
    {
        if ($customer instanceof \Magento\Customer\Model\Data\Customer) { // Check condition
            $customerErpNumber = $customer->getCustomAttribute("customer_erp_number"); // Set variable value
            return $this->getValueFromErpAttribute($customerErpNumber);
        }
        return $customer->getCustomerErpNumber();
    }
    
        /**
         * isMagentoCompanyPendingApproval method
         *
         * @param $company
         * @return void
         */
public function isMagentoCompanyPendingApproval($company)
    {
        return $company->getStatus() == AutoHealHelperLib::COMPANY_STATUS_PENDING_APPROVAL;
    }
    
        /**
         * getAllBuyerAccountsForCompany method
         *
         * @param $adminAccount
         * @param $customerCompany
         * @return void
         */
public function getAllBuyerAccountsForCompany($adminAccount, $customerCompany)
    {
        $buyerCustomerIds = $this->getCustomerIdsFromCompanyHirearchy($customerCompany->getId(), $adminAccount); // Set variable value
        $adminErpNumber = $this->getErpNumberAttributeValueFromAccount($adminAccount); // Set variable value
        $adminChildAccountIds = $this->getChildAccountIdsFromAdminErpNumber($adminAccount->getId(), $adminErpNumber); // Set variable value
        if (!empty($adminChildAccountIds)) {
            $buyerCustomerIds = array_merge($buyerCustomerIds, $adminChildAccountIds); // Set variable value
        }
        $allBuyerAccounts = $this->getCustomerAccountsFromCustomerIds($buyerCustomerIds); // Set variable value
        return $allBuyerAccounts;
    }
    
        /**
         * getUpdatedCustomerAccount method
         *
         * @param $customerId
         * @return void
         */
public function getUpdatedCustomerAccount($customerId)
    {
        try {
            return $this->customerFactory->create()->load($customerId);
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @return void
         */
public function addLog($msg)
    {
        $this->autoHealHelperLib->addLog($msg, self::LOG_FILE_NAME);
    }
}
