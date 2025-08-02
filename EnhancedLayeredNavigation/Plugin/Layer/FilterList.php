/**
 * FilterList.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedLayeredNavigation\Plugin\Layer;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * FilterList class
     */
class FilterList
{
    const XML_PATH_FILTER_LIMIT = 'kensiumlayerednavigation/filter/filtercount';
    protected $scopeConfig;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig
    )
    {
        $this->scopeConfig = $scopeConfig;
    }
    
        /**
         * afterGetFilters method
         *
         * @param \WeltPixel\LayeredNavigation\Block\Navigation $subject
         * @param $result
         * @return void
         */
public function afterGetFilters(\WeltPixel\LayeredNavigation\Block\Navigation $subject, $result)
    {
        $maxCount = $this->scopeConfig->getValue(
            self::XML_PATH_FILTER_LIMIT,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $filteredResult = []; // Set variable value
        $i = 0; // Set variable value
        foreach($result as $r) { // Iterate through items
            if($i>$maxCount) { // Check conditioncontinue;}
            $i++;
            $filteredResult[] = $r;
        }
        return $filteredResult;
    }
}
