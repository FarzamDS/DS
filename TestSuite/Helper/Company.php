/**
 * Company.php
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
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\RequestInterface;
use Kensium\Customer\Controller\Account\CreatePost;
use Magento\Framework\App\State;
use Magento\Company\Api\Data\CompanyInterfaceFactory;
use DS\TestSuite\Helper\CustomerAdmin;
use Magento\Company\Api\CompanyRepositoryInterface;
use Kensium\Customer\Controller\Adminhtml\Index\SaveCompany;
use Magento\Company\Model\Company as MagentoCompany;
use Magento\Backend\App\Action\Context as AdminContext;
use Magento\Framework\App\Action\Context as FrontendContext;
use Magento\Company\Model\CompanyContext;
use Kensium\Customer\Controller\Customer\Create as KensiumCustomerCreateController;
use Kensium\Customer\Model\UpdateCustomer;

    /**
     * Company class
     *
     * @extends AbstractHelper
     */
class Company extends AbstractHelper
{
    public $request;
    public $state;
    public $createPost;
    protected $companyDataFactory;
    protected $customerAdminHelper;
    protected $companyRepository;
    protected $updateCustomer;
    
        /**
         * __construct method
         *
         * @param Context                    $context
         * @param RequestInterface           $request
         * @param State                      $state
         * @param CompanyInterfaceFactory    $companyDataFactory
         * @param CustomerAdmin              $customerAdminHelper
         * @param CompanyRepositoryInterface $companyRepository
         * @param UpdateCustomer             $updateCustomer
         * @return void
         */
public function __construct(
        Context                    $context,
        RequestInterface           $request,
        State                      $state,
        CompanyInterfaceFactory    $companyDataFactory,
        CustomerAdmin              $customerAdminHelper,
        CompanyRepositoryInterface $companyRepository,
        UpdateCustomer             $updateCustomer
    )
    {
        parent::__construct($context);
        $this->state = $state;
        $this->request = $request;
        $this->companyDataFactory = $companyDataFactory;
        $this->customerAdminHelper = $customerAdminHelper;
        $this->companyRepository = $companyRepository;
        $this->updateCustomer = $updateCustomer;
    }
    
        /**
         * createCompanyAndCompanyAdminFrontend method
         *
         * @param $companyData = []
         * @return void
         */
public function createCompanyAndCompanyAdminFrontend($companyData = [])
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        try {
            $state->setAreaCode("frontend");
        } catch (\Exception $e) {
        }
        if (empty($companyData)) {
            $companyData = $this->getCustomerData(); // Set variable value
        }
        $this->request->setPostValue($companyData);
        $createPostController = $objectManager->get(CreatePost::class); // Set variable value
        $createPostController->setRequestObject($this->request);
        try {
            $createPostController->execute(true);
        } catch (\Exception $e) {
            print_r("\n[test suite] createCompanyError: " . $e->getMessage() . "\n");
            return false;
        }
        $company = $this->getCompanyByCompanyEmail($companyData["email"]); // Set variable value
        $companyAdmin = null; // Set variable value
        if (!empty($company)) {
            $companyAdminId = $company->getSuperUserId(); // Set variable value
            $companyAdmin = $this->customerAdminHelper->getById($companyAdminId); // Set variable value
        }
        return [
            "magentoCompany" => $company,
            "magentoCompanyAdmin" => $companyAdmin
        ];
    }
    
        /**
         * getCompanyByCompanyEmail method
         *
         * @param $companyEmail
         * @return void
         */
public function getCompanyByCompanyEmail($companyEmail)
    {
        try {
            return $this->companyDataFactory->create()->load($companyEmail, "company_email");
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * setFields method
         *
         * @param $fields
         * @param $company
         * @return void
         */
public function setFields($fields, $company)
    {
        if (!empty($fields)) {
            foreach ($fields as $fieldCode => $fieldValue) { // Iterate through items
                $company->setData($fieldCode, $fieldValue); // Set variable value
            }
        }
        $this->companyRepository->save($company);
    }
    
        /**
         * getCompanyAdmin method
         *
         * @param $magentoCompany
         * @return void
         */
public function getCompanyAdmin($magentoCompany)
    {
        $companyAdminId = $magentoCompany->getSuperUserId(); // Set variable value
        return $this->customerAdminHelper->getById($companyAdminId);
    }
    
        /**
         * approveCompanyFromAdmin method
         *
         * @param $companyData
         * @return void
         */
public function approveCompanyFromAdmin($companyData)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        try {
            $state->setAreaCode("adminhtml");
        } catch (\Exception $e) {
        }
        if (empty($companyData)) {
            $companyData = $this->getCompanyDataForApproval(); // Set variable value
        }
        $this->request->setPostValue($companyData);
        $this->request->setParam("id", $companyData["id"]);
        $adminContext = $objectManager->create(AdminContext::class, [
            "request" => $this->request
        ]); // Set variable value
        $saveCompanyController = $objectManager->create(SaveCompany::class, [
            "context" => $adminContext
        ]); // Set variable value
        try {
            $saveCompanyController->execute();
        } catch (\Exception $e) {
            print_r("\n[test suite] approveCompanyAdminError=> " . $e->getMessage() . "\n");
            return false;
        }
    }
    
        /**
         * updateErpNumberForCompanyAdmin method
         *
         * @param $erpNumber
         * @param $customer
         * @return void
         */
public function updateErpNumberForCompanyAdmin($erpNumber, $customer)
    {
        $this->customerAdminHelper->updateErpNumberForCustomer($erpNumber, $customer);
    }
    
        /**
         * createBuyerAccount method
         *
         * @param $mockDataForBuyer
         * @param $company
         * @param $companyAdmin
         * @return void
         */
public function createBuyerAccount($mockDataForBuyer, $company, $companyAdmin)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $this->request->setPostValue($mockDataForBuyer);
        $frontendContext = $objectManager->create(FrontendContext::class, [
            "request" => $this->request
        ]); // Set variable value
        $createBuyerController = $objectManager->create(KensiumCustomerCreateController::class, [
            "context" => $frontendContext
        ]); // Set variable value
        try {
            $createBuyerController->execute(
                companyAdminId: $companyAdmin->getId()
            );
        } catch (\Exception $e) {
            print_r("\n[test suite] createCompanyError: " . $e->getMessage() . "\n");
            return false;
        }
    }
    
        /**
         * createSubAccount method
         *
         * @param $companyAdminId
         * @param $companyData
         * @return void
         */
public function createSubAccount($companyAdminId, $companyData)
    {
        try {
            $this->updateCustomer->createSubaccount($companyAdminId, $companyData);
        } catch (\Exception $e) {
            print_r("\n[test suite] createSubAccountError: " . $e->getMessage() . "\n");
        }
    }
    
        /**
         * deleteCompany method
         *
         * @param $company
         * @return void
         */
public function deleteCompany($company)
    {
        try {
            $this->companyRepository->deleteById($company->getId());
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
    
        /**
         * saveCompany method
         *
         * @param $company
         * @return void
         */
public function saveCompany($company)
    {
        try {
            $this->companyRepository->save($company);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
    
        /**
         * getById method
         *
         * @param $companyId
         * @return void
         */
public function getById($companyId)
    {
        try {
            $company = $this->companyRepository->get($companyId); // Set variable value
            return $company;
        } catch (\Exception $e) {
            return null;
        }
    }
    
        /**
         * addNewCompanyFromAdminUI method
         *
         * @param $mockCompanyCreateAdminUIFormData
         * @return void
         */
public function addNewCompanyFromAdminUI($mockCompanyCreateAdminUIFormData){
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        try {
            $state->setAreaCode("adminhtml");
        } catch (\Exception $e) {
        }
        $this->request->setPostValue($mockCompanyCreateAdminUIFormData);
        $adminContext = $objectManager->create(AdminContext::class, [
            "request" => $this->request
        ]); // Set variable value
        $saveCompanyController = $objectManager->create(SaveCompany::class, [
            "context" => $adminContext
        ]); // Set variable value
        try {
            $saveCompanyController->execute();
        } catch (\Exception $e) {
            print_r("\n[test suite] addNewCompanyFromAdminUI=> " . $e->getMessage() . "\n");
            return false;
        }        
    }
}
