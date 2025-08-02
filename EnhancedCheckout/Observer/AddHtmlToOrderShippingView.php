/**
 * AddHtmlToOrderShippingView.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Observer;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Element\TemplateFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\ScopeInterface;

    /**
     * AddHtmlToOrderShippingView class
     * @implements ObserverInterface
     */
class AddHtmlToOrderShippingView implements ObserverInterface
{
    protected $templateFactory;
    private $timezone;
    
        /**
         * __construct method
         *
         * @param TemplateFactory $templateFactory
         * @param TimezoneInterface $timezone
         * @return void
         */
public function __construct(
        TemplateFactory $templateFactory,
        TimezoneInterface $timezone
    ) {
        $this->templateFactory = $templateFactory;
        $this->timezone = $timezone;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        if($observer->getElementName() == 'order_shipping_view') {
            $orderShippingViewBlock = $observer->getLayout()->getBlock($observer->getElementName()); // Set variable value
            $order = $orderShippingViewBlock->getOrder(); // Set variable value
            if($order->getRequestDate() != '0000-00-00 00:00:00') {
                $formattedDate = $this->timezone->formatDateTime(
                    $order->getRequestDate(),
                    \IntlDateFormatter::MEDIUM,
                    \IntlDateFormatter::NONE,
                    false,
                    $this->timezone->getConfigTimezone(
                        ScopeInterface::SCOPE_STORE,
                        $order->getStore()->getCode()
                    )
                ); // Set variable value
            } else {
                $formattedDate = __('N/A'); // Set variable value
            }
            $datetimeRequestBlock = $this->templateFactory->create(); // Set variable value
            $datetimeRequestBlock->setDatetimeRequest($formattedDate);
            $datetimeRequestBlock->setDeliveryTime($order->getRequestTime());
            $datetimeRequestBlock->setTemplate('Kensium_Checkout::order_info_shipping_info.phtml');
            $html = $observer->getTransport()->getOutput() . $datetimeRequestBlock->toHtml(); // Set variable value
            $observer->getTransport()->setOutput($html);
        }
        return $this;
    }
}
