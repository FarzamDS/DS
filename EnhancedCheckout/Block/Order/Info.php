/**
 * Info.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Block\Order;
use Magento\Framework\View\Element\Template;
use Magento\Sales\Model\Order\Address;
use Magento\Framework\View\Element\Template\Context as TemplateContext;
use Magento\Framework\Registry;
use Magento\Payment\Helper\Data as PaymentHelper;
use Magento\Sales\Model\Order\Address\Renderer as AddressRenderer;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\ScopeInterface;
class Info extends \Magento\Sales\Block\Order\Info
{ 
   protected $_template = 'Kensium_Checkout::order/info.phtml'; // Set variable value
   protected $coreRegistry = null; // Set variable value
   protected $paymentHelper;
   protected $addressRenderer;
    private $timezone;
   
        /**
         * __construct method
         *
         * @param TemplateContext $context
         * @param Registry $registry
         * @param PaymentHelper $paymentHelper
         * @param AddressRenderer $addressRenderer
         * @param TimezoneInterface $timezone
         * @param array $data = []
         * @return void
         */
public function __construct(
       TemplateContext $context,
       Registry $registry,
       PaymentHelper $paymentHelper,
       AddressRenderer $addressRenderer,
       TimezoneInterface $timezone,
       array $data = []
   ) {
       $this->coreRegistry = $registry; // Set variable value
       $this->paymentHelper = $paymentHelper;
       $this->addressRenderer = $addressRenderer;
       $this->timezone = $timezone;
       $this->_isScopePrivate = true;
       Template::__construct($context, $data);
   }
   
        /**
         * _prepareLayout method
         * @return void
         */
protected function _prepareLayout()
   {
       $this->pageConfig->getTitle()->set(__('Order extend # %1', $this->getOrder()->getRealOrderId()));
       $infoBlock = $this->paymentHelper->getInfoBlock($this->getOrder()->getPayment(), $this->getLayout()); // Set variable value
       $this->setChild('payment_info', $infoBlock);
   }
   
        /**
         * getPaymentInfoHtml method
         * @return void
         */
public function getPaymentInfoHtml()
   {
       return $this->getChildHtml('payment_info');
   }
   
        /**
         * getOrder method
         * @return void
         */
public function getOrder()
   {
       return $this->coreRegistry->registry('current_order');
   }
   
        /**
         * getFormattedAddress method
         *
         * @param Address $address
         * @return void
         */
public function getFormattedAddress(Address $address)
   {
       return $this->addressRenderer->format($address, 'html');
   }
    
        /**
         * getRequestDatetime method
         * @return void
         */
public function getRequestDatetime()
    {
        $requestDate= $this->timezone->formatDateTime(
            $this->getOrder()->getRequestDate(),
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::NONE,
            false,
            $this->timezone->getConfigTimezone(
                ScopeInterface::SCOPE_STORE,
                $this->getOrder()->getStore()->getCode()
            )
        ); // Set variable value
        $requestDatetime= $requestDate.' - '.$this->getOrder()->getRequestTime(); // Set variable value
        return $requestDatetime;
    }
}
