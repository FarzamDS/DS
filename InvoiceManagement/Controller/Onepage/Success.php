/**
 * Success.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Controller\Onepage;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Action\HttpGetActionInterface as HttpGetActionInterface;
use Magento\Sales\Model\OrderRepository;
class Success extends \Magento\Checkout\Controller\Onepage\Success implements HttpGetActionInterface
{
    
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
         * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
         * @param OrderRepository $orderRepository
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
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        OrderRepository $orderRepository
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
        $this->orderRepository = $orderRepository;
        \Magento\Checkout\Controller\Action::__construct(
            $context,
            $customerSession,
            $customerRepository,
            $accountManagement
        );
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $session = $this->getOnepage()->getCheckout(); // Set variable value
        if (!$this->_objectManager->get(\Magento\Checkout\Model\Session\SuccessValidator::class)->isValid()) {
            return $this->resultRedirectFactory->create()->setPath('checkout/cart');
        }
        $orderDetail = $this->orderRepository->get($session->getLastOrderId()); // Set variable value
        $session->clearQuote();
        $resultPage = $this->resultPageFactory->create(); // Set variable value
        $this->_eventManager->dispatch(
            'checkout_onepage_controller_success_action',
            [
                'order_ids' => [$session->getLastOrderId()],
                'order' => $session->getLastRealOrder()
            ]
        );
        return $resultPage;
    }
}
