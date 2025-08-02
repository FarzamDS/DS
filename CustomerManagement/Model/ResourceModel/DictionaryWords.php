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
namespace DS\CustomerManagement\Model\ResourceModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;

    /**
     * DictionaryWords class
     *
     * @extends AbstractDb
     */
class DictionaryWords extends AbstractDb
{
    
        /**
         * __construct method
         *
         * @param Context $context
         * @return void
         */
public function __construct(
		Context $context
	) {
		parent::__construct($context);
	}
    
        /**
         * _construct method
         * @return void
         */
protected function _construct()
	{
		$this->_init(
		    'kensium_dictionary',
            'id'
        );
	}
}
