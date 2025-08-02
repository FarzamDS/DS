/**
 * RequestInterface.php
 */

<?php
namespace DS\OrderPayment\Api\Data;
interface RequestInterface
{
    const CUSTOMER_NUMBER = 'customer_number';
    const ORDER_NUMBER = 'order_number';
    const PO_NUMBER = 'po_number';
    const REQUEST_DELIVERY_DATE = 'requested_delivery_date';
    const ORDER_DATE = 'order_date';
    const BRANCHLOCATION = 'branchlocation';
    const ORDER_STATUS = 'order_status';
    const USERNAME = 'username';
    const DELIVERY_DATE = 'deliverydate';
    const SHIPPING_METHOD = 'shippingmethod';
    const BILLING_NAME = 'billing_name';
    const BILLING_FIRST_NAME = 'billing_first_name';
    const BILLING_LAST_NAME = 'billing_last_name';
    const BILLING_ADDRESS1 = 'billing_address1';
    const BILLING_ADDRESS2 = 'billing_address2';
    const BILLING_PHONE = 'billing_phone';
    const BILLING_CITY = 'billing_city';
    const BILLING_STATE = 'billing_state';
    const BILLING_ZIP = 'billing_zip';
    const CELLPHONE = 'cellphone';
    const EMAIL = 'email';
    const DELIVERY_INSTRUCTIONS = 'delivery_instructions';
    const SHIPPING_NAME = 'shipping_name';
    const SHIPPING_FIRST_NAME = 'shipping_first_name';
    const SHIPPING_LAST_NAME = 'shipping_last_name';
    const SHIPPING_ADDRESS1 = 'shipping_address1';
    const SHIPPING_ADDRESS2 = 'shipping_address2';
    const SHIPPING_PHONE = 'shipping_phone';
    const SHIPPING_CITY = 'shipping_city';
    const SHIPPING_STATE = 'shipping_state';
    const SHIPPING_ZIP = 'shipping_zip';
    const ORDER_ITEMS = 'order_items';
    const ORDER_TOTAL = 'ordertotal';
    const TAX = 'tax';
    const SHIPPING = 'shipping';
    const PAID_AMOUNT = 'paidamount';
    const REMAINING_AMOUNT = 'remainingamount';
    const STATUS = 'status';
    const ORDER_CODE = 'order_code';
    const MESSAGE = 'message';
    const ONSITECONTACTNAME = 'onsite_contact_name';
    const ONSITEPHONENUMBER = 'onsite_phone_number';
    const CODE_B = "B";
    const CODE_C = "C";
    const CODE_I = "I";
    const CODE_O = "O";
    const CODE_DI = "DI";
    
        /**
         * setCustomerNumber method
         *
         * @param $customerNumber
         * @return void
         */
public function setCustomerNumber($customerNumber);
    
        /**
         * getCustomerNumber method
         * @return void
         */
public function getCustomerNumber();
    
        /**
         * setOrderNumber method
         *
         * @param $orderNumber
         * @return void
         */
public function setOrderNumber($orderNumber);
    
        /**
         * getOrderNumber method
         * @return void
         */
public function getOrderNumber();
    
        /**
         * setPoNumber method
         *
         * @param $poNumber
         * @return void
         */
public function setPoNumber($poNumber);
    
        /**
         * getPoNumber method
         * @return void
         */
public function getPoNumber();
    
        /**
         * setRequestedDeliveryDate method
         *
         * @param $requestedDeliveryDate
         * @return void
         */
public function setRequestedDeliveryDate($requestedDeliveryDate);
    
        /**
         * getRequestedDeliveryDate method
         * @return void
         */
public function getRequestedDeliveryDate();
    
        /**
         * setOrderDate method
         *
         * @param $orderDate
         * @return void
         */
public function setOrderDate($orderDate);
    
        /**
         * getOrderDate method
         * @return void
         */
public function getOrderDate();
    
        /**
         * setBranchlocation method
         *
         * @param $branchlocation
         * @return void
         */
public function setBranchlocation($branchlocation);
    
        /**
         * getBranchlocation method
         * @return void
         */
public function getBranchlocation();
    
        /**
         * setOrderStatus method
         *
         * @param $orderStatus
         * @return void
         */
public function setOrderStatus($orderStatus);
    
        /**
         * getOrderStatus method
         * @return void
         */
public function getOrderStatus();
    
        /**
         * setUsername method
         *
         * @param $username
         * @return void
         */
public function setUsername($username);
    
        /**
         * getUsername method
         * @return void
         */
public function getUsername();
    
        /**
         * setDeliverydate method
         *
         * @param $deliverydate
         * @return void
         */
public function setDeliverydate($deliverydate);
    
        /**
         * getDeliverydate method
         * @return void
         */
public function getDeliverydate();
    
        /**
         * setShippingmethod method
         *
         * @param $shippingmethod
         * @return void
         */
public function setShippingmethod($shippingmethod);
    
        /**
         * getShippingmethod method
         * @return void
         */
public function getShippingmethod();
    
        /**
         * setBillingName method
         *
         * @param $billingName
         * @return void
         */
public function setBillingName($billingName);
    
        /**
         * getBillingName method
         * @return void
         */
public function getBillingName();
    
        /**
         * setBillingFirstName method
         *
         * @param $billingFirstName
         * @return void
         */
public function setBillingFirstName($billingFirstName);
    
        /**
         * getBillingFirstName method
         * @return void
         */
public function getBillingFirstName();
    
        /**
         * setBillingLastName method
         *
         * @param $billingLastName
         * @return void
         */
public function setBillingLastName($billingLastName);
    
        /**
         * getBillingLastName method
         * @return void
         */
public function getBillingLastName();
    
        /**
         * setBillingAddress1 method
         *
         * @param $billingAddress1
         * @return void
         */
public function setBillingAddress1($billingAddress1);
    
        /**
         * getBillingAddress1 method
         * @return void
         */
public function getBillingAddress1();
    
        /**
         * setBillingAddress2 method
         *
         * @param $billingAddress2
         * @return void
         */
public function setBillingAddress2($billingAddress2);
    
        /**
         * getBillingAddress2 method
         * @return void
         */
public function getBillingAddress2();
    
        /**
         * setBillingPhone method
         *
         * @param $billingPhone
         * @return void
         */
public function setBillingPhone($billingPhone);
    
        /**
         * getBillingPhone method
         * @return void
         */
public function getBillingPhone();
    
        /**
         * setBillingCity method
         *
         * @param $billingCity
         * @return void
         */
public function setBillingCity($billingCity);
    
        /**
         * getBillingCity method
         * @return void
         */
public function getBillingCity();
    
        /**
         * setBillingState method
         *
         * @param $billingState
         * @return void
         */
public function setBillingState($billingState);
    
        /**
         * getBillingState method
         * @return void
         */
public function getBillingState();
    
        /**
         * setBillingZip method
         *
         * @param $billingZip
         * @return void
         */
public function setBillingZip($billingZip);
    
        /**
         * getBillingZip method
         * @return void
         */
public function getBillingZip();
    
        /**
         * setShippingName method
         *
         * @param $shippingName
         * @return void
         */
public function setShippingName($shippingName);
    
        /**
         * getShippingName method
         * @return void
         */
public function getShippingName();
    
        /**
         * setShippingFirstName method
         *
         * @param $shippingFirstName
         * @return void
         */
public function setShippingFirstName($shippingFirstName);
    
        /**
         * getShippingFirstName method
         * @return void
         */
public function getShippingFirstName();
    
        /**
         * setShippingLastName method
         *
         * @param $shippingLastName
         * @return void
         */
public function setShippingLastName($shippingLastName);
    
        /**
         * getShippingLastName method
         * @return void
         */
public function getShippingLastName();
    
        /**
         * setShippingAddress1 method
         *
         * @param $shippingAddress1
         * @return void
         */
public function setShippingAddress1($shippingAddress1);
    
        /**
         * getShippingAddress1 method
         * @return void
         */
public function getShippingAddress1();
    
        /**
         * setShippingAddress2 method
         *
         * @param $shippingAddress2
         * @return void
         */
public function setShippingAddress2($shippingAddress2);
    
        /**
         * getShippingAddress2 method
         * @return void
         */
public function getShippingAddress2();
    
        /**
         * setShippingPhone method
         *
         * @param $shippingPhone
         * @return void
         */
public function setShippingPhone($shippingPhone);
    
        /**
         * getShippingPhone method
         * @return void
         */
public function getShippingPhone();
    
        /**
         * setShippingCity method
         *
         * @param $shippingCity
         * @return void
         */
public function setShippingCity($shippingCity);
    
        /**
         * getShippingCity method
         * @return void
         */
public function getShippingCity();
    
        /**
         * setShippingState method
         *
         * @param $shippingState
         * @return void
         */
public function setShippingState($shippingState);
    
        /**
         * getShippingState method
         * @return void
         */
public function getShippingState();
    
        /**
         * setShippingZip method
         *
         * @param $shippingZip
         * @return void
         */
public function setShippingZip($shippingZip);
    
        /**
         * getShippingZip method
         * @return void
         */
public function getShippingZip();
    
        /**
         * setCellphone method
         *
         * @param $cellphone
         * @return void
         */
public function setCellphone($cellphone);
    
        /**
         * getCellphone method
         * @return void
         */
public function getCellphone();
    
        /**
         * setEmail method
         *
         * @param $email
         * @return void
         */
public function setEmail($email);
    
        /**
         * getEmail method
         * @return void
         */
public function getEmail();
    
        /**
         * setDeliveryInstructions method
         *
         * @param $deliveryInstructions
         * @return void
         */
public function setDeliveryInstructions($deliveryInstructions);
    
        /**
         * getDeliveryInstructions method
         * @return void
         */
public function getDeliveryInstructions();
    
        /**
         * setOrderItems method
         *
         * @param $orderItems
         * @return void
         */
public function setOrderItems($orderItems);
    
        /**
         * getOrderItems method
         * @return void
         */
public function getOrderItems();
    
        /**
         * setOrdertotal method
         *
         * @param $ordertotal
         * @return void
         */
public function setOrdertotal($ordertotal);
    
        /**
         * getOrdertotal method
         * @return void
         */
public function getOrdertotal();
    
        /**
         * setTax method
         *
         * @param $tax
         * @return void
         */
public function setTax($tax);
    
        /**
         * getTax method
         * @return void
         */
public function getTax();
    
        /**
         * setShipping method
         *
         * @param $shipping
         * @return void
         */
public function setShipping($shipping);
    
        /**
         * getShipping method
         * @return void
         */
public function getShipping();
    
        /**
         * setPaidamount method
         *
         * @param $paidamount
         * @return void
         */
public function setPaidamount($paidamount);
    
        /**
         * getPaidamount method
         * @return void
         */
public function getPaidamount();
    
        /**
         * setRemainingamount method
         *
         * @param $remainingamount
         * @return void
         */
public function setRemainingamount($remainingamount);
    
        /**
         * getRemainingamount method
         * @return void
         */
public function getRemainingamount();
    
        /**
         * setStatus method
         *
         * @param $status
         * @return void
         */
public function setStatus($status);
    
        /**
         * getStatus method
         * @return void
         */
public function getStatus();
    
        /**
         * setOrderCode method
         *
         * @param $code
         * @return void
         */
public function setOrderCode($code);
    
        /**
         * getOrderCode method
         * @return void
         */
public function getOrderCode();
    
        /**
         * setMessage method
         *
         * @param $message
         * @return void
         */
public function setMessage($message);
    
        /**
         * getMessage method
         * @return void
         */
public function getMessage();
    
        /**
         * setOnsiteContactName method
         *
         * @param $onsiteContactName
         * @return void
         */
public function setOnsiteContactName($onsiteContactName);
    
        /**
         * getOnsiteContactName method
         * @return void
         */
public function getOnsiteContactName();
    
        /**
         * setOnsitePhoneNumber method
         *
         * @param $onsitePhoneNumber
         * @return void
         */
public function setOnsitePhoneNumber($onsitePhoneNumber);
    
        /**
         * getOnsitePhoneNumber method
         * @return void
         */
public function getOnsitePhoneNumber();
}
