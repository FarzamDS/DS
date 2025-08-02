/**
 * CompanyAssertion.php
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
use Magento\Company\Model\Company as MagentoCompany;
use DS\TestSuite\Helper\Customer;
use DS\TestSuite\Helper\CustomerAssertion;
use Kensium\Customer\Helper\CompanyHelper;

    /**
     * CompanyAssertion class
     *
     * @extends AssertHelper
     */
class CompanyAssertion extends AssertHelper
{
    
        /**
         * companyRegisterFrontendAssertion method
         *
         * @param $companyRegisterFormFrontendMockData
         * @param $newCompany
         * @param $newCompanyAdmin
         * @return void
         */
public function companyRegisterFrontendAssertion($companyRegisterFormFrontendMockData, $newCompany, $newCompanyAdmin)
    {
        $this->assertEquals($companyRegisterFormFrontendMockData["company"]["company_name"], $newCompany->getCompanyName());
        $this->assertEquals($companyRegisterFormFrontendMockData["company"]["legal_name"], $newCompany->getLegalName());
        $this->assertEquals($companyRegisterFormFrontendMockData["company"]["telephone"], $newCompany->getTelephone());
        $this->assertEquals($companyRegisterFormFrontendMockData["email"], $newCompany->getCompanyEmail());
        $this->assertEquals($companyRegisterFormFrontendMockData["lastname"], $newCompanyAdmin->getFirstname());
        $this->assertEquals($companyRegisterFormFrontendMockData["firstname"], $newCompanyAdmin->getLastname());
        $this->assertEquals($companyRegisterFormFrontendMockData["email"], $newCompanyAdmin->getEmail());
    }
    
        /**
         * companyApproveAdminAssertion method
         *
         * @param $mockDataForAdminApproveCompany
         * @param $magentoCompanyBeforeApproval
         * @param $magentoCompanyAdminBeforeApproval
         * @param $magentoCompanyAfterApproval
         * @param $magentoCompanyAdminAfterApproval
         * @return void
         */
public function companyApproveAdminAssertion($mockDataForAdminApproveCompany, $magentoCompanyBeforeApproval, $magentoCompanyAdminBeforeApproval, $magentoCompanyAfterApproval, $magentoCompanyAdminAfterApproval
    )
    {
        $this->checkCompanyStatusAssertion(
            MagentoCompany::STATUS_APPROVED,
            $magentoCompanyAfterApproval
        );
        $this->checkCompanyEditFromAdminAssertions(
            expectedData: $mockDataForAdminApproveCompany,
            magentoCompanyAfterUpdate: $magentoCompanyAfterApproval
        );
        $this->checkCompanyAdminEditFromAdminAssertions(
            expectedData: $mockDataForAdminApproveCompany,
            magentoCompanyAdminBeforeApproval: $magentoCompanyAdminBeforeApproval,
            magentoCompanyAdminAfterApproval: $magentoCompanyAdminAfterApproval,
            magentoCompanyAfterApproval: $magentoCompanyAfterApproval
        );
    }
    
        /**
         * companyCreateNewFromAdminAssertion method
         *
         * @param $mockCompanyCreateData
         * @param $newCompany
         * @param $newCompanyAdmin
         * @return void
         */
public function companyCreateNewFromAdminAssertion($mockCompanyCreateData,
                                                       $newCompany, $newCompanyAdmin)
    {
        $this->checkCompanyStatusAssertion(
            $mockCompanyCreateData["general"]["status"],
            $newCompany
        );
        $this->checkCompanyEditFromAdminAssertions(
            expectedData: $mockCompanyCreateData,
            magentoCompanyAfterUpdate: $newCompany
        );
        $this->checkNewCompanyAdminAssertions(
            expectedData: $mockCompanyCreateData,
            newCompanyAdmin: $newCompanyAdmin,
            newCompany: $newCompany
        );
    }
    
        /**
         * checkCompanyStatusAssertion method
         *
         * @param $expectedStatus
         * @param $company
         * @return void
         */
public function checkCompanyStatusAssertion($expectedStatus, $company)
    {
        $this->assertEquals(
            $expectedStatus,
            $company->getStatus()
        );
    }
    
        /**
         * checkCompanyEditFromAdminAssertions method
         *
         * @param $expectedData
         * @param $magentoCompanyAfterUpdate
         * @return void
         */
public function checkCompanyEditFromAdminAssertions($expectedData, $magentoCompanyAfterUpdate)
    {
        $this->assertEquals(
            $expectedData["general"]["company_name"],
            $magentoCompanyAfterUpdate->getCompanyName()
        );
        $this->assertEquals(
            $expectedData["general"]["reject_reason"],
            $magentoCompanyAfterUpdate->getRejectReason()
        );
        $this->assertEquals(
            $expectedData["general"]["company_email"],
            $magentoCompanyAfterUpdate->getCompanyEmail()
        );
        $this->assertEquals(
            $expectedData["address"]["street"],
            $magentoCompanyAfterUpdate->getStreet()
        );
        $this->assertEquals(
            $expectedData["address"]["city"],
            $magentoCompanyAfterUpdate->getCity()
        );
        $this->assertEquals(
            $expectedData["address"]["country_id"],
            $magentoCompanyAfterUpdate->getCountryId()
        );
        $this->assertEquals(
            $expectedData["address"]["region"],
            $magentoCompanyAfterUpdate->getRegion()
        );
        $this->assertEquals(
            $expectedData["address"]["region_id"],
            $magentoCompanyAfterUpdate->getRegionId()
        );
        $this->assertEquals(
            $expectedData["address"]["postcode"],
            $magentoCompanyAfterUpdate->getPostcode()
        );
        $this->assertEquals(
            $expectedData["address"]["telephone"],
            $magentoCompanyAfterUpdate->getTelephone()
        );
        $this->assertEquals(
            $expectedData["information"]["legal_name"],
            $magentoCompanyAfterUpdate->getLegalName()
        );
        $this->assertEquals(
            $expectedData["information"]["reseller_id"],
            $magentoCompanyAfterUpdate->getResellerId()
        );
        $this->assertEquals(
            $expectedData["information"]["comment"],
            $magentoCompanyAfterUpdate->getComment()
        );
        $this->assertEquals(
            $expectedData["information"]["vat_tax_id"],
            $magentoCompanyAfterUpdate->getVatTaxId()
        );
        $this->assertEquals(
            $expectedData["general"]["sales_representative_id"],
            $magentoCompanyAfterUpdate->getSalesRepresentativeId()
        );
        $this->checkCompanyCreditLimitAssertion($magentoCompanyAfterUpdate);
    }
    
        /**
         * checkCompanyAdminEditFromAdminAssertions method
         *
         * @param $expectedData
         * @param $magentoCompanyAdminBeforeApproval
         * @param $magentoCompanyAdminAfterApproval
         * @param $magentoCompanyAfterApproval
         * @return void
         */
public function checkCompanyAdminEditFromAdminAssertions($expectedData, $magentoCompanyAdminBeforeApproval, $magentoCompanyAdminAfterApproval, $magentoCompanyAfterApproval
    )
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $this->customerAssertion = $objectManager->get(
            CustomerAssertion::class
        );
        $this->customerAssertion->checkIsCustomerActiveAssertion($magentoCompanyAdminAfterApproval);
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getErpSyncApprovedOn(),
            $magentoCompanyAdminAfterApproval->getErpSyncApprovedOn()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getErpSyncUpdatedOn(),
            $magentoCompanyAdminAfterApproval->getErpSyncUpdatedOn()
        );
        $this->assertEquals(
            $expectedData["company_admin"]["firstname"],
            $magentoCompanyAdminAfterApproval->getFirstname()
        );
        $this->assertEquals(
            $expectedData["company_admin"]["lastname"],
            $magentoCompanyAdminAfterApproval->getLastname()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getCustomerErpNumber(),
            $magentoCompanyAdminAfterApproval->getCustomerErpNumber()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getParentErpNumber(),
            $magentoCompanyAdminAfterApproval->getParentErpNumber()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getTermCode(),
            $magentoCompanyAdminAfterApproval->getTermCode()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getCustomerWarehouse(),
            $magentoCompanyAdminAfterApproval->getCustomerWarehouse()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getCustomerTruckShippingFlag(),
            $magentoCompanyAdminAfterApproval->getCustomerTruckShippingFlag()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getCustomerTruckShippingCost(),
            $magentoCompanyAdminAfterApproval->getCustomerTruckShippingCost()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustEnabledisable(),
            $magentoCompanyAdminAfterApproval->getBilltrustEnabledisable());
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustAccountNumbers(),
            $magentoCompanyAdminAfterApproval->getBilltrustAccountNumbers()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustAutolinkShimsAccount(),
            $magentoCompanyAdminAfterApproval->getBilltrustAutolinkShimsAccount()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustEmailNotify(),
            $magentoCompanyAdminAfterApproval->getBilltrustEmailNotify()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustEmailConfirmations(),
            $magentoCompanyAdminAfterApproval->getBilltrustEmailConfirmations()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustMakePaymentsPrivilege(),
            $magentoCompanyAdminAfterApproval->getBilltrustMakePaymentsPrivilege()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getBilltrustDownloadData(),
            $magentoCompanyAdminAfterApproval->getBilltrustDownloadData()
        );
        $this->assertEquals(
            $magentoCompanyAdminBeforeApproval->getWebsiteId(),
            $magentoCompanyAdminAfterApproval->getWebsiteId()
        );
        $this->customerAssertion->checkIsRemoteShoppingEnabledAssertion($magentoCompanyAdminAfterApproval);
        $this->checkCompanyRoleExistsForCustomerAssertion($magentoCompanyAdminAfterApproval);
        $this->checkCompanyRelatedDetailsOfAdminAssertion(
            [
                "job_title" => $expectedData["company_admin"]["job_title"]
            ],
            $magentoCompanyAdminAfterApproval,
            $magentoCompanyAfterApproval
        );
        $this->customerAssertion->checkCustomerEntityVarcharRecordAssertion($magentoCompanyAdminAfterApproval);
    }
    
        /**
         * checkCompanyCreditLimitAssertion method
         *
         * @param $company
         * @return void
         */
public function checkCompanyCreditLimitAssertion($company)
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $companyHelper = $objectManager->get(
            CompanyHelper::class
        ); // Set variable value
        $creditLimit = $companyHelper->getCreditLimitByCompanyId($company); // Set variable value
        $this->assertNotNull(
            $creditLimit
        );
    }
    
        /**
         * checkCompanyRelatedDetailsOfAdminAssertion method
         *
         * @param $expectedData
         * @param $customer
         * @param $company
         * @return void
         */
public function checkCompanyRelatedDetailsOfAdminAssertion($expectedData, $customer, $company)
    {
        $testsuiteCustomerHelper = $this->getTestsuiteCustomerHelper(); // Set variable value
        $customerCompanyRelatedData = $testsuiteCustomerHelper->getCustomerCompanyRelatedAttributes($customer, $company); // Set variable value
        $this->assertNotNull($customerCompanyRelatedData);
        $this->assertEquals(
            $expectedData["job_title"],
            $customerCompanyRelatedData->getJobTitle()
        );
        $this->assertNotNull($customerCompanyRelatedData->getTelephone());
    }
    
        /**
         * checkCompanyRoleExistsForCustomerAssertion method
         *
         * @param $customer
         * @return void
         */
public function checkCompanyRoleExistsForCustomerAssertion($customer)
    {
        $testsuiteCustomerHelper = $this->getTestsuiteCustomerHelper(); // Set variable value
        $this->assertTrue(
            $testsuiteCustomerHelper->isRoleInCompanyExistsForCustomer($customer)
        );
    }
    
        /**
         * getTestsuiteCustomerHelper method
         * @return void
         */
protected function getTestsuiteCustomerHelper()
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $customerHelper = $objectManager->get(
            Customer::class
        ); // Set variable value
        return $customerHelper;
    }
    
        /**
         * checkNewCompanyAdminAssertions method
         *
         * @param $expectedData
         * @param $newCompanyAdmin
         * @param $newCompany
         * @return void
         */
public function checkNewCompanyAdminAssertions($expectedData, $newCompanyAdmin, $newCompany
    )
    {
        $objectManager = $this->getObjectManager(); // Set variable value
        $this->customerAssertion = $objectManager->get(
            CustomerAssertion::class
        );
        $this->customerAssertion->checkIsCustomerActiveAssertion($newCompanyAdmin);
        $this->assertEquals(
            $expectedData["company_admin"]["firstname"],
            $newCompanyAdmin->getFirstname()
        );
        $this->assertEquals(
            $expectedData["company_admin"]["lastname"],
            $newCompanyAdmin->getLastname()
        );
        $this->customerAssertion->checkIsRemoteShoppingEnabledAssertion($newCompanyAdmin);
        $this->checkCompanyRoleExistsForCustomerAssertion($newCompanyAdmin);
        $this->checkCompanyRelatedDetailsOfAdminAssertion(
            [
                "job_title" => $expectedData["company_admin"]["job_title"]
            ],
            $newCompanyAdmin,
            $newCompany
        );
        $this->customerAssertion->checkCustomerEntityVarcharRecordAssertion($newCompanyAdmin);
    }
}
