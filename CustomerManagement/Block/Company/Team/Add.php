/**
 * Add.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Company\Team;
use Magento\Company\Model\CountryInformationProvider;
use Magento\Customer\Helper\Address;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;

    /**
     * Add class
     *
     * @extends Template
     */
class Add extends Template
{
    private $countryInformationProvider;
    private $addressHelper;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CountryInformationProvider $countryInformationProvider
         * @param Address $addressHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        CountryInformationProvider $countryInformationProvider,
        Address $addressHelper,
        array $data = []
    ) {
        $this->countryInformationProvider = $countryInformationProvider; // Set variable value
        $this->addressHelper = $addressHelper;
        parent::__construct($context, $data);
    }
    
        /**
         * getConfig method
         *
         * @param $path
         * @return void
         */
public function getConfig($path)
    {
        return $this->_scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
    }
    
        /**
         * getPostActionUrl method
         * @return void
         */
public function getPostActionUrl()
    {
        return $this->getUrl('*/account/createPost');
    }
    
        /**
         * getCountriesList method
         * @return void
         */
public function getCountriesList()
    {
        return $this->countryInformationProvider->getCountriesList();
    }
    
        /**
         * getFormData method
         * @return void
         */
public function getFormData()
    {
        $data = $this->getData('form_data'); // Set variable value
        if ($data === null) { // Check condition
            $data = new \Magento\Framework\DataObject(); // Set variable value
            $this->setData('form_data', $data);
        }
        return $data;
    }
    
        /**
         * getDefaultCountryId method
         * @return void
         */
public function getDefaultCountryId()
    {
        return $this->_scopeConfig->getValue(
            'general/country/default',
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getAttributeValidationClass method
         *
         * @param $attributeCode
         * @return void
         */
public function getAttributeValidationClass($attributeCode)
    {
        return $this->addressHelper->getAttributeValidationClass($attributeCode);
    }
}
