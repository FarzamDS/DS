/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AdminNotification\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Backend\Model\Auth\Session;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    protected $adminUser;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Session $authSession
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Authorization\Model\UserContextInterface $userContext
         * @return void
         */
public function __construct(
        Context $context,
        Session $authSession,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Authorization\Model\UserContextInterface $userContext
    ) {
        $this->adminUser = $authSession;
        $this->scopeConfig = $scopeConfig;
        $this->userContext = $userContext;
        parent::__construct($context);
    }
    
        /**
         * getDisabledUserForNotification method
         * @return void
         */
public function getDisabledUserForNotification()
    {
        $adminUser = $this->scopeConfig->getValue('adminnotification/notifications/multiselectuser'); // Set variable value
        if(empty($adminUser)){
            return [];
        }
        return explode(',',$adminUser);
    }
    
        /**
         * getLoggedInAdminUserId method
         * @return void
         */
public function getLoggedInAdminUserId()
    {
        return $this->adminUser->getUser()->getId();
    }
}
