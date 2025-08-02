/**
 * CheckoutSubmitAfter.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCheckout\Observer;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Event\ObserverInterface;

    /**
     * CheckoutSubmitAfter class
     * @implements ObserverInterface
     */
class CheckoutSubmitAfter implements ObserverInterface
{
    protected $_purchasedItemFactory;
    const XML_PATH_VIRTUAL_PRODUCT_ID = 'invoice/invoice_general_settings/virtual_product_id';
    const XML_PATH_DEPOSIT_VIRTUAL_PRODUCT_ID = 'open_order/orderoverage/virtual_order_payment_product';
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
         * execute method
         *
         * @param \Magento\Framework\Event\Observer $observer
         * @return void
         */
public function execute(\Magento\Framework\Event\Observer $observer) 
    {
        $order = $observer->getEvent()->getOrder(); // Set variable value
        $orderItems = $order->getAllItems(); // Set variable value
        $canOrderSync = 1; // Set variable value
        $virtualProductIds =  $this->scopeConfig->getValue(
            self::XML_PATH_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $virtualProductSkus = explode(",", $virtualProductIds); // Set variable value
        $orderOverageProductId =  $this->scopeConfig->getValue(
            self::XML_PATH_DEPOSIT_VIRTUAL_PRODUCT_ID,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $orderOverageSkus  = explode(",", $orderOverageProductId); // Set variable value
        foreach ($orderItems as $item) { // Iterate through items
            if (in_array($item->getSku(), $virtualProductSkus) || in_array($item->getSku(), $orderOverageSkus) ) {
                $order->setCanResync(0);
            }
        }
    }
}
