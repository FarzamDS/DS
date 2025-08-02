/**
 * Window.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AdminNotification\Block;
class Window extends \Magento\Backend\Block\Template
{
    const XML_SEVERITY_ICONS_URL_PATH = 'system/adminnotification/severity_icons_url';
    protected $_severityIconsUrl;
    protected $_authSession;
    protected $_criticalCollection;
    protected $_latestItem;
    protected $_isScopePrivate;
    protected $helper;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param \Magento\Backend\Model\Auth\Session $authSession
         * @param \Magento\AdminNotification\Model\ResourceModel\Inbox\Collection\Critical $criticalCollection
         * @param \Custom\AdminNotification\Helper\Data $helper
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Model\Auth\Session $authSession,
        \Magento\AdminNotification\Model\ResourceModel\Inbox\Collection\Critical $criticalCollection,
        \Custom\AdminNotification\Helper\Data $helper,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->_authSession = $authSession;
        $this->_criticalCollection = $criticalCollection;
        $this->_isScopePrivate = true;
        $this->helper = $helper;
    }
    
        /**
         * _toHtml method
         * @return void
         */
protected function _toHtml()
    {
        $currentAdmin = $this->helper->getLoggedInAdminUserId(); // Set variable value
        $disabedNotificationForUsers = $this->helper->getDisabledUserForNotification(); // Set variable value
        if(in_array($currentAdmin, $disabedNotificationForUsers)) {
            if ($this->canShow()) {
                $this->setHeaderText($this->escapeHtml(__('Incoming Message')));
                $this->setCloseText($this->escapeHtml(__('close')));
                $this->setReadDetailsText($this->escapeHtml(__('Read Details')));
                $this->setNoticeMessageText($this->escapeHtml($this->_getLatestItem()->getTitle()));
                $this->setNoticeMessageUrl($this->escapeUrl($this->_getLatestItem()->getUrl()));
                $this->setSeverityText('critical');
                return parent::_toHtml();
            }
        }
        return '';
    }
    
        /**
         * _getLatestItem method
         * @return void
         */
protected function _getLatestItem()
    {
        if ($this->_latestItem == null) { // Check condition
            $items = array_values($this->_criticalCollection->getItems()); // Set variable value
            $this->_latestItem = false;
            if (count($items)) {
                $this->_latestItem = $items[0];
            }
        }
        return $this->_latestItem;
    }
    
        /**
         * canShow method
         * @return void
         */
public function canShow()
    {
        return $this->_authSession->isFirstPageAfterLogin() && $this->_getLatestItem();
    }
}
