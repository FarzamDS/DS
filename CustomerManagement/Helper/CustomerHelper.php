/**
 * CustomerHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory as CustomerCollectionFactory;
use Magento\Customer\Model\ResourceModel\Customer\Collection as CustomerCollection;
use Magento\Company\Api\CompanyHierarchyInterface;
use Magento\Company\Api\Data\HierarchyInterface;
use Kensium\ERPConnector\Helper\Service;
use Kensium\BillTrustSso\Helper\Data as BillTrustSsoHelperLib;
use Magento\Eav\Model\ResourceModel\Entity\Attribute;
use Magento\Customer\Model\Customer;
use Magento\Framework\App\ResourceConnection;
use Magento\LoginAsCustomerAssistance\Api\IsAssistanceEnabledInterface;

    /**
     * CustomerHelper class
     *
     * @extends AbstractHelper
     */
class CustomerHelper extends AbstractHelper
{
    const CUSTOMER_STATUS_ACTIVE = 1;
    const TERM_CODE = "term_code";
    const CUSTOMER_WAREHOUSE = "customer_warehouse";
    const BILLTRUST_ENABLEDISABLE = "billtrust_enabledisable";
    const BILLTRUST_ACCOUNT_NUMBERS = "billtrust_account_numbers";
    const BILLTRUST_AUTOLINK_SHIMS_ACCOUNT = "billtrust_autolink_shims_account";
    const BILLTRUST_EMAIL_NOTIFY = "billtrust_email_notify";
    const BILLTRUST_EMAIL_CONFIMATIONS = "billtrust_email_confirmations";
    const BILLTRUST_MAKE_PAYMENTS_PRIVILEGE = "billtrust_make_payments_privilege";
    const BILLTRUST_DOWNLOAD_DATA = "billtrust_download_data";
    const CUSTOMER_TRUCK_SHIPPING_FLAG = "customer_truck_shipping_flag";
    const CUSTOMER_TRUCK_SHIPPING_COST = "customer_truck_shipping_cost";
    const CUSTOMER_ERP_NUMBER_ATTRIB_CODE = "customer_erp_number";
    const CUSTOMER_ENTITY_VARCHAR_TABLE_NAME = "customer_entity_varchar";
    protected $customerCollectionFactory;
    protected $companyHierarchy;
    protected $service;
    protected $billTrustSsoHelperLib;
    protected $eavAttribute;
    protected $resourceConnection;
    protected $isAssistanceEnabledInterface;
    
        /**
         * __construct method
         *
         * @param CustomerCollectionFactory $customerCollectionFactory
         * @param CompanyHierarchyInterface $companyHierarchy
         * @param Service                   $service
         * @param BillTrustSsoHelperLib     $billTrustSsoHelperLib
         * @param Attribute                 $eavAttribute
         * @param ResourceConnection        $resourceConnection
         * @param IsAssistanceEnabledInterface $isAssistanceEnabledInterface
         * @return void
         */
public function __construct(
        CustomerCollectionFactory $customerCollectionFactory,
        CompanyHierarchyInterface $companyHierarchy,
        Service                   $service,
        BillTrustSsoHelperLib     $billTrustSsoHelperLib,
        Attribute                 $eavAttribute,
        ResourceConnection        $resourceConnection,
        IsAssistanceEnabledInterface $isAssistanceEnabledInterface
    )
    {
        $this->customerCollectionFactory = $customerCollectionFactory;
        $this->companyHierarchy = $companyHierarchy;
        $this->service = $service;
        $this->billTrustSsoHelperLib = $billTrustSsoHelperLib;
        $this->eavAttribute = $eavAttribute;
        $this->resourceConnection = $resourceConnection;
        $this->isAssistanceEnabledInterface = $isAssistanceEnabledInterface;
    }
    
        /**
         * getCustomerCollection method
         * @return void
         */
public function getCustomerCollection()
    {
        $customerCollection = $this->customerCollectionFactory->create(); // Set variable value
        $customerCollection->addAttributeToSelect("*");
        return $customerCollection;
    }
    
        /**
         * setStatusFilter method
         *
         * @param $collection
         * @param $status
         * @return void
         */
public function setStatusFilter($collection, $status)
    {
        if ($collection) { // Check condition
            $collection->addFieldToFilter("is_active", $status);
        }
        return $collection;
    }
    
        /**
         * getCustomerIdsFromCompanyHirearchy method
         *
         * @param $companyId
         * @return void
         */
public function getCustomerIdsFromCompanyHirearchy($companyId)
    {
        $customerIds = []; // Set variable value
        $hierarchy = $this->companyHierarchy->getCompanyHierarchy($companyId); // Set variable value
        if (!empty($hierarchy)) {
            foreach ($hierarchy as $item) { // Iterate through items
                if ($item->getEntityType() == HierarchyInterface::TYPE_CUSTOMER) {
                    $customerIds[] = $item->getEntityId();
                }
            }
        }
        return $customerIds;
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
        $customerCollection->addFieldToFilter("entity_id", [
            "in" => $buyerCustomerIds
        ]);
        return $customerCollection->load();
    }
    
        /**
         * isShimsErpNumberValidForCustomer method
         *
         * @param $customerNumber
         * @param $customer
         * @return void
         */
public function isShimsErpNumberValidForCustomer($customerNumber, $customer)
    {
        if (empty($customerNumber)) {
            return false;
        }
        if (empty($customer)) {
            return false;
        }
        $customerErpNumber = $customer->getCustomerErpNumber(); // Set variable value
        $parentErpNumber = $customer->getParentErpNumber(); // Set variable value
        if (
            $customerErpNumber == $customerNumber ||
            $parentErpNumber == $customerNumber ||
            $this->isErpPrefixMatchingCustomerNumber($customerNumber, $customerErpNumber) ||
            $this->isErpPrefixMatchingCustomerNumber($customerNumber, $parentErpNumber)
        ) {
            return true; // Set variable value
        }
        return $this->isAnyShimsRelationIdMatchingCustomerNumber($customerNumber, $customer);
    }
    
        /**
         * isErpPrefixMatchingCustomerNumber method
         *
         * @param $customerNumber
         * @param $erpNumber
         * @return void
         */
public function isErpPrefixMatchingCustomerNumber($customerNumber, $erpNumber)
    {
        if (!$customerNumber || !$erpNumber) { // Check condition
            return false;
        }
        $positionOfErpString = strpos($customerNumber, $erpNumber . "-"); // Set variable value
        return $positionOfErpString === 0; // Set variable value
    }
    
        /**
         * isAnyShimsRelationIdMatchingCustomerNumber method
         *
         * @param $customerNumber
         * @param $customer
         * @return void
         */
public function isAnyShimsRelationIdMatchingCustomerNumber($customerNumber, $customer)
    {
        if (!$customerNumber || !$customer) { // Check condition
            return false;
        }
        $customerErpNumber = $this->getCustomerErpNumber($customer); // Set variable value
        $parentErpNumber = $this->getParentErpNumber($customer); // Set variable value
        if (!$customerErpNumber) { // Check condition
            return false;
        }
        $shimsIds = []; // Set variable value
        $shimsIds[] = $customerErpNumber;
        if ($parentErpNumber) { // Check condition
            $shimsIds[] = $parentErpNumber;
        }
        $billTrustAccountNumbers = $this->getBillTrustAccountNumbers($customer); // Set variable value
        if (!empty($billTrustAccountNumbers)) {
            $shimsIds = array_merge($shimsIds, $billTrustAccountNumbers); // Set variable value
        }
        if (!empty($shimsIds)) {
            $shimsIds = $this->billTrustSsoHelperLib->removeSpacesAndDuplicatesFromArray($shimsIds); // Set variable value
        }
        if (!empty($shimsIds)) {
            foreach ($shimsIds as $shimsId) { // Iterate through items
                if (
                    $shimsId == $customerNumber ||
                    ($parentErpNumber && $shimsId == $parentErpNumber) ||
                    $this->isErpPrefixMatchingCustomerNumber($customerNumber, $shimsId)
                ) {
                    return true; // Set variable value
                }
            }
        }
        return false;
    }
    
        /**
         * getBillTrustAccountNumbers method
         *
         * @param $customer
         * @return void
         */
public function getBillTrustAccountNumbers($customer)
    {
        if (!$customer) { // Check condition
            return [];
        }
        $billTrustAccountNumbers = $this->billTrustSsoHelperLib->getBilltrustAccountNumbers($customer); // Set variable value
        if (!empty($billTrustAccountNumbers)) {
            $billTrustAccountNumbers = explode(",", $billTrustAccountNumbers); // Set variable value
            return $billTrustAccountNumbers;
        }
        return [];
    }
    
        /**
         * getCustomerErpNumber method
         *
         * @param $customer
         * @return void
         */
public function getCustomerErpNumber($customer)
    {
        if (!$customer) { // Check condition
            return '';
        }
        $customerErpNumber = $customer->getCustomerErpNumber(); // Set variable value
        return $this->billTrustSsoHelperLib->removeSpacesAndDuplicates($customerErpNumber);
    }
    
        /**
         * getParentErpNumber method
         *
         * @param $customer
         * @return void
         */
public function getParentErpNumber($customer)
    {
        if (!$customer) { // Check condition
            return '';
        }
        $parentErpNumber = $customer->getParentErpNumber(); // Set variable value
        return $this->billTrustSsoHelperLib->removeSpacesAndDuplicates($parentErpNumber);
    }
    
        /**
         * isErpRecordExistForCustomerInEntityVarcharTable method
         *
         * @param $customer
         * @return void
         */
public function isErpRecordExistForCustomerInEntityVarcharTable($customer)
    {
        if (!$customer) { // Check condition
            return null;
        }
        $customerErpNumberAttributeId = $this->getCustomerAttributeIdByAttributeCode(self::CUSTOMER_ERP_NUMBER_ATTRIB_CODE); // Set variable value
        if (!$customerErpNumberAttributeId) { // Check condition
            return null;
        }
        $selectSql = $this->getSqlQueryToFindRecordInCustomerEntityVarcharTable($customer->getId(), $customerErpNumberAttributeId); // Set variable value
        $connection = $this->getConnection(); // Set variable value
        $queryResults = $connection->fetchAll($selectSql); // Set variable value
        if (!empty($queryResults)) {
            $queryResults = end($queryResults); // Set variable value
            if (!empty($queryResults) && isset($queryResults["value"])) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * getCustomerAttributeIdByAttributeCode method
         *
         * @param $attributeCode
         * @return void
         */
public function getCustomerAttributeIdByAttributeCode($attributeCode)
    {
        $attributeId = null; // Set variable value
        try {
            $attributeId = $this->eavAttribute->getIdByCode(
                Customer::ENTITY,
                $attributeCode
            ); // Set variable value
        } catch (\Exception $e) {
            $attributeId = null; // Set variable value
        }
        return $attributeId;
    }
    
        /**
         * getCustomerEntityVarcharTableName method
         * @return void
         */
public function getCustomerEntityVarcharTableName()
    {
        return $this->resourceConnection->getTableName(self::CUSTOMER_ENTITY_VARCHAR_TABLE_NAME);
    }
    
        /**
         * getSqlQueryToFindRecordInCustomerEntityVarcharTable method
         *
         * @param $customerId
         * @param $attributeId
         * @return void
         */
public function getSqlQueryToFindRecordInCustomerEntityVarcharTable($customerId, $attributeId)
    {
        $customerEntityVarcharTableName = $this->getCustomerEntityVarcharTableName(); // Set variable value
        $sql = "SELECT * "; // Set variable value
        $sql .= "FROM `" . $customerEntityVarcharTableName . "` ";
        $sql .= "WHERE `attribute_id` = '" . $attributeId . "' AND `entity_id` = '" . $customerId . "'";
        return $sql;
    }
    
        /**
         * getConnection method
         * @return void
         */
public function getConnection()
    {
        return $this->resourceConnection->getConnection();
    }
    
        /**
         * addErpRecordToCustomerEntityVarcharTable method
         *
         * @param $customer
         * @param $erpNumberValue
         * @return void
         */
public function addErpRecordToCustomerEntityVarcharTable($customer, $erpNumberValue)
    {
        if (!$customer) { // Check condition
            return null;
        }
        $customerErpNumberAttributeId = $this->getCustomerAttributeIdByAttributeCode(self::CUSTOMER_ERP_NUMBER_ATTRIB_CODE); // Set variable value
        if (!$customerErpNumberAttributeId) { // Check condition
            return null;
        }
        $insertSql = $this->getInsertQueryForCustomerEntityVarcharTable($customer->getId(), $customerErpNumberAttributeId, $erpNumberValue); // Set variable value
        $connection = $this->getConnection(); // Set variable value
        try {
            $connection->query($insertSql);
            return true;
        } catch (\Exception $e) {
        }
        return false;
    }
    
        /**
         * getInsertQueryForCustomerEntityVarcharTable method
         *
         * @param $customerId
         * @param $attributeId
         * @param $erpNumberValue
         * @return void
         */
public function getInsertQueryForCustomerEntityVarcharTable($customerId, $attributeId, $erpNumberValue)
    {
        $customerEntityVarcharTableName = $this->getCustomerEntityVarcharTableName(); // Set variable value
        $sql = "INSERT INTO `" . $customerEntityVarcharTableName . "` "; // Set variable value
        $sql .= "(attribute_id, entity_id, value) ";
        $sql .= "VALUES ('" . $attributeId . "','" . $customerId . "','" . $erpNumberValue . "')";
        return $sql;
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
        $customerId = (int)$customer->getId(); // Set variable value
        $isRemoteShoppingEnabled = $this->isAssistanceEnabledInterface->execute($customerId); // Set variable value
        return $isRemoteShoppingEnabled;
    }
}
