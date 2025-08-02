/**
 * ShimsCompanySyncTest.php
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
use DS\TestSuite\Helper\ShimsCompanySyncAssertion;
use DS\TestSuite\Helper\CompanyMockDataProvider;
use DS\TestSuite\Helper\ShimsMockDataProvider;
use Magento\Customer\Model\Session as CustomerSession;
use DS\TestSuite\Helper\Customer as KensiumTestSuiteCustomerHelper;

    /**
     * ShimsCompanySyncTest class
     *
     * @extends TestCase
     */
class ShimsCompanySyncTest extends TestCase
{
    protected $dynamicKey;
    protected $companyHelper;
    protected $objectManager;
    protected $companyMockDataProvider;
    protected $companyRegisterFormFrontendMockData;
    protected $shimsMockDataProvider;
    protected $mockShimsCompanyDataForCronSync;
    protected $shimsCompanySyncAssertion;
    protected $customerSession;
    protected $testSuiteCustomerHelper;
    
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
        $this->shimsCompanyHelper = $objectManager->get(
            ShimsCompany::class
        );
        $this->shimsMockDataProvider = $objectManager->get(
            ShimsMockDataProvider::class
        );
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountEmail: $this->companyRegisterFormFrontendMockData["email"]
        );
        $this->shimsCompanySyncAssertion = $objectManager->get(
            ShimsCompanySyncAssertion::class
        );
        $this->customerSession = $objectManager->get(
            CustomerSession::class
        );
        $this->testSuiteCustomerHelper = $objectManager->get(
            KensiumTestSuiteCustomerHelper::class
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
         * testShimsCompanySyncCronForNewAccount method
         * @return void
         */
public function testShimsCompanySyncCronForNewAccount()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getCompanyByCompanyEmail($this->mockShimsCompanyDataForCronSync["customers"][0]["account_email"]); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testShimsCompanySyncCronByAccountEmail method
         * @return void
         */
public function testShimsCompanySyncCronByAccountEmail()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountEmail: $this->companyRegisterFormFrontendMockData["email"]
        );
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getCompanyByCompanyEmail($this->mockShimsCompanyDataForCronSync["customers"][0]["account_email"]); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testShimsCompanySyncCronByShimsId method
         * @return void
         */
public function testShimsCompanySyncCronByShimsId()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->companyHelper->updateErpNumberForCompanyAdmin(
            erpNumber: $this->dynamicKey,
            customer: $newCompanyAdmin
        );
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . ""
        );
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getCompanyByCompanyEmail($this->mockShimsCompanyDataForCronSync["customers"][0]["account_email"]); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testShimsCompanySyncCronByMagentoId method
         * @return void
         */
public function testShimsCompanySyncCronByMagentoId()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            magentoId: $newCompany->getId()
        );
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getById($newCompany->getId()); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testShimsCompanySyncCronByMagentoCustomerId method
         * @return void
         */
public function testShimsCompanySyncCronByMagentoCustomerId()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            magentoCustomerId: $newCompanyAdmin->getId()
        );
        $this->shimsCompanyHelper->syncCompanyAdminFromShims($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getById($newCompany->getId()); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testShimsCompanySyncCronByShimsIdWithBuyers method
         * @return void
         */
public function testShimsCompanySyncCronByShimsIdWithBuyers()
    {
        $companyAndAdminResult = $this->createCompanyAndAdminFromFrontend(
            $this->companyRegisterFormFrontendMockData
        ); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->companyHelper->updateErpNumberForCompanyAdmin(
            erpNumber: $this->dynamicKey,
            customer: $newCompanyAdmin
        );
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . ""
        );
        $this->customerSession->setFirstname("Shopupply Corp");
        $this->customerSession->setEmail("test@shop.com");
        $mockDataForBuyer = $this->getMockDataForCreateBuyerAccount(
            $newCompany,
            $newCompanyAdmin
        ); // Set variable value
        $this->addNewBuyer(
            $mockDataForBuyer,
            $newCompany,
            $newCompanyAdmin
        );
        $this->executeShimsSync($this->mockShimsCompanyDataForCronSync);
        $shimsAccountEmail = $this->mockShimsCompanyDataForCronSync["customers"][0]["account_email"]; // Set variable value
        $shimsUpdatedCompany = $this->getUpdatedCompanyByShimsEmail($shimsAccountEmail); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->getCompanyAdminFromCompany($shimsUpdatedCompany); // Set variable value
        $this->executeShimsSyncAssertion(
            $this->mockShimsCompanyDataForCronSync,
            $shimsUpdatedCompany,
            $shimsUpdatedCompanyAdmin
        );
    }
    
        /**
         * addNewBuyer method
         *
         * @param $mockDataForBuyer
         * @param $newCompany
         * @param $newCompanyAdmin
         * @return void
         */
protected function addNewBuyer($mockDataForBuyer, $newCompany, $newCompanyAdmin)
    {
        $this->companyHelper->createBuyerAccount($mockDataForBuyer, $newCompany, $newCompanyAdmin);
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
    
        /**
         * getUpdatedCompanyByShimsEmail method
         *
         * @param $shimsEmail
         * @return void
         */
protected function getUpdatedCompanyByShimsEmail($shimsEmail)
    {
        return $this->companyHelper->getCompanyByCompanyEmail($shimsEmail);
    }
    
        /**
         * getCompanyAdminFromCompany method
         *
         * @param $company
         * @return void
         */
protected function getCompanyAdminFromCompany($company)
    {
        return $this->companyHelper->getCompanyAdmin($company);
    }
    
        /**
         * executeShimsSyncAssertion method
         *
         * @param $shimsCronSyncMockData
         * @param $shimsUpdatedCompany
         * @param $shimsUpdatedCompanyAdmin
         * @return void
         */
protected function executeShimsSyncAssertion($shimsCronSyncMockData, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin)
    {
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($shimsCronSyncMockData, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * createCompanyAndAdminFromFrontend method
         *
         * @param $companyAndAdminData
         * @return void
         */
protected function createCompanyAndAdminFromFrontend($companyAndAdminData)
    {
        return $this->companyHelper->createCompanyAndCompanyAdminFrontend($companyAndAdminData);
    }
    
        /**
         * getMockDataForCreateBuyerAccount method
         *
         * @param $company
         * @param $companyAdmin
         * @return void
         */
protected function getMockDataForCreateBuyerAccount($company, $companyAdmin)
    {
        return $this->companyMockDataProvider->getMockDataForCreateBuyerFrontend(
            dynamicKey: $this->dynamicKey,
            erpNumber: $this->dynamicKey,
            company: $company
        );
    }
    
        /**
         * getMockDataForCreateSubAccount method
         * @return void
         */
public function getMockDataForCreateSubAccount()
    {
        return $this->companyMockDataProvider->getMockDataForCreateSubAccount(
            dynamicKey: $this->dynamicKey . "",
            erpNumber: $this->dynamicKey . "",
            parentErpNumber: $this->dynamicKey . ""
        );
    }
    
        /**
         * addNewSubAccount method
         *
         * @param $companyAdminId
         * @param $companyMockData
         * @return void
         */
protected function addNewSubAccount($companyAdminId, $companyMockData)
    {
        $this->companyHelper->createSubAccount($companyAdminId, $companyMockData);
    }
    
        /**
         * testShimsReSyncForCompany method
         * @return void
         */
public function testShimsReSyncForCompany()
    {
        $companyAndAdminResult = $this->companyHelper->createCompanyAndCompanyAdminFrontend($this->companyRegisterFormFrontendMockData); // Set variable value
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountEmail: $this->companyRegisterFormFrontendMockData["email"]
        );
        $this->executeShimsSync($this->mockShimsCompanyDataForCronSync);
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountEmail: $this->companyRegisterFormFrontendMockData["email"],
            accountNumber: $this->dynamicKey . ""
        );
        $this->executeShimsSync($this->mockShimsCompanyDataForCronSync);
        $shimsUpdatedCompany = $this->companyHelper->getCompanyByCompanyEmail($this->mockShimsCompanyDataForCronSync["customers"][0]["account_email"]); // Set variable value
        $shimsUpdatedCompanyAdmin = $this->companyHelper->getCompanyAdmin($shimsUpdatedCompany); // Set variable value
        $this->shimsCompanySyncAssertion->shimsCompanySyncCronAssertion($this->mockShimsCompanyDataForCronSync, $shimsUpdatedCompany, $shimsUpdatedCompanyAdmin);
    }
    
        /**
         * testAddBuyerFrontend method
         * @return void
         */
public function testAddBuyerFrontend()
    {
        $companyAndAdminResult = $this->createCompanyAndAdminFromFrontend(
            $this->companyRegisterFormFrontendMockData
        ); // Set variable value
        $newCompany = $companyAndAdminResult["magentoCompany"]; // Set variable value
        $newCompanyAdmin = $companyAndAdminResult["magentoCompanyAdmin"]; // Set variable value
        $this->companyHelper->updateErpNumberForCompanyAdmin(
            erpNumber: $this->dynamicKey,
            customer: $newCompanyAdmin
        );
        $this->mockShimsCompanyDataForCronSync = $this->shimsMockDataProvider->getMockShimsCompanyDataForCronSync(
            dynamicKey: $this->dynamicKey,
            accountNumber: $this->dynamicKey . ""
        );
        $this->executeShimsSync($this->mockShimsCompanyDataForCronSync);
        $this->customerSession->setFirstname("Shopupply Corp");
        $this->customerSession->setEmail("test@shop.com");
        $mockDataForBuyer = $this->getMockDataForCreateBuyerAccount(
            $newCompany,
            $newCompanyAdmin
        ); // Set variable value
        $this->addNewBuyer(
            $mockDataForBuyer,
            $newCompany,
            $newCompanyAdmin
        );
        $buyer = $this->testSuiteCustomerHelper->getByEmail($mockDataForBuyer["email"]); // Set variable value
        $buyer = $this->testSuiteCustomerHelper->getById($buyer->getId()); // Set variable value
        $this->assertNotNull(
            $buyer
        );
        $this->shimsCompanySyncAssertion->checkBuyerAssertion(
            $buyer
        );
    }
}
