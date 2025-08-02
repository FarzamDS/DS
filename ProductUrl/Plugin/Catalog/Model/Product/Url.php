/**
 * Url.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ProductUrl\Plugin\Catalog\Model\Product;

    /**
     * Url class
     */
class Url
{
    private $urlFactory;
    private $storeManager;
    private $config;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\UrlFactory $urlFactory
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Kensium\ProductUrl\Model\Config $config
         * @return void
         */
public function __construct(
        \Magento\Framework\UrlFactory $urlFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Kensium\ProductUrl\Model\Config $config
    ) {
        $this->urlFactory = $urlFactory;
        $this->storeManager = $storeManager;
        $this->config = $config;
    }
    
        /**
         * afterGetProductUrl method
         *
         * @param \Magento\Catalog\Model\Product\Url $subject
         * @param $result
         * @param $product
         * @param $routeParams
         * @return void
         */
public function afterGetProductUrl(
        \Magento\Catalog\Model\Product\Url $subject,
                                           $result,
                                           $product,
                                           $routeParams
    ) {
        if(!$this->config->getModuleEnabled()){
            return $result;
        }
        $storeId = $product->getStoreId(); // Set variable value
        if (isset($routeParams['_scope'])) {
            $storeId = $this->storeManager->getStore($routeParams['_scope'])->getId(); // Set variable value
        }
        if ($storeId != $this->storeManager->getStore()->getId()) {
            $routeParams['_scope_to_url'] = true;
        }
        $routePath = 'products/' . $product->getRequestPath(); // Set variable value
        $routeParams['id'] = $product->getId();
        $url = $this->urlFactory->create()->setScope($storeId); // Set variable value
        return $url->getUrl($routePath);
    }
}
