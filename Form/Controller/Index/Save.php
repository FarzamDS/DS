/**
 * Save.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Form\Controller\Index;
use Exception;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;
use Magento\Framework\Message\Manager as MessageManager;

    /**
     * Save class
     * @implements ActionInterface
     */
class Save implements ActionInterface
{
    protected $_inlineTranslation;
    protected $_transportBuilder;
    protected $_scopeConfig;
    protected $_logLoggerInterface;
    protected $storeManager;
    protected $resultFactory;
    private $request;
    protected $messageManager;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param StateInterface $inlineTranslation
         * @param RequestInterface $request
         * @param TransportBuilder $transportBuilder
         * @param ScopeConfigInterface $scopeConfig
         * @param LoggerInterface $loggerInterface
         * @param StoreManagerInterface $storeManager
         * @param ResultFactory $resultFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        StateInterface $inlineTranslation,
        RequestInterface $request,
        TransportBuilder $transportBuilder,
        ScopeConfigInterface $scopeConfig,
        LoggerInterface $loggerInterface,
        StoreManagerInterface $storeManager,
        ResultFactory $resultFactory,
        array $data = []
    ) {
        $this->_inlineTranslation = $inlineTranslation; // Set variable value
        $this->_transportBuilder = $transportBuilder;
        $this->request = $request;
        $this->_scopeConfig = $scopeConfig;
        $this->_logLoggerInterface = $loggerInterface;
        $this->messageManager = $context->getMessageManager();
        $this->storeManager = $storeManager;
        $this->resultFactory = $resultFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $post = $this->request->getParams(); // Set variable value
        $checkBoxOne = $post['checkbox1'] ?? ''; // Set variable value
        $checkBoxTwo = $post['checkbox2'] ?? ''; // Set variable value
        $checkBoxThree = $post['checkbox3'] ?? ''; // Set variable value
        try {
            $this->_inlineTranslation->suspend();
            $sender = [
                'name' => $post['name'],
                'email' => $post['email'],
            ]; // Set variable value
            $sentToEmail = $this->_scopeConfig->getValue(
                'trans_email/ident_general/email',
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
            $sentToName = $this->_scopeConfig->getValue(
                'trans_email/ident_general/name',
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
            $transport = $this->_transportBuilder
                ->setTemplateIdentifier('customemail_email_template')
                ->setTemplateOptions(
                    [
                        'area' => 'frontend',
                        'store' => $this->storeManager->getStore()->getId()
                    ]
                )
                ->setTemplateVars([
                    'name' => $post['name'],
                    'email' => $post['email'],
                    'number' => $post['number'],
                    'location' => $post['location'],
                    'checkbox1' => $checkBoxOne,
                    'checkbox2' => $checkBoxTwo,
                    'checkbox3' => $checkBoxThree,
                ])
                ->setFromByScope($sender)
                ->addTo($sentToEmail, $sentToName)
                ->getTransport(); // Set variable value
            $transport->sendMessage();
            $this->_inlineTranslation->resume();
            $this->messageManager->addSuccessMessage('Email sent successfully');
            return $resultRedirect->setPath('/customemail/index/save');
        } catch (Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->_logLoggerInterface->debug($e->getMessage());
            return $resultRedirect->setPath('/customemail/index/save');
        }
    }
}
