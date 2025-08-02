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
namespace DS\OrderTracking\Controller\Order;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use DS\OrderTracking\Helper\Data;

    /**
     * Listing class
     *
     * @extends AbstractAccount
     */
class Listing extends AbstractAccount
{
    protected $resultPageFactory;
    protected $orderHelper = null; // Set variable value
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Data $orderHelper
         * @param \Magento\Customer\Model\Session $customerSession
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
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
        $fromdate = $this->getRequest()->getPost('fromdate'); // Set variable value        
        $todate = $this->getRequest()->getPost('todate'); // Set variable value
        $accountnumber = $this->getRequest()->getPost('accountnumber'); // Set variable value
        $status = $this->getRequest()->getPost('status'); // Set variable value
        $sort_by = $this->getRequest()->getPost('sort_by'); // Set variable value
        $sorttype = $this->getRequest()->getPost('sorttype'); // Set variable value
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
        }
        if ($this->orderHelper->isEnabled()) {
            $resultPage = $this->resultPageFactory->create(); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('Open Order'));
            return $resultPage;
        } else {
            $this->_forward('noroute');
        }
    }
}
