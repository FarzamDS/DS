/**
 * Index.php
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Controller\Cart;
use Magento\Catalog\Controller\Product\View\ViewInterface;
use Magento\Checkout\Model\Cart as CustomerCart;
Class Index extends \Magento\Checkout\Controller\Cart\Index
{
    protected $resultPageFactory;
    protected $payementTermshelper;
    protected $messageManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Checkout\Model\Session $checkoutSession
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator
         * @param \Magento\Checkout\Model\Cart $cart
         * @param \Kensium\PayementTerms\Helper\Data $payementTermshelper
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator,
        \Magento\Checkout\Model\Cart $cart,
        \Kensium\PayementTerms\Helper\Data $payementTermshelper,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        parent::__construct(
            $context,
            $scopeConfig,
            $checkoutSession,
            $storeManager,
            $formKeyValidator,
            $cart,
            $resultPageFactory
        );
        $this->payementTermshelper = $payementTermshelper;
        $this->messageManager = $messageManager;
        $this->resultPageFactory = $resultPageFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $canPlaceOrder = 0; // Set variable value
        $no_payment_terms_message = $this->payementTermshelper->getNoPaymentMessage(); // Set variable value
        $hasVirtualItems = $this->payementTermshelper->hasVirtualProduct(); // Set variable value
        if (!$this->canPlaceOrder() && !$hasVirtualItems) {
            $this->messageManager->addNotice(__($no_payment_terms_message));
        }
        $resultPage = $this->resultPageFactory->create(); // Set variable value
        $resultPage->getConfig()->getTitle()->set(__('Shopping Cart'));
        return $resultPage;
    }
    
        /**
         * canPlaceOrder method
         * @return void
         */
public function canPlaceOrder() {
        return $this->payementTermshelper->getCustomerHasTermPlan();
    }
}
