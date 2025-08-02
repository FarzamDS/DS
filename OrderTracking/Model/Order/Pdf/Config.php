/**
 * Config.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Model\Order\Pdf;

    /**
     * Config class
     */
class Config
{
    protected $_dataStorage;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\Config\DataInterface $dataStorage
         * @return void
         */
public function __construct(\Magento\Framework\Config\DataInterface $dataStorage)
    {
        $this->_dataStorage = $dataStorage;
    }
    
        /**
         * getRenderersPerProduct method
         *
         * @param $pageType
         * @return void
         */
public function getRenderersPerProduct($pageType)
    {
        return $this->_dataStorage->get("renderers/{$pageType}", []);
    }
    
        /**
         * getTotals method
         * @return void
         */
public function getTotals()
    {
        return $this->_dataStorage->get('totals', []);
    }
}
