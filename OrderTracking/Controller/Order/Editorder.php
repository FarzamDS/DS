/**
 * Editorder.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Controller\Order;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Area;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Store\Model\Store;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\User\Model\UserFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;

    /**
     * Editorder class
     *
     * @extends Action
     */
class Editorder extends Action
{
    const XML_PATH_EMAIL_RECIPIENT = 'open_order/editorder/editorderemail';
    const XML_PATH_EMAIL_SENDER = 'open_order/editorder/sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'open_order/editorder/email_template';
    protected $_transportBuilder;
    protected $inlineTranslation;
    protected $scopeConfig;
    protected $storeManager;
    protected $_escaper;
    private $resultJsonFactory;
    protected $orderCollection;
    protected $order;
    protected $customerSession;
    protected $companyRepositoryInterface;
    protected $userFactory;
    protected $dateTime;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param JsonFactory $resultJsonFactory
         * @param \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder
         * @param \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Framework\Escaper $escaper
         * @param \Magento\Sales\Model\ResourceModel\Order\Collection $orderCollection
         * @param \Magento\Sales\Model\Order $order
         * @param \Magento\Customer\Model\Session $customerSession
         * @param CompanyManagementInterface $companyRepositoryInterface
         * @param DateTime $dateTime
         * @param UserFactory $userFactory
         * @return void
         */
public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Escaper $escaper,
        \Magento\Sales\Model\ResourceModel\Order\Collection $orderCollection,
        \Magento\Sales\Model\Order $order,
        \Magento\Customer\Model\Session $customerSession,
        CompanyManagementInterface $companyRepositoryInterface,
        DateTime $dateTime,
        UserFactory $userFactory
    ) {
        $this->userFactory = $userFactory;
        $this->companyRepositoryInterface = $companyRepositoryInterface;
        $this->customerSession = $customerSession;
        $this->order = $order;
        $this->orderCollection = $orderCollection;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->_transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        $this->_escaper = $escaper;
        $this->dateTime = $dateTime;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultJson = $this->resultJsonFactory->create(); // Set variable value
        $comment = $this->getRequest()->getParam('comment'); // Set variable value
        $comment = $this->_escaper->escapeHtml($comment); // Set variable value
        $shimsOrderNumber = $this->getRequest()->getParam('shimsOrderNumber'); // Set variable value
        $storeScope = \Magento\Store\Model\ScopeInterface::SCOPE_STORE; // Set variable value
        $sender = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_SENDER, $storeScope); // Set variable value
        $email = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_RECIPIENT, $storeScope); // Set variable value
        $emailArray = explode(',', $email); // Set variable value
        $this->inlineTranslation->suspend();
        try {
            $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
            $emailArray[] = $this->customerSession->getCustomer()->getEmail(); 
            $company = $this->companyRepositoryInterface->getByCustomerId($customerId); // Set variable value
            if(!empty($company->getId()) && ($company->getSuperUserId() != $customerId))
            {   
                $emailArray[] = $company->getCompanyEmail();
            }
            if(!empty($company->getSalesRepresentativeId()))
            {
                $salesRepData = $this->userFactory->create()->load($company->getSalesRepresentativeId()); // Set variable value
                $emailArray[] = $salesRepData->getEmail();
            }
            $order_collection = $this->orderCollection->addAttributeToSelect('entity_id')
                        ->addFieldToFilter('erp_order_number', $shimsOrderNumber)
                        ->getFirstItem(); // Set variable value
            if(empty($order_collection['entity_id'])){
               throw new \Exception("Order number not found in the system."); 
            }
            $order = $this->order->load($order_collection['entity_id']); // Set variable value
            $orderState = \Magento\Sales\Model\Order::STATE_HOLDED; // Set variable value
            $order->setState($orderState)->setStatus($orderState);
            $orderComment = __("%1 - %2 requested edit order on %3", [
                $comment,
                $this->customerSession->getCustomer()->getName(),
                $this->dateTime->date('M d, Y h:i:s A')
            ]); // Set variable value
            $order->addStatusHistoryComment($orderComment);
            $order->save();
            $emailArray = array_unique($emailArray); // Set variable value
            foreach ($emailArray as $emails) { // Iterate through items
                $transport = $this->_transportBuilder
                    ->setTemplateIdentifier($this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope))
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND, 
                            'store' => Store::DEFAULT_STORE_ID,
                        ]
                    )
                    ->setTemplateVars(
                        [
                            'comment' => $comment,
                            'shimsOrderNumber' => $shimsOrderNumber
                        ]
                    )
                    ->setFromByScope($sender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                try {
                    $transport->sendMessage();
                } catch (\Exception $exception) {
                    $this->messageManager->addErrorMessage(
                        __('We can\'t process your request right now. Sorry, that\'s all we know. ' . $exception->getMessage())
                    );
                }
                $this->inlineTranslation->resume();
            }
            $this->messageManager->addSuccessMessage(
                __('Thank you for notifying us, our customer service team will get back to you.')
            );
            return $resultJson->setData(['success' => true]);
        } catch (\Exception $e) {
            $this->inlineTranslation->resume();
            $this->messageManager->addErrorMessage(
                __('We can\'t process your request right now. Sorry, that\'s all we know. ' . $e->getMessage())
            );
            return $resultJson->setData(['error' => true]);
        }
    }
}
