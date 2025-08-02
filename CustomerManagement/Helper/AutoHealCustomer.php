/**
 * AutoHealCustomer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Kensium\ERPConnector\Helper\Services\Http;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Model\Company\Structure;
use Magento\Company\Api\AclInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Customer\Model\AddressFactory as AddressModelFactory;
use DS\CustomerManagement\Helper\BranchHelper;
use Magento\Customer\Model\CustomerFactory;
use DS\CustomerManagement\Helper\AutoHealHelperLib;
use Magento\LoginAsCustomerAssistance\Api\IsAssistanceEnabledInterface;
use DS\CustomerManagement\Helper\CustomerHelper;
use Magento\Company\Api\Data\CompanyCustomerInterfaceFactory;

    /**
     * AutoHealCustomer class
     *
     * @extends AbstractHelper
     */
class AutoHealCustomer extends AbstractHelper
{
    const CUSTOMER_COMPANY_ROLE_ADMINISTRATOR_ID = 0;
    const CUSTOMER_REMOTE_SHOPPING_ENABLED = 2;
    protected $companyManagement;
    protected $companyStructure;
    protected $userRoleManagement;
    protected $customerRepository;
    protected $addressRepository;
    protected $addressFactory;
    protected $addressModelFactory;
    protected $branchHelper;
    protected $customerFactory;
    protected $autoHealHelperLib;
    protected $isAssistanceEnabledInterface;
    protected $customerHelper;
    protected $companyCustomerInterfaceFactory;
    
        /**
         * __construct method
         *
         * @param Context                         $context
         * @param CompanyManagementInterface      $companyManagement
         * @param Structure                       $companyStructure
         * @param AclInterface                    $userRoleManagement
         * @param CustomerRepositoryInterface     $customerRepository
         * @param AddressRepositoryInterface      $addressRepository
         * @param AddressInterfaceFactory         $addressFactory
         * @param AddressModelFactory             $addressModelFactory
         * @param BranchHelper                    $branchHelper
         * @param CustomerFactory                 $customerFactory
         * @param AutoHealHelperLib               $autoHealHelperLib
         * @param IsAssistanceEnabledInterface    $isAssistanceEnabledInterface
         * @param CustomerHelper                  $customerHelper
         * @param CompanyCustomerInterfaceFactory $companyCustomerInterfaceFactory
         * @return void
         */
public function __construct(
        Context                         $context,
        CompanyManagementInterface      $companyManagement,
        Structure                       $companyStructure,
        AclInterface                    $userRoleManagement,
        CustomerRepositoryInterface     $customerRepository,
        AddressRepositoryInterface      $addressRepository,
        AddressInterfaceFactory         $addressFactory,
        AddressModelFactory             $addressModelFactory,
        BranchHelper                    $branchHelper,
        CustomerFactory                 $customerFactory,
        AutoHealHelperLib               $autoHealHelperLib,
        IsAssistanceEnabledInterface    $isAssistanceEnabledInterface,
        CustomerHelper                  $customerHelper,
        CompanyCustomerInterfaceFactory $companyCustomerInterfaceFactory
    )
    {
        parent::__construct($context);
        $this->companyManagement = $companyManagement;
        $this->companyStructure = $companyStructure;
        $this->userRoleManagement = $userRoleManagement;
        $this->customerRepository = $customerRepository;
        $this->addressRepository = $addressRepository;
        $this->addressFactory = $addressFactory;
        $this->addressModelFactory = $addressModelFactory;
        $this->branchHelper = $branchHelper;
        $this->customerFactory = $customerFactory;
        $this->autoHealHelperLib = $autoHealHelperLib;
        $this->isAssistanceEnabledInterface = $isAssistanceEnabledInterface;
        $this->customerHelper = $customerHelper;
        $this->companyCustomerInterfaceFactory = $companyCustomerInterfaceFactory;
    }
    
        /**
         * updateErpAndCompanyRelatedDetailsOfCustomer method
         *
         * @param $customer
         * @return void
         */
public function updateErpAndCompanyRelatedDetailsOfCustomer($customer)
    {
        if (empty($customer)) {
            return false;
        }
        $customer = $this->customerRepository->getById($customer->getId()); // Set variable value
        $customerId = $customer->getId(); // Set variable value
        $this->addLog("=================== STARTING CUSTOMERID: " . $customerId . " ==================\n");
        $this->addLog("CustomerId: " . $customerId . "\n");
        $company = $this->companyManagement->getByCustomerId($customerId); // Set variable value
        if (!empty($company)) {
            $companyId = $company->getId(); // Set variable value
            $this->addLog("CompanyId: " . $companyId . "\n");
            $companyAdminId = $company->getSuperUserId(); // Set variable value
            $companyAdmin = $this->companyManagement->getAdminByCompanyId($companyId); // Set variable value
            if (!empty($companyAdminId) && $companyAdminId == $customerId) {
                $this->updateAdminAccount($customer, $company); // Set variable value
            } else {
                $this->updateBuyerAccount($customer, $company, $companyAdmin);
            }
        } else {
            $this->addLog("ErrorCustomerNotWithAnyCompany(CustomerId: " . $customerId . ") Customer is not associated to any company.\n");
            return false;
        }
        $this->addLog("=================== ENDING CUSTOMERID: " . $customerId . " ==================\n");
        return true;
    }
    
        /**
         * saveCustomer method
         *
         * @param $customer
         * @return void
         */
public function saveCustomer($customer)
    {
        try {
            $this->customerRepository->save($customer);
        } catch (\Exception $e) {
            $this->addLog("CustomerSaveError(CustomerId: " . $customer->getId() . $e->getMessage() . "\n");
        }
    }
    
        /**
         * updateBuyerAccount method
         *
         * @param $customer
         * @param $company
         * @param $companyAdmin
         * @return void
         */
public function updateBuyerAccount($customer, $company, $companyAdmin)
    {
        $isChanged = false; // Set variable value
        if (!$this->isCustomerInAssignedUsersOfCompany($customer, $companyAdmin)) {
            $this->addCustomerToAssignedUsersOfCompany($customer, $company, $companyAdmin);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerFieldAndAttributeErpSame($customer)) {
            $this->updateCustomerFieldAndAttributeErp($customer);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerErpNumberExists($customer)) {
            $this->updateCustomerAndParentErpNumber($customer, $companyAdmin);
            $isChanged = true; // Set variable value
        }
        if (!$this->roleExistsForCustomer($customer)) {
            $this->addDefaultCompanyRoleToCustomer($customer, $company);
            $isChanged = true; // Set variable value
        }
        $customerCompanyDetails = null; // Set variable value
        if (!$this->isCustomerJobTitleExists($customer, $company)) {
            if (!$customerCompanyDetails) { // Check condition
                $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            }
            $this->setJobTitle(customer: $customer, customerCompanyDetails: $customerCompanyDetails, company: $company);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerPhoneExists($customer, $company)) {
            if (!$customerCompanyDetails) { // Check condition
                $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            }
            $this->setPhoneNumber(customer: $customer, company: $company, customerCompanyDetails: $customerCompanyDetails);
            $isChanged = true; // Set variable value
        }
        $creditTerms = $this->getCreditTerms($customer); // Set variable value
        if (!$this->autoHealHelperLib->isCutomerCreditTermsAbleToPurchase($creditTerms)) {
            $this->setCreditTerms(customer: $customer, companyAdmin: $companyAdmin);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerWarehouseExists($customer)) {
            $this->setCustomerWarehouse(customer: $customer, companyAdmin: $companyAdmin);
            $isChanged = true; // Set variable value
        }
        if (!$this->isRemoteShoppingEnabled($customer)) {
            $this->setRemoteShippingEnabled($customer);
            $isChanged = true; // Set variable value
        }
        if (!$this->customerHelper->isErpRecordExistForCustomerInEntityVarcharTable($customer)) {
            $this->addRecordInCustomerEntityVarcharTable($customer);
        }
        if ($isChanged) { // Check condition
            $this->saveCustomer($customer);
        }
        if (!$this->isCustomerDefaultShippingAddressExists($customer) || !$this->isCustomerDefaultBillingAddressExists($customer)) {
            $this->updateShippingAndBillingAddress($customer, $companyAdmin);
        }
    }
    
        /**
         * updateAdminAccount method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function updateAdminAccount($customer, $company)
    {
        $isChanged = false; // Set variable value
        $customerCompanyDetails = null; // Set variable value
        if (!$this->isCustomerJobTitleExists($customer, $company)) {
            if (!$customerCompanyDetails) { // Check condition
                $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            }
            $this->setJobTitle(customer: $customer, customerCompanyDetails: $customerCompanyDetails, company: $company);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerPhoneExists($customer, $company)) {
            if (!$customerCompanyDetails) { // Check condition
                $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            }
            $this->setPhoneNumber(customer: $customer, company: $company, customerCompanyDetails: $customerCompanyDetails);
            $isChanged = true; // Set variable value
        }
        if (!$this->isCustomerFieldAndAttributeErpSame($customer)) {
            $this->updateCustomerFieldAndAttributeErp($customer);
            $isChanged = true; // Set variable value
        }
        if (!$this->isRemoteShoppingEnabled($customer)) {
            $this->setRemoteShippingEnabled($customer);
            $isChanged = true; // Set variable value
        }
        if (!$this->customerHelper->isErpRecordExistForCustomerInEntityVarcharTable($customer)) {
            $this->addRecordInCustomerEntityVarcharTable($customer);
        }
        if ($isChanged) { // Check condition
            $this->saveCustomer($customer);
        }
    }
    
        /**
         * updateCustomerAndParentErpNumber method
         *
         * @param $customer
         * @param $companyAdmin
         * @return void
         */
public function updateCustomerAndParentErpNumber($customer, $companyAdmin)
    {
        $isChanged = false; // Set variable value
        if ($this->isCustomerErpNumberExists($customer)) {
            $customerErpNumber = $this->getErpNumberAttributeValueFromAccount($customer); // Set variable value
        } else if ($companyAdmin) { // Check condition
            $customerErpNumber = $this->getErpNumberAttributeValueFromAccount($companyAdmin); // Set variable value
            if (!empty($customerErpNumber)) {
                $isChanged = true; // Set variable value
            }
        }
        if ($isChanged) { // Check condition
            $customer->setCustomAttribute("customer_erp_number", $customerErpNumber);
        }
        return $isChanged;
    }
    
        /**
         * isCustomerInAssignedUsersOfCompany method
         *
         * @param $customer
         * @param $companyAdmin
         * @param $assignedUsersList = null
         * @return void
         */
public function isCustomerInAssignedUsersOfCompany($customer, $companyAdmin, $assignedUsersList = null)
    {
        if (empty($assignedUsersList) && !empty($companyAdmin)) {
            $assignedUsersList = $this->getAssignedUsersOfCompany($companyAdmin); // Set variable value
        }
        if (!empty($assignedUsersList) && in_array($customer->getId(), $assignedUsersList)) {
            return true;
        }
        return false;
    }
    
        /**
         * getAssignedUsersOfCompany method
         *
         * @param $companyAdmin
         * @return void
         */
public function getAssignedUsersOfCompany($companyAdmin)
    {
        if (!empty($companyAdmin)) {
            $companyTeam = $this->companyStructure->getAllowedIds($companyAdmin->getId()); // Set variable value
            if (isset($companyTeam['users']) && !empty($companyTeam['users'])) {
                return $companyTeam['users'];
            }
        }
        return null;
    }
    
        /**
         * addCustomerToAssignedUsersOfCompany method
         *
         * @param $customer
         * @param $company
         * @param $companyAdmin
         * @return void
         */
public function addCustomerToAssignedUsersOfCompany($customer, $company, $companyAdmin)
    {
        $customerId = $customer->getId(); // Set variable value
        $assignedUsersList = $this->getAssignedUsersOfCompany($companyAdmin); // Set variable value
        if (!$this->isCustomerInAssignedUsersOfCompany($customer, $companyAdmin, $assignedUsersList)) {
            $companyAdminOrgChartRecord = $this->getAdminRecordFromCompanyOrgChart($companyAdmin); // Set variable value
            if (!empty($companyAdminOrgChartRecord)) {
                $adminStructureId = $companyAdminOrgChartRecord->getStructureId(); // Set variable value
                $nodeEntityAccountType = \Magento\Company\Api\Data\StructureInterface::TYPE_CUSTOMER; // Set variable value
                if (!empty($adminStructureId)) {
                    try {
                        $this->companyStructure->addNode($customerId, $nodeEntityAccountType, $adminStructureId);
                        return true;
                    } catch (\Exception $e) {
                        $this->addLog("ErrorAddingUserToCompany(CustomerId: " . $customerId . ", CompanyId: " . $company->getId() . " ): " . $e->getMessage());
                    }
                }
            }
        }
        return false;
    }
    
        /**
         * getAdminRecordFromCompanyOrgChart method
         *
         * @param $companyAdmin
         * @return void
         */
public function getAdminRecordFromCompanyOrgChart($companyAdmin)
    {
        if (!empty($companyAdmin)) {
            $companyAdminOrgChartRecord = $this->companyStructure->getStructureByCustomerId($companyAdmin->getId()); // Set variable value
            if (!empty($companyAdminOrgChartRecord)) {
                return $companyAdminOrgChartRecord;
            }
        }
        return null;
    }
    
        /**
         * isCustomerErpNumberExists method
         *
         * @param $customer
         * @return void
         */
public function isCustomerErpNumberExists($customer)
    {
        return !empty($this->getErpNumberAttributeValueFromAccount($customer)) ? true : false;
    }
    
        /**
         * isCustomerParentErpExists method
         *
         * @param $customer
         * @return void
         */
public function isCustomerParentErpExists($customer)
    {
        return !empty($this->getParentErpNumber($customer)) ? true : false;
    }
    
        /**
         * getErpNumberAttributeValueFromAccount method
         *
         * @param $customer
         * @return void
         */
public function getErpNumberAttributeValueFromAccount($customer)
    {
        $customerErpNumber = $customer->getCustomAttribute("customer_erp_number"); // Set variable value
        return $this->getValueFromErpAttribute($customerErpNumber);
    }
    
        /**
         * getParentErpNumber method
         *
         * @param $customer
         * @return void
         */
public function getParentErpNumber($customer)
    {
        $parentErpNumber = $customer->getCustomAttribute("parent_erp_number"); // Set variable value
        return $this->getValueFromErpAttribute($parentErpNumber);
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
         * roleExistsForCustomer method
         *
         * @param $customer
         * @return void
         */
public function roleExistsForCustomer($customer)
    {
        if (!empty($customer)) {
            $roles = $this->getCompanyRoleByCustomerId($customer->getId()); // Set variable value
            if (!empty($roles)) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * addDefaultCompanyRoleToCustomer method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function addDefaultCompanyRoleToCustomer($customer, $company)
    {
        if (!empty($customer) && !empty($company) && !$this->roleExistsForCustomer($customer)) {
            $this->userRoleManagement->assignUserDefaultRole($customer->getId(), $company->getId());
            return true;
        } else {
            return false;
        }
    }
    
        /**
         * isCompanyApproved method
         *
         * @param $company
         * @return void
         */
public function isCompanyApproved($company)
    {
        if (!empty($company) && $company->getStatus() == \Magento\Company\Api\Data\CompanyInterface::STATUS_APPROVED) {
            return true;
        }
        return false;
    }
    
        /**
         * getCompanyRoleByCustomerId method
         *
         * @param $customerId
         * @return void
         */
public function getCompanyRoleByCustomerId($customerId)
    {
        $roles = $this->userRoleManagement->getRolesByUserId($customerId); // Set variable value
        if (!empty($roles)) {
            $roles = end($roles); // Set variable value
        }
        return $roles;
    }
    
        /**
         * isCustomerJobTitleExists method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function isCustomerJobTitleExists($customer, $company)
    {
        if (!empty($customer)) {
            $customerCompanyData = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            if (!empty($customerCompanyData) && !empty($customerCompanyData->getJobTitle())) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * getCustomerCompanyRelatedAttributes method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function getCustomerCompanyRelatedAttributes($customer, $company)
    {
        if (!empty($customer)) {
            $customerExtensionAttributes = $customer->getExtensionAttributes(); // Set variable value
            if (!empty($customerExtensionAttributes)) {
                $companyRelatedAttributes = $customerExtensionAttributes->getCompanyAttributes(); // Set variable value
                if (!$companyRelatedAttributes) { // Check condition
                    $companyRelatedAttributes = $this->companyCustomerInterfaceFactory->create(); // Set variable value
                    $companyRelatedAttributes->setCustomerId($customer->getId());
                    $companyRelatedAttributes->setCompanyId($company->getId());
                    $customerExtensionAttributes->setCompanyAttributes($companyRelatedAttributes);
                }
                return $companyRelatedAttributes;
            }
        }
        return null;
    }
    
        /**
         * setJobTitle method
         *
         * @param $customer
         * @param $title = null
         * @param $companyRole = null
         * @param $customerCompanyDetails = null
         * @param $company = null
         * @return void
         */
public function setJobTitle($customer, $title = null, $companyRole = null, $customerCompanyDetails = null, $company = null)
    {
        if ($title === null) { // Check condition
            if ($companyRole === null) { // Check condition
                $companyRole = $this->getCompanyRoleByCustomerId($customer->getId()); // Set variable value
            }
        }
        if (!empty($companyRole)) {
            if ($companyRole->getRoleId() === self::CUSTOMER_COMPANY_ROLE_ADMINISTRATOR_ID && !empty($companyRole->getRoleName())) {
                $title = $companyRole->getRoleName()->getText(); // Set variable value
            } else {
                $title = $companyRole->getRoleName(); // Set variable value
            }
        }
        if (empty($customerCompanyDetails)) {
            $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
        }
        if (!empty($customerCompanyDetails)) {
            $customerCompanyDetails->setJobTitle($title);
        }
    }
    
        /**
         * setPhoneNumber method
         *
         * @param $customer
         * @param $phone = null
         * @param $company = null
         * @param $customerCompanyDetails = null
         * @return void
         */
public function setPhoneNumber($customer, $phone = null, $company = null, $customerCompanyDetails = null)
    {
        if ($phone === null && !empty($company)) {
            $phone = $company->getTelephone(); // Set variable value
        }
        if (empty($customerCompanyDetails)) {
            $customerCompanyDetails = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
        }
        if (!empty($customerCompanyDetails)) {
            $customerCompanyDetails->setTelephone($phone);
        }
    }
    
        /**
         * isCustomerPhoneExists method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function isCustomerPhoneExists($customer, $company)
    {
        if (!empty($customer)) {
            $customerCompanyData = $this->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
            if (!empty($customerCompanyData)
                && !empty($customerCompanyData->getTelephone())
            ) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * setCreditTerms method
         *
         * @param $customer
         * @param $creditTerms = null
         * @param $companyAdmin = null
         * @return void
         */
public function setCreditTerms($customer, $creditTerms = null, $companyAdmin = null)
    {
        if ($creditTerms === null) { // Check condition
            if ($this->autoHealHelperLib->isCutomerCreditTermsAbleToPurchase($customer)) {
                $creditTerms = $this->getCreditTerms($customer); // Set variable value
            } else {
                if (!empty($companyAdmin)) {
                    $creditTerms = $this->getCreditTerms($companyAdmin); // Set variable value
                }
            }
        }
        $customer->setCustomAttribute('term_code', $creditTerms);
    }
    
        /**
         * getCreditTerms method
         *
         * @param $customer
         * @return void
         */
public function getCreditTerms($customer)
    {
        $termCode = $customer->getCustomAttribute("term_code"); // Set variable value
        return $this->getValueFromCreditTermsAttribute($termCode);
    }
    
        /**
         * getValueFromCreditTermsAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getValueFromCreditTermsAttribute($attribute)
    {
        if (!empty($attribute)) {
            $creditTermsCode = (int)$attribute->getValue(); // Set variable value
            return $creditTermsCode;
        }
        return null;
    }
    
        /**
         * isCustomerWarehouseExists method
         *
         * @param $customer
         * @return void
         */
public function isCustomerWarehouseExists($customer)
    {
        return !empty($this->getCustomerWarehouse($customer)) ? true : false;
    }
    
        /**
         * getCustomerWarehouse method
         *
         * @param $customer
         * @return void
         */
public function getCustomerWarehouse($customer)
    {
        $customerWarehouse = $customer->getCustomAttribute("customer_warehouse"); // Set variable value
        if (!empty($customerWarehouse)) {
            $customerWarehouse = $this->getStringValueFromAttribute($customerWarehouse); // Set variable value
            if (!empty($customerWarehouse) && is_numeric($customerWarehouse) && $customerWarehouse > 0) {
                return $customerWarehouse;
            }
        }
        return null;
    }
    
        /**
         * getValueFromCustomerDefaultWarehouseAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getValueFromCustomerDefaultWarehouseAttribute($attribute)
    {
        if (!empty($attribute)) {
            $customerWarehouse = (int)$attribute->getValue(); // Set variable value
            return $customerWarehouse;
        }
        return null;
    }
    
        /**
         * getIntValueAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getIntValueAttribute($attribute)
    {
        if (!empty($attribute)) {
            $attributeValue = $attribute->getValue(); // Set variable value
            if ($attributeValue != null) { // Check condition
                return (int)$attributeValue;
            }
        }
        return null;
    }
    
        /**
         * getStringValueFromAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getStringValueFromAttribute($attribute)
    {
        if (!empty($attribute)) {
            $attributeValue = $attribute->getValue(); // Set variable value
            if ($attributeValue != null) { // Check condition
                return (string)$attributeValue;
            }
        }
        return null;
    }
    
        /**
         * getDefaultWarehouseFromConfig method
         * @return void
         */
public function getDefaultWarehouseFromConfig()
    {
        return $this->branchHelper->getDefaultBranchLocationWarehouseId();
    }
    
        /**
         * setCustomerWarehouse method
         *
         * @param $customer
         * @param $warehouseId = null
         * @param $companyAdmin = null
         * @return void
         */
public function setCustomerWarehouse($customer, $warehouseId = null, $companyAdmin = null)
    {
        if ($warehouseId === null) { // Check condition
            if (!empty($companyAdmin)) {
                $warehouseId = $this->getCustomerWarehouse($companyAdmin); // Set variable value
            }
            if (empty($warehouseId)) {
                $warehouseId = $this->getDefaultWarehouseFromConfig(); // Set variable value
            }
        }
        $customer->setCustomAttribute('customer_warehouse', $warehouseId);
    }
    
        /**
         * isCustomerDefaultShippingAddressExists method
         *
         * @param $customer
         * @return void
         */
public function isCustomerDefaultShippingAddressExists($customer)
    {
        $addressId = $customer->getDefaultShipping(); // Set variable value
        if (!empty($addressId)) {
            $address = $this->loadAddressById($addressId); // Set variable value
            if (!empty($address)) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * isCustomerDefaultBillingAddressExists method
         *
         * @param $customer
         * @return void
         */
public function isCustomerDefaultBillingAddressExists($customer)
    {
        $addressId = $customer->getDefaultBilling(); // Set variable value
        if (!empty($addressId)) {
            $address = $this->loadAddressById($addressId); // Set variable value
            if (!empty($address)) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * loadAddressById method
         *
         * @param $addressId
         * @return void
         */
public function loadAddressById($addressId)
    {
        try {
            $address = $this->addressModelFactory->create()->load($addressId); // Set variable value
            if (!empty($address->getId())) {
                return $address;
            }
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * updateShippingAndBillingAddress method
         *
         * @param $customer
         * @param $companyAdmin
         * @return void
         */
public function updateShippingAndBillingAddress($customer, $companyAdmin)
    {
        $isCustomerShippingAddressExists = $this->isCustomerDefaultShippingAddressExists($customer); // Set variable value
        $isAdminShippingAddressExists = $this->isCustomerDefaultShippingAddressExists($companyAdmin); // Set variable value
        $adminShippingAddressId = $companyAdmin->getDefaultShipping(); // Set variable value
        $isCustomerBillingAddressExists = $this->isCustomerDefaultBillingAddressExists($customer); // Set variable value
        $isAdminBillingAddressExists = $this->isCustomerDefaultBillingAddressExists($companyAdmin); // Set variable value
        $adminBillingAddressId = $companyAdmin->getDefaultBilling(); // Set variable value
        $isAdminShippingAndBillingAreTheSame = false; // Set variable value
        if ($adminShippingAddressId == $adminBillingAddressId) { // Check condition
            $isAdminShippingAndBillingAreTheSame = true; // Set variable value
        }
        $adminShippingAddress = null; // Set variable value
        if (!$isCustomerShippingAddressExists && $isAdminShippingAddressExists) { // Check condition
            $adminShippingAddress = $this->loadAddressById($companyAdmin->getDefaultShipping()); // Set variable value
            if (!empty($adminShippingAddress)) {
                if ($isAdminShippingAndBillingAreTheSame && !$isCustomerBillingAddressExists) { // Check condition
                    $this->addNewAddressForCustomer(
                        customer: $customer,
                        address: $adminShippingAddress,
                        isShipping: true,
                        isBilling: true
                    );
                    $isCustomerBillingAddressExists = true; // Set variable value
                    $isCustomerShippingAddressExists = true; // Set variable value
                } else {
                    $this->addNewAddressForCustomer(
                        customer: $customer,
                        address: $adminShippingAddress,
                        isShipping: true
                    );
                    $isCustomerShippingAddressExists = true; // Set variable value
                }
            }
        }
        if (!$isCustomerBillingAddressExists &&
            $isAdminBillingAddressExists
        ) { // Check condition
            $adminBillingAddress = $adminShippingAddress; // Set variable value
            if (!$adminBillingAddress || !$isAdminShippingAndBillingAreTheSame) { // Check condition
                $adminBillingAddress = $this->loadAddressById($companyAdmin->getDefaultBilling()); // Set variable value
            }
            if (!empty($adminBillingAddress)) {
                if ($isAdminShippingAndBillingAreTheSame && !$isCustomerShippingAddressExists) { // Check condition
                    $this->addNewAddressForCustomer(
                        customer: $customer,
                        address: $adminBillingAddress,
                        isShipping: true,
                        isBilling: true
                    );
                } else {
                    $this->addNewAddressForCustomer(
                        customer: $customer,
                        address: $adminBillingAddress,
                        isBilling: true
                    );
                }
            }
        }
    }
    
        /**
         * addNewAddressForCustomer method
         *
         * @param $customer
         * @param $address
         * @param $isBilling = false
         * @param $isShipping = false
         * @return void
         */
public function addNewAddressForCustomer($customer, $address, $isBilling = false, $isShipping = false)
    {
        try {
            $customerAddress = $this->addressModelFactory->create(); // Set variable value
            $customerAddress->setData($address->getData());
            $customerAddress->setId(null); 
            $customerAddress->setCustomerId($customer->getId());
            if ($isBilling) { // Check condition
                $customerAddress->setIsDefaultBilling(true);
                $customerAddress->setDefaultBilling(true);
            }
            if ($isShipping) { // Check condition
                $customerAddress->setIsDefaultShipping(true);
                $customerAddress->setDefaultShipping(true);
            }
            $customerAddress->save($customerAddress);
            return $customerAddress->getId();
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * getCustomerErpNumberFieldValue method
         *
         * @param $customerModel
         * @return void
         */
public function getCustomerErpNumberFieldValue($customerModel)
    {
        $customerErpNumber = null; // Set variable value
        if (!empty($customerModel)) {
            $customerErpNumber = $customerModel->getCustomerErpNumber(); // Set variable value
            if (!empty($customerErpNumber)) {
                $customerErpNumber = trim(str_replace(" ", "", $customerErpNumber)); // Set variable value
            }
        }
        return $customerErpNumber;
    }
    
        /**
         * isCustomerFieldAndAttributeErpSame method
         *
         * @param $customer
         * @return void
         */
public function isCustomerFieldAndAttributeErpSame($customer)
    {
        $customerModelObject = []; // Set variable value
        $customerErpNumber = null; // Set variable value
        $customerAttributeErpNumber = null; // Set variable value
        $customerModelObject = $this->getCustomerModelObject($customer->getId()); // Set variable value
        $customerErpNumber = $this->getCustomerErpNumberFieldValue($customerModelObject); // Set variable value
        $customerAttributeErpNumber = $this->getErpNumberAttributeValueFromAccount($customer); // Set variable value
        return ($customerAttributeErpNumber == $customerErpNumber) ? true : false; // Set variable value
    }
    
        /**
         * getCustomerModelObject method
         *
         * @param $customerId
         * @return void
         */
public function getCustomerModelObject($customerId)
    {
        $customerModelObject = null; // Set variable value
        try {
            $customerModelObject = $this->customerFactory->create()->load($customerId); // Set variable value
        } catch (\Exception $e) {
            $customerModelObject = null; // Set variable value
        }
        return $customerModelObject;
    }
    
        /**
         * updateCustomerFieldAndAttributeErp method
         *
         * @param $customer
         * @return void
         */
public function updateCustomerFieldAndAttributeErp($customer)
    {
        $customerModelObject = []; // Set variable value
        $customerErpNumber = null; // Set variable value
        $customerAttributeErpNumber = null; // Set variable value
        $isChanged = false; // Set variable value
        $customerModelObject = $this->getCustomerModelObject($customer->getId()); // Set variable value
        $customerErpNumber = $this->getCustomerErpNumberFieldValue($customerModelObject); // Set variable value
        $customerAttributeErpNumber = $this->getErpNumberAttributeValueFromAccount($customer); // Set variable value
        if (empty($customerErpNumber) && !empty($customerAttributeErpNumber)) {
            $customerErpNumber = $customerAttributeErpNumber; // Set variable value
            $isChanged = true; // Set variable value
        }
        if ($isChanged) { // Check condition
            $customer->setCustomAttribute("customer_erp_number", $customerErpNumber);
            try {
                $customerModelObject->setCustomerErpNumber($customerErpNumber);
                $customerModelObject->save();
            } catch (\Exception $e) {
            }
        }
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @param $logToConsole = false
         * @return void
         */
public function addLog($msg, $logToConsole = false)
    {
        $logFileName = "updateBuyerMissingData.log"; // Set variable value
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/' . $logFileName); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        if (is_array($msg)) {
            $logger->info(print_r($msg, true));
        } else {
            $logger->info($msg);
        }
        if ($logToConsole) { // Check condition
            print_r($msg);
        }
    }
    
        /**
         * isRemoteShoppingEnabled method
         *
         * @param $customer
         * @return void
         */
public function isRemoteShoppingEnabled($customer)
    {
        if (!$customer) { // Check condition
            return;
        }
        $isRemoteShoppingEnabled = $this->customerHelper->isRemoteShoppingEnabled($customer); // Set variable value
        return $isRemoteShoppingEnabled;
    }
    
        /**
         * setRemoteShippingEnabled method
         *
         * @param $customer
         * @return void
         */
public function setRemoteShippingEnabled($customer)
    {
        if (!$customer) { // Check condition
            return;
        }
        $extensionAttribute = $customer->getExtensionAttributes(); // Set variable value
        if ($extensionAttribute) { // Check condition
            $extensionAttribute->setAssistanceAllowed(self::CUSTOMER_REMOTE_SHOPPING_ENABLED);
            $customer->setExtensionAttributes($extensionAttribute);
        }
    }
    
        /**
         * addRecordInCustomerEntityVarcharTable method
         *
         * @param $customer
         * @return void
         */
public function addRecordInCustomerEntityVarcharTable($customer)
    {
        $customerErpNumber = $this->getErpNumberAttributeValueFromAccount($customer); // Set variable value
        $this->customerHelper->addErpRecordToCustomerEntityVarcharTable($customer, $customerErpNumber);
    }
}
