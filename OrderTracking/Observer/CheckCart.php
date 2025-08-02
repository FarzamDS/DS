/**
 * CheckCart.php
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\UrlInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Psr\Log\LoggerInterface;
Class CheckCart implements ObserverInterface
{
    protected $checkoutSession;
    private $urlInterface;
    protected $logger;
    
        /**
         * __construct method
         *
         * @param UrlInterface $urlInterface
         * @param CheckoutSession $checkoutSession
         * @param LoggerInterface $logger
         * @return void
         */
public function __construct
    (
        UrlInterface $urlInterface,
        CheckoutSession $checkoutSession,
        LoggerInterface $logger
    ) {
        $this->urlInterface = $urlInterface;
        $this->checkoutSession = $checkoutSession;
        $this->logger = $logger;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        $checkout = strpos($this->urlInterface->getCurrentUrl(), 'paydepositPayment'); // Set variable value
        $this->logger->debug('Check Cart file 1'); 
        if($checkout){ // Check condition
        $this->logger->debug('Check Cart file 2'); 
            $this->checkoutSession->setPaydeposite(1);
        }
    }
}
