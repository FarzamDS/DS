/**
 * AdminCustomerCreateTest.php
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
use DS\TestSuite\Helper\CustomerAssertion;

    /**
     * AdminCustomerCreateTest class
     *
     * @extends TestCase
     */
class AdminCustomerCreateTest extends TestCase
{
    protected $dynamicKey;
    protected $companyRegisterFormFrontendMockData;
    protected $mockApprovalDataForAdminApproveCompany;
    protected $companyAssertion;
    protected $companyMockDataProvider;
    protected $testSuiteCustomerHelper;
    protected $customerMockDataProvider;
    protected $customerAssertion;
    protected $customerAdminHelper;
    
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
        $this->testSuiteCustomerHelper = $objectManager->get(
            Customer::class
        );
        $this->customerAdminHelper = $objectManager->get(
            CustomerAdmin::class
        );
        $this->customerMockDataProvider = $objectManager->get(
            CustomerMockDataProvider::class
        );
        $this->customerAssertion = $objectManager->get(
            CustomerAssertion::class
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
         * testAdminCustomerCreate method
         * @return void
         */
public function testAdminCustomerCreate()
    {
        $companyCreateMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($this->dynamicKey); // Set variable value
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($companyCreateMockData); // Set variable value
        $company = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $companyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $companyAdmin = $this->customerAdminHelper->assignDefaultData(
            customer: $companyAdmin,
            dynamicKey: $this->dynamicKey
        ); // Set variable value
        $mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . ""
        ); // Set variable value
        $this->executeShimsSync($mockShimsCompanyDataForCronSync);
        $customerCreateFromAdminMockData = $this->customerMockDataProvider->getMockCreateCustomerAdminUIFormData(
            dynamicKey: $this->dynamicKey,
            company: $company
        ); // Set variable value
        $this->testSuiteCustomerHelper->createCustomerFromAdminUI($customerCreateFromAdminMockData);
        $newCustomerDataModel = $this->testSuiteCustomerHelper->getByEmail($customerCreateFromAdminMockData["customer"]["email"]); // Set variable value
        $newCustomerModel = $this->testSuiteCustomerHelper->getById($newCustomerDataModel->getId()); // Set variable value
        $this->assertNotNull($newCustomerModel);
        $this->customerAssertion->checkNewCustomerAssertion(
            $newCustomerModel
        );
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
