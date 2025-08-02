/**
 * CompanyMockDataProvider.php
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
use Magento\Company\Api\RoleManagementInterface;
use Magento\Company\Model\Company as MagentoCompany;

    /**
     * CompanyMockDataProvider class
     *
     * @extends AbstractHelper
     */
class CompanyMockDataProvider extends AbstractHelper
{
    protected $roleManagement;
    
        /**
         * __construct method
         *
         * @param Context                 $context
         * @param RoleManagementInterface $roleManagement
         * @return void
         */
public function __construct(
        Context                 $context,
        RoleManagementInterface $roleManagement
    )
    {
        parent::__construct($context);
        $this->roleManagement = $roleManagement;
    }
    
        /**
         * getCompanyRegisterFormFrontendMockData method
         *
         * @param $dynamicKey = ""
         * @return void
         */
public function getCompanyRegisterFormFrontendMockData($dynamicKey = "")
    {
        return [
            "company" => [
                "company_name" => "Test" . $dynamicKey,
                "legal_name" => "Test" . $dynamicKey,
                "telephone" => "555-666-5555"
            ],
            "customer_number" => "",
            "email" => "test.company+" . $dynamicKey . "@gmail.com",
            "firstname" => "Test" . $dynamicKey,
            "lastname" => "Test" . $dynamicKey,
            "captcha" => [
                "company_create" => "1"
            ],
            "website_id" => 1
        ]; // Set variable value
    }
    
        /**
         * getCompanyEditFormAdminMockData method
         *
         * @param $company
         * @param $companyAdmin
         * @param $status = MagentoCompany::STATUS_APPROVED
         * @return void
         */
public function getCompanyEditFormAdminMockData($company, $companyAdmin, $status = MagentoCompany::STATUS_APPROVED)
    {
        $companyAdminMockData = $this->getMockCompanyAdminFormattedDatForAdminCompanyEdit($companyAdmin); // Set variable value
        if (!empty($companyAdminMockData)) {
            unset($companyAdminMockData["entity_id"]);
        }
        return $array = [
            "general" => [
                "company_name" => $company->getCompanyName(),
                "status" => $status,
                "reject_reason" => $company->getRejectReason(),
                "company_email" => $company->getCompanyEmail(),
                "sales_representative_id" => $company->getSalesRepresentativeId(),
            ],
            "information" => [
                "legal_name" => $company->getLegalName(),
                "vat_tax_id" => $company->getVatTaxId(),
                "reseller_id" => $company->getResellerId(),
                "comment" => $company->getComment(),
            ],
            "address" => [
                "street" => $company->getStreet(),
                "city" => $company->getCity(),
                "country_id" => $company->getCountryId(),
                "region" => $company->getRegion(),
                "region_id" => $company->getRegionId(),
                "postcode" => $company->getPostcode(),
                "telephone" => $company->getTelephone(),
            ],
            "company_admin" => $companyAdminMockData,
            "settings" => [
                "customer_group_id" => 1,
                "extension_attributes" => [
                    "applicable_shipping_method" => 0,
                    "available_shipping_methods" => [
                        0
                    ],
                    "use_config_settings_shipping" => 1,
                    "is_purchase_order_enabled" => 0,
                    "applicable_payment_method" => 0,
                    "available_payment_methods" => [
                        "amazonlogin",
                        "amazon_payment",
                        "banktransfer",
                        "cashondelivery",
                        "checkmo",
                        "payflow_advanced",
                        "payflowpro",
                        "payflow_link",
                        "authorizenet_acceptjs",
                        "braintree",
                        "cybersource",
                        "eway",
                        "authorizenet_directpost",
                        "klarna_kp",
                        "free",
                        "braintree_paypal",
                        "paypal_billing_agreement",
                        "payflow_express_bml",
                        "paypal_express_bml",
                        "paypal_express",
                        "payflow_express",
                        "hosted_pro",
                        "worldpay",
                        "companycredit",
                        "purchaseorder",
                        "braintree_paypal_vault",
                        "braintree_cc_vault",
                        "payflowpro_cc_vault",
                    ],
                    "use_config_settings" => 1,
                ],
                "is_quote_enabled" => true,
            ],
            "id" => $company->getId(),
            "company_credit" => [
                "exceed_limit" => false,
                "currency_code" => "USD",
                "credit_limit" => "0.00",
                "currency_rate" => "",
                "credit_comment" => "",
            ],
            "reimburse_balance" => [
                "amount" => "0.00",
                "purchase_order" => "",
                "credit_comment" => "",
            ],
            "credit_limit_change" => [
                "currency_rate" => "",
            ],
            "form_key" => "KdI6i0fmQ5OoAGD6",
        ]; // Set variable value
    }
    
        /**
         * getMockCompanyAdminFormattedDatForAdminCompanyEdit method
         *
         * @param $companyAdmin
         * @return void
         */
public function getMockCompanyAdminFormattedDatForAdminCompanyEdit($companyAdmin)
    {
        $companyAdminMockData = $companyAdmin->getData(); // Set variable value
        $companyAdminMockData["job_title"] = "Company Administrator";
        return $companyAdminMockData;
    }
    
        /**
         * getMockDataForCreateBuyerFrontend method
         *
         * @param $dynamicKey
         * @param $company
         * @param $status = 1
         * @param $erpNumber = null
         * @return void
         */
public function getMockDataForCreateBuyerFrontend($dynamicKey, $company, $status = 1, $erpNumber = null)
    {
        if (!$erpNumber) { // Check condition
            $erpNumber = $dynamicKey; // Set variable value
        }
        return [
            "extension_attributes" => [
                "company_attributes" => [
                    "job_title" => "Test Default User",
                    "telephone" => "555-666-5555",
                    "status" => $status,
                    "company_id" => $company->getId()
                ]
            ],
            "role" => $this->getDefaultCompanyRole($company),
            "firstname" => "Test",
            "lastname" => "Buyer",
            "email" => "test+buyer" . $dynamicKey . "@shop.com",
            "erpAccount" => [
                $erpNumber
            ]
        ];
    }
    
        /**
         * getMockDataForCreateSubAccount method
         *
         * @param $dynamicKey
         * @param $erpNumber
         * @param $parentErpNumber
         * @return void
         */
public function getMockDataForCreateSubAccount($dynamicKey, $erpNumber, $parentErpNumber)
    {
        return [
            "firstname" => "Updated Test" . $dynamicKey,
            "lastname" => "Updated Test" . $dynamicKey,
            "account_number" => $erpNumber,
            "account_name" => "Updated Test" . $dynamicKey,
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
            "is_parent" => "false",
            "parent_account_number" => $parentErpNumber,
            "magento_id" => "",
            "account_dba" => "UDS DBA",
            "account_country" => "US",
            "account_email" => "testbuyer+" . $dynamicKey . "@shop.com",
            "account_tax_id" => "",
            "account_reseller_id" => "",
            "account_sales_contact" => "Joe",
            "account_credit_contact" => "Smith",
            "admin_email" => "testbuyer+" . $dynamicKey . "@shop.com",
            "admin_first_name" => "Updated Test" . $dynamicKey,
            "admin_last_name" => "Updated Test" . $dynamicKey,
            "is_tax_exempt" => "false",
            "payment_terms" => "credit",
            "shop_truck_shipping_cost" => "25.00",
            "shop_truck_available" => "true",
            "created_date" => "07/13/93",
            "updated_date" => "11/21/22",
            "default_branchcode" => "1",
            "phone" => "777-888-9999",
            "magento_customer_id" => ""
        ];
    }
    
        /**
         * getDefaultCompanyRole method
         *
         * @param $company
         * @return void
         */
public function getDefaultCompanyRole($company)
    {
        try {
            $role = $this->roleManagement->getCompanyDefaultRole($company->getId()); // Set variable value
            return $role->getId();
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * getMockDataForCreateCompanyAdminUI method
         *
         * @param $dynamicKey
         * @return void
         */
public function getMockDataForCreateCompanyAdminUI($dynamicKey)
    {
        return [
            'general' => [
                'company_name' => 'Test Company' . $dynamicKey,
                'reject_reason' => '',
                'company_email' => 'testCompany+'.$dynamicKey.'@gmail.com',
                'sales_representative_id' => 132,
                'status' => 1
            ],
            'information' => [
                'legal_name' => 'Test Company' . $dynamicKey,
                'vat_tax_id' => '',
                'reseller_id' => '',
                'comment' => ''
            ],
            'address' => [
                'street' => [
                    "BOX 1522",
                    "TEST CUSTOMER"
                ],
                'city' => 'NY',
                'region' => '',
                'postcode' => '10007',
                'telephone' => '7777-8888-99',
                'country_id' => 'US',
                'region_id' => 130
            ],
            'company_admin' => [
                'job_title' => 'Company Administrator',
                'prefix' => '',
                'firstname' => 'Test' . $dynamicKey,
                'middlename' => '',
                'lastname' => 'Test' . $dynamicKey,
                'suffix' => '',
                'password_hash' => '',
                'rp_token' => '',
                'default_billing' => '',
                'default_shipping' => '',
                'taxvat' => '',
                'confirmation' => '',
                'failures_num' => '',
                'reward_update_notification' => '',
                'reward_warning_notification' => '',
                'customer_erp_number' => $dynamicKey,
                'customer_truck_shipping_cost' => '0.00',
                'customer_warehouse' => '',
                'parent_erp_number' => '',
                'mp_smtp_is_synced' => '',
                'authnetcim_profile_id' => '',
                'authnetcim_profile_version' => 100,
                'billtrust_account_numbers' => '',
                'gender' => 10,
                'sendemail_store_id' => 1,
                'term_code' => 1,
                'customer_truck_shipping_flag' => 1,
                'billtrust_enabledisable' => 1,
                'billtrust_email_notify' => 1,
                'billtrust_email_confirmations' => 1,
                'billtrust_make_payments_privilege' => 1,
                'billtrust_download_data' => 1,
                'billtrust_autolink_shims_account' => 1,
                'website_id' => 1,
                'email' => 'testCompany+'.$dynamicKey.'@gmail.com',
                'dob' => '',
                'rp_token_created_at' => '',
                'updated_at' => '',
                'first_failure' => '',
                'lock_expires' => '',
                'create_date' => '',
                'update_date' => '',
                'billtrust_last_login_date' => '',
                'erp_sync_approved_on' => '',
                'erp_sync_updated_on' => '',
                'erp_record_changed_on' => ''
            ],
            'reimburse_balance' => [
                'amount' => '0.00',
                'purchase_order' => '',
                'credit_comment' => ''
            ],
            'company_credit' => [
                'currency_rate' => '',
                'currency_code' => 'USD',
                'credit_comment' => '',
                'exceed_limit' => false,
                'credit_limit' => '0.00'
            ],
            'settings' => [
                'extension_attributes' => [
                    'applicable_payment_method' => 0,
                    'applicable_shipping_method' => 0,
                    'available_shipping_methods' => '',
                    'available_payment_methods' => [
                        'amazonlogin',
                        'amazon_payment',
                        'banktransfer',
                        'cashondelivery',
                        'checkmo',
                        'payflow_advanced',
                        'payflowpro',
                        'payflow_link',
                        'authorizenet_acceptjs',
                        'braintree',
                        'cybersource',
                        'eway',
                        'authorizenet_directpost',
                        'klarna_kp',
                        'free',
                        'braintree_paypal',
                        'paypal_billing_agreement',
                        'payflow_express_bml',
                        'paypal_express_bml',
                        'paypal_express',
                        'payflow_express',
                        'hosted_pro',
                        'worldpay',
                        'companycredit',
                        'purchaseorder',
                        'braintree_paypal_vault',
                        'braintree_cc_vault',
                        'payflowpro_cc_vault'
                    ],
                    'is_purchase_order_enabled' => 0,
                    'use_config_settings' => 1,
                    'use_config_settings_shipping' => 1
                ],
                'is_quote_enabled' => true,
                'customer_group_id' => 1
            ],
            'credit_limit_change' => [
                'currency_rate' => ''
            ],
            'form_key' => 'k9fNZG78q46Uy1oS'
        ];
    }
}
