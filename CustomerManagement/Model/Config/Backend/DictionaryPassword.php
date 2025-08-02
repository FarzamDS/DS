/**
 * DictionaryPassword.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Config\Backend;
use DS\CustomerManagement\Model\DictionaryWordsFactory;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value as ConfigValue;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\App\ResourceConnection;

    /**
     * DictionaryPassword class
     *
     * @extends ConfigValue
     */
class DictionaryPassword extends ConfigValue
{
    const TABLE_NAME = 'kensium_dictionary';
    private $dictionaryFactory;
    private $resourceConnection;
    
        /**
         * __construct method
         *
         * @param ResourceConnection $resourceConnection
         * @param Context $context
         * @param Registry $registry
         * @param ScopeConfigInterface $config
         * @param TypeListInterface $cacheTypeList
         * @param AbstractResource $resource = null
         * @param AbstractDb $resourceCollection = null
         * @param DictionaryWordsFactory $dictionaryFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        ResourceConnection $resourceConnection,
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        AbstractResource $resource = null,
        AbstractDb $resourceCollection = null,
        DictionaryWordsFactory $dictionaryFactory,
        array $data = []
    ) {
        $this->resourceConnection = $resourceConnection; // Set variable value
        $this->dictionaryFactory = $dictionaryFactory;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }
    
        /**
         * beforeSave method
         * @return void
         */
public function beforeSave()
    {
        $word = ''; // Set variable value
        $value = $this->getValue(); // Set variable value
        if ($value != "") { // Check condition
            $connection = $this->resourceConnection->getConnection(); // Set variable value
            $tableName = $this->resourceConnection->getTableName(self::TABLE_NAME); // Set variable value
            $words = explode(",", $value); // Set variable value
            $collection = $this->dictionaryFactory->create()->getCollection(); // Set variable value
            foreach ($collection as $myitem) { // Iterate through items
                $myitem->delete();
            }
            if (count($words) > 0) {
                foreach ($words as $word) { // Iterate through items
                    $sql = "Insert Into " . $tableName . " (word) Values ('" . $word . "')"; // Set variable value
                    $connection->query($sql);
                }
            } else {
                $sql = "Insert Into " . $tableName . " (word) Values (" . $word . ")"; // Set variable value
                $connection->query($sql);
            }
        }
        $this->setValue();
    }
    
        /**
         * _afterLoad method
         * @return void
         */
protected function _afterLoad()
    {
        $value = $this->getValue(); // Set variable value
        if($value==""){ // Check condition
            $mycollection = $this->dictionaryFactory->create(); // Set variable value
            $collection = $mycollection->getCollection(); // Set variable value
            $dictionary = array(); // Set variable value
            foreach ($collection as $words) { // Iterate through items
                $dictionary[]=$words['word'];
            }
            $this->setValue(implode(',',$dictionary));
        }
    }
}
