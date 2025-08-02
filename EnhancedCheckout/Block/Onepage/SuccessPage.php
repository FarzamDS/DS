/**
 * SuccessPage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Block\Onepage;
use Magento\Checkout\Block\Onepage\Success;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\Http\Context;
use Magento\Sales\Model\Order;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\View\Element\Template;
use DS\EnhancedCheckout\Helper\Data;

    /**
     * SuccessPage class
     *
     * @extends Success
     */
class SuccessPage extends Success
{
    private $serializer;
    protected $checkoutSession;
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param Session $checkoutSession
         * @param Order\Config $orderConfig
         * @param Context $httpContext
         * @param SerializerInterface $serializer
         * @param Data $moduleHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Template\Context $context,
        Session $checkoutSession,
        Order\Config $orderConfig,
        Context $httpContext,
        SerializerInterface $serializer,
        Data $moduleHelper,
        array $data = []
    ) {
        parent::__construct($context, $checkoutSession, $orderConfig, $httpContext, $data); // Set variable value
        $this->serializer = $serializer;
        $this->checkoutSession = $checkoutSession;
    }
    
        /**
         * prepareBlockData method
         * @return void
         */
protected function prepareBlockData()
    {
        $order = $this->getMagentoOrderDetails(); // Set variable value
        $this->addData(
            [
                'is_order_visible' => $this->isVisible($order),
                'view_order_url' => $this->getUrl(
                    'sales/order/view/',
                    ['order_id' => $order->getEntityId()]
                ),
                'print_url' => $this->getUrl(
                    'sales/order/print',
                    ['order_id' => $order->getEntityId()]
                ),
                'can_print_order' => $this->isVisible($order),
                'can_view_order' => $this->canViewOrder($order),
                'order_id' => $order->getIncrementId(),
                'account_number' => $order->getAccountNumber(),
                'order_number' => $this->getOrderDetail(),
                'is_virtual' => $order->getIsVirtual(),
                'invoice_response' => $this->getInvoiceDetail(),
                'deposit_response' => $this->getDepositDetail()
            ]
        );
    }
    
        /**
         * getpaymentMethodsCode method
         * @return void
         */
public function getpaymentMethodsCode(){
        $payment = $this->checkoutSession->getLastRealOrder()->getPayment()->toArray(); // Set variable value
        return $payment['additional_information']['method_title'];
    }
    
        /**
         * getDepositDetail method
         * @return void
         */
public function getDepositDetail()
    {
        $order = $this->_checkoutSession->getLastRealOrder(); // Set variable value
        if ($order->getIsVirtual()) {
            if(!empty($order->getPaydepositPaymentDetails())){
                $depositeResponse = json_decode($order->getPaydepositPaymentDetails(),true); // Set variable value
                return $depositeResponse;               
            }
        }
        return false;
    }
    
        /**
         * getInvoiceDetail method
         * @return void
         */
public function getInvoiceDetail()
    {
        $order = $this->_checkoutSession->getLastRealOrder(); // Set variable value
        if ($order->getIsVirtual()) {
            if(!empty($order->getInvoicePaymentDetails())){
                 $invoiceResponse = json_decode($order->getInvoicePaymentDetails(),true); // Set variable value
                 return $invoiceResponse;
            }
        }
        return false;
    }
    
        /**
         * getOrderDetail method
         * @return void
         */
public function getOrderDetail()
    {
        $order = $this->_checkoutSession->getLastRealOrder(); // Set variable value
        if (!$order->getIsVirtual()) {
            try{
                $orderResponse = $this->serializer->unserialize($order->getShimsOrderResponse()); // Set variable value
                if ($orderResponse['status'] =='ok') { // Check condition
                    return $orderResponse['orn'];
                }
            } catch (\Exception $e) {
                return false;
            }
            return false;
        }
        return false;
    }
    
        /**
         * isTestorderEnable method
         * @return void
         */
public function isTestorderEnable()
    {
        return $this->moduleHelper->isTestOrderisEnable();
    }
    
        /**
         * getMagentoOrderDetails method
         * @return void
         */
public function getMagentoOrderDetails()
    {
        return $this->_checkoutSession->getLastRealOrder();
    }
    
        /**
         * getViewUrl method
         *
         * @param $orderId
         * @return void
         */
public function getViewUrl($orderId)
    {
        return $this->getUrl('sales/order/detail', ['order_id' => $orderId]);
    }
    
        /**
         * getOpenOrdersUrl method
         * @return void
         */
public function getOpenOrdersUrl()
    {
        return $this->getUrl('sales/order/pastorder');
    }
}
