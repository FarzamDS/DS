/**
 * CustomerAdmin.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Customer\Model\CustomerFactory as MagentoCustomerFactory;

    /**
     * CustomerAdmin class
     *
     * @extends Customer
     */
class CustomerAdmin extends Customer
{
    const DEFAULT_JOB_TITLE = "Company Administrator";
    
        /**
         * assignDefaultData method
         *
         * @param $customer
         * @param $dynamicKey = ""
         * @return void
         */
public function assignDefaultData($customer, $dynamicKey = "")
    {
        $customerDataModel = $customer; // Set variable value
        if ($customerDataModel instanceof \Magento\Customer\Model\Customer) { // Check condition
            $customerDataModel = $customerDataModel->getDataModel(); // Set variable value
        }
        $customerDataModel->setCustomAttribute("customer_erp_number", $dynamicKey . "");
        $customerDataModel->setCustomAttribute("customer_warehouse", $this->getDefaultWarehouseId());
        $customerDataModel->setCustomAttribute("term_code", "1");
        try {
            $this->customerRepositoryInterface->save($customerDataModel);
        } catch (\Exception $e) {
            $e->getMessage();
        }
        return $customer;
    }
}
