/**
 * KensiumCreateCustomer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Command;
use Magento\Framework\ObjectManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Kensium\Customer\Model\UpdateCustomer;
use Magento\Framework\App\State;
use Magento\Customer\Model\CustomerFactory;

    /**
     * KensiumCreateCustomer class
     */
class KensiumCreateCustomer
{
    protected $_objectManager;
    protected $_storeManager;
    protected $updateCustomerModel;
    protected $state;
    protected $customerModel;
    
        /**
         * __construct method
         *
         * @param ObjectManagerInterface $objectManager
         * @param StoreManagerInterface  $storeManager
         * @param UpdateCustomer         $updateCustomerModel
         * @param State                  $state
         * @param CustomerFactory        $customerModel
         * @return void
         */
public function __construct(
        ObjectManagerInterface $objectManager,
        StoreManagerInterface  $storeManager,
        UpdateCustomer         $updateCustomerModel,
        State                  $state,
        CustomerFactory        $customerModel
    )
    {
        $this->_objectManager = $objectManager;
        $this->_storeManager = $storeManager;
        $this->updateCustomerModel = $updateCustomerModel;
        $this->state = $state;
        $this->customerModel = $customerModel;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        $customerData = $this->getCustomerData(); // Set variable value
        $payload = $this->getPayload($customerData); // Set variable value
        $this->updateCustomerModel->run($payload);
        $customer = $this->customerModel->create()->setWebsiteId(1)->loadByEmail($customerData["account_email"]); // Set variable value
        if (!empty($customer)) {
            return $customer->getData();
        }
        return [];
    }
    
        /**
         * getCustomerData method
         * @return void
         */
public function getCustomerData()
    {
        $customerData = [
            "firstname" => "Farzam",
            "lastname" => "Moeen",
            "account_number" => "82770",
            "account_name" => "UDS Test Customer",
            "account_addr1" => "BOX 1522",
            "account_addr2" => "TEST CUSTOMER",
            "account_city" => "NY",
            "account_state" => "NY",
            "account_zip" => "10007",
            "billaccount_name" => "UDS Test Customer",
            "billaccount_addr1" => "BOX 1522",
            "billaccount_addr2" => "TEST CUSTOMER",
            "billaccount_city" => "NY",
            "billaccount_state" => "NY",
            "billaccount_zip" => "10007",
            "is_parent" => "true",
            "parent_account_number" => "",
            "magento_id" => "1448",
            "account_dba" => "UDS DBA",
            "account_country" => "US",
            "account_email" => "farzammoeen.abcd1693831560TestScript@gmail.com",
            "account_tax_id" => "",
            "account_reseller_id" => "",
            "account_sales_contact" => "Farzam M",
            "account_credit_contact" => "Farzam A",
            "admin_email" => "farzammoeen.abcd1693831560TestScript@gmail.com",
            "admin_first_name" => "Farzam",
            "admin_last_name" => "Abbasi",
            "is_tax_exempt" => "false",
            "payment_terms" => "credit",
            "shop_truck_shipping_cost" => "25.00",
            "shop_truck_available" => "true",
            "created_date" => "08/29/23",
            "updated_date" => "08/29/23",
            "default_branchcode" => "1",
            "phone" => "111-111-1111",
            "magento_customer_id" => "106682"
        ]; // Set variable value
        return $customerData;
    }
    
        /**
         * getPayload method
         *
         * @param $customerData
         * @return void
         */
public function getPayload($customerData)
    {
        $data = [
            "customers" => [
                $customerData
            ],
            "exportcount" => "1",
            "status" => "ok",
            "message" => ""
        ]; // Set variable value
        return $data;
    }
}
