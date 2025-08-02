/**
 * ShimsMockDataProvider.php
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
use Kensium\Customer\Model\UpdateCustomer as ShimsUpdateCustomerModel;
use Kensium\Customer\Helper\AutoHealHelperLib;

    /**
     * ShimsMockDataProvider class
     *
     * @extends AbstractHelper
     */
class ShimsMockDataProvider extends AbstractHelper
{
    
        /**
         * __construct method
         *
         * @param Context $context
         * @return void
         */
public function __construct(
        Context $context
    )
    {
        parent::__construct($context);
    }
    
        /**
         * getMockShimsCompanyDataForCronSync method
         *
         * @param $dynamicKey = ""
         * @param $accountEmail = null
         * @param $accountNumber = null
         * @param $adminEmail = null
         * @param $magentoId = ""
         * @param $magentoCustomerId = ""
         * @param $accountName = null
         * @return void
         */
public function getMockShimsCompanyDataForCronSync($dynamicKey = "", $accountEmail = null, $accountNumber = null, $adminEmail = null, $magentoId = "", $magentoCustomerId = "", $accountName = null)
    {
        if (!$accountEmail) { // Check condition
            $accountEmail = "test.company+". $dynamicKey ."@gmail.com"; // Set variable value
        }
        if (!$accountNumber) { // Check condition
            $accountNumber = "" . $dynamicKey; // Set variable value
        }
        if (!$adminEmail) { // Check condition
            $adminEmail = "test.company+" . $dynamicKey . "@gmail.com"; // Set variable value
        }
        if (!$accountName) { // Check condition
            $accountName = "Updated Test" . $dynamicKey; // Set variable value
        }
        return [
            "customers" => [
                [
                    "firstname" => "Updated Test" . $dynamicKey,
                    "lastname" => "Updated Test" . $dynamicKey,
                    "account_number" => $accountNumber,
                    "account_name" => $accountName,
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
                    "magento_id" => $magentoId,
                    "account_dba" => "UDS DBA",
                    "account_country" => "US",
                    "account_email" => $accountEmail,
                    "account_tax_id" => "",
                    "account_reseller_id" => "",
                    "account_sales_contact" => "JENNIE B",
                    "account_credit_contact" => "GAIL KARLSSON",
                    "admin_email" => $adminEmail,
                    "admin_first_name" => "Updated Test" . $dynamicKey,
                    "admin_last_name" => "Updated Test" . $dynamicKey,
                    "is_tax_exempt" => "false",
                    "payment_terms" => "credit",
                    "shop_truck_shipping_cost" => "25.00",
                    "shop_truck_available" => "true",
                    "created_date" => "07/13/93",
                    "updated_date" => "11/21/22",
                    "default_branchcode" => "1",
                    "phone" => "7777-8888-99",
                    "magento_customer_id" => $magentoCustomerId
                ]
            ],
            "exportcount" => "1",
            "status" => "ok",
            "message" => "",
            "hasMoreResults" => false
        ];
    }
}
