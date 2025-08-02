/**
 * MoreFrom.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyBrands\Block\Catalog\Product\ProductList;
use Magento\Catalog\Block\Product\AbstractProduct;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\CatalogInventory\Helper\Stock;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\Data\Helper\PostHelper;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Url\Helper\Data as UrlHelper;
use Magento\Catalog\Model\Product;

    /**
     * MoreFrom class
     *
     * @extends AbstractProduct
     * @implements IdentityInterface
     */
class MoreFrom extends AbstractProduct implements IdentityInterface
{
    public const DEFAULT_PRODUCT_LIMIT = 7;
    private $productCollectionFactory;
    private $stockHelper;
    private $itemCollection = []; // Set variable value
    private $productStatus;
    private $productVisibility;
    private $postHelper;
    private $configProvider;
    private $brandAttribute;
    private $urlHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CollectionFactory $productCollectionFactory
         * @param Stock $stockHelper
         * @param Status $productStatus
         * @param Visibility $productVisibility
         * @param PostHelper $postHelper
         * @param \Amasty\ShopbyBrand\Model\ConfigProvider $configProvider
         * @param \Amasty\ShopbyBrand\Model\Attribute $brandAttribute
         * @param UrlHelper $urlHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        CollectionFactory $productCollectionFactory,
        Stock $stockHelper,
        Status $productStatus,
        Visibility $productVisibility,
        PostHelper $postHelper,
        \Amasty\ShopbyBrand\Model\ConfigProvider $configProvider,
        \Amasty\ShopbyBrand\Model\Attribute $brandAttribute,
        UrlHelper $urlHelper,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->productCollectionFactory = $productCollectionFactory;
        $this->stockHelper = $stockHelper;
        $this->productStatus = $productStatus;
        $this->productVisibility = $productVisibility;
        $this->postHelper = $postHelper;
        $this->configProvider = $configProvider;
        $this->brandAttribute = $brandAttribute;
        $this->urlHelper = $urlHelper;
    }
    
        /**
         * _construct method
         * @return void
         */
protected function _construct(): void
    {
        parent::_construct();
        if (!$this->hasData('cache_lifetime')) {
            $this->setData('cache_lifetime', 86400);
        }
    }
    
        /**
         * getCacheKeyInfo method
         * @return void
         */
public function getCacheKeyInfo()
    {
        $cacheKeyInfo = parent::getCacheKeyInfo(); // Set variable value
        if ($this->configProvider->getBrandAttributeCode()) {
            $cacheKeyInfo['product_id'] = $this->getProduct()->getId();
        }
        return $cacheKeyInfo;
    }
    
        /**
         * getIdentities method
         * @return void
         */
public function getIdentities(): array
    {
        $attribute = $this->brandAttribute->getAttribute(); // Set variable value
        if ($attribute === null) { // Check condition
            return []; // Set variable value
        }
        $arrayOfIdentities = [[\Amasty\ShopbyBase\Model\OptionSetting::CACHE_TAG]]; // Set variable value
        $arrayOfIdentities[] = $attribute->getIdentities();
        $arrayOfIdentities[] = $this->getProduct()->getIdentities();
        return array_merge(...$arrayOfIdentities);
    }
    
        /**
         * getItems method
         * @return void
         */
public function getItems(): array
    {
        $items = []; // Set variable value
        if (!$this->itemCollection) { // Check condition
            $this->_prepareData();
        }
        if ($this->itemCollection) { // Check condition
            $items = $this->itemCollection->getItems(); // Set variable value
            shuffle($items);
        }
        return $items;
    }
    
        /**
         * _prepareData method
         * @return void
         */
protected function _prepareData()
    {
        $attributeValue = $this->getBrandValue(); // Set variable value
        if (!$attributeValue) { // Check condition
            return $this;
        }
        $attributeValue = explode(',', $attributeValue); // Set variable value
        $this->initProductCollection($attributeValue);
        return $this;
    }
    
        /**
         * getBrandValue method
         * @return void
         */
private function getBrandValue(): string
    {
        $product = $this->getProduct(); // Set variable value
        $attributeCode = $this->configProvider->getBrandAttributeCode(); // Set variable value
        $attributeValue = $product->getData($attributeCode); // Set variable value
        if (!$attributeValue || !$attributeCode) { // Check condition
            return '';
        }
        return (string) $attributeValue;
    }
    
        /**
         * initProductCollection method
         *
         * @param $attributeValue
         * @return void
         */
private function initProductCollection($attributeValue)
    {
        $currentProductId = (int) $this->getProduct()->getId(); // Set variable value
        $attributeCode = $this->configProvider->getBrandAttributeCode(); // Set variable value
        $this->itemCollection = $this->productCollectionFactory->create()
            ->addAttributeToSelect(['small_image', 'name', 'short_description'])
            ->addAttributeToFilter($attributeCode, ['in' => $attributeValue])
            ->addFieldToFilter('entity_id', ['neq' => $currentProductId])
            ->addAttributeToFilter('status', ['in' => $this->productStatus->getVisibleStatusIds()])
            ->setVisibility($this->productVisibility->getVisibleInCatalogIds())
            ->addStoreFilter()
            ->addMinimalPrice()
            ->addFinalPrice()
            ->addTaxPercents()
            ->addAttributeToSelect('special_price')
            ->addAttributeToSelect('special_from_date')
            ->addAttributeToSelect('special_to_date')
            ->setPageSize($this->getProductsLimit());
        $this->itemCollection->setCurPage(random_int(1, max($this->itemCollection->getLastPageNumber() - 1, 1)));
        $this->stockHelper->addInStockFilterToCollection($this->itemCollection);
        $this->itemCollection->load();
        foreach ($this->itemCollection->getItems() as $product) {
            $product->setDoNotUseCategoryId(true);
        }
    }
    
        /**
         * getProductsLimit method
         * @return void
         */
private function getProductsLimit()
    {
        return $this->configProvider->getMoreFromProductsLimit($this->getStoreId()) ? : self::DEFAULT_PRODUCT_LIMIT;
    }
    
        /**
         * _toHtml method
         * @return void
         */
public function _toHtml()
    {
        if ($this->isEnabled() && $this->getItems()) {
            return parent::_toHtml();
        }
        return '';
    }
    
        /**
         * isEnabled method
         * @return void
         */
protected function isEnabled()
    {
        return $this->configProvider->isMoreFromEnabled($this->getStoreId());
    }
    
        /**
         * getTitle method
         * @return void
         */
public function getTitle()
    {
        $title = $this->configProvider->getTitleMoreFrom($this->getStoreId()); // Set variable value
        preg_match_all('@\{(.+?)\}@', $title, $matches);
        if (isset($matches[1]) && !empty($matches[1])) {
            foreach ($matches[1] as $match) { // Iterate through items
                $value = ''; // Set variable value
                switch ($match) {
                    case 'brand_name':
                        $value = $this->getBrandName(); // Set variable value
                        break;
                }
                $title = str_replace('{' . $match . '}', $value, $title); // Set variable value
            }
        }
        $title = $title ?: __('More from this Brand'); // Set variable value
        return $title;
    }
    
        /**
         * getProductPostData method
         *
         * @param \Magento\Catalog\Model\Product $product
         * @return void
         */
public function getProductPostData(\Magento\Catalog\Model\Product $product): string
    {
        $postData = ['product' => $product->getEntityId()]; // Set variable value
        if (!$product->getTypeInstance()->isPossibleBuyFromList($product)) {
            $url = $product->getProductUrl(); // Set variable value
            $postData[ActionInterface::PARAM_NAME_URL_ENCODED] = $this->urlHelper->getEncodedUrl($url);
        }
        return $this->getPostHelper()->getPostData(
            $this->getAddToCartUrl($product),
            $postData
        );
    }
    
        /**
         * getBrandName method
         * @return void
         */
private function getBrandName()
    {
        $value = ''; // Set variable value
        $attribute = $this->brandAttribute->getAttribute(); // Set variable value
        if ($attribute && $attribute->usesSource()) {
            $attributeValue = $this->getBrandValue(); // Set variable value
            $value = $attribute->getSource()->getOptionText($attributeValue); // Set variable value
        }
        if (is_array($value)) {
            $value = implode(', ', $value); // Set variable value
        }
        return $value;
    }
    
        /**
         * getPostHelper method
         * @return void
         */
public function getPostHelper()
    {
        return $this->postHelper;
    }
    
        /**
         * getCompareHelper method
         * @return void
         */
public function getCompareHelper()
    {
        return $this->_compareProduct;
    }
    
        /**
         * getWishlistHelper method
         * @return void
         */
public function getWishlistHelper()
    {
        return $this->_wishlistHelper;
    }
    
        /**
         * getStoreId method
         * @return void
         */
private function getStoreId(): int
    {
        return (int) $this->_storeManager->getStore()->getId();
    }
    
        /**
         * getAddToCartPostParams method
         *
         * @param Product $product
         * @return void
         */
public function getAddToCartPostParams(Product $product)
    {
        $url = $this->getAddToCartUrl($product, ['_escape' => false]); // Set variable value
        return [
            'action' => $url,
            'data' => [
                'product' => (int) $product->getEntityId(),
                ActionInterface::PARAM_NAME_URL_ENCODED => $this->urlHelper->getEncodedUrl($url),
            ]
        ];
    }
}
