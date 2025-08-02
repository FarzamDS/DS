/**
 * CompanyRegistrationTest.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Test\Unit;
use Magento\Framework\App\ObjectManager;
use DS\TestSuite\Helper\Company;
use DS\TestSuite\Helper\ShimsCompany;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\Customer;
use Magento\Framework\App\Bootstrap;
use Magento\Company\Model\Company as MagentoCompany;
use DS\TestSuite\Helper\CompanyAssertion;
use DS\TestSuite\Helper\CompanyMockDataProvider;

    /**
     * CompanyRegistrationTest class
     *
     * @extends TestCase
     */
class CompanyRegistrationTest extends TestCase
{
    protected $companyHelper;
    protected $objectManager;
    protected $companyRegisterFormFrontendMockData;
    protected $companyAssertion;
    protected $companyMockDataProvider;
    
        /**
         * setUp method
         * @return void
         */
protected function setUp(): void
    {
        $bootstrap = Bootstrap::create(BP, $_SERVER); // Set variable value
        $objectManager = $bootstrap->getObjectManager(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        $state->setAreaCode("frontend");
        $dynamicKey = time(); // Set variable value
        $this->companyHelper = $objectManager->get(
            Company::class
        );
        $this->companyMockDataProvider = $objectManager->get(
            CompanyMockDataProvider::class
        );
        $this->companyRegisterFormFrontendMockData = $this->companyMockDataProvider->getCompanyRegisterFormFrontendMockData($dynamicKey);
        $this->companyAssertion = $objectManager->get(
            CompanyAssertion::class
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
         * testCompanyRegisterFrontend method
         * @return void
         */
public function testCompanyRegisterFrontend()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $companyAndAdminResult = $this->companyAssertion->companyRegisterFrontendAssertion($this->companyRegisterFormFrontendMockData, $newCompany, $newCompanyAdmin); // Set variable value
    }
}
