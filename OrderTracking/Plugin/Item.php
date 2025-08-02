/**
 * Item.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Plugin;
use DS\OrderTracking\Helper\Paydeposit as HelperData;
use Magento\Customer\Model\Session as CustomerSession;

    /**
     * Item class
     */
class Item 
{
    private $helperData;
    private $customerSession;
    
        /**
         * __construct method
         *
         * @param HelperData $helperData
         * @param CustomerSession $customerSession
         * @return void
         */
public function __construct
    (
        HelperData $helperData,
        CustomerSession $customerSession
    ) {
        $this->helperData = $helperData;
        $this->customerSession = $customerSession;
    }
    
        /**
         * afterSetProduct method
         *
         * @param \Magento\Quote\Model\Quote\Item $subject
         * @param $result
         * @return void
         */
public function afterSetProduct(
        \Magento\Quote\Model\Quote\Item $subject,
        $result
    ){
        if (in_array($subject->getSku(), $this->helperData->getDepositeProductSkus())) { 
            $shimsOrderId = $this->customerSession->getOrderId(); // Set variable value
            $subject->setName('Deposit Against Order #'.$shimsOrderId);
        } else if (in_array($subject->getSku(), $this->helperData->getInvoiceProductSkus())) {
            $invoiceNo = $this->customerSession->getInvoiceId(); // Set variable value
            $subject->setName('Payment Against Invoice #'.$invoiceNo);
        }
    }
}
