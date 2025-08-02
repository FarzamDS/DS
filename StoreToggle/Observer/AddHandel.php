/**
 * AddHandel.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\StoreToggle\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\View\LayoutInterface;
use DS\StoreToggle\Helper\Config;
use Kensium\ERPStockPrice\Helper\Data;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Request\Http;
use Kensium\PayementTerms\Helper\Data as PaymentTermHelper;
use Kensium\Invoice\Observer\UpdateCustomerQuote;
use Magento\Developer\Helper\Data as DeveloperHelper;

    /**
     * AddHandel class
     * @implements ObserverInterface
     */
class AddHandel implements ObserverInterface
{
    private $switcherHelper;
    private $customerSession;
    private $resultFactory;
    protected $request;
    protected $paymentTermHelper;
    protected $invoiceHelper;
    protected $developerHelper;
    
        /**
         * __construct method
         *
         * @param Config $switcherHelper
         * @param Data $customerSession
         * @param ResultFactory $resultFactory
         * @param Http $request
         * @param PaymentTermHelper $paymentTermHelper
         * @param UpdateCustomerQuote $invoiceHelper
         * @param DeveloperHelper $developerHelper
         * @return void
         */
public function __construct(
        Config $switcherHelper,
        Data $customerSession,
        ResultFactory $resultFactory,
        Http $request,
        PaymentTermHelper $paymentTermHelper,
        UpdateCustomerQuote $invoiceHelper,
        DeveloperHelper $developerHelper
    ) {
        $this->switcherHelper = $switcherHelper;
        $this->customerSession = $customerSession;
        $this->resultFactory        = $resultFactory;
        $this->request = $request;
        $this->paymentTermHelper = $paymentTermHelper;
        $this->invoiceHelper = $invoiceHelper;
        $this->developerHelper = $developerHelper;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        if($this->customerSession->isCustomerLoggedIn()) {
            $this->customerSession->unsetShimsData();
        }
        if(($this->switcherHelper->isPhase2Enable() == 0 && $this->customerSession->isCustomerLoggedIn()) || !$this->developerHelper->isDevAllowed()) {
            $this->customerSession->logoutCustomer();
            $resultRedirect = $this->resultFactory->create(
                \Magento\Framework\Controller\ResultFactory::TYPE_REDIRECT
            ); // Set variable value
            $result = $resultRedirect->setUrl('/'); // Set variable value
        }
        if($this->request->getFullActionName() != 'customer_section_load' && $this->request->getFullActionName() != 'checkout_index_index' 
            && $this->paymentTermHelper->hasVirtualProduct()
        ) {
        }
    }
