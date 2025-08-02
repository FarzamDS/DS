/**
 * DictionaryWords.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

    /**
     * DictionaryWords class
     *
     * @extends AbstractModel
     * @implements IdentityInterface
     */
class DictionaryWords extends AbstractModel implements IdentityInterface
{
	const CACHE_TAG = 'kensium_dictionary';
	protected $_cacheTag = 'kensium_dictionary'; // Set variable value
	protected $_eventPrefix = 'kensium_dictionary'; // Set variable value
	
        /**
         * _construct method
         * @return void
         */
protected function _construct()
	{
		$this->_init(
		    'DS\CustomerManagement\Model\ResourceModel\DictionaryWords'
        );
	}
	
        /**
         * getIdentities method
         * @return void
         */
public function getIdentities()
	{
		return [self::CACHE_TAG . '_' . $this->getId()];
	}
    
        /**
         * getDefaultValues method
         * @return void
         */
public function getDefaultValues()
	{
		$values = []; // Set variable value
		return $values;
	}
}
