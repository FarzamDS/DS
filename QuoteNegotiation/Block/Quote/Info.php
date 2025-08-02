/**
 * Info.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\QuoteNegotiation\Block\Quote;
use Magento\NegotiableQuote\Api\Data\NegotiableQuoteInterface;
use Magento\Framework\View\Element\Template;
use Magento\Quote\Api\Data\CartInterface;
use Magento\NegotiableQuote\Block\Quote\Info as MagentoNegotiableQuoteInfo;
use Kensium\Customer\Helper\SalesRepHelper;

    /**
     * Info class
     *
     * @extends MagentoNegotiableQuoteInfo
     */
class Info extends MagentoNegotiableQuoteInfo
{
    private $labelProvider;
    private $expiration;
    private $authorization;
    private $companyDetailsProviderFactory;
    private $addressProviderFactory;
    private $addressProvider;
    private $companyDetailsProvider;
    private $negotiableQuoteHelper;
    private $negotiableQuote;
    private $salesRepHelper;
    private $customerBranch;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\NegotiableQuote\Helper\Quote $negotiableQuoteHelper
         * @param \Magento\NegotiableQuote\Model\Status\LabelProviderInterface $labelProvider
         * @param \Magento\NegotiableQuote\Model\Expiration $expiration
         * @param \Magento\Company\Api\AuthorizationInterface $authorization
         * @param \Magento\NegotiableQuote\Model\Company\DetailsProviderFactory $companyDetailsProviderFactory
         * @param \Magento\NegotiableQuote\Model\Customer\AddressProviderFactory $addressProviderFactory
         * @param SalesRepHelper $salesRepHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\NegotiableQuote\Helper\Quote $negotiableQuoteHelper,
        \Magento\NegotiableQuote\Model\Status\LabelProviderInterface $labelProvider,
        \Magento\NegotiableQuote\Model\Expiration $expiration,
        \Magento\Company\Api\AuthorizationInterface $authorization,
        \Magento\NegotiableQuote\Model\Company\DetailsProviderFactory $companyDetailsProviderFactory,
        \Magento\NegotiableQuote\Model\Customer\AddressProviderFactory $addressProviderFactory,
        SalesRepHelper $salesRepHelper,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $negotiableQuoteHelper,
            $labelProvider,
            $expiration,
            $authorization,
            $companyDetailsProviderFactory,
            $addressProviderFactory,
            $data
        ); // Set variable value
        $this->negotiableQuoteHelper = $negotiableQuoteHelper;
        $this->labelProvider = $labelProvider;
        $this->expiration = $expiration;
        $this->authorization = $authorization;
        $this->companyDetailsProviderFactory = $companyDetailsProviderFactory;
        $this->addressProviderFactory = $addressProviderFactory;
        $this->salesRepHelper = $salesRepHelper;
    }
    
        /**
         * getBranchName method
         * @return void
         */
public function getBranchName(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getName();
        }
        return '';
    }
    
        /**
         * getBranchUrlKey method
         * @return void
         */
public function getBranchUrlKey(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getUrlKey();
        }
        return '';
    }
    
        /**
         * getBranchStreet method
         * @return void
         */
public function getBranchStreet(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getAddress();
        }
        return '';
    }
    
        /**
         * getBranchCityStateAndZip method
         * @return void
         */
public function getBranchCityStateAndZip(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getCity() . ', ' . $this->getStateNameFromBranchLocation($customerBranchLocation) . ' ' . $customerBranchLocation->getZip();
        }
        return '';
    }
    
        /**
         * getStateNameFromBranchLocation method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function getStateNameFromBranchLocation($customerBranchLocation){
        $stateName = null; // Set variable value
        if(!empty($customerBranchLocation) && !empty($customerBranchLocation->getState())){
            $stateId = $customerBranchLocation->getState(); // Set variable value
            $stateName = $this->salesRepHelper->getStateNameByStateId($stateId); // Set variable value
        }
        return $stateName;
    }
    
        /**
         * getBranchPhone method
         * @return void
         */
public function getBranchPhone(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getPhone();
        }
        return '';
    }
    
        /**
         * getBranchEmail method
         * @return void
         */
public function getBranchEmail(){
        return 'info@shop.com';
    }
    
        /**
         * getCustomerWarehouseId method
         *
         * @param $customer
         * @return void
         */
public function getCustomerWarehouseId($customer){
        if(!empty($customer)){
            if($customer instanceof \Magento\Customer\Model\Customer){ // Check condition
                return $customer->getCustomerWarehouse();
            } elseif($customer instanceof \Magento\Customer\Model\Data\Customer){ // Check condition
                $customerWarehouseAttribute = $customer->getCustomAttribute('customer_warehouse'); // Set variable value
                return $this->getValueFromCustomerWarehouseAttribute($customerWarehouseAttribute);
            }
        }
        return null;
    }
    
        /**
         * getValueFromCustomerWarehouseAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getValueFromCustomerWarehouseAttribute($attribute){
        if (!empty($attribute)) {
            $customerWarehouseId = (int) $attribute->getValue(); // Set variable value
            return $customerWarehouseId;
        }
        return null;
    }
    
        /**
         * getNearestBranchByWarehouseId method
         *
         * @param $customerWarehouseId
         * @return void
         */
public function getNearestBranchByWarehouseId($customerWarehouseId){
        return $this->salesRepHelper->getNearestLocation($customerWarehouseId);
    }
    
        /**
         * getNearestBranchByCustomerIp method
         * @return void
         */
public function getNearestBranchByCustomerIp(){
        return $this->salesRepHelper->getNearestLocationByIp();
    }
    
        /**
         * isCustomerBranchLocationIdExists method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function isCustomerBranchLocationIdExists($customerBranchLocation){
        if(!empty($customerBranchLocation) && !empty($customerBranchLocation->getId())){
            return true;
        }
        return false;
    }
    
        /**
         * getCompleteAddressFromCustomerBranch method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function getCompleteAddressFromCustomerBranch($customerBranchLocation){
        if($this->isCustomerBranchLocationIdExists($customerBranchLocation)){
            return $customerBranchLocation->getAddress() . ', ' . $customerBranchLocation->getCity() . ' ' . $customerBranchLocation->getZip() . ', ' . $customerBranchLocation->getCountry();   
        }
        return '';
    }
    
        /**
         * getLoggedInCustomerBranch method
         * @return void
         */
public function getLoggedInCustomerBranch(){
        if($this->customerBranch === null){ // Check condition
            $customer = $this->salesRepHelper->getLoggedInCustomer(); // Set variable value
            $customerWarehouseId = $this->getCustomerWarehouseId($customer); // Set variable value
            if ($customerWarehouseId !== null) { // Check condition
                $this->customerBranch = $this->getNearestBranchByWarehouseId($customerWarehouseId);
            }
            if (!$this->isCustomerBranchLocationIdExists($this->customerBranch)) {
                $defaultCustomerWarehouseId = $this->salesRepHelper->getDefaultBranchLocationWarehouseId(); // Set variable value
                if(!empty($defaultCustomerWarehouseId)){
                    $this->customerBranch = $this->getNearestBranchByWarehouseId($defaultCustomerWarehouseId);
                }
            }
        }
        return $this->customerBranch;
    }
}
