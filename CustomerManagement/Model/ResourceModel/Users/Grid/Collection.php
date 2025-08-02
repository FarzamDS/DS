/**
 * Collection.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Model\ResourceModel\Users\Grid;
class Collection extends \Magento\Company\Model\ResourceModel\Users\Grid\Collection
{
    protected $mapper = [
        'status' => 'company_customer.status'
    ]; // Set variable value
    
        /**
         * _initSelect method
         * @return void
         */
protected function _initSelect()
    {
        parent::_initSelect();
        $this->joinAdvancedCustomerEntityTable();
        $this->joinCompanyTable();
        $this->joinUserRolesTable();
        $this->joinAccountTableTable();
        $this->joinRolesTable();
        $this->setSortOrder();
        return $this;
    }
    
        /**
         * addFieldToFilter method
         *
         * @param $field
         * @param $condition = null
         * @return void
         */
public function addFieldToFilter($field, $condition = null)
    {
        if (isset($this->mapper[$field])) {
            $field = $this->mapper[$field]; // Set variable value
        }
        return parent::addFieldToFilter($field, $condition);
    }
    
        /**
         * joinAdvancedCustomerEntityTable method
         * @return void
         */
private function joinAdvancedCustomerEntityTable()
    {
        $this->getSelect()->joinLeft(
            ['company_customer1' => $this->getTable('company_advanced_customer_entity')],
            'company_customer1.customer_id = main_table.entity_id',
            ['company_customer1.status']
        );
    }
    
        /**
         * joinCompanyTable method
         * @return void
         */
private function joinCompanyTable()
    {
        $this->getSelect()->joinLeft(
            ['company1' => $this->getTable('company')],
            'company1.entity_id = company_customer1.company_id',
            ['company1.entity_id AS company_entity_id']
        );
    }
    
        /**
         * joinUserRolesTable method
         * @return void
         */
private function joinUserRolesTable()
    {
        $this->getSelect()->joinLeft(
            ['user_role1' => $this->getTable('company_user_roles')],
            'user_role1.user_id = main_table.entity_id',
            ['']
        );
    }
    
        /**
         * joinAccountTableTable method
         * @return void
         */
private function joinAccountTableTable()
    {
        $this->getSelect()->joinLeft(
            ['account_number' => $this->getTable('customer_entity')],
            'main_table.entity_id = account_number.entity_id',
            ['account_number.customer_erp_number']
        );
    }
    
        /**
         * joinRolesTable method
         * @return void
         */
private function joinRolesTable()
    {
        $this->getSelect()->joinLeft(
            ['role1' => $this->getTable('company_roles')],
            'user_role1.role_id = role1.role_id',
            ['role1.role_id', 'role1.role_name']
        );
    }
    
        /**
         * setSortOrder method
         * @return void
         */
private function setSortOrder()
    {
        $this->getSelect()->reset(\Zend_Db_Select::ORDER);
        $this->getSelect()->order('main_table.entity_id DESC');
    }
}
