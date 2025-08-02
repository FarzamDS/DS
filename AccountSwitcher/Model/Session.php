/**
 * Session.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AccountSwitcher\Model;
class Session extends \Magento\Framework\Session\SessionManager
{
  protected $_session;
  protected $_coreUrl = null; // Set variable value
  protected $_configShare;
  protected $_urlFactory;
  protected $_eventManager;
  protected $response;
  protected $_sessionManager;
  
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Request\Http $request
         * @param \Magento\Framework\Session\SidResolverInterface $sidResolver
         * @param \Magento\Framework\Session\Config\ConfigInterface $sessionConfig
         * @param \Magento\Framework\Session\SaveHandlerInterface $saveHandler
         * @param \Magento\Framework\Session\ValidatorInterface $validator
         * @param \Magento\Framework\Session\StorageInterface $storage
         * @param \Magento\Framework\Stdlib\CookieManagerInterface $cookieManager
         * @param \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory $cookieMetadataFactory
         * @param \Magento\Framework\App\Http\Context $httpContext
         * @param \Magento\Framework\App\State $appState
         * @param \Magento\Framework\Session\Generic $session
         * @param \Magento\Framework\Event\ManagerInterface $eventManager
         * @param \Magento\Framework\App\Response\Http $response
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Request\Http $request,
        \Magento\Framework\Session\SidResolverInterface $sidResolver,
        \Magento\Framework\Session\Config\ConfigInterface $sessionConfig,
        \Magento\Framework\Session\SaveHandlerInterface $saveHandler,
        \Magento\Framework\Session\ValidatorInterface $validator,
        \Magento\Framework\Session\StorageInterface $storage,
        \Magento\Framework\Stdlib\CookieManagerInterface $cookieManager,
        \Magento\Framework\Stdlib\Cookie\CookieMetadataFactory $cookieMetadataFactory,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Framework\App\State $appState,
        \Magento\Framework\Session\Generic $session,
        \Magento\Framework\Event\ManagerInterface $eventManager,
        \Magento\Framework\App\Response\Http $response
    ) {
        $this->_session = $session;
        $this->_eventManager = $eventManager;
        parent::__construct(
            $request,
            $sidResolver,
            $sessionConfig,
            $saveHandler,
            $validator,
            $storage,
            $cookieManager,
            $cookieMetadataFactory,
            $appState
        );
        $this->response = $response;
        $this->_eventManager->dispatch('mastersession_session_init', ['mastersession_session' => $this]);
    }  
