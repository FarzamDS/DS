/**
 * Listing.php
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
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use DS\InvoiceManagement\Helper\Data;

    /**
     * Listing class
     *
     * @extends AbstractAccount
     */
class Listing extends AbstractAccount
{
    protected $resultPageFactory;
    protected $invoiceHelper = null; // Set variable value
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Data $invoiceHelper
         * @param SessionFactory $customerSession
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        Data $invoiceHelper,
        SessionFactory $customerSession,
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
        $fromdate = $this->getRequest()->getPost('invoicefromdate'); // Set variable value        
        $todate = $this->getRequest()->getPost('invoicetodate'); // Set variable value
        $accountnumber = $this->getRequest()->getPost('invoiceaccountnumber'); // Set variable value
        $orderNumber = $this->getRequest()->getPost('order_number'); // Set variable value
        $invoiceNumber = $this->getRequest()->getPost('invoice_number'); // Set variable value
        $poNumber = $this->getRequest()->getPost('po_number'); // Set variable value
        $status = $this->getRequest()->getPost('invstatus'); // Set variable value
        $sort_by = $this->getRequest()->getPost('sort_by'); // Set variable value
        $sorttype = $this->getRequest()->getPost('sorttype'); // Set variable value
        if (!$this->getRequest()->getParam('p')) {
            $customerSession =$this->customerSession->create(); // Set variable value
            if ($this->getRequest()->getPost('invoicefromdate') && $this->getRequest()->getPost('invoicefromdate') !='') {
                $customerSession->unsInvoiceFromDate();
                $customerSession->setInvoiceFromDate($fromdate);
            } else {
                $customerSession->unsInvoiceFromDate();
            }
            if ($this->getRequest()->getPost('invoicetodate') && $this->getRequest()->getPost('invoicetodate') !='') {
                $customerSession->unsInvoiceToDate();
                $customerSession->setInvoiceToDate($todate);
            } else {
                $customerSession->unsInvoiceToDate();
            }
            if ($this->getRequest()->getPost('invoiceaccountnumber') && $this->getRequest()->getPost('invoiceaccountnumber') !='') {
                $customerSession->unsInvoiceAccountNumber();
                $customerSession->setInvoiceAccountNumber($accountnumber);
            } else {
                $customerSession->unsInvoiceAccountNumber();
            }
            if ($this->getRequest()->getPost('order_number') && $this->getRequest()->getPost('order_number') !='') {
                $customerSession->unsOrdNumber();
                $customerSession->setOrdNumber($orderNumber);
            } else {
                $customerSession->unsOrdNumber();
            }
            if ($this->getRequest()->getPost('invoice_number') && $this->getRequest()->getPost('invoice_number') !='') {
                $customerSession->unsInvoiceNumber();
                $customerSession->setInvoiceNumber($invoiceNumber);
            } else {
                $customerSession->unsInvoiceNumber();
            }
            if ($this->getRequest()->getPost('po_number') && $this->getRequest()->getPost('po_number') !='') {
                $customerSession->unsPoNumber();
                $customerSession->setPoNumber($poNumber);
            } else {
                $customerSession->unsPoNumber();
            }
            if ($this->getRequest()->getPost('invstatus') && $this->getRequest()->getPost('invstatus') !='') {
                $customerSession->unsInvStatus();
                $customerSession->setInvStatus($status);
            } else {
                $customerSession->unsInvStatus();
            }
            if ($this->getRequest()->getPost('sort_by') && $this->getRequest()->getPost('sort_by') !='') {
                $customerSession->unsSortBy();
                $customerSession->setSortBy($sort_by);
            } else {
                $customerSession->unsSortBy();
            }
            if ($this->getRequest()->getPost('sorttype') && $this->getRequest()->getPost('sorttype') !='') {
                $customerSession->unsSorttype();
                $customerSession->setSorttype($sorttype);
            } else {
                $customerSession->unsSorttype();
            }
        }
        if ($this->invoiceHelper->isEnabled()) {
            $resultPage = $this->resultPageFactory->create(); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('View Invoices'));
            return $resultPage;
        } else {
            $this->_forward('noroute');
        }
    }
}
