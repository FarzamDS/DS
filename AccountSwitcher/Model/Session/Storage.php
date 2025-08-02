/**
 * Storage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace kensium\SwitchAccount\Model\Session;
class Storage extends \Magento\Framework\Session\Storage
{
    
        /**
         * __construct method
         *
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param $namespace = 'mastersession'
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        $namespace = 'mastersession',
        array $data = []
    ) {
        parent::__construct($namespace, $data); // Set variable value
    }
