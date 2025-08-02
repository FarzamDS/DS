/**
 * Request.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Model;
use DS\OrderPayment\Api\Data\RequestInterface;
use Magento\Framework\Model\AbstractModel;

    /**
     * Request class
     *
     * @extends AbstractModel
     * @implements RequestInterface
     */
class Request extends AbstractModel implements RequestInterface
{
    
        /**
         * setCustomerNumber method
         *
         * @param $customerNumber
         * @return void
         */
public function setCustomerNumber($customerNumber)
    {
        $this->setData(RequestInterface::CUSTOMER_NUMBER, $customerNumber);
    }
    
        /**
         * getCustomerNumber method
         * @return void
         */
public function getCustomerNumber()
    {
        return $this->getData(RequestInterface::CUSTOMER_NUMBER);
    }
    
        /**
         * setOrderNumber method
         *
         * @param $orderNumber
         * @return void
         */
public function setOrderNumber($orderNumber)
    {
        $this->setData(RequestInterface::ORDER_NUMBER, $orderNumber);
    }
    
        /**
         * getOrderNumber method
         * @return void
         */
public function getOrderNumber()
    {
        return $this->getData(RequestInterface::ORDER_NUMBER);
    }
    
        /**
         * setPoNumber method
         *
         * @param $poNumber
         * @return void
         */
public function setPoNumber($poNumber)
    {
        $this->setData(RequestInterface::PO_NUMBER, $poNumber);
    }
    
        /**
         * getPoNumber method
         * @return void
         */
public function getPoNumber()
    {
        return $this->getData(RequestInterface::PO_NUMBER);
    }
    
        /**
         * setOnsiteContactName method
         *
         * @param $onsiteContactName
         * @return void
         */
public function setOnsiteContactName($onsiteContactName)
    {
        $this->setData(RequestInterface::ONSITECONTACTNAME, $onsiteContactName);
    }
    
        /**
         * getOnsiteContactName method
         * @return void
         */
public function getOnsiteContactName()
    {
        return $this->getData(RequestInterface::ONSITECONTACTNAME);
    }
    
        /**
         * setOnsitePhoneNumber method
         *
         * @param $OnsitePhoneNumber
         * @return void
         */
public function setOnsitePhoneNumber($OnsitePhoneNumber)
    {
        $this->setData(RequestInterface::ONSITEPHONENUMBER, $OnsitePhoneNumber);
    }
    
        /**
         * getOnsitePhoneNumber method
         * @return void
         */
public function getOnsitePhoneNumber()
    {
        return $this->getData(RequestInterface::ONSITEPHONENUMBER);
    }
    
        /**
         * setRequestedDeliveryDate method
         *
         * @param $requestedDeliveryDate
         * @return void
         */
public function setRequestedDeliveryDate($requestedDeliveryDate)
    {
        $this->setData(RequestInterface::REQUEST_DELIVERY_DATE, $requestedDeliveryDate);
    }
    
        /**
         * getRequestedDeliveryDate method
         * @return void
         */
public function getRequestedDeliveryDate()
    {
        return $this->getData(RequestInterface::REQUEST_DELIVERY_DATE);
    }
    
        /**
         * setOrderDate method
         *
         * @param $orderDate
         * @return void
         */
public function setOrderDate($orderDate)
    {
        $this->setData(RequestInterface::ORDER_DATE, $orderDate);
    }
    
        /**
         * getOrderDate method
         * @return void
         */
public function getOrderDate()
    {
        return $this->getData(RequestInterface::ORDER_DATE);
    }
    
        /**
         * setBranchlocation method
         *
         * @param $branchlocation
         * @return void
         */
public function setBranchlocation($branchlocation)
    {
        $this->setData(RequestInterface::BRANCHLOCATION, $branchlocation);
    }
    
        /**
         * getBranchlocation method
         * @return void
         */
public function getBranchlocation()
    {
        return $this->getData(RequestInterface::BRANCHLOCATION);
    }
    
        /**
         * setOrderStatus method
         *
         * @param $orderStatus
         * @return void
         */
public function setOrderStatus($orderStatus)
    {
        $this->setData(RequestInterface::ORDER_STATUS, $orderStatus);
    }
    
        /**
         * getOrderStatus method
         * @return void
         */
public function getOrderStatus()
    {
        return $this->getData(RequestInterface::ORDER_STATUS);
    }
    
        /**
         * setUsername method
         *
         * @param $username
         * @return void
         */
public function setUsername($username)
    {
        $this->setData(RequestInterface::USERNAME, $username);
    }
    
        /**
         * getUsername method
         * @return void
         */
public function getUsername()
    {
        return $this->getData(RequestInterface::USERNAME);
    }
    
        /**
         * setDeliverydate method
         *
         * @param $deliverydate
         * @return void
         */
public function setDeliverydate($deliverydate)
    {
        $this->setData(RequestInterface::DELIVERY_DATE, $deliverydate);
    }
    
        /**
         * getDeliverydate method
         * @return void
         */
public function getDeliverydate()
    {
        return $this->getData(RequestInterface::DELIVERY_DATE);
    }
    
        /**
         * setShippingmethod method
         *
         * @param $shippingmethod
         * @return void
         */
public function setShippingmethod($shippingmethod)
    {
        $this->setData(RequestInterface::SHIPPING_METHOD, $shippingmethod);
    }
    
        /**
         * getShippingmethod method
         * @return void
         */
public function getShippingmethod()
    {
        return $this->getData(RequestInterface::SHIPPING_METHOD);
    }
    
        /**
         * setBillingName method
         *
         * @param $billingName
         * @return void
         */
public function setBillingName($billingName)
    {
        $this->setData(RequestInterface::BILLING_NAME, $billingName);
    }
    
        /**
         * getBillingName method
         * @return void
         */
public function getBillingName()
    {
        return $this->getData(RequestInterface::BILLING_NAME);
    }
    
        /**
         * setBillingFirstName method
         *
         * @param $billingFirstName
         * @return void
         */
public function setBillingFirstName($billingFirstName)
    {
        $this->setData(RequestInterface::BILLING_FIRST_NAME, $billingFirstName);
    }
    
        /**
         * getBillingFirstName method
         * @return void
         */
public function getBillingFirstName()
    {
        return $this->getData(RequestInterface::BILLING_FIRST_NAME);
    }
    
        /**
         * setBillingLastName method
         *
         * @param $billingLastName
         * @return void
         */
public function setBillingLastName($billingLastName)
    {
        $this->setData(RequestInterface::BILLING_LAST_NAME, $billingLastName);
    }
    
        /**
         * getBillingLastName method
         * @return void
         */
public function getBillingLastName()
    {
        return $this->getData(RequestInterface::BILLING_LAST_NAME);
    }
    
        /**
         * setBillingAddress1 method
         *
         * @param $billingAddress1
         * @return void
         */
public function setBillingAddress1($billingAddress1)
    {
        $this->setData(RequestInterface::BILLING_ADDRESS1, $billingAddress1);
    }
    
        /**
         * getBillingAddress1 method
         * @return void
         */
public function getBillingAddress1()
    {
        return $this->getData(RequestInterface::BILLING_ADDRESS1);
    }
    
        /**
         * setBillingAddress2 method
         *
         * @param $billingAddress2
         * @return void
         */
public function setBillingAddress2($billingAddress2)
    {
        $this->setData(RequestInterface::BILLING_ADDRESS2, $billingAddress2);
    }
    
        /**
         * getBillingAddress2 method
         * @return void
         */
public function getBillingAddress2()
    {
        return $this->getData(RequestInterface::BILLING_ADDRESS2);
    }
    
        /**
         * setBillingPhone method
         *
         * @param $billingPhone
         * @return void
         */
public function setBillingPhone($billingPhone)
    {
        $this->setData(RequestInterface::BILLING_PHONE, $billingPhone);
    }
    
        /**
         * getBillingPhone method
         * @return void
         */
public function getBillingPhone()
    {
        return $this->getData(RequestInterface::BILLING_PHONE);
    }
    
        /**
         * setBillingCity method
         *
         * @param $billingCity
         * @return void
         */
public function setBillingCity($billingCity)
    {
        $this->setData(RequestInterface::BILLING_CITY, $billingCity);
    }
    
        /**
         * getBillingCity method
         * @return void
         */
public function getBillingCity()
    {
        return $this->getData(RequestInterface::BILLING_CITY);
    }
    
        /**
         * setBillingState method
         *
         * @param $billingState
         * @return void
         */
public function setBillingState($billingState)
    {
        $this->setData(RequestInterface::BILLING_STATE, $billingState);
    }
    
        /**
         * getBillingState method
         * @return void
         */
public function getBillingState()
    {
        return $this->getData(RequestInterface::BILLING_STATE);
    }
    
        /**
         * setBillingZip method
         *
         * @param $billingZip
         * @return void
         */
public function setBillingZip($billingZip)
    {
        $this->setData(RequestInterface::BILLING_ZIP, $billingZip);
    }
    
        /**
         * getBillingZip method
         * @return void
         */
public function getBillingZip()
    {
        return $this->getData(RequestInterface::BILLING_ZIP);
    }
    
        /**
         * setShippingName method
         *
         * @param $shippingName
         * @return void
         */
public function setShippingName($shippingName)
    {
        $this->setData(RequestInterface::SHIPPING_NAME, $shippingName);
    }
    
        /**
         * getShippingName method
         * @return void
         */
public function getShippingName()
    {
        return $this->getData(RequestInterface::SHIPPING_NAME);
    }
    
        /**
         * setShippingFirstName method
         *
         * @param $shippingFirstName
         * @return void
         */
public function setShippingFirstName($shippingFirstName)
    {
        $this->setData(RequestInterface::SHIPPING_FIRST_NAME, $shippingFirstName);
    }
    
        /**
         * getShippingFirstName method
         * @return void
         */
public function getShippingFirstName()
    {
        return $this->getData(RequestInterface::SHIPPING_FIRST_NAME);
    }
    
        /**
         * setShippingLastName method
         *
         * @param $shippingLastName
         * @return void
         */
public function setShippingLastName($shippingLastName)
    {
        $this->setData(RequestInterface::SHIPPING_LAST_NAME, $shippingLastName);
    }
    
        /**
         * getShippingLastName method
         * @return void
         */
public function getShippingLastName()
    {
        return $this->getData(RequestInterface::SHIPPING_LAST_NAME);
    }
    
        /**
         * setShippingAddress1 method
         *
         * @param $shippingAddress1
         * @return void
         */
public function setShippingAddress1($shippingAddress1)
    {
        $this->setData(RequestInterface::SHIPPING_ADDRESS1, $shippingAddress1);
    }
    
        /**
         * getShippingAddress1 method
         * @return void
         */
public function getShippingAddress1()
    {
        return $this->getData(RequestInterface::SHIPPING_ADDRESS1);
    }
    
        /**
         * setShippingAddress2 method
         *
         * @param $shippingAddress2
         * @return void
         */
public function setShippingAddress2($shippingAddress2)
    {
        $this->setData(RequestInterface::SHIPPING_ADDRESS2, $shippingAddress2);
    }
    
        /**
         * getShippingAddress2 method
         * @return void
         */
public function getShippingAddress2()
    {
        return $this->getData(RequestInterface::SHIPPING_ADDRESS2);
    }
    
        /**
         * setShippingPhone method
         *
         * @param $shippingPhone
         * @return void
         */
public function setShippingPhone($shippingPhone)
    {
        $this->setData(RequestInterface::SHIPPING_PHONE, $shippingPhone);
    }
    
        /**
         * getShippingPhone method
         * @return void
         */
public function getShippingPhone()
    {
        return $this->getData(RequestInterface::SHIPPING_PHONE);
    }
    
        /**
         * setShippingCity method
         *
         * @param $shippingCity
         * @return void
         */
public function setShippingCity($shippingCity)
    {
        $this->setData(RequestInterface::SHIPPING_CITY, $shippingCity);
    }
    
        /**
         * getShippingCity method
         * @return void
         */
public function getShippingCity()
    {
        return $this->getData(RequestInterface::SHIPPING_CITY);
    }
    
        /**
         * setShippingState method
         *
         * @param $shippingState
         * @return void
         */
public function setShippingState($shippingState)
    {
        $this->setData(RequestInterface::SHIPPING_STATE, $shippingState);
    }
    
        /**
         * getShippingState method
         * @return void
         */
public function getShippingState()
    {
        return $this->getData(RequestInterface::SHIPPING_STATE);
    }
    
        /**
         * setShippingZip method
         *
         * @param $shippingZip
         * @return void
         */
public function setShippingZip($shippingZip)
    {
        $this->setData(RequestInterface::SHIPPING_ZIP, $shippingZip);
    }
    
        /**
         * getShippingZip method
         * @return void
         */
public function getShippingZip()
    {
        return $this->getData(RequestInterface::SHIPPING_ZIP);
    }
    
        /**
         * setCellphone method
         *
         * @param $cellphone
         * @return void
         */
public function setCellphone($cellphone)
    {
        $this->setData(RequestInterface::CELLPHONE, $cellphone);
    }
    
        /**
         * getCellphone method
         * @return void
         */
public function getCellphone()
    {
        return $this->getData(RequestInterface::CELLPHONE);
    }
    
        /**
         * setEmail method
         *
         * @param $email
         * @return void
         */
public function setEmail($email)
    {
        $this->setData(RequestInterface::EMAIL, $email);
    }
    
        /**
         * getEmail method
         * @return void
         */
public function getEmail()
    {
        return $this->getData(RequestInterface::EMAIL);
    }
    
        /**
         * setDeliveryInstructions method
         *
         * @param $deliveryInstructions
         * @return void
         */
public function setDeliveryInstructions($deliveryInstructions)
    {
        $this->setData(RequestInterface::DELIVERY_INSTRUCTIONS, $deliveryInstructions);
    }
    
        /**
         * getDeliveryInstructions method
         * @return void
         */
public function getDeliveryInstructions()
    {
        return $this->getData(RequestInterface::DELIVERY_INSTRUCTIONS);
    }
    
        /**
         * setOrderItems method
         *
         * @param $orderItems
         * @return void
         */
public function setOrderItems($orderItems)
    {
        $this->setData(RequestInterface::ORDER_ITEMS, $orderItems);
    }
    
        /**
         * getOrderItems method
         * @return void
         */
public function getOrderItems()
    {
        return $this->getData(RequestInterface::ORDER_ITEMS);
    }
    
        /**
         * setOrdertotal method
         *
         * @param $ordertotal
         * @return void
         */
public function setOrdertotal($ordertotal)
    {
        $this->setData(RequestInterface::ORDER_TOTAL, $ordertotal);
    }
    
        /**
         * getOrdertotal method
         * @return void
         */
public function getOrdertotal()
    {
        return $this->getData(RequestInterface::ORDER_TOTAL);
    }
    
        /**
         * setTax method
         *
         * @param $tax
         * @return void
         */
public function setTax($tax)
    {
        $this->setData(RequestInterface::TAX, $tax);
    }
    
        /**
         * getTax method
         * @return void
         */
public function getTax()
    {
        return $this->getData(RequestInterface::TAX);
    }
    
        /**
         * setShipping method
         *
         * @param $shipping
         * @return void
         */
public function setShipping($shipping)
    {
        $this->setData(RequestInterface::SHIPPING, $shipping);
    }
    
        /**
         * getShipping method
         * @return void
         */
public function getShipping()
    {
        return $this->getData(RequestInterface::SHIPPING);
    }
    
        /**
         * setPaidamount method
         *
         * @param $paidamount
         * @return void
         */
public function setPaidamount($paidamount)
    {
        $this->setData(RequestInterface::PAID_AMOUNT, $paidamount);
    }
    
        /**
         * getPaidamount method
         * @return void
         */
public function getPaidamount()
    {
        return $this->getData(RequestInterface::PAID_AMOUNT);
    }
    
        /**
         * setRemainingamount method
         *
         * @param $remainingamount
         * @return void
         */
public function setRemainingamount($remainingamount)
    {
        $this->setData(RequestInterface::REMAINING_AMOUNT, $remainingamount);
    }
    
        /**
         * getRemainingamount method
         * @return void
         */
public function getRemainingamount()
    {
        return $this->getData(RequestInterface::REMAINING_AMOUNT);
    }
    
        /**
         * setStatus method
         *
         * @param $status
         * @return void
         */
public function setStatus($status)
    {
        $this->setData(RequestInterface::STATUS, $status);
    }
    
        /**
         * getStatus method
         * @return void
         */
public function getStatus()
    {
        return $this->getData(RequestInterface::STATUS);
    }
    
        /**
         * setOrderCode method
         *
         * @param $code
         * @return void
         */
public function setOrderCode($code)
    {
        $this->setData(RequestInterface::ORDER_CODE, $code);
    }
    
        /**
         * getOrderCode method
         * @return void
         */
public function getOrderCode()
    {
        return $this->getData(RequestInterface::ORDER_CODE);
    }
    
        /**
         * setMessage method
         *
         * @param $message
         * @return void
         */
public function setMessage($message)
    {
        $this->setData(RequestInterface::MESSAGE, $message);
    }
    
        /**
         * getMessage method
         * @return void
         */
public function getMessage()
    {
        $this->getData(RequestInterface::MESSAGE);
    }
}
