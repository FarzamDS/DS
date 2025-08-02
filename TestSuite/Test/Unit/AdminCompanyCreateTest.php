/**
 * AdminCompanyCreateTest.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Test\Unit;
use DS\TestSuite\Helper\Company;
use Magento\Framework\App\Bootstrap;
use Magento\Company\Model\Company as MagentoCompany;
use DS\TestSuite\Helper\CompanyAssertion;
use DS\TestSuite\Helper\CompanyDataProvider;
use DS\TestSuite\Helper\CompanyMockDataProvider;
use DS\TestSuite\Helper\CustomerAdmin;
use DS\TestSuite\Helper\ShimsCompany;
use DS\TestSuite\Helper\ShimsMockDataProvider;

    /**
     * AdminCompanyCreateTest class
     *
     * @extends TestCase
     */
class AdminCompanyCreateTest extends TestCase
{
    protected $dynamicKey;
    protected $companyRegisterFormFrontendMockData;
    protected $mockApprovalDataForAdminApproveCompany;
    protected $companyAssertion;
    protected $companyMockDataProvider;
    protected $customerAdminHelper;
    protected $shimsCompanyHelper;
    protected $shimsMockDataProvider;
    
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
         * testAdminCompanyCreate method
         * @return void
         */
public function testAdminCompanyCreate()
    {
        $mockCompanyCreateData = $this->companyMockDataProvider->getMockDataForCreateCompanyAdminUI($this->dynamicKey); // Set variable value
        $this->companyHelper->addNewCompanyFromAdminUI($mockCompanyCreateData);
        $newCompany = $this->companyHelper->getCompanyByCompanyEmail($mockCompanyCreateData["general"]["company_email"]); // Set variable value
        $newCompanyAdmin = $this->companyHelper->getCompanyAdmin($newCompany); // Set variable value
        $companyAdmin = $this->customerAdminHelper->assignDefaultData(
            customer: $newCompanyAdmin,
            dynamicKey: $this->dynamicKey
        ); // Set variable value
        $mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . "",
            accountEmail: $mockCompanyCreateData["general"]["company_email"],
            accountName: $mockCompanyCreateData["general"]["company_name"]
        ); // Set variable value
        $this->executeShimsSync($mockShimsCompanyDataForCronSync);
        $updatedCompany = $this->companyHelper->getCompanyByCompanyEmail($mockCompanyCreateData["general"]["company_email"]); // Set variable value
        $updatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($updatedCompany); // Set variable value
        $this->companyAssertion->companyCreateNewFromAdminAssertion(
            mockCompanyCreateData: $mockCompanyCreateData,
            newCompany: $updatedCompany,
            newCompanyAdmin: $updatedCompanyAdmin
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
