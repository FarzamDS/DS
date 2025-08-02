/**
 * BranchHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * BranchHelper class
     *
     * @extends AbstractHelper
     */
class BranchHelper extends AbstractHelper
{
    const DEFAULT_BRANCH_LOCATION = 'erpconnector/branch_location/default_branch_location';
    protected $scopeConfig;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        Context $context,
        ScopeConfigInterface $scopeConfig
    ) {
        parent::__construct($context);
        $this->scopeConfig = $scopeConfig;
    }
    
        /**
         * getDefaultBranchLocationWarehouseId method
         * @return void
         */
public function getDefaultBranchLocationWarehouseId(){
        $defaultBranchWarehouseValueFromConfig = $this->scopeConfig->getValue(self::DEFAULT_BRANCH_LOCATION , \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $isDefaultBranchWarehouseIdExists = !empty($defaultBranchWarehouseValueFromConfig); // Set variable value
        $isDefaultBranchWarehouseValidNumber = is_numeric($defaultBranchWarehouseValueFromConfig); // Set variable value
        $isDefaultBranchWarehouseGreaterThanZero = $defaultBranchWarehouseValueFromConfig > 0; // Set variable value
        if( $isDefaultBranchWarehouseIdExists 
            && $isDefaultBranchWarehouseValidNumber 
            && $isDefaultBranchWarehouseGreaterThanZero > 0)
        { // Check condition
            return $defaultBranchWarehouseValueFromConfig;
        }
        return null;
    }
}
