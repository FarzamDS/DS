/**
 * AddBalanceInvoice.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\Session as CustomerSession;
use DS\InvoiceManagement\Helper\Data as InvoiceData;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Quote\Model\QuoteRepository;
use Magento\Checkout\Model\Session as CheckoutSession;

    /**
     * AddBalanceInvoice class
     * @implements ObserverInterface
     */
class AddBalanceInvoice implements ObserverInterface
{
    private $customerSession;
    private $scopeConfig;
    private $invoiceData;
    protected $quoteRepository;
    protected $checkoutSession;
    private $serializer;
    
        /**
         * __construct method
         *
         * @param CustomerSession $customerSession
         * @param ScopeConfigInterface $scopeConfig
         * @param InvoiceData $invoiceData
         * @param QuoteRepository $quoteRepository
         * @param CheckoutSession $checkoutSession
         * @param SerializerInterface $serializer
         * @return void
         */
public function __construct
    (
        CustomerSession $customerSession,
        ScopeConfigInterface $scopeConfig,
        InvoiceData $invoiceData,
        QuoteRepository $quoteRepository,
        CheckoutSession $checkoutSession,
        SerializerInterface $serializer
    ) {
        $this->customerSession = $customerSession;
        $this->scopeConfig = $scopeConfig;
        $this->invoiceData = $invoiceData;
        $this->quoteRepository = $quoteRepository;
        $this->checkoutSession = $checkoutSession;
        $this->serializer = $serializer;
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
        $erpNumber = $this->invoiceData->getErpNumber($customerId); // Set variable value
        $item = $observer->getEvent()->getData('quote_item'); // Set variable value
        $item = ($item->getParentItem() ? $item->getParentItem() : $item); // Set variable value
        if ($item->getProduct()->getId() == $this->invoiceData->getVirtualProductId()) {
            $item->setCustomPrice($this->customerSession->getInvoicePrice());
            $item->setOriginalCustomPrice($this->customerSession->getInvoicePrice());
            $item->getProduct()->setIsSuperMode(true);
            $cart = $item->getQuote(); // Set variable value
            $invoiceDetail = [
                "invoice_id" => $this->customerSession->getInvoiceId(),
                'account_number' => $erpNumber,
                'invoice_amount' => $this->customerSession->getInvoicePrice()
            ]; // Set variable value
            $cart->setAccountNumber($erpNumber);
            $cart->setInvoicePaymentDetails($this->serializer->serialize($invoiceDetail));
        }
        return $this;
    }
}
