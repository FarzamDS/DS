/**
 * CustomerMockDataProvider.php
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

    /**
     * CustomerMockDataProvider class
     *
     * @extends AbstractHelper
     */
class CustomerMockDataProvider extends AbstractHelper
{
    const CUSTOMER_STATUS_IS_ACTIVE = 1;
    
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
         * getMockDataForCustomerEditFromAdminUi method
         *
         * @param $dynamicKey = ""
         * @param $customer = null
         * @param $status = self::CUSTOMER_STATUS_IS_ACTIVE
         * @param $companyId = null
         * @param $erpNumber = ""
         * @param $warehouseId = null
         * @param $creditTerms = null
         * @return void
         */
public function getMockDataForCustomerEditFromAdminUi($dynamicKey = "", $customer = null, $status = self::CUSTOMER_STATUS_IS_ACTIVE, $companyId = null, $erpNumber = "", $warehouseId = null, $creditTerms = null)
    {
        if (!$warehouseId) { // Check condition
            $warehouseId = $customer->getCustomerWarehouse(); // Set variable value
        }
        if (!$creditTerms) { // Check condition
            $creditTerms = $customer->getTermCode(); // Set variable value
        }
        return [
            'customer' => [
                'entity_id' => $customer->getId(),
                'website_id' => $customer->getWebsiteId(),
                'email' => $customer->getEmail(),
                'group_id' => $customer->getGroupId(),
                'store_id' => $customer->getStoreId(),
                'created_at' => $customer->getCreatedAt(),
                'updated_at' => $customer->getUpdatedAt(),
                'is_active' => $status,
                'disable_auto_group_change' => 0,
                'created_in' => 'Default Store View',
                'prefix' => '',
                'firstname' => $customer->getFirstname(),
                'middlename' => '',
                'lastname' => $customer->getLastname(),
                'suffix' => '',
                'dob' => '',
                'rp_token_created_at' => $customer->getRpTokenCreatedAt(),
                'taxvat' => '',
                'gender' => $customer->getGender(),
                'failures_num' => 0,
                'customer_erp_number' => $erpNumber,
                'mp_smtp_email_marketing_synced' => 0,
                'customer_truck_shipping_flag' => $customer->getCustomerTruckShippingFlag(),
                'authnetcim_profile_version' => 100,
                'billtrust_enabledisable' => $customer->getBilltrustEnabledisable(),
                'billtrust_email_notify' => $customer->getBilltrustEmailNotify(),
                'billtrust_email_confirmations' => $customer->getBilltrustEmailConfirmations(),
                'billtrust_make_payments_privilege' => $customer->getBilltrustMakePaymentsPrivilege(),
                'billtrust_download_data' => $customer->getBilltrustDownloadData(),
                'billtrust_autolink_shims_account' => $customer->getBilltrustAutolinkShimsAccount(),
                'customer_truck_shipping_cost' => $customer->getCustomerTruckShippingCost(),
                'customer_warehouse' => $warehouseId,
                'extension_attributes' => [
                    'company_attributes' => [
                        'status' => 1,
                        'company_id' => $companyId,
                        'company_name' => '',
                        'is_super_user' => 0,
                    ],
                    'assistance_allowed' => 2,
                ],
                'parent_erp_number' => $erpNumber,
                'billtrust_account_numbers' => $customer->getBilltrustAccountNumbers(),
                'sendemail_store_id' => 1,
                'term_code' => $creditTerms,
                'create_date' => $customer->getCreatedDate(),
                'update_date' => $customer->getUpdatedDate(),
                'erp_sync_approved_on' => $customer->getErpSyncApprovedOn(),
                'erp_sync_updated_on' => $customer->getErpSyncUpdatedOn(),
                'erp_record_changed_on' => $customer->getErpRecordChangedOn(),
            ],
            'customer_id' => $customer->getId(),
            'form_key' => 'cEQOYWCmA6SUOIm7'
        ];
    }
    
        /**
         * getMockCreateCustomerAdminUIFormData method
         *
         * @param $dynamicKey
         * @param $company
         * @return void
         */
public function getMockCreateCustomerAdminUIFormData($dynamicKey, $company){
        return [
            'customer' => [
                'prefix' => '',
                'firstname' => 'Test' . $dynamicKey,
                'middlename' => '',
                'lastname' => 'Test' . $dynamicKey,
                'suffix' => '',
                'email' => 'testcustomer+'.$dynamicKey.'@gmail.com',
                'taxvat' => '',
                'customer_erp_number' => $dynamicKey,
                'customer_truck_shipping_cost' => '0.00',
                'customer_warehouse' => '',
                'parent_erp_number' => '',
                'billtrust_account_numbers' => '',
                'disable_auto_group_change' => 0,
                'extension_attributes' => [
                    'assistance_allowed' => 2,
                    'company_attributes' => [
                        'status' => 1,
                        'company_id' => $company->getId()
                    ]
                ],
                'gender' => 10,
                'sendemail_store_id' => 1,
                'term_code' => 2,
                'customer_truck_shipping_flag' => 1,
                'billtrust_enabledisable' => 1,
                'billtrust_email_notify' => 1,
                'billtrust_email_confirmations' => 1,
                'billtrust_make_payments_privilege' => 1,
                'billtrust_download_data' => 1,
                'billtrust_autolink_shims_account' => 1,
                'website_id' => 1,
                'group_id' => 1,
                'dob' => '',
                'create_date' => '',
                'update_date' => '',
                'erp_sync_approved_on' => '',
                'erp_sync_updated_on' => '',
                'erp_record_changed_on' => ''
            ],
            'form_key' => 'k9fNZG78q46Uy1oS'
        ];
    }
}
