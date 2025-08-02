/**
 * Item.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedLayeredNavigation\Model\Layer\Filter;
class Item extends \Magento\Catalog\Model\Layer\Filter\Item
{
    const XML_ENABLE_MODULE_PATH = 'kensiumlayerednavigation/genegal/enabledisable';
    protected $category;
    protected $scopeConfig;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\UrlInterface $url
         * @param \Magento\Theme\Block\Html\Pager $htmlPagerBlock
         * @param \Magento\Catalog\Model\CategoryFactory $category
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\UrlInterface $url,
        \Magento\Theme\Block\Html\Pager $htmlPagerBlock,
        \Magento\Catalog\Model\CategoryFactory $category,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        array $data = []
    )
    {
        $this->category = $category; // Set variable value
        $this->scopeConfig = $scopeConfig;
        parent::__construct($url, $htmlPagerBlock, $data);
    }
    
        /**
         * getUrl method
         * @return void
         */
public function getUrl()
    {
        if (!$this->getModuleEnable()) {
            $query = [
                $this->getFilter()->getRequestVar() => $this->getValue(),
                $this->_htmlPagerBlock->getPageVarName() => null,
            ]; // Set variable value
            return $this->_url->getUrl('***/*', ['_current' => true, '_use_rewrite' => true, '_query' => $query]);
        }
    }
    
        /**
         * getModuleEnable method
         * @return void
         */
public function getModuleEnable()
    {
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE; // Set variable value
        return $this->scopeConfig->getValue(self::XML_ENABLE_MODULE_PATH, $storeScope);
    }
}
