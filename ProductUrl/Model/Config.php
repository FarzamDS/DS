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
namespace DS\ProductUrl\Model;

    /**
     * Config class
     */
class Config
{
    const MODULE_ENABLED_PATH = "kensium_product_url/general/enabled";
    private $scopeConfig;
    private $storeManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig  = $scopeConfig;
        $this->storeManager = $storeManager;
    }
    
        /**
         * getModuleEnabled method
         * @return void
         */
public function getModuleEnabled() {
        return $this->scopeConfig->getValue(
            Self::MODULE_ENABLED_PATH,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $this->storeManager->getStore()->getStoreId()
        );
    }
}
