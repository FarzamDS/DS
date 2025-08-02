/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\PaymentTerms\Controller\Index;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\NotFoundException;
use Magento\Framework\App\RequestInterface;
class Index extends \Magento\Checkout\Controller\Index\Index
{
    protected $payementTermshelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Customer\Model\Session $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param AccountManagementInterface $accountManagement
         * @param \Magento\Framework\Registry $coreRegistry
         * @param \Magento\Framework\Translate\InlineInterface $translateInline
         * @param \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Framework\View\LayoutFactory $layoutFactory
         * @param \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
         * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
         * @param \Magento\Framework\View\Result\LayoutFactory $resultLayoutFactory
         * @param \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param \Kensium\PayementTerms\Helper\Data $payementTermshelper
         * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        CustomerRepositoryInterface $customerRepository,
        AccountManagementInterface $accountManagement,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Framework\Translate\InlineInterface $translateInline,
        \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\View\LayoutFactory $layoutFactory,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\View\Result\LayoutFactory $resultLayoutFactory,
        \Magento\Framework\Controller\Result\RawFactory $resultRawFactory,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        \Kensium\PayementTerms\Helper\Data $payementTermshelper,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
    ) {
        $this->_coreRegistry = $coreRegistry;
        $this->_translateInline = $translateInline;
        $this->_formKeyValidator = $formKeyValidator;
        $this->scopeConfig = $scopeConfig;
        $this->layoutFactory = $layoutFactory;
        $this->quoteRepository = $quoteRepository;
        $this->resultPageFactory = $resultPageFactory;
        $this->resultLayoutFactory = $resultLayoutFactory;
        $this->resultRawFactory = $resultRawFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->customerSession = $customerSession;
        $this->messageManager = $messageManager;
        $this->payementTermshelper = $payementTermshelper;
        parent::__construct(
            $context,
            $customerSession,
            $customerRepository,
            $accountManagement,
            $coreRegistry,
            $translateInline,
            $formKeyValidator,
            $scopeConfig,
            $layoutFactory,
            $quoteRepository,
            $resultPageFactory,
            $resultLayoutFactory,
            $resultRawFactory,
            $resultJsonFactory
        );
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        if (!$this->payementTermshelper->getCustomerHasTermPlan()) { 
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }
        $checkoutHelper = $this->_objectManager->get(\Magento\Checkout\Helper\Data::class); // Set variable value
        if (!$checkoutHelper->canOnepageCheckout()) {
            $this->messageManager->addErrorMessage(__('One-page checkout is turned off.'));
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }
        $quote = $this->getOnepage()->getQuote(); // Set variable value
        if (!$quote->hasItems() || $quote->getHasError() || !$quote->validateMinimumAmount()) {
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }
        if (!$this->_customerSession->isLoggedIn() && !$checkoutHelper->isAllowedGuestCheckout($quote)) {
            $this->messageManager->addErrorMessage(__('Guest checkout is disabled.'));
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }
        if (!$this->isSecureRequest()) {
            $this->_customerSession->regenerateId();
        }
        $this->_objectManager->get(\Magento\Checkout\Model\Session::class)->setCartWasUpdated(false);
        $this->getOnepage()->initCheckout();
        $resultPage = $this->resultPageFactory->create(); // Set variable value
        $resultPage->getConfig()->getTitle()->set(__('Checkout'));
        return $resultPage;
    }
    
        /**
         * isSecureRequest method
         * @return void
         */
private function isSecureRequest(): bool
    {
        $request = $this->getRequest(); // Set variable value
        $referrer = $request->getHeader('referer'); // Set variable value
        $secure = false; // Set variable value
        if ($referrer) { // Check condition
            $scheme = parse_url($referrer, PHP_URL_SCHEME); // Set variable value
            $secure = $scheme === 'https'; // Set variable value
        }
        return $secure && $request->isSecure();
    }
}
