/**
 * CustomerAssertion.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Bootstrap;
use DS\TestSuite\Helper\Customer;

    /**
     * CustomerAssertion class
     *
     * @extends AssertHelper
     */
class CustomerAssertion extends AssertHelper
{
    protected $customerHelper;
    protected $companyAssertion;
    protected $customerAssertion;
    
        /**
         * checkIsRemoteShoppingEnabledAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkIsRemoteShoppingEnabledAssertion($customer)
    {
        $customerHelper = $this->getCustomerHelper(); // Set variable value
        $this->assertTrue(
            $this->customerHelper->isRemoteShoppingEnabled($customer)
        );
    }
    
        /**
         * checkIsCustomerActiveAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkIsCustomerActiveAssertion($customer)
    {
        $this->assertEquals(
            Customer::IS_ACTIVE,
            $customer->getIsActive()
        );
    }
    
        /**
         * checkCustomerEntityVarcharRecordAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkCustomerEntityVarcharRecordAssertion($customer)
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $customerHelper = $this->getCustomerHelper(); // Set variable value
        $this->assertTrue(
            $customerHelper->isErpRecordExistForCustomerInEntityVarcharTable($customer)
        );
    }
    
        /**
         * getCustomerHelper method
         * @return void
         */
protected function getCustomerHelper()
    {
        if (!$this->customerHelper) { // Check condition
            $objectManager = $this->getObjectManager(); // Set variable value
            $this->customerHelper = $objectManager->get(
                Customer::class
            );
        }
        return $this->customerHelper;
    }
    
        /**
         * checkDefaultAddressAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkDefaultAddressAssertion($customer)
    {
        $shippingAddressId = $customer->getDefaultShipping(); // Set variable value
        $this->assertNotNull($shippingAddressId);
        $this->checkCustomerAddressDataAssertion($shippingAddressId);
        $billingAddressId = $customer->getDefaultBilling(); // Set variable value
        $this->assertNotNull($billingAddressId);
        $this->checkCustomerAddressDataAssertion($billingAddressId);
    }
    
        /**
         * checkCustomerAddressDataAssertion method
         *
         * @param $addressId
         * @return void
         */
public function checkCustomerAddressDataAssertion($addressId)
    {
        $customerHelper = $this->getCustomerHelper(); // Set variable value
        $address = $customerHelper->getCustomerAddressFromAddressId($addressId); // Set variable value
        $this->assertNotNull($address);
        $this->assertNotNull($address->getCustomerId());
        $this->assertNotNull($address->getFirstname());
        $this->assertNotNull($address->getLastname());
        $this->assertNotNull($address->getCountryId());
        $this->assertNotNull($address->getRegionId());
        $this->assertNotNull($address->getPostcode());
        $this->assertNotNull($address->getCity());
        $this->assertNotNull($address->getTelephone());
        $this->assertNotNull($address->getStreet());
        $this->assertNotNull($address->getCustomerErpNumber());
        $this->assertNotNull($address->getTelephone());
    }
    
        /**
         * checkNewCustomerAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkNewCustomerAssertion($customer)
    {
        $customerAssertion = $this->getCustomerAssertion(); // Set variable value
        $companyAssertion = $this->getCompanyAssertion(); // Set variable value
        $this->assertNotNull($customer->getCustomerErpNumber());
        $this->assertNotNull(
            $customer->getTermCode()
        );
        $this->assertNotNull(
            $customer->getCustomerWarehouse()
        );
        $customerAssertion->checkIsRemoteShoppingEnabledAssertion($customer);
        $customerAssertion->checkIsCustomerActiveAssertion($customer);
        $customerAssertion->checkCustomerEntityVarcharRecordAssertion($customer);
        $customerAssertion->checkDefaultAddressAssertion($customer);
        $companyAssertion->checkCompanyRoleExistsForCustomerAssertion($customer);
    }
    
        /**
         * getCustomerAssertion method
         * @return void
         */
protected function getCustomerAssertion()
    {
        if (!$this->customerAssertion) { // Check condition
            $objectManager = $this->getObjectManager(); // Set variable value
            $this->customerAssertion = $objectManager->get(
                CustomerAssertion::class
            );
        }
        return $this->customerAssertion;
    }
    
        /**
         * getCompanyAssertion method
         * @return void
         */
protected function getCompanyAssertion()
    {
        if (!$this->companyAssertion) { // Check condition
            $objectManager = $this->getObjectManager(); // Set variable value
            $this->companyAssertion = $objectManager->get(
                CompanyAssertion::class
            );
        }
        return $this->companyAssertion;
    }
}
