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
namespace DS\OrderTracking\Controller\Order;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Framework\App\Action\HttpGetActionInterface as HttpGetActionInterface;
use Magento\Company\Model\CompanyContext;
use Psr\Log\LoggerInterface;
use Magento\Company\Controller\AbstractAction;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use DS\OrderTracking\Helper\Data;

    /**
     * PastOrder class
     *
     * @extends AbstractAccount
     */
class PastOrder extends AbstractAccount
{
    const COMPANY_RESOURCE = 'Kensium_OpenOrder::open_order';
    protected $resultPageFactory;
    protected $orderHelper = null; // Set variable value    
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CompanyContext $companyContext
         * @param LoggerInterface $logger
         * @param Data $orderHelper
         * @param \Magento\Customer\Model\Session $customerSession
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        CompanyContext $companyContext,
        LoggerInterface $logger,
        Data $orderHelper,
        \Magento\Customer\Model\Session $customerSession,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->orderHelper = $orderHelper;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $pastdays = $this->getRequest()->getPost('pastdays'); // Set variable value
        $fromdate = $this->getRequest()->getPost('fromdate'); // Set variable value        
        $todate = $this->getRequest()->getPost('todate'); // Set variable value
        $accountnumber = $this->getRequest()->getPost('accountnumber'); // Set variable value
        $status = $this->getRequest()->getPost('status'); // Set variable value
        $sort_by = $this->getRequest()->getPost('sort_by'); // Set variable value
        $sorttype = $this->getRequest()->getPost('sorttype'); // Set variable value
        $orderNumber = $this->getRequest()->getPost('order_number') != '' ? $this->getRequest()->getPost('order_number'): 'Received'; // Set variable value
        if (!$this->getRequest()->getParam('p')) {
            if ($this->getRequest()->getPost('fromdate') && $this->getRequest()->getPost('fromdate') !='') {
                $this->customerSession->unsFromDate();
                $this->customerSession->setFromDate($fromdate);
            } else {
                $this->customerSession->unsFromDate();
            }
            if ($this->getRequest()->getPost('todate') && $this->getRequest()->getPost('fromdate') !='') {
                $this->customerSession->unsToDate();
                $this->customerSession->setToDate($todate);
            } else {
                $this->customerSession->unsToDate();
            }
            if ($this->getRequest()->getPost('accountnumber') && $this->getRequest()->getPost('accountnumber') !='') {
                $this->customerSession->unsAccountNumber();
                $this->customerSession->setAccountNumber($accountnumber);
            } else {
                $this->customerSession->unsAccountNumber();
            }
            if ($this->getRequest()->getPost('order_number') && $this->getRequest()->getPost('order_number') !='') {
                $this->customerSession->unsOrdNumber();
                $this->customerSession->setOrdNumber($orderNumber);
            } else {
                $this->customerSession->unsOrdNumber();
            }
            if ($this->getRequest()->getPost('status') && $this->getRequest()->getPost('status') !='') {
                $this->customerSession->unsOrderStatus();
                $this->customerSession->setOrderStatus($status);
            } else {
                $this->customerSession->unsOrderStatus();
            }
            if ($this->getRequest()->getPost('sort_by') && $this->getRequest()->getPost('sort_by') !='') {
                $this->customerSession->unsSortBy();
                $this->customerSession->setSortBy($sort_by);
            } else {
                $this->customerSession->unsSortBy();
            }
            if ($this->getRequest()->getPost('sorttype') && $this->getRequest()->getPost('sorttype') !='') {
                $this->customerSession->unsSorttype();
                $this->customerSession->setSorttype($sorttype);
            } else {
                $this->customerSession->unsSorttype();
            }            
            if ($pastdays) { // Check condition
                $this->customerSession->unsPastDays();
                $this->customerSession->setPastDays($pastdays);
            } else {
                if (!$this->customerSession->getPastDays()) {
                    $this->customerSession->setPastDays(30);
                }
            }
        }
        if ($this->orderHelper->isEnabled()) {
            $resultPage = $this->resultPageFactory->create(); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('Open Orders'));
            return $resultPage;
        } else {
            $this->_forward('noroute');
        }
    }
}
