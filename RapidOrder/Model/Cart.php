/**
 * Cart.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\RapidOrder\Model;
use Magento\AdvancedCheckout\Helper\Data;
use Magento\AdvancedCheckout\Model\IsProductInStockInterface;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
class Cart extends \Magento\AdvancedCheckout\Model\Cart
{
    private $service;
    protected $scopeConfig;
    const ERP_ERROR = 'erp_error';
    const PRICE_QUANTITY_ERROR = 'price_quantity_error';
    const XML_PATH_CART_ERROR = 'erpconnector/cart_message/cart_message_text';
    const XML_PATH_ERP_ERROR = 'erpconnector/configerp/erp_failed_message';
    protected $currencyExtend;
    
        /**
         * __construct method
         *
         * @param \Magento\Checkout\Model\Cart $cart
         * @param \Magento\Framework\Message\Factory $messageFactory
         * @param \Magento\Framework\Event\ManagerInterface $eventManager
         * @param Data $checkoutData
         * @param \Magento\Catalog\Model\Product\OptionFactory $optionFactory
         * @param \Magento\Wishlist\Model\WishlistFactory $wishlistFactory
         * @param \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Framework\Locale\FormatInterface $localeFormat
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param \Magento\Catalog\Model\ProductTypes\ConfigInterface $productTypeConfig
         * @param \Magento\Catalog\Model\Product\CartConfiguration $productConfiguration
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\CatalogInventory\Api\StockRegistryInterface $stockRegistry
         * @param \Magento\CatalogInventory\Api\StockStateInterface $stockState
         * @param \Magento\CatalogInventory\Helper\Stock $stockHelper
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Quote\Model\QuoteFactory $quoteFactory
         * @param \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency
         * @param \Magento\Catalog\Helper\Image $imageHelper
         * @param \Magento\QuickOrder\Model\CatalogPermissions\Permissions $permissions
         * @param $itemFailedStatus
         * @param array $data
         * @param \Magento\Framework\Serialize\Serializer\Json $serializer
         * @param \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder
         * @param IsProductInStockInterface $isProductInStock
         * @param Service $service
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Framework\Message\Factory $messageFactory,
        \Magento\Framework\Event\ManagerInterface $eventManager,
        Data $checkoutData,
        \Magento\Catalog\Model\Product\OptionFactory $optionFactory,
        \Magento\Wishlist\Model\WishlistFactory $wishlistFactory,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Locale\FormatInterface $localeFormat,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        \Magento\Catalog\Model\ProductTypes\ConfigInterface $productTypeConfig,
        \Magento\Catalog\Model\Product\CartConfiguration $productConfiguration,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\CatalogInventory\Api\StockRegistryInterface $stockRegistry,
        \Magento\CatalogInventory\Api\StockStateInterface $stockState,
        \Magento\CatalogInventory\Helper\Stock $stockHelper,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Quote\Model\QuoteFactory $quoteFactory,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \Magento\Catalog\Helper\Image $imageHelper,
        \Magento\QuickOrder\Model\CatalogPermissions\Permissions $permissions,
        $itemFailedStatus,
        array $data,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        IsProductInStockInterface $isProductInStock,
        Service $service,
        ScopeConfigInterface $scopeConfig
    ) {
        if(empty($itemFailedStatus)){
            $itemFailedStatus = Data::ADD_ITEM_STATUS_FAILED_SKU; // Set variable value
        }
        parent::__construct(
            $cart,
            $messageFactory,
            $eventManager,
            $checkoutData,
            $optionFactory,
            $wishlistFactory,
            $quoteRepository,
            $storeManager,
            $localeFormat,
            $messageManager,
            $productTypeConfig,
            $productConfiguration,
            $customerSession,
            $stockRegistry,
            $stockState,
            $stockHelper,
            $productRepository,
            $quoteFactory,
            $itemFailedStatus,
            $data,
            $serializer,
            $searchCriteriaBuilder,
            $isProductInStock
        );
        $this->service = $service;
        $this->scopeConfig = $scopeConfig;
        $this->currencyExtend = $priceCurrency;
    }
    
        /**
         * prepareAddProductBySku method
         *
         * @param $sku
         * @param $qty
         * @param $config = []
         * @return void
         */
public function prepareAddProductBySku($sku, $qty, $config = [])
    {
        $affectedItems = $this->getAffectedItems(); // Set variable value
        if (isset($affectedItems[$sku])) {
            if (empty($qty)) {
                $product = $this->_loadProductWithOptionsBySku($sku, $config); // Set variable value
                if ($product) { // Check condition
                    $qty = $this->getProductDefaultQty($product); // Set variable value
                }
            }
            if (!empty($affectedItems[$sku]['qty'])) {
                $qty += $affectedItems[$sku]['qty'];
            }
            unset($affectedItems[$sku]);
            $this->setAffectedItems($affectedItems);
        }
        $checkedItem = $this->checkItem($sku, $qty, $config); // Set variable value
        $code = $checkedItem['code']; // Set variable value
        unset($checkedItem['code']);
        $price = 'Please Log In or Register to view product pricing and inventory.'; // Set variable value
        if($this->customerSession->isLoggedIn()) {
            if(empty($qty)){
                $qty = 1; // Set variable value
            }
            $response = $this->service->getService('getPrice')->call($this->prepareRequestData($sku)); // Set variable value
            if (!$response['is_successful']) { // Check condition
                $code = self::ERP_ERROR; // Set variable value
            }
            if (isset($response[$sku]['qtybreaks'])) {
                foreach ($response[$sku]['qtybreaks'] as $items) { // Iterate through items
                    if ($items['qtybreak'] == 1) { // Check condition
                        $price = $items['qtyprice']; // Set variable value
                    }
                    if ($qty >= $items['qtybreak']) { // Check condition
                        $price = $items['qtyprice']; // Set variable value
                    }
                }
            }
            if ($price <= 0 || ($response[$sku]['branchstock'] <= $qty && $response[$sku]['allowbo'] === 'false')) {
                $code = self::PRICE_QUANTITY_ERROR; // Set variable value
                $price = 'CALL FOR PRICING AND AVAILABILITY'; // Set variable value
            } else {
                $currencySymbol = $this->currencyExtend->getCurrencySymbol(); // Set variable value
                $price = round($price,2); // Set variable value
                $price = $currencySymbol.$price; // Set variable value
            }
        }
        $checkedItem['price'] = $price;
        return $this->_addAffectedItem($checkedItem, $code);
    }
    
        /**
         * getResultMessage method
         *
         * @param $code
         * @return void
         */
protected function getResultMessage($code)
    {
        $message = $this->_checkoutData->getMessage($code); // Set variable value
        if (($message === '') && ($code === Data::ADD_ITEM_STATUS_FAILED_QTY_INCREMENTS)) {
            $message = __('You should correct the quantity for the product.'); // Set variable value
        }
        if ($code === Data::ADD_ITEM_STATUS_FAILED_OUT_OF_STOCK) { // Check condition
            $message = __('The SKU is out of stock.'); // Set variable value
        }
        if ($code === Data::ADD_ITEM_STATUS_FAILED_QTY_ALLOWED) { // Check condition
            $message = __('We don\'t have the quantity you requested.'); // Set variable value
        }
        if ($code === self::ERP_ERROR) { // Check condition
            $erpErrorMessage = $this->scopeConfig->getValue(
                self::XML_PATH_ERP_ERROR,
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
            $message = __($erpErrorMessage); // Set variable value
        }
        if ($code === self::PRICE_QUANTITY_ERROR) { // Check condition
            $cartErrorMessage = $this->scopeConfig->getValue(
                self::XML_PATH_CART_ERROR,
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
            $message = __($cartErrorMessage); // Set variable value
        }
        return (string) $message;
    }
    
        /**
         * prepareRequestData method
         *
         * @param $sku
         * @return void
         */
public function prepareRequestData($sku)
    {
        $requestBody ['skus'][] = [
            'sku' => $sku, 'qty' => 1
        ];
        return $requestBody;
    }
}
