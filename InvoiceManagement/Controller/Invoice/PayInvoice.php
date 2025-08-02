/**
 * PayInvoice.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Controller\Invoice;
use DS\InvoiceManagement\Controller\AbstractInvoice;
use Magento\Catalog\Model\ProductRepositoryFactory;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey;
use Magento\Checkout\Model\Cart;
use Magento\Catalog\Model\Product;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Quote\Model\ResourceModel\Quote;
use DS\InvoiceManagement\Helper\Data;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Response\RedirectInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\ResourceModel\Quote\CollectionFactory as QuoteCollectionFactor;
use Magento\Customer\Api\CustomerRepositoryInterface;

    /**
     * PayInvoice class
     *
     * @extends AbstractInvoice
     */
class PayInvoice extends AbstractInvoice
{
    protected $formKey;
    protected $cart;
    protected $product;
    private $quoteFactory;
    private $quoteModel;
    private $quoteRepository;
    private $productRepository;
    private $scopeConfig;
    private $data;
    private $storeManager;
    private $context;
    private $session;
    protected $redirect;
    protected $productFactory;
    protected $serializer;
    protected $checkoutSession;
    private $quoteCollectionFactor;
    private $customerRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param FormKey $formKey
         * @param Cart $cart
         * @param Product $product
         * @param QuoteFactory $quoteFactory
         * @param Session $session
         * @param Quote $quoteModel
         * @param CartRepositoryInterface $quoteRepository
         * @param ManagerInterface $messageManager
         * @param ProductRepositoryFactory $productRepository
         * @param ScopeConfigInterface $scopeConfig
         * @param Data $data
         * @param StoreManagerInterface $storeManager
         * @param PageFactory $pageFactory
         * @param SessionFactory $customerSession
         * @param RedirectInterface $redirect
         * @param ProductRepositoryInterface $productFactory
         * @param SerializerInterface $serializer
         * @param CheckoutSession $checkoutSession
         * @param QuoteCollectionFactor $quoteCollectionFactor
         * @param CustomerRepositoryInterface $customerRepository
         * @return void
         */
public function __construct(
        Context $context,
        FormKey $formKey,
        Cart $cart,
        Product $product,
        QuoteFactory $quoteFactory,
        Session $session,
        Quote $quoteModel,
        CartRepositoryInterface $quoteRepository,
        ManagerInterface $messageManager,
        ProductRepositoryFactory $productRepository,
        ScopeConfigInterface $scopeConfig,
        Data $data,
        StoreManagerInterface $storeManager,
        PageFactory $pageFactory,
        SessionFactory $customerSession,
        RedirectInterface $redirect,
        ProductRepositoryInterface $productFactory,
        SerializerInterface $serializer,
        CheckoutSession $checkoutSession,
        QuoteCollectionFactor $quoteCollectionFactor,
        CustomerRepositoryInterface $customerRepository
    ) {
        $this->productFactory = $productFactory;
        $this->context = $context;
        $this->formKey = $formKey;
        $this->cart = $cart;
        $this->product = $product;
        $this->quoteFactory = $quoteFactory;
        $this->session = $session;
        $this->quoteModel = $quoteModel;
        $this->quoteRepository = $quoteRepository;
        $this->messageManager = $messageManager;
        $this->productRepository = $productRepository;
        $this->scopeConfig = $scopeConfig;
        $this->data = $data;
        $this->storeManager = $storeManager;
        $this->redirect = $redirect;
        $this->serializer = $serializer;
        $this->checkoutSession = $checkoutSession;
        $this->quoteCollectionFactor = $quoteCollectionFactor;
        $this->customerRepository = $customerRepository;
        parent::__construct($context, $pageFactory, $customerSession);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->addLogToEcommerce("PayInvoiceSingle start");
        $resultRedirect = $this->pageFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $param = $this->getRequest()->getPostValue(); // Set variable value
        $this->addLogToEcommerce("PayInvoiceSingle Param");
        $this->addLogToEcommerce(print_r($param, true));
        $redirect = $this->resultRedirectFactory->create(); // Set variable value
        try {
            $this->addLogToEcommerce("PayInvoiceSingle In try block");
            if ((isset($param['amount_to_pay']) && isset($param['remaining_amount_to_pay'])) && ($param['amount_to_pay'] <= $param['remaining_amount_to_pay']) && ($param['amount_to_pay'] != '' && $param['amount_to_pay'] > 0)) {
                $this->inactiveCurrentQuote();
                $this->addLogToEcommerce("PayInvoiceSingle In try If");
                $this->addLogToEcommerce("PayInvoiceSingle Adding product to invoice");
                $this->addLogToEcommerce("PayInvoiceSingle If check Params");
                $this->addLogToEcommerce(print_r($param, true));
                $this->addInvoiceProduct($param);
            } else {
                $this->messageManager->addErrorMessage(
                    __("Your amount to pay is greater than remaining amount."));
                $this->addLogToEcommerce("PayInvoiceSingle In try else");
                $this->addLogToEcommerce("PayInvoiceSingle Else Your amount to pay is greater than remaining amount.");
                $this->addLogToEcommerce("PayInvoiceSingle Else redirect back  with error");
                $this->addLogToEcommerce("PayInvoiceSingle Else end");
                return $redirect->setUrl($this->redirect->getRefererUrl());
            }
        } catch (\Exception $e) {
            $this->addLogToEcommerce("PayInvoiceSingle Catch Error exception");
            $this->addLogToEcommerce($e->getMessage());
            $this->addLogToEcommerce("PayInvoiceSingle Catch End");
            $this->messageManager->addExceptionMessage($e, __('%1', $e->getMessage()));
        }
        $this->addLogToEcommerce("PayInvoiceSingle Redirect to checkout");
        $this->addLogToEcommerce("PayInvoiceSingle Function End");
        return $redirect->setPath('checkout',['_invoicePayment' => true]);
    }
    
        /**
         * getActiveCart method
         * @return void
         */
public function getActiveCart()
    {
        $sharedStoreIds = [1]; // Set variable value
        $customerId = $this->session->getCustomer()->getId(); // Set variable value
        try {
            $quote = $this->quoteRepository->getForCustomer($customerId, $sharedStoreIds); // Set variable value
            return $quote;
        } catch (\Exception $e) {
            $this->session->unsPreviusQuote();
            return false;
        }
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
         * addInvoiceProduct method
         *
         * @param $param
         * @return void
         */
public function addInvoiceProduct($param)
    {
        $this->addLogToEcommerce("addInvoiceProduct Start");
        $this->addLogToEcommerce("amount_to_pay: " . $param['amount_to_pay']);
        $this->addLogToEcommerce("remaining_amount_to_pay: " . $param['remaining_amount_to_pay']);
        if ($param['amount_to_pay'] <= $param['remaining_amount_to_pay']) { // Check condition
            $this->addLogToEcommerce("Get amnount manually running");
            $this->data->getAmountManually($param['amount_to_pay']);
            $productSkus = explode(",", $this->data->getVirtualProductId()); // Set variable value
            $this->addLogToEcommerce("Product skus");
            $this->addLogToEcommerce(print_r($productSkus, true));
            $invoiceCount = 0; // Set variable value
            $remainingAmount = $param['remaining_amount_to_pay'] - $param['amount_to_pay']; // Set variable value
            $this->addLogToEcommerce("Remaining amount: " . $remainingAmount);
            foreach ($productSkus as $productSku) { // Iterate through items
                $this->addLogToEcommerce("Loop for product sku: " . $productSku . " start");
                $invoiceCount++;
                $product = $this->productFactory->get($productSku); // Set variable value
                $productId = $product->getEntityId(); // Set variable value
                $this->addLogToEcommerce("Product id: " . $productId);
                $params = [
                'form_key' => $this->formKey->getFormKey(),
                'product_id' => $productId,
                'qty' => 1
                ]; // Set variable value
                $this->addLogToEcommerce("Params");
                $this->addLogToEcommerce(print_r($params, true));
                $additionalOptions['invoiceDetails'] = [
                    'label' => 'Invoice Number',
                    'value' => $param['invoice_id']
                ];
                $additionalOptions['mupltipleinvoice'] = [
                    'label' => 'Order Number',
                    'value' => $param['order_id']
                ];
                $additionalOptions['customernumber'] = [
                    'label' => 'Customer Number',
                    'value' => $param['customer_id']
                ];
                $additionalOptions['remainingAmount'] = [
                    'label' => 'Remaining Amount',
                    'value' => $remainingAmount
                ];
                $this->addLogToEcommerce("Additional Details");
                $this->addLogToEcommerce($additionalOptions);
                $product = $this->productRepository->create()->getById($productId); // Set variable value
                $product->addCustomOption('additional_options', $this->serializer->serialize($additionalOptions));
                try {
                    $this->addLogToEcommerce("Adding product to cart");
                    $this->cart->addProduct($product, $params);
                    $this->addLogToEcommerce("Product add to cart done");
                    $this->customerSession->create()->setInvoiceId($param['invoice_id']);
                    $this->addLogToEcommerce("Saving cart");
                    $this->cart->save();
                    $this->addLogToEcommerce("Cart saved");
                    $this->addLogToEcommerce("Setting quote to customer session");
                    $this->customerSession->create()->setQuote($this->cart->getQuote());
                    $this->addLogToEcommerce("Quote set");
                } catch (Exception $e) {
                    $this->addLogToEcommerce("addInvoiceProduct end");
                    $this->messageManager->addErrorMessage(__("This invoice payment can not be processed"));
                }
                $this->customerSession->create()->setInvoicePrice('');
                $this->addLogToEcommerce("Loop for product sku: " . $productSku . " end");
            } 
        } else {
            $this->addLogToEcommerce("addInvoiceProduct end");
            $this->messageManager->addErrorMessage(__("This invoice payment can not be processed"));
        }
        $this->addLogToEcommerce("addInvoiceProduct end");
        return $this;
    }
    
        /**
         * getKensiumCart method
         * @return void
         */
public function getKensiumCart(){
        return $this->cart;
    }
    
        /**
         * setKensiumCart method
         *
         * @param $cart
         * @return void
         */
public function setKensiumCart($cart){
        $this->cart = $cart;
    }
    
        /**
         * addLogToEcommerce method
         *
         * @param $msg = ''
         * @return void
         */
public function addLogToEcommerce($msg = ''){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/ecommerce_flow.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
}
