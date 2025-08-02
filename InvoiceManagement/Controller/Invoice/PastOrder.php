/**
 * PastOrder.php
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
use Magento\Framework\App\Action\HttpGetActionInterface as HttpGetActionInterface;
use Magento\Company\Model\CompanyContext;
use Psr\Log\LoggerInterface;
use Magento\Company\Controller\AbstractAction;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use DS\InvoiceManagement\Helper\Data;

    /**
     * PastOrder class
     *
     * @extends AbstractAccount
     */
class PastOrder extends AbstractAccount
{
    const COMPANY_RESOURCE = 'Kensium_Invoice::shop_invoice';
    protected $resultPageFactory;
    protected $invoiceHelper = null; // Set variable value
    protected $customerSession;
    protected $customerInvoiceSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CompanyContext $companyContext
         * @param LoggerInterface $logger
         * @param Data $invoiceHelper
         * @param SessionFactory $customerSession
         * @param \Magento\Customer\Model\Session $customerInvoiceSession
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        CompanyContext $companyContext,
        LoggerInterface $logger,
        Data $invoiceHelper,
        SessionFactory $customerSession,
        \Magento\Customer\Model\Session $customerInvoiceSession,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->invoiceHelper = $invoiceHelper;
        $this->customerSession = $customerSession;
        $this->customerInvoiceSession = $customerInvoiceSession;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $pastdays = $this->getRequest()->getPost('pastdays'); // Set variable value
        if ($pastdays) { // Check condition
            $this->customerInvoiceSession->unsPastDaysInvoices();
            $this->customerInvoiceSession->setPastDaysInvoices($pastdays);
        } else {
            if (!$this->customerInvoiceSession->getPastDaysInvoices()) {
                $this->customerInvoiceSession->setPastDaysInvoices(365);
            }
        }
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
            if ($this->getRequest()->getPost('invoicefromdate') && $this->getRequest()->getPost('invoicefromdate') !='') {
                $this->customerInvoiceSession->unsInvoiceFromDate();
                $this->customerInvoiceSession->setInvoiceFromDate($fromdate);
            } else {
                $this->customerInvoiceSession->unsInvoiceFromDate();
            }
            if ($this->getRequest()->getPost('invoicetodate') && $this->getRequest()->getPost('invoicetodate') !='') {
                $this->customerInvoiceSession->unsInvoiceToDate();
                $this->customerInvoiceSession->setInvoiceToDate($todate);
            } else {
                $this->customerInvoiceSession->unsInvoiceToDate();
            }
            if ($this->getRequest()->getPost('invoiceaccountnumber') && $this->getRequest()->getPost('invoiceaccountnumber') !='') {
                $this->customerInvoiceSession->unsInvoiceAccountNumber();
                $this->customerInvoiceSession->setInvoiceAccountNumber($accountnumber);
            } else {
                $this->customerInvoiceSession->unsInvoiceAccountNumber();
            }
            if ($this->getRequest()->getPost('order_number') && $this->getRequest()->getPost('order_number') !='') {
                $this->customerInvoiceSession->unsOrdNumber();
                $this->customerInvoiceSession->setOrdNumber($orderNumber);
            } else {
                $this->customerInvoiceSession->unsOrdNumber();
            }
            if ($this->getRequest()->getPost('invoice_number') && $this->getRequest()->getPost('invoice_number') !='') {
                $this->customerInvoiceSession->unsInvoiceNumber();
                $this->customerInvoiceSession->setInvoiceNumber($invoiceNumber);
            } else {
                $this->customerInvoiceSession->unsInvoiceNumber();
            }
            if ($this->getRequest()->getPost('po_number') && $this->getRequest()->getPost('po_number') !='') {
                $this->customerInvoiceSession->unsPoNumber();
                $this->customerInvoiceSession->setPoNumber($poNumber);
            } else {
                $this->customerInvoiceSession->unsPoNumber();
            }
            if ($this->getRequest()->getPost('invstatus') && $this->getRequest()->getPost('invstatus') !='') {
                $this->customerInvoiceSession->unsInvStatus();
                $this->customerInvoiceSession->setInvStatus($status);
            } else {
                $this->customerInvoiceSession->unsInvStatus();
            }
            if ($this->getRequest()->getPost('sort_by') && $this->getRequest()->getPost('sort_by') !='') {
                $this->customerInvoiceSession->unsSortBy();
                $this->customerInvoiceSession->setSortBy($sort_by);
            } else {
                $this->customerInvoiceSession->unsSortBy();
            }
            if ($this->getRequest()->getPost('sorttype') && $this->getRequest()->getPost('sorttype') !='') {
                $this->customerInvoiceSession->unsSorttype();
                $this->customerInvoiceSession->setSorttype($sorttype);
            } else {
                $this->customerInvoiceSession->unsSorttype();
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
