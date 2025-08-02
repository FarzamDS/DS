/**
 * CheckCart.php
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\UrlInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
Class CheckCart implements ObserverInterface
{
    protected $checkoutSession;
    private $urlInterface;
    
        /**
         * __construct method
         *
         * @param UrlInterface $urlInterface
         * @param CheckoutSession $checkoutSession
         * @return void
         */
public function __construct
    (
        UrlInterface $urlInterface,
        CheckoutSession $checkoutSession
    ) {
        $this->urlInterface = $urlInterface;
        $this->checkoutSession = $checkoutSession;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        $checkout = strpos($this->urlInterface->getCurrentUrl(), 'invoicePayment'); // Set variable value
        if($checkout){ // Check condition
            $this->checkoutSession->setInvoice(1);
        }
    }
}
