/**
 * Paymultipleinvoices.php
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
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\View\Result\PageFactory;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Response\RedirectInterface;
use Magento\Framework\Message\ManagerInterface;
use DS\InvoiceManagement\Controller\Invoice\PayInvoice;

    /**
     * Paymultipleinvoices class
     *
     * @extends AbstractInvoice
     */
class Paymultipleinvoices extends AbstractInvoice
{
    protected $redirect;
    protected $payinvoice;
    protected $messageManager;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param PageFactory $pageFactory
         * @param SessionFactory $customerSession
         * @param RedirectInterface $redirect
         * @param ManagerInterface $messageManager
         * @param PayInvoice $payinvoice
         * @return void
         */
public function __construct(
        Context $context,
        PageFactory $pageFactory,
        SessionFactory $customerSession,
        RedirectInterface $redirect,
        ManagerInterface $messageManager,
        PayInvoice $payinvoice
    ) {
        $this->messageManager = $messageManager;
        $this->redirect = $redirect;
        $this->payinvoice = $payinvoice;
        parent::__construct($context, $pageFactory, $customerSession);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->addLogToEcommerce("PayMultipleInvoice start");
        $resultRedirect = $this->pageFactory->create(ResultFactory::TYPE_REDIRECT); // Set variable value
        $param = $this->getRequest()->getPostValue(); // Set variable value
        $this->addLogToEcommerce("PayMultipleInvoice Params");
        $this->addLogToEcommerce(print_r($param, true));
        $redirect = $this->resultRedirectFactory->create(); // Set variable value
        $invoice_ids = $this->getRequest()->getParam('invoice_ids'); // Set variable value
        $this->addLogToEcommerce("PayMultipleInvoice Invoice ids");
        $this->addLogToEcommerce(print_r($invoice_ids, true));
        if(empty($invoice_ids)) {
            $this->messageManager->addErrorMessage(
                        __("Please Select at least one invoice"));
            $this->addLogToEcommerce("PayMultipleInvoice Please Select at least one invoice");
            $this->addLogToEcommerce("PayMultipleInvoice empty invoice ids end");
                    $this->addLogToEcommerce("PayMultipleInvoice empty invoice ids redirecting back");
            return $redirect->setUrl($this->redirect->getRefererUrl());
        }
        $this->payinvoice->inactiveCurrentQuote();
        foreach($invoice_ids as $invoice_id){ // Iterate through items
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH Running for invoice id: " . $invoice_id);
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH Param names ======");
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH Invoice id: " . $invoice_id);
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH invoicenumber_".$invoice_id);
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH invoicremaining_".$invoice_id);
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH ordernumber_".$invoice_id);
            $this->addLogToEcommerce("PayMultipleInvoice FOREACH customernumber_".$invoice_id);
            $amountToPay = $this->getRequest()->getParam('invoicenumber_'.$invoice_id); // Set variable value
            $invoicRemaining = $this->getRequest()->getParam('invoicremaining_'.$invoice_id); // Set variable value
            $order_id = $this->getRequest()->getParam('ordernumber_'.$invoice_id); // Set variable value
            $customerId = $this->getRequest()->getParam('customernumber_'.$invoice_id); // Set variable value
            try {
                if ((isset($amountToPay) && isset($invoicRemaining)) && ($amountToPay <= $invoicRemaining) && ($amountToPay != '' && $amountToPay > 0)) {
                    $this->addLogToEcommerce("PayMultipleInvoice FOREACH Adding invoice product to cart, INVOICE: " . $invoice_id);
                    $this->addLogToEcommerce(print_r(['amount_to_pay' => $amountToPay, 'remaining_amount_to_pay' => $invoicRemaining, 'invoice_id' => $invoice_id,'order_id' => $order_id, 'customer_id' => $customerId], true));
                    $this->payinvoice->addInvoiceProduct(['amount_to_pay' => $amountToPay, 'remaining_amount_to_pay' => $invoicRemaining, 'invoice_id' => $invoice_id,'order_id' => $order_id, 'customer_id' => $customerId]);
                } else {
                    $this->messageManager->addErrorMessage(
                        __("Your amount to pay is greater than remaining amount."));
                    $this->addLogToEcommerce("PayMultipleInvoice FOREACH else Your amount to pay is greater error " . $invoice_id);
                    $this->addLogToEcommerce("PayMultipleInvoice FOREACH else end for invoiceid:  =====" . $invoice_id);
                    $this->addLogToEcommerce("PayMultipleInvoice FOREACH else redirect back error for invoice: " . $invoice_id);
                    return $redirect->setUrl($this->redirect->getRefererUrl());
                }
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('%1', $e->getMessage()));
            }
        }
        $this->addLogToEcommerce("PayMultipleInvoice invoice end");
        $this->addLogToEcommerce("PayMultipleInvoice redirecting to checkout");
        return $redirect->setPath('checkout',['_invoicePayment' => true]);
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
