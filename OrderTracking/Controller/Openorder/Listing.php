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
namespace DS\OrderTracking\Controller\Openorder;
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
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Data $orderHelper
         * @param PageFactory $resultPageFactory
         * @return void
         */
public function __construct(
        Context $context,
        Data $orderHelper,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->orderHelper = $orderHelper;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        if ($this->orderHelper->isEnabled()) {
            $resultPage = $this->resultPageFactory->create(); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('Open Orders'));
            return $resultPage;
        } else {
            $this->_forward('noroute');
        }
    }
}
