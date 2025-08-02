/**
 * ShimsCompanySyncAssertion.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Store\Model\StoreManagerInterface;
use DS\TestSuite\Helper\Company;
use Magento\Framework\App\Bootstrap;
use DS\TestSuite\Helper\CustomerRegisterHelper;
use DS\TestSuite\Helper\ShimsCompany;
use Magento\Company\Api\Data\CompanyInterface as MagentoCompanyInterface;
use DS\TestSuite\Helper\CustomerAdmin;
use DS\TestSuite\Helper\CompanyAssertion;

    /**
     * ShimsCompanySyncAssertion class
     *
     * @extends AssertHelper
     */
class ShimsCompanySyncAssertion extends AssertHelper
{
    protected $companyHelper;
    protected $customerAssertion;
    protected $customerRegisterHelper;
    protected $shimsCompanyHelper;
    protected $companyAssertion;
    
        /**
         * shimsCompanySyncCronAssertion method
         *
         * @param $shimsCompanyMockData
         * @param $shimsUpdatedCompany
         * @param $shimsUpdatedCompanyAdmin
         * @return void
         */
public function shimsCompanySyncCronAssertion($shimsCompanyMockData, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin)
    {
        $this->checkCompanySyncAssertions($shimsCompanyMockData, $shimsUpdatedCompany);
        $this->checkCompanyAdminSyncAssertions($shimsCompanyMockData, $shimsUpdatedCompanyAdmin, $shimsUpdatedCompany);
        $this->checkAllBuyerAccountAssertions($shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * checkCompanySyncAssertions method
         *
         * @param $shimsCompanyMockData
         * @param $shimsUpdatedCompany
         * @return void
         */
public function checkCompanySyncAssertions($shimsCompanyMockData, $shimsUpdatedCompany)
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $this->shimsCompanyHelper = $objectManager->get(
            ShimsCompany::class
        );
        $this->assertEquals(MagentoCompanyInterface::STATUS_APPROVED, $shimsUpdatedCompany->getStatus());
        $this->assertEquals($shimsCompanyMockData["customers"][0]["account_email"], $shimsUpdatedCompany->getCompanyEmail());
    }
    
        /**
         * checkCompanyAdminSyncAssertions method
         *
         * @param $shimsCompanyMockData
         * @param $shimsUpdatedCompanyAdmin
         * @param $shimsUpdatedCompany
         * @return void
         */
public function checkCompanyAdminSyncAssertions($shimsCompanyMockData, $shimsUpdatedCompanyAdmin, $shimsUpdatedCompany)
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $customerAssertion = $this->getCustomerAssertion(); // Set variable value
        $this->companyAssertion = $objectManager->get(
            CompanyAssertion::class
        );
        $this->customerAssertion->checkIsCustomerActiveAssertion($shimsUpdatedCompanyAdmin);
        $this->assertNotNull(
            $shimsUpdatedCompanyAdmin->getErpSyncApprovedOn()
        );
        $this->assertNotNull(
            $shimsUpdatedCompanyAdmin->getErpSyncUpdatedOn()
        );
        $this->assertEquals($shimsCompanyMockData["customers"][0]["account_email"], $shimsUpdatedCompanyAdmin->getEmail());
        $this->assertEquals($shimsCompanyMockData["customers"][0]["account_number"], $shimsUpdatedCompanyAdmin->getCustomerErpNumber());
        $this->assertEquals($this->shimsCompanyHelper->getCreditTermIdByCode($shimsCompanyMockData["customers"][0]["payment_terms"]), $shimsUpdatedCompanyAdmin->getTermCode());
        $this->assertEquals($this->shimsCompanyHelper->getTruckShippingFormattedValue($shimsCompanyMockData["customers"][0]["shop_truck_available"]), $shimsUpdatedCompanyAdmin->getCustomerTruckShippingFlag());
        $this->assertEquals($this->shimsCompanyHelper->getDefaultTruckShippingCost(), $shimsUpdatedCompanyAdmin->getCustomerTruckShippingCost());
        $this->assertEquals($shimsCompanyMockData["customers"][0]["default_branchcode"], $shimsUpdatedCompanyAdmin->getCustomerWarehouse());
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_ENABLE_DISABLE_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustEnabledisable());
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_AUTOLINK_SHIMS_ACCOUNT_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustAutolinkShimsAccount()
        );
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_EMAIL_NOTIFY_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustEmailNotify()
        );
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_EMAIL_CONFIRMATION_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustEmailConfirmations()
        );
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_MAKE_PAYMENT_PRIVILEDGE_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustMakePaymentsPrivilege()
        );
        $this->assertEquals(
            CustomerAdmin::BILLTRUST_DOWNLOAD_DATA_DEFAULT,
            $shimsUpdatedCompanyAdmin->getBilltrustDownloadData()
        );
        $customerAssertion->checkIsRemoteShoppingEnabledAssertion($shimsUpdatedCompanyAdmin);
        $customerAssertion->checkCustomerEntityVarcharRecordAssertion($shimsUpdatedCompanyAdmin);
        $this->companyAssertion->checkCompanyRoleExistsForCustomerAssertion($shimsUpdatedCompanyAdmin);
       $this->companyAssertion->checkCompanyRelatedDetailsOfAdminAssertion(
           [
               "job_title" => CustomerAdmin::DEFAULT_JOB_TITLE
           ],
           $shimsUpdatedCompanyAdmin,
           $shimsUpdatedCompany
       );
        $customerAssertion->checkDefaultAddressAssertion($shimsUpdatedCompanyAdmin);
    }
    
        /**
         * checkAllBuyerAccountAssertions method
         *
         * @param $shimsUpdatedCompany
         * @param $shimsUpdatedCompanyAdmin
         * @return void
         */
public function checkAllBuyerAccountAssertions($shimsUpdatedCompany, $shimsUpdatedCompanyAdmin)
    {
        $shimsCompanyHelper = $this->getShimsCompanyHelper(); // Set variable value
        $allBuyerAccounts = $shimsCompanyHelper->getAllBuyerAccountsForCompany($shimsUpdatedCompanyAdmin, $shimsUpdatedCompany); // Set variable value
        if (!empty($allBuyerAccounts)) {
            foreach ($allBuyerAccounts as $buyer) { // Iterate through items
                $this->checkBuyerAssertion($buyer);
            }
        }
    }
    
        /**
         * checkBuyerAssertion method
         *
         * @param $buyer
         * @return void
         */
public function checkBuyerAssertion($buyer)
    {
        $customerAssertion = $this->getCustomerAssertion(); // Set variable value
        $companyAssertion = $this->getCompanyAssertion(); // Set variable value
        $this->assertNotNull($buyer->getCustomerErpNumber());
        $this->assertNotNull(
            $buyer->getTermCode()
        );
        $this->assertNotNull(
            $buyer->getCustomerWarehouse()
        );
        $customerAssertion->checkIsRemoteShoppingEnabledAssertion($buyer);
        $customerAssertion->checkIsCustomerActiveAssertion($buyer);
        $customerAssertion->checkCustomerEntityVarcharRecordAssertion($buyer);
        $customerAssertion->checkDefaultAddressAssertion($buyer);
        $companyAssertion->checkCompanyRoleExistsForCustomerAssertion($buyer);
    }
    
        /**
         * getShimsCompanyHelper method
         * @return void
         */
protected function getShimsCompanyHelper()
    {
        if (!$this->shimsCompanyHelper) { // Check condition
            $objectManager = $this->getObjectManager(); // Set variable value
            $this->shimsCompanyHelper = $objectManager->get(
                ShimsCompany::class
            );
        }
        return $this->shimsCompanyHelper;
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
