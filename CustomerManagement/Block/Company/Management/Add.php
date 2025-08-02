/**
 * Add.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Company\Management;
use DS\CustomerManagement\Helper\Account;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Company\Api\RoleManagementInterface;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Model\ResourceModel\Company\CollectionFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Company\Model\ResourceModel\Structure\CollectionFactory as StructureCollectionFactory;
use Magento\Company\Block\Company\Management\Add as ManagementAdd;

    /**
     * Add class
     *
     * @extends ManagementAdd
     */
class Add extends ManagementAdd
{
    private $userContext;
    private $customerRepository;
    private $roleManagement;
    private $companyCollection;
    private $customerSession;
    private $helperAccount;
    private $structureCollection;
    private $teamRepository;
    private $companyManagement;
    private $companyRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param UserContextInterface $userContext
         * @param CustomerRepositoryInterface $customerRepository
         * @param RoleManagementInterface $roleManagement
         * @param CollectionFactory $companyCollection
         * @param Session $customerSession
         * @param Account $helperAccount
         * @param StructureCollectionFactory $structureCollection
         * @param TeamRepositoryInterface $teamRepository
         * @param CompanyManagementInterface $companyManagement
         * @param CompanyRepositoryInterface $companyRepository
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        UserContextInterface $userContext,
        CustomerRepositoryInterface $customerRepository,
        RoleManagementInterface $roleManagement,
        CollectionFactory $companyCollection,
        Session $customerSession,
        Account $helperAccount,
        StructureCollectionFactory $structureCollection,
        TeamRepositoryInterface $teamRepository,
        CompanyManagementInterface $companyManagement,
        CompanyRepositoryInterface $companyRepository,
        array $data = []
    ) {
        Template::__construct($context, $data); // Set variable value
        $this->userContext = $userContext;
        $this->customerRepository = $customerRepository;
        $this->roleManagement = $roleManagement;
        $this->companyCollection = $companyCollection;
        $this->customerSession = $customerSession;
        $this->helperAccount = $helperAccount;
        $this->structureCollection = $structureCollection;
        $this->teamRepository = $teamRepository;
        $this->companyManagement = $companyManagement;
        $this->companyRepository = $companyRepository;
    }
    
        /**
         * getRoles method
         * @return void
         */
public function getRoles()
    {
        $customer = $this->customerRepository->getById($this->userContext->getUserId()); // Set variable value
        $companyId = $customer->getExtensionAttributes()->getCompanyAttributes()->getCompanyId(); // Set variable value
        return $this->roleManagement->getRolesByCompanyId($companyId);
    }
    
        /**
         * getERPAccounts method
         * @return void
         */
public function getERPAccounts()
    {
        $customer = $this->customerSession->getCustomer(); // Set variable value
        $teamAcc = []; // Set variable value
        $companyId = $this->companyManagement->getByCustomerId($customer->getId())->getId(); // Set variable value
        $company = $this->companyRepository->get($companyId); // Set variable value
        $master = $this->customerRepository->getById($company->getSuperUserId()); // Set variable value
        $masterErp = $master->getCustomAttribute('customer_erp_number')->getValue(); // Set variable value
        $teamAcc[$masterErp] = $company->getCompanyName();
        $structureCollection = $this->structureCollection->create()->getItems(); // Set variable value
        $customerErpArray = explode(',', $customer->getCustomerErpNumber()); // Set variable value
        foreach ($structureCollection as $structure) { // Iterate through items
            if ($structure->getEntityType() == '1') {
                $team = $this->teamRepository->get($structure->getEntityId()); // Set variable value
                if(in_array($team->getParentErpNumber(), $customerErpArray)){
                    if ($team->getStatus() == '1') {
                        $teamAcc[$team->getCustomerErpNumber()] = $team->getName();
                    }
                }
            }
        }
        return $teamAcc;
    }
}
