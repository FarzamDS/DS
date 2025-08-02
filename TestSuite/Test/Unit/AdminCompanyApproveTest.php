/**
 * AdminCompanyApproveTest.php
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

    /**
     * AdminCompanyApproveTest class
     *
     * @extends TestCase
     */
class AdminCompanyApproveTest extends TestCase
{
    protected $dynamicKey;
    protected $companyRegisterFormFrontendMockData;
    protected $mockApprovalDataForAdminApproveCompany;
    protected $companyAssertion;
    protected $companyMockDataProvider;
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
        $this->customerAdminHelper = $objectManager->get(
            CustomerAdmin::class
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
         * testAdminCompanyApprove method
         * @return void
         */
public function testAdminCompanyApprove()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->customerAdminHelper->assignDefaultData(
            customer: $newCompanyAdmin,
            dynamicKey: $this->dynamicKey
        );
        $newCompanyAdmin = $this->companyHelper->getCompanyAdmin($newCompany); // Set variable value
        $this->mockApprovalDataForAdminApproveCompany = $this->companyMockDataProvider->getCompanyEditFormAdminMockData(
            status: MagentoCompany::STATUS_APPROVED,
            company: $newCompany,
            companyAdmin: $newCompanyAdmin
        );
        $this->companyHelper->approveCompanyFromAdmin($this->mockApprovalDataForAdminApproveCompany);
        $magentoCompanyAfterUpdate = $this->companyHelper->getCompanyByCompanyEmail($this->mockApprovalDataForAdminApproveCompany["general"]["company_email"]); // Set variable value
        $companyAdminAfterUpdate = $this->companyHelper->getCompanyAdmin($magentoCompanyAfterUpdate); // Set variable value
        $this->companyAssertion->companyApproveAdminAssertion(
            mockDataForAdminApproveCompany: $this->mockApprovalDataForAdminApproveCompany,
            magentoCompanyBeforeApproval: $newCompany,
            magentoCompanyAdminBeforeApproval: $newCompanyAdmin,
            magentoCompanyAfterApproval: $magentoCompanyAfterUpdate,
            magentoCompanyAdminAfterApproval: $companyAdminAfterUpdate
        );
    }
}
