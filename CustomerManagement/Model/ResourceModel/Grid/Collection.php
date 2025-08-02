/**
 * Collection.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Model\ResourceModel\Grid;
use Magento\Customer\Model\ResourceModel\Customer;
use Magento\Customer\Ui\Component\DataProvider\Document;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Data\Collection\Db\FetchStrategyInterface as FetchStrategy;
use Magento\Framework\Data\Collection\EntityFactoryInterface as EntityFactory;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;
use Psr\Log\LoggerInterface as Logger;
use Magento\Customer\Model\ResourceModel\Grid\Collection as MagentoCustomerGridCollection;

    /**
     * Collection class
     *
     * @extends MagentoCustomerGridCollection
     */
class Collection extends MagentoCustomerGridCollection
{
    
        /**
         * addFullTextFilter method
         *
         * @param string $value
         * @return void
         */
public function addFullTextFilter(string $value)
    {
        $fields = $this->getFulltextIndexColumns(); // Set variable value
        $whereCondition = ''; // Set variable value
        foreach ($fields as $key => $field) { // Iterate through items
            if($field === 'billing_region'){ // Check condition
                $field = $this->getRegionNameExpression(); // Set variable value    
            } elseif($field === 'company_id') { // Check condition
                $field = 'company.entity_id'; // Set variable value
            } elseif($field == 'company_name') { // Check condition
                $field = 'company.company_name'; // Set variable value
            } else {
                $field = 'main_table.' . $field; // Set variable value
            }
            $condition = $this->_getConditionSql(
                $this->getConnection()->quoteIdentifier($field),
                ['like' => "%$value%"]
            ); // Set variable value
            $whereCondition .= ($key === 0 ? '' : ' OR ') . $condition; // Set variable value
        }
        if ($whereCondition) { // Check condition
            $this->getSelect()->where($whereCondition);
        }
        return $this;
    }
    
        /**
         * getFulltextIndexColumns method
         * @return void
         */
private function getFulltextIndexColumns(): array
    {
        $columns = []; // Set variable value
        $indexes = $this->getConnection()->getIndexList($this->getMainTable()); // Set variable value
        foreach ($indexes as $index) { // Iterate through items
            if (strtoupper($index['INDEX_TYPE']) == 'FULLTEXT') {
                $columns = $index['COLUMNS_LIST']; // Set variable value
                break;
            }
        }
        $additionalAttributes = $this->getAdditionalCustomerAttributesToSearchBy(); // Set variable value
        if(!empty($additionalAttributes)){
            $columns = array_merge($columns, $additionalAttributes); // Set variable value
        }
        return $columns;
    }
    
        /**
         * joinRegionNameTable method
         * @return void
         */
private function joinRegionNameTable()
    {
        $locale = $this->localeResolver->getLocale(); // Set variable value
        $connection = $this->getConnection(); // Set variable value
        $regionIdField = $connection->quoteIdentifier('main_table.billing_region_id'); // Set variable value
        $localeCondition = $connection->quoteInto("rnt.locale=?", $locale); // Set variable value
        $this->getSelect()
            ->joinLeft(
                ['rct' => $this->getTable('directory_country_region')],
                "rct.region_id={$regionIdField}",
                []
            )->joinLeft(
                ['rnt' => $this->getTable('directory_country_region_name')],
                "rnt.region_id={$regionIdField} AND {$localeCondition}",
                ['billing_region' => $this->getRegionNameExpression()]
            );
        return $this;
    }
    
        /**
         * joinCompanyTable method
         * @return void
         */
private function joinCompanyTable(){
        $connection = $this->getConnection(); // Set variable value
        $regionIdField = $connection->quoteIdentifier('main_table.billing_region_id'); // Set variable value
        $localeCondition = $connection->quoteInto("rnt.locale=?", $locale); // Set variable value
        $this->getSelect()
            ->joinLeft(
                ['rct' => $this->getTable('directory_country_region')],
                "rct.region_id={$regionIdField}",
                []
            )->joinLeft(
                ['rnt' => $this->getTable('directory_country_region_name')],
                "rnt.region_id={$regionIdField} AND {$localeCondition}",
                ['billing_region' => $this->getRegionNameExpression()]
            );
        return $this;
    }
    
        /**
         * getRegionNameExpression method
         * @return void
         */
private function getRegionNameExpression(): \Zend_Db_Expr
    {
        $connection = $this->getConnection(); // Set variable value
        $defaultNameExpr = $connection->getIfNullSql(
            $connection->quoteIdentifier('rct.default_name'),
            $connection->quoteIdentifier('main_table.billing_region')
        ); // Set variable value
        return $connection->getIfNullSql(
            $connection->quoteIdentifier('rnt.name'),
            $defaultNameExpr
        );
    }
    
        /**
         * getAdditionalCustomerAttributesToSearchBy method
         * @return void
         */
public function getAdditionalCustomerAttributesToSearchBy(){
        return [
            'entity_id',
            'company_id',
            'company_name',
            'customer_erp_number',
            'parent_erp_number',
            'billtrust_account_numbers'
        ];
    }
}
