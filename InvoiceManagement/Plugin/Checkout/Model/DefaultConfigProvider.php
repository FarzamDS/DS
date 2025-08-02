/**
 * DefaultConfigProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\InvoiceManagement\Plugin\Checkout\Model;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Serialize\Serializer\Json;

    /**
     * DefaultConfigProvider class
     */
class DefaultConfigProvider
{
    protected $checkoutSession;
    protected $jsonSerializer;
    
        /**
         * __construct method
         *
         * @param CheckoutSession $checkoutSession
         * @param Json $jsonSerializer
         * @return void
         */
public function __construct(
        CheckoutSession $checkoutSession,
        Json $jsonSerializer
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->jsonSerializer = $jsonSerializer;
    }
    
        /**
         * afterGetConfig method
         *
         * @param \Magento\Checkout\Model\DefaultConfigProvider $subject
         * @param array $result
         * @return void
         */
public function afterGetConfig(\Magento\Checkout\Model\DefaultConfigProvider $subject, array $result)
    {
        $items = $result['totalsData']['items']; // Set variable value
        foreach ($items as $index => $item)
        { // Iterate through items
            $invoiceDetails = ''; // Set variable value
            $orderNumber = ''; // Set variable value
            if(isset($item['options'])) {
                $options = $this->jsonSerializer->unserialize($item['options']); // Set variable value
                if(isset($options['invoiceDetails']['value'])) {
                    $invoiceDetails = $options['invoiceDetails']['value']; // Set variable value
                }
                if(isset($options['invoiceDetails']['value'])) {
                    $orderNumber = $options['mupltipleinvoice']['value']; // Set variable value
                }
            }
            $quoteItem = $this->checkoutSession->getQuote()->getItemById($item['item_id']); // Set variable value
            $result['quoteItemData'][$index]['invoiceDetails'] = $invoiceDetails;
            $result['quoteItemData'][$index]['mupltipleinvoice'] = $orderNumber;
        }
        return $result;
    }
