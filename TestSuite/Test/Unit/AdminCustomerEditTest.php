/**
 * AdminCustomerEditTest.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Test\Unit;
use DS\TestSuite\Helper\Company;
use DS\TestSuite\Helper\ShimsCompany;
use DS\TestSuite\Helper\ShimsMockDataProvider;
use Magento\Framework\App\Bootstrap;
use Magento\Company\Model\Company as MagentoCompany;
use DS\TestSuite\Helper\CompanyAssertion;
use DS\TestSuite\Helper\CompanyDataProvider;
use DS\TestSuite\Helper\CompanyMockDataProvider;
use DS\TestSuite\Helper\CustomerAdmin;
use DS\TestSuite\Helper\Customer;
use DS\TestSuite\Helper\CustomerMockDataProvider;

    /**
     * AdminCustomerEditTest class
     *
     * @extends TestCase
     */
class AdminCustomerEditTest extends TestCase
{
    protected $dynamicKey;
    protected $companyRegisterFormFrontendMockData;
    protected $mockApprovalDataForAdminApproveCompany;
    protected $companyAssertion;
    protected $companyMockDataProvider;
    protected $customerAdminHelper;
    protected $customerMockDataProvider;
    
        /**
         * setUp method
         * @return void
         */
protected function setUp(): void
    {
        $bootstrap = Bootstrap::create(BP, $_SERVER); // Set variable value
        $objectManager = $bootstrap->getObjectManager(); // Set variable value
        $this->dynamicKey = time();
        $this->companyHelper = $objectManager->get(
            Company::class
        );
        $this->companyMockDataProvider = $objectManager->get(
            CompanyMockDataProvider::class
        );
        $this->companyRegisterFormFrontendMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($this->dynamicKey);
        $this->companyAssertion = $objectManager->get(
            CompanyAssertion::class
        );
        $this->customerAdminHelper = $objectManager->get(
            CustomerAdmin::class
        );
        $this->customerHelper = $objectManager->get(
            Customer::class
        );
        $this->customerMockDataProvider = $objectManager->get(
            CustomerMockDataProvider::class
        );
        $this->shimsMockDataProvider = $objectManager->get(
            ShimsMockDataProvider::class
        );
        $this->shimsCompanyHelper = $objectManager->get(
            ShimsCompany::class
        );
    }
    
        /**
         * tearDown method
         * @return void
         */
public function tearDown(): void
    {
    }
    
        /**
         * testDeleteAndReAssignCompany method
         * @return void
         */
public function testDeleteAndReAssignCompany()
    {
        $firstCompanyMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($this->dynamicKey); // Set variable value
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($firstCompanyMockData); // Set variable value
        $firstCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $firstCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $firstCompanyAdmin = $this->customerAdminHelper->assignDefaultData(
            customer: $firstCompanyAdmin,
            dynamicKey: $this->dynamicKey
        ); // Set variable value
        $secondCompanyMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($this->dynamicKey . "2"); // Set variable value
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($secondCompanyMockData); // Set variable value
        $secondCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $secondCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $secondCompanyAdmin = $this->customerAdminHelper->assignDefaultData(
            customer: $secondCompanyAdmin,
            dynamicKey: $this->dynamicKey . "2"
        ); // Set variable value
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . "2"
        );
        $this->executeShimsSync($this->mockShimsCompanyDataForCronSync);
        $isDeleted = $this->companyHelper->deleteCompany($firstCompany); // Set variable value
        $this->assertTrue($isDeleted);
        $customerEditMockDataForCompanyReAssign = $this->customerMockDataProvider->getMockDataForCustomerEditFromAdminUi(
            dynamicKey: $this->dynamicKey,
            customer: $firstCompanyAdmin,
            status: CustomerMockDataProvider::CUSTOMER_STATUS_IS_ACTIVE,
            companyId: $secondCompany->getId(),
            erpNumber: $this->dynamicKey . "2"
        ); // Set variable value
        $this->customerHelper->editCustomerFromAdminUI($customerEditMockDataForCompanyReAssign);
        $isCompanyUpdated = $this->companyHelper->saveCompany($secondCompany); // Set variable value
        $this->assertTrue($isCompanyUpdated);
        $updatedCompany = $this->companyHelper->getById($secondCompany->getId()); // Set variable value
        $companyAdminAssertionExpectedMockData = $this->companyMockDataProvider->getCompanyEditFormAdminMockData(
            company: $secondCompany,
            companyAdmin: $secondCompanyAdmin
        ); // Set variable value
        $this->companyAssertion->checkCompanyAdminEditFromAdminAssertions($companyAdminAssertionExpectedMockData, $secondCompanyAdmin, $secondCompanyAdmin, $updatedCompany);
    }
    
        /**
         * testCustomerUpdateCreditTermAndWarehouse method
         * @return void
         */
public function testCustomerUpdateCreditTermAndWarehouse()
    {
        $companyMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($this->dynamicKey); // Set variable value
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($companyMockData); // Set variable value
        $company = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $companyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $companyAdmin = $this->customerAdminHelper->assignDefaultData(
            customer: $companyAdmin,
            dynamicKey: $this->dynamicKey
        ); // Set variable value
        $customerEditMockDataForCompanyReAssign = $this->customerMockDataProvider->getMockDataForCustomerEditFromAdminUi(
            dynamicKey: $this->dynamicKey,
            customer: $companyAdmin,
            status: CustomerMockDataProvider::CUSTOMER_STATUS_IS_ACTIVE,
            companyId: $company->getId(),
            warehouseId: 1,
            creditTerms: 1
        ); // Set variable value
        $this->customerHelper->editCustomerFromAdminUI($customerEditMockDataForCompanyReAssign);
        $isCompanyUpdated = $this->companyHelper->saveCompany($company); // Set variable value
        $this->assertTrue($isCompanyUpdated);
        $updatedCompany = $this->companyHelper->getById($company->getId()); // Set variable value
        $updatedCustomer = $this->customerAdminHelper->getById($companyAdmin->getId()); // Set variable value
        $companyAdminAssertionExpectedMockData = $this->companyMockDataProvider->getCompanyEditFormAdminMockData(
            company: $updatedCompany,
            companyAdmin: $updatedCustomer
        ); // Set variable value
        $this->companyAssertion->checkCompanyAdminEditFromAdminAssertions($companyAdminAssertionExpectedMockData, $updatedCustomer, $updatedCustomer, $updatedCompany);
    }
    
        /**
         * executeShimsSync method
         *
         * @param $shimsMockData
         * @return void
         */
protected function executeShimsSync($shimsMockData)
    {
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($shimsMockData);
    }
}
