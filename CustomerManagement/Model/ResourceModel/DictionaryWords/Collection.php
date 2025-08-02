/**
 * Collection.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\ResourceModel\DictionaryWords;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

    /**
     * Collection class
     *
     * @extends AbstractCollection
     */
class Collection extends AbstractCollection
{
	protected $_idFieldName = 'id'; // Set variable value
	protected $_eventPrefix = 'kensium_dictionary_collection'; // Set variable value
	protected $_eventObject = 'dictionary_collection'; // Set variable value
	
        /**
         * _construct method
         * @return void
         */
protected function _construct()
	{
		$this->_init(
		    'DS\CustomerManagement\Model\DictionaryWords',
            'DS\CustomerManagement\Model\ResourceModel\DictionaryWords'
        );
	}
}
