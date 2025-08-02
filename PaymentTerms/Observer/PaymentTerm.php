/**
 * PaymentTerm.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\PaymentTerms\Observer;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\Session;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\UrlInterface;
use Kensium\Invoice\Helper\Data as InvoiceData;
use Magento\Checkout\Model\Session as CheckoutSession;
use DS\PaymentTerms\Helper\Data as PaymentTermHelper;

    /**
     * PaymentTerm class
     * @implements ObserverInterface
     */
class PaymentTerm implements ObserverInterface
{
    const CONST_PURCHASE_ORDER_PAYMENT = 'purchaseorder';
    const CONST_AUTHENTICCIM_PAYMENT = 'authnetcim';
    const CONST_CREDITCARD_PAYMENT = 'authnetcim_ach';
   const CONST_AUTHNETCIM_ORDER_PAYMENT = 'authnetcim';
   const CONST_AUTHNETCIM_ACH_ORDER_PAYMENT = 'authnetcim_ach';
    private $customerSession;
    private $customerFactory;
    private $urlInterface;
    protected $invoiceHelper;
    protected $checkoutSession;
    protected $paymentTermHelper;
    
        /**
         * __construct method
         *
         * @param Session $customerSession
         * @param CustomerFactory $customerFactory
         * @param UrlInterface $urlInterface
         * @param InvoiceData $invoiceHelper
         * @param CheckoutSession $checkoutSession
         * @param PaymentTermHelper $paymentTermHelper
         * @return void
         */
public function __construct(
        Session $customerSession,
        CustomerFactory $customerFactory,
        UrlInterface $urlInterface,
        InvoiceData $invoiceHelper,
        CheckoutSession $checkoutSession,
        PaymentTermHelper $paymentTermHelper
    ) {
        $this->customerSession = $customerSession;
        $this->customerFactory = $customerFactory;
        $this->urlInterface = $urlInterface;
        $this->invoiceHelper = $invoiceHelper;
        $this->checkoutSession = $checkoutSession;
        $this->paymentTermHelper = $paymentTermHelper;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $result = $observer->getEvent()->getResult(); // Set variable value
        $method_instance = $observer->getEvent()->getMethodInstance(); // Set variable value
        if($this->paymentTermHelper->hasVirtualProduct()){
            if ($method_instance->getCode() == self::CONST_AUTHENTICCIM_PAYMENT || $method_instance->getCode() == self::CONST_CREDITCARD_PAYMENT) {
                $result->setData('is_available', true);
            } else {
                $result->setData('is_available', false);
            }
        } else if ($this->customerSession->getCustomer()->getTermCode() == '0') {
            if ($method_instance->getCode() == self::CONST_PURCHASE_ORDER_PAYMENT) {
                $result->setData('is_available', false);
            } else {
                $result->setData('is_available', true);
            }
        }
    }
}
