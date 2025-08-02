/**
 * Address.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Account\Dashboard;
use Magento\Customer\Api\Data\AddressInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Block\Address\Renderer\RendererInterface;
use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Customer\Helper\Session\CurrentCustomerAddress;
use Magento\Customer\Model\Address\Config;
use Magento\Customer\Model\Address\Mapper;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use DS\CustomerManagement\Helper\SalesRepHelper;

    /**
     * Address class
     *
     * @extends Template
     */
class Address extends Template
{
    protected $_addressConfig;
    protected $currentCustomer;
    protected $currentCustomerAddress;
    protected $addressMapper;
    protected $salesRepHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CurrentCustomer $currentCustomer
         * @param CurrentCustomerAddress $currentCustomerAddress
         * @param Config $addressConfig
         * @param Mapper $addressMapper
         * @param SalesRepHelper $salesRepHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        CurrentCustomer $currentCustomer,
        CurrentCustomerAddress $currentCustomerAddress,
        Config $addressConfig,
        Mapper $addressMapper,
        SalesRepHelper $salesRepHelper,
        array $data = []
    ) {
        $this->currentCustomer = $currentCustomer; // Set variable value
        $this->currentCustomerAddress = $currentCustomerAddress;
        $this->_addressConfig = $addressConfig;
        $this->addressMapper = $addressMapper;
        $this->salesRepHelper = $salesRepHelper;
        parent::__construct($context, $data);
    }
    
        /**
         * getCustomer method
         * @return void
         */
public function getCustomer()
    {
        try {
            return $this->currentCustomer->getCustomer();
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }
    
        /**
         * getPrimaryShippingAddressHtml method
         * @return void
         */
public function getPrimaryShippingAddressHtml()
    {
        try {
            $address = $this->currentCustomerAddress->getDefaultShippingAddress(); // Set variable value
        } catch (NoSuchEntityException $e) {
            return __('You have not set a default shipping address.');
        }
        if ($address) { // Check condition
            return $this->_getCustomAddressHtml($address);
        } else {
            return __('You have not set a default shipping address.');
        }
    }
    
        /**
         * getPrimaryBillingAddressHtml method
         * @return void
         */
public function getPrimaryBillingAddressHtml()
    {
        try {
            $address = $this->currentCustomerAddress->getDefaultBillingAddress(); // Set variable value
        } catch (NoSuchEntityException $e) {
            return __('You have not set a default billing address.');
        }
        if ($address) { // Check condition
            return $this->_getCustomAddressHtml($address);
        } else {
            return __('You have not set a default billing address.');
        }
    }
    
        /**
         * getPrimaryShippingAddressEditUrl method
         * @return void
         */
public function getPrimaryShippingAddressEditUrl()
    {
        if (!$this->getCustomer()) {
            return '';
        } else {
            $address = $this->currentCustomerAddress->getDefaultShippingAddress(); // Set variable value
            $addressId = $address ? $address->getId() : null; // Set variable value
            return $this->_urlBuilder->getUrl(
                'customer/address/edit',
                ['id' => $addressId]
            );
        }
    }
    
        /**
         * getPrimaryBillingAddressEditUrl method
         * @return void
         */
public function getPrimaryBillingAddressEditUrl()
    {
        if (!$this->getCustomer()) {
            return '';
        } else {
            $address = $this->currentCustomerAddress->getDefaultBillingAddress(); // Set variable value
            $addressId = $address ? $address->getId() : null; // Set variable value
            return $this->_urlBuilder->getUrl(
                'customer/address/edit',
                ['id' => $addressId]
            );
        }
    }
    
        /**
         * getAddressBookUrl method
         * @return void
         */
public function getAddressBookUrl()
    {
        return $this->getUrl('customer/address/');
    }
    
        /**
         * _getAddressHtml method
         *
         * @param $address
         * @return void
         */
protected function _getAddressHtml($address)
    {
        $renderer = $this->_addressConfig->getFormatByCode('html')->getRenderer(); // Set variable value
        return $renderer->renderArray($this->addressMapper->toFlatArray($address));
    }
    
        /**
         * _getCustomAddressHtml method
         *
         * @param $address
         * @return void
         */
protected function _getCustomAddressHtml($address)
    {
        $addressHtml = ''; // Set variable value
        try{
            if($address){ // Check condition
                $addressHtml .= $this->getFirstAndLastNameHtmlFromAddress($address) . '<br/>';
                $addressHtml .= $this->getStreetHtmlFromAddress($address) . '<br/>';
                $addressHtml .= $this->getCityStateAndPostCodeHtmlFromAddress($address) . '<br/>';
                $addressHtml .= $this->getPhoneHtmlFromAddress($address);
            }
        } catch(\Exception $e){
        }
        return $addressHtml;
    }
    
        /**
         * getFirstAndLastNameHtmlFromAddress method
         *
         * @param $address
         * @return void
         */
private function getFirstAndLastNameHtmlFromAddress($address){
        return $address->getFirstname() . ' ' . $address->getLastname();
    }
    
        /**
         * getStreetHtmlFromAddress method
         *
         * @param $address
         * @return void
         */
private function getStreetHtmlFromAddress($address){
        $addressStreetHtml = ''; // Set variable value
        $addressStreet = $address->getStreet(); // Set variable value
        if($addressStreet){ // Check condition
            $addressStreetHtml = implode('<br/>', $addressStreet); // Set variable value
        }
        return $addressStreetHtml;
    }
    
        /**
         * getStateNameHtmlFromAddress method
         *
         * @param $address
         * @return void
         */
private function getStateNameHtmlFromAddress($address){
        $addressHtml = ''; // Set variable value
        $addressRegionDataModel = $address->getRegion(); // Set variable value
        if(!empty($addressRegionDataModel)){
            $addressRegionId = $addressRegionDataModel->getRegionId(); // Set variable value
            $addressHtml = $this->salesRepHelper->getStateNameByStateId($addressRegionId); // Set variable value
        }
        return $addressHtml;
    }
    
        /**
         * getCityStateAndPostCodeHtmlFromAddress method
         *
         * @param $address
         * @return void
         */
private function getCityStateAndPostCodeHtmlFromAddress($address){
        return $address->getCity() . ', ' . $this->getStateNameHtmlFromAddress($address) . ' ' . $address->getPostcode();   
    }
    
        /**
         * getPhoneHtmlFromAddress method
         *
         * @param $address
         * @return void
         */
private function getPhoneHtmlFromAddress($address){
        $addressPhone = $address->getTelephone(); // Set variable value
        return 'T: <a href="tel:'. $addressPhone .'">' . $addressPhone . '</a>';
    }
    
        /**
         * formatTitleCase method
         *
         * @param $string
         * @return void
         */
public function formatTitleCase($string){
        if(!empty($string)){
            return ucfirst(strtolower($string));
        }
        return $string;
    }
}
