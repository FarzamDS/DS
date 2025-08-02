/**
 * Cart.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\PaymentTerms\CustomerData;
use Magento\Customer\CustomerData\SectionSourceInterface;
class Cart extends \Magento\Checkout\CustomerData\Cart
{
    protected $checkoutSession;
    protected $checkoutCart;
    protected $catalogUrl;
    protected $quote = null; // Set variable value
    protected $checkoutHelper;
    protected $itemPoolInterface;
    protected $summeryCount;
    protected $layout;
    protected $payementTermshelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Checkout\Model\Session $checkoutSession
         * @param \Magento\Catalog\Model\ResourceModel\Url $catalogUrl
         * @param \Magento\Checkout\Model\Cart $checkoutCart
         * @param \Magento\Checkout\Helper\Data $checkoutHelper
         * @param \Magento\Checkout\CustomerData\ItemPoolInterface $itemPoolInterface
         * @param \Magento\Framework\View\LayoutInterface $layout
         * @param \Kensium\PayementTerms\Helper\Data $payementTermshelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Catalog\Model\ResourceModel\Url $catalogUrl,
        \Magento\Checkout\Model\Cart $checkoutCart,
        \Magento\Checkout\Helper\Data $checkoutHelper,
        \Magento\Checkout\CustomerData\ItemPoolInterface $itemPoolInterface,
        \Magento\Framework\View\LayoutInterface $layout,
        \Kensium\PayementTerms\Helper\Data $payementTermshelper,
        array $data = []
    ) {
        $this->checkoutSession = $checkoutSession; // Set variable value
        $this->catalogUrl = $catalogUrl;
        $this->checkoutCart = $checkoutCart;
        $this->checkoutHelper = $checkoutHelper;
        $this->itemPoolInterface = $itemPoolInterface;
        $this->layout = $layout;
        $this->payementTermshelper = $payementTermshelper;
        parent::__construct($checkoutSession,$catalogUrl,$checkoutCart,$checkoutHelper,$itemPoolInterface,$layout,$data);
    }
    
        /**
         * canPlaceOrder method
         * @return void
         */
public function canPlaceOrder() {
        return $this->payementTermshelper->getCustomerHasTermPlan();
    }
    
        /**
         * getSectionData method
         * @return void
         */
public function getSectionData()
    {
        $totals = $this->getQuote()->getTotals(); // Set variable value
        $subtotalAmount = $totals['subtotal']->getValue(); // Set variable value
        $canPlaceOrder = 0; // Set variable value
        $no_payment_terms_message = $this->payementTermshelper->getNoPaymentMessage(); // Set variable value
        $hasVirtualItems = $this->payementTermshelper->hasVirtualProduct(); // Set variable value
        if ($this->canPlaceOrder() || $hasVirtualItems) {
            $canPlaceOrder = 1; // Set variable value
        }
        return [
            'summary_count' => $this->getSummaryCount(),
            'subtotalAmount' => $subtotalAmount,
            'nopaymentmessage' => $no_payment_terms_message,
            'subtotal' => isset($totals['subtotal'])
                ? $this->checkoutHelper->formatPrice($subtotalAmount)
                : 0,
            'possible_onepage_checkout' => $canPlaceOrder, 
            'can_place_order' => $this->canPlaceOrder(),
            'items' => $this->getRecentItems(),
            'extra_actions' => $this->layout->createBlock(\Magento\Catalog\Block\ShortcutButtons::class)->toHtml(),
            'isGuestCheckoutAllowed' => $this->isGuestCheckoutAllowed(),
            'website_id' => $this->getQuote()->getStore()->getWebsiteId(),
            'storeId' => $this->getQuote()->getStore()->getStoreId()
        ];
    }
}
