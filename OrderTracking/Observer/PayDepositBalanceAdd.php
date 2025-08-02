/**
 * PayDepositBalanceAdd.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\Session as CustomerSession;
use DS\OrderTracking\Helper\Paydeposit as HelperData;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Quote\Model\QuoteRepository;
use Magento\Checkout\Model\Session as CheckoutSession;

    /**
     * PayDepositBalanceAdd class
     * @implements ObserverInterface
     */
class PayDepositBalanceAdd implements ObserverInterface
{
    private $customerSession;
    private $scopeConfig;
    private $helperData;
    protected $quoteRepository;
    protected $checkoutSession;
    private $serializer;
    protected $logger;
    
        /**
         * __construct method
         *
         * @param CustomerSession $customerSession
         * @param ScopeConfigInterface $scopeConfig
         * @param HelperData $helperData
         * @param QuoteRepository $quoteRepository
         * @param CheckoutSession $checkoutSession
         * @param SerializerInterface $serializer
         * @param \Psr\Log\LoggerInterface $logger
         * @return void
         */
public function __construct
    (
        CustomerSession $customerSession,
        ScopeConfigInterface $scopeConfig,
        HelperData $helperData,
        QuoteRepository $quoteRepository,
        CheckoutSession $checkoutSession,
        SerializerInterface $serializer,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->customerSession = $customerSession;
        $this->scopeConfig = $scopeConfig;
        $this->helperData = $helperData;
        $this->quoteRepository = $quoteRepository;
        $this->checkoutSession = $checkoutSession;
        $this->serializer = $serializer;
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
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $erpNumber = $this->helperData->getErpNumber($customerId); // Set variable value
        $item = $observer->getEvent()->getData('quote_item'); // Set variable value
        $item = ($item->getParentItem() ? $item->getParentItem() : $item); // Set variable value
        if (in_array($item->getProduct()->getSku(), $this->helperData->getDepositeProductSkus())) {
            $item->setCustomPrice($this->customerSession->getPaydepositPrice());
            $item->setOriginalCustomPrice($this->customerSession->getPaydepositPrice());
            $item->getProduct()->setIsSuperMode(true);
            $cart = $item->getQuote(); // Set variable value
            $orderDetail = [
                "order_id" => $this->customerSession->getOrderId(),
                'account_number' => $erpNumber,
                'order_amount' => $this->customerSession->getPaydepositPrice()
            ]; // Set variable value
            $cart->setAccountNumber($erpNumber);
            $cart->setPaydepositPaymentDetails($this->serializer->serialize($orderDetail));
        }
        return $this;
    }
}
