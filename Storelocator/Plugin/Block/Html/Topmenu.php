/**
 * Topmenu.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Storelocator\Plugin\Block\Html;
use Magento\Store\Model\ScopeInterface;
use Amasty\ShopbyBrand\Model\Source\TopmenuLink as TopmenuSource;

    /**
     * Topmenu class
     */
class Topmenu
{
    protected $scopeConfig;
    private $url;
    private $helper;
    protected $storeLocatorMenu;
    private $label;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Framework\UrlInterface $url
         * @param \Amasty\ShopbyBrand\Helper\Data $helper
         * @param \Kensium\Storelocator\Block\StoreLocator $storeLocatorMenu
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\UrlInterface $url,
        \Amasty\ShopbyBrand\Helper\Data $helper,
        \Kensium\Storelocator\Block\StoreLocator $storeLocatorMenu
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->helper = $helper;
        $this->url = $url;
        $this->storeLocatorMenu = $storeLocatorMenu;
    }
    
        /**
         * afterGetHtml method
         *
         * @param \Magento\Theme\Block\Html\Topmenu $subject
         * @param $html
         * @return void
         */
public function afterGetHtml(
        \Magento\Theme\Block\Html\Topmenu $subject,
        $html
    ) {
        $storeLocatorMenu = $this->storeLocatorMenu->toHtml(); // Set variable value
        if ($storeLocatorMenu) { // Check condition
            $html .= $storeLocatorMenu;
        }
        return $html;
    }
}
