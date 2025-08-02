/**
 * Config.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\StoreToggle\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

    /**
     * Config class
     *
     * @extends AbstractHelper
     */
class Config extends AbstractHelper
{
    const XML_PATH_ENABLED = 'tooglesection/togglesettings/enabledisable';
    
        /**
         * isPhase2Enable method
         * @return void
         */
public function isPhase2Enable()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
}
