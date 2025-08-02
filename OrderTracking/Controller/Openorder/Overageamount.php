/**
 * Overageamount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Controller\Openorder;
use DS\OrderTracking\Controller\AbstractOrder;
use Magento\Catalog\Model\ProductRepository;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey;
use Magento\Checkout\Model\Cart;
use Magento\Quote\Model\QuoteFactory;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Customer\Model\Session;
use DS\OrderTracking\Helper\Paydeposit;
use Magento\Framework\App\Response\RedirectInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Quote\Api\CartRepositoryInterface;

    /**
     * Overageamount class
     *
     * @extends AbstractOrder
     */
class Overageamount extends  AbstractOrder
{
    protected $formKey;
    protected $cart;
    private $productRepository;
    private $data;
    private $context;
    private $session;
    protected $logger;
    protected $redirect;
    private $serializer;
    private $quoteRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param FormKey $formKey
         * @param PageFactory $pageFactory
         * @param Cart $cart
         * @param CartRepositoryInterface $quoteRepository
         * @param Session $session
         * @param ManagerInterface $messageManager
         * @param ProductRepository $productRepository
         * @param Paydeposit $data
         * @param SessionFactory $customerSession
         * @param RedirectInterface $redirect
         * @param SerializerInterface $serializer
         * @return void
         */
public function __construct(
        Context $context,
        FormKey $formKey,
        PageFactory $pageFactory,
        Cart $cart,
        CartRepositoryInterface $quoteRepository,
        Session $session,
        ManagerInterface $messageManager,
        ProductRepository $productRepository,
        Paydeposit $data,
        SessionFactory $customerSession,
        RedirectInterface $redirect,
        SerializerInterface $serializer
    ) {
        $this->context = $context;
        $this->formKey = $formKey;
        $this->quoteRepository = $quoteRepository;
        $this->cart = $cart;
        $this->session = $session;
        $this->messageManager = $messageManager;
        $this->productRepository = $productRepository;
        $this->data = $data;
        $this->redirect = $redirect;
        $this->serializer = $serializer;
        parent::__construct($context, $pageFactory, $customerSession);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $param = $this->getRequest()->getPostValue(); // Set variable value
        $redirect = $this->resultRedirectFactory->create(); // Set variable value
        $erpOrderNumber = $param['order_id']; // Set variable value
        $orderObject = $this->data->getOrderByErpNumber($erpOrderNumber); // Set variable value
        $incrementId = $orderObject->getIncrementId(); // Set variable value
        $payDepositAmount = $orderObject->getOverageAmount(); // Set variable value
        $additionalOptions['parentErpNumber'] = [
            'label' => 'Parent Erp Number',
            'value' => $erpOrderNumber
        ];
        $additionalOptions['parentIncrementNumber'] = [
            'label' => 'Parent Increment Number',
            'value' => $incrementId
        ];
        try {
            if ($payDepositAmount >= $param['amount_to_pay']) { // Check condition
                    $this->inactiveCurrentQuote();
                $this->addDepositeProduct($param, $additionalOptions);
            } else {
                $this->messageManager->addErrorMessage(
                    __("This Paydeposit Amount  payment can not be processed . Please check Order  Overage amount to pay"));
                return $redirect->setUrl($this->redirect->getRefererUrl());
            }
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('%1', $e->getMessage()));
        }     
        return $redirect->setPath('checkout', ['_paydepositPayment' => true]);
    }
    
        /**
         * getActiveCart method
         * @return void
         */
public function getActiveCart()
    {
        $sharedStoreIds = [1]; // Set variable value
        $customerId = $this->session->getCustomer()->getId(); // Set variable value
        return $this->quoteRepository->getForCustomer($customerId, $sharedStoreIds);   
    }
    
        /**
         * inactiveCurrentQuote method
         * @return void
         */
public function inactiveCurrentQuote()
    {
        try {
            $quote = $this->getActiveCart(); // Set variable value
            if ($quote) { // Check condition
                $quote->setIsActive(0);
                $quote->save();
                $this->session->setPreviusQuote($quote->getId());
            }   
        } catch (Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Error %1', $e->getMessage()));
        }
        return $this;
    }   
    
        /**
         * addDepositeProduct method
         *
         * @param $param
         * @param $additionalOptions
         * @return void
         */
public function addDepositeProduct($param, $additionalOptions)
    {       
        $getAmountManually = $this->data->getAmountManually($param['amount_to_pay']); // Set variable value
        $productSkus = $this->data->getDepositeProductSkus(); // Set variable value
        $depositCount = 0; // Set variable value
        if(count($productSkus) > 0) {
            $params = [
                'form_key' => $this->formKey->getFormKey(),
                'sku' => $productSkus[0],
                'qty' => 1
            ]; // Set variable value            
            $product = $this->productRepository->get($productSkus[0]); // Set variable value
            $product->addCustomOption('additional_options', $this->serializer->serialize($additionalOptions));
            try { 
                $this->cart->addProduct($product, $params);
                $this->cart->getQuote()->setIsActive(true);
                $this->customerSession->create()->setOrderId($param['order_id']);
                $this->cart->save();
            } catch (Exception $e) {
                $this->messageManager->addErrorMessage(__("This  Deposite can not be processed"));
            }
        }
        return $this;
    }
