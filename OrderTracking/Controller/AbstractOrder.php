/**
 * AbstractOrder.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Controller;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Customer\Model\SessionFactory;

    /**
     * AbstractOrder class
     *
     * @extends AbstractAccount
     */
class AbstractOrder extends AbstractAccount
{
    protected $pageFactory;
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param PageFactory $pageFactory
         * @param SessionFactory $customerSession
         * @return void
         */
public function __construct(
        Context $context,
        PageFactory $pageFactory,
        SessionFactory $customerSession
    ) {
        $this->pageFactory = $pageFactory;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
    }
}
