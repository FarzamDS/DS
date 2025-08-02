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
namespace DS\OrderSynchronization\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\CollectionFactory;
use Psr\Log\LoggerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const XML_PATH_ORDER_ENABLED = 'open_order/order_general_settings/enabled';
    const XML_PATH_ORDER_PAGINATION = 'open_order/order_general_settings/pagination';
    private $logger;
    private $collectionFactory;
    private $customerSession;
    private $service;
    private $request;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param LoggerInterface $logger
         * @param CollectionFactory $collectionFactory
         * @param ScopeConfigInterface $scopeConfig
         * @param Session $customerSession
         * @param Service $service
         * @param RequestInterface $request
         * @return void
         */
public function __construct(
        Context $context,
        LoggerInterface $logger,
        CollectionFactory $collectionFactory,
        ScopeConfigInterface $scopeConfig,
        Session $customerSession,
        Service $service,
        RequestInterface $request
    ) {
        $this->logger = $logger;
        $this->collectionFactory = $collectionFactory;
        $this->scopeConfig = $scopeConfig;
        $this->customerSession = $customerSession;
        $this->service = $service;
        $this->request = $request;
        parent::__construct($context);
    }
    
        /**
         * isEnabled method
         * @return void
         */
public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ORDER_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
}
