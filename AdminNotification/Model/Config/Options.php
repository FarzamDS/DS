/**
 * Options.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AdminNotification\Model\Config;
use Magento\Framework\Option\ArrayInterface;
use Magento\User\Model\ResourceModel\User\CollectionFactory;

    /**
     * Options class
     * @implements ArrayInterface
     */
class Options implements ArrayInterface
{
    protected $_userFactory;
    
        /**
         * __construct method
         *
         * @param CollectionFactory $userFactory
         * @return void
         */
public function __construct(
        CollectionFactory $userFactory
    ){
        $this->_userFactory = $userFactory;
    }
    
        /**
         * toOptionArray method
         * @return void
         */
public function toOptionArray()
    {
        $adminUsers = []; // Set variable value
        foreach ($this->_userFactory->create() as $user) {
            $adminUsers[] = [
                'value' => $user->getId(),
                'label' => $user->getName()
            ];
        }
        return $adminUsers;
    }
}
