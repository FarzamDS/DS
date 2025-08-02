/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\CollectionFactory;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\ScopeInterface;
use Kensium\TruckShipping\Helper\Data as TruckShippingHelper;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const XML_TEST_WITH_DEMO_CUSTOMER = 'erpconnector/configerp/demo_customer_number';
    private $collectionFactory;
    private $customerSession;
    private $service;
    private $request;
    private $json;
    private $date;
    protected $truckShippingHelper;
    protected $configCollection;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CollectionFactory $collectionFactory
         * @param ScopeConfigInterface $scopeConfig
         * @param Session $customerSession
         * @param Service $service
         * @param RequestInterface $request
         * @param Json $json
         * @param TimezoneInterface $date
         * @param TruckShippingHelper $truckShippingHelper
         * @param \Magento\Config\Model\ResourceModel\Config\Data\CollectionFactory $configCollection
         * @return void
         */
public function __construct(
        Context $context,
        CollectionFactory $collectionFactory,
        ScopeConfigInterface $scopeConfig,
        Session $customerSession,
        Service $service,
        RequestInterface $request,
        Json $json,
        TimezoneInterface $date,
        TruckShippingHelper $truckShippingHelper,
        \Magento\Config\Model\ResourceModel\Config\Data\CollectionFactory $configCollection
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->scopeConfig = $scopeConfig;
        $this->customerSession = $customerSession;
        $this->service = $service;
        $this->request = $request;
        $this->json = $json;
        $this->date =  $date;
        $this->truckShippingHelper = $truckShippingHelper;
        $this->configCollection = $configCollection;
        parent::__construct($context);
    }
    function submitOrderToShims($order)
    {
        $requestBody = $this->prepareRequestData($order); // Set variable value
        $shimsResponse = $this->service->getService('submitOrder')->call($requestBody); // Set variable value
        return $shimsResponse;
    }
    
        /**
         * prepareRequestData method
         *
         * @param $order
         * @return void
         */
public function prepareRequestData($order)
    {
        $orderItem = []; // Set variable value
        foreach ($order->getAllItems() as $item) {
            $orderItem[] = [
                "sku" => $item->getSku(),
                "quantity" => $item->getQtyOrdered(),
            ];
        }
        $payment = $order->getPayment(); // Set variable value
        $paymentMethod = $payment->getMethodInstance(); // Set variable value
        $methodTitle = $paymentMethod->getTitle(); // Set variable value
        if($methodTitle == "ACH") { // Check condition
            $payment_method = "POR-ACH"; // Set variable value
        } else if($methodTitle == "Credit Card") { // Check condition
            $payment_method = "POR-CC"; // Set variable value
        } else {
            $payment_method = ""; // Set variable value
        }
        $requestedDeliveryDate = $this->convertDateTime($order->getRequestDate()); // Set variable value
        $streetAddress = $order->getShippingAddress()->getStreet(); // Set variable value
        $addressline1 = isset($streetAddress[0]) ? $streetAddress[0] : ''; // Set variable value
        if(strtolower($order->getShippingMethod()) != "truck_shipping_truck_shipping"){
            $requestTime = "WC"; // Set variable value
        } else {
            $hour = date("g",strtotime($order->getRequestTime())); // Set variable value
            $requestTime = "OT"; // Set variable value
            if($hour >= 6 && $hour <= 11){ // Check condition
                $requestTime = "T" . $hour; // Set variable value
            }
        }
        $requestBody = [
            'magentoOrderId' => $order->getId(),
            'po_number' => $order->getPoNumber(),
            'onsite_contact_name' => $order->getOnsiteContactName(),
            'onsite_phone_number' => $order->getOnsitePhoneNumber(),
            'requested_delivery_date' => $requestedDeliveryDate,
            'delivery_instructions' => $order->getRequestTime(),
            'shipVia' => $requestTime,
            'pickup_delivery' => $order->getShippingDescription(),
            'first_name' => $order->getShippingAddress()->getFirstname(),
            'last_name' => $order->getShippingAddress()->getLastname(),
            'address1' => $addressline1,
            'phone' => $order->getShippingAddress()->getTelephone(),
            'city' => $order->getShippingAddress()->getCity(),
            'state' => $order->getShippingAddress()->getRegion(),
            'zip' => $order->getShippingAddress()->getPostcode(),
            'email' => $order->getShippingAddress()->getEmail(),
            'line_items' => $orderItem,
            'customer_number' => $order->getAccountNumber(),
            'payment_method' => $payment_method,
            'comment' => !empty($order->getBoldOrderComment()) ? $order->getBoldOrderComment() : '',
            'freight' => $this->getTruckShippingCost()
        ]; // Set variable value
        return $requestBody;
    }
    
        /**
         * convertDateTime method
         *
         * @param $date
         * @return void
         */
public function convertDateTime($date)
    {
        return $this->date->date($date, "en_US", false)->format('m/d/y');
    }
    
        /**
         * isTestOrderisEnable method
         * @return void
         */
public function isTestOrderisEnable()
    {
        $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
        return $this->scopeConfig->getValue(self::XML_TEST_WITH_DEMO_CUSTOMER, $storeScope);
    }
    
        /**
         * getTruckShippingCost method
         * @return void
         */
public function getTruckShippingCost(){
        $customer = $this->truckShippingHelper->getLoggedInCustomer(); // Set variable value
        if($this->isGlobalShippingAvailable()){
            if(empty($this->getGlobalShippingCost())){
                return 0.00;
            }
            return (float) $this->getGlobalShippingCost();
        } else if(!empty($customer)){
            $customerTruckShippingFlag = $customer->getCustomAttribute('customer_truck_shipping_flag')->getValue(); // Set variable value
            $customerTruckShippingCost = $customer->getCustomAttribute('customer_truck_shipping_cost')->getValue(); // Set variable value
            if($customerTruckShippingFlag){ // Check condition
                if(!empty($customerTruckShippingCost)){
                    return (float) $customerTruckShippingCost;
                }
            }
        }
        return (float) 0.00;
    }
    
        /**
         * isGlobalShippingAvailable method
         * @return void
         */
public function isGlobalShippingAvailable()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/active"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * getGlobalShippingCost method
         * @return void
         */
public function getGlobalShippingCost()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/shipping_fees"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
}
