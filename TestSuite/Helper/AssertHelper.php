/**
 * AssertHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Store\Model\StoreManagerInterface;
use DS\TestSuite\Helper\Company;
use PHPUnit\Framework\Assert;
use Magento\Framework\App\Bootstrap;

    /**
     * AssertHelper class
     *
     * @extends Assert
     */
class AssertHelper extends Assert
{
    protected $objectManager;
    
        /**
         * getObjectManager method
         * @return void
         */
public function getObjectManager(){
        if ($this->objectManager == null) { // Check condition
            $bootstrap = Bootstrap::create(BP, $_SERVER); // Set variable value
            $this->objectManager = $bootstrap->getObjectManager();
        }
        return $this->objectManager;
    }
    
        /**
         * setArea method
         *
         * @param $areacode
         * @param $objectManager
         * @return void
         */
public function setArea($areacode, $objectManager){
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        $state->setAreaCode($areacode);
    }
