/**
 * View.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Controller\Invoice;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use DS\InvoiceManagement\Helper\Data;

    /**
     * View class
     *
     * @extends AbstractAccount
     */
class View extends AbstractAccount
{
    protected $resultPageFactory;
    protected $invoiceHelper = null; // Set variable value
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Data $invoiceHelper
         * @param Session $customerSession
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        Data $invoiceHelper,
        Session $customerSession,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->invoiceHelper = $invoiceHelper;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {   
        if ($this->invoiceHelper->isEnabled()) {
            $resultPage = $this->resultPageFactory->create(); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('View Invoices'));
            return $resultPage;
        } else {
            $this->_forward('noroute');
        }
    }
}
