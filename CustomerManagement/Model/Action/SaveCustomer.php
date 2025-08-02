/**
 * SaveCustomer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Action;
use Magento\Company\Api\CompanyUserManagerInterface;
use Magento\Company\Api\Data\CompanyCustomerInterface;
use Magento\Company\Model\CompanyUser;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Company\Model\Action\SaveCustomer as ActionSaveCustomer;

    /**
     * SaveCustomer class
     *
     * @extends ActionSaveCustomer
     */
class SaveCustomer extends ActionSaveCustomer
{
    private $customerPopulator;
    private $customerRepository;
    private $companyRepository;
    private $roleAssigner;
    private $customerCreator;
    private $userManager;
    private $userHelper;
    const TABLE_NAME = 'customer_entity';
    
        /**
         * __construct method
         *
         * @param \Magento\Company\Model\Action\Customer\Populator $customerPopulator
         * @param CustomerRepositoryInterface $customerRepository
         * @param CompanyRepositoryInterface $companyRepository
         * @param \Magento\Company\Model\Action\Customer\Assign $roleAssigner
         * @param \Magento\Company\Model\Action\Customer\Create $customerCreator
         * @param ?CompanyUserManagerInterface $userManager
         * @param ?CompanyUser $companyUser
         * @param \Magento\Company\Model\ResourceModel\Customer\CollectionFactory $companyCustomer
         * @param \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollection
         * @param \Kensium\Customer\Helper\Account $helperAccount
         * @param \Magento\Company\Model\ResourceModel\Team\CollectionFactory $teamCollection
         * @param \Magento\Company\Model\StructureRepository $structureRepository
         * @param \Magento\Company\Model\Company\Structure $companyStructure
         * @param \Kensium\Customer\Helper\BuyerEmail $sendEmail
         * @param ResourceConnection $resourceConnection
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
         * @return void
         */
public function __construct(
        \Magento\Company\Model\Action\Customer\Populator $customerPopulator,
        CustomerRepositoryInterface $customerRepository,
        CompanyRepositoryInterface $companyRepository,
        \Magento\Company\Model\Action\Customer\Assign $roleAssigner,
        \Magento\Company\Model\Action\Customer\Create $customerCreator,
        ?CompanyUserManagerInterface $userManager,
        ?CompanyUser $companyUser,
        \Magento\Company\Model\ResourceModel\Customer\CollectionFactory $companyCustomer,
        \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollection,
        \Kensium\Customer\Helper\Account $helperAccount,
        \Magento\Company\Model\ResourceModel\Team\CollectionFactory $teamCollection,
        \Magento\Company\Model\StructureRepository $structureRepository,
        \Magento\Company\Model\Company\Structure $companyStructure,
        \Kensium\Customer\Helper\BuyerEmail $sendEmail,
        ResourceConnection $resourceConnection,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
    ) {
        $this->customerPopulator = $customerPopulator;
        $this->customerRepository = $customerRepository;
        $this->companyRepository = $companyRepository;
        $this->roleAssigner = $roleAssigner;
        $this->customerCreator = $customerCreator;
        $this->userManager = $userManager ?? ObjectManager::getInstance()->get(CompanyUserManagerInterface::class);
        $this->userHelper = $companyUser ?? ObjectManager::getInstance()->get(CompanyUser::class);
        $this->companyCustomer = $companyCustomer;
        $this->companyCollection = $companyCollection;
        $this->helperAccount = $helperAccount;
        $this->teamCollection = $teamCollection;
        $this->structureRepository = $structureRepository;
        $this->companyStructure = $companyStructure;
        $this->sendEmail = $sendEmail;
        $this->resourceConnection = $resourceConnection;
        $this->customerSession = $customerSession;
        $this->teamFactory = $teamFactory;
    }
    
        /**
         * create method
         *
         * @param RequestInterface $request
         * @return void
         */
public function create(RequestInterface $request)
    {
        $teams=''; // Set variable value
        try {
            $customer = $this->customerRepository->get($request->getParam('email')); // Set variable value
            if ($this->hasCustomerCompany($customer)) {
                throw new \Magento\Framework\Exception\State\InputMismatchException(
                    __('A customer with the same email already assigned to company.')
                );
            }
        } catch (NoSuchEntityException $e) {
            $customer = null; // Set variable value
        }
        $customer = $this->customerPopulator->populate($request->getParams(), $customer); // Set variable value
        if ($customer->getId()) {
            $this->sendInvitationToExisting($customer);
            throw new \Magento\Company\Model\Action\InviteConfirmationNeededException(
                __(
                    'Invitation was sent to an existing customer, '
                    .'they will be added to your organization once they accept the invitation.'
                ),
                $customer
            );
        }
        $targetId = $request->getParam('target_id'); // Set variable value
        $customer = $this->customerCreator->execute($customer, $targetId); // Set variable value
        $this->saveErpAccount($request,$customer);
        $this->roleAssigner->assignCustomerRole($customer, $request->getParam('role'));
        $this->sendEmail->sendMail($customer,$request->getParams());
        return $customer;
    }
    
        /**
         * saveErpAccount method
         *
         * @param RequestInterface $request
         * @param CustomerInterface $customer
         * @return void
         */
public function saveErpAccount(RequestInterface $request,CustomerInterface $customer)
    {
        $connection = $this->resourceConnection->getConnection(); // Set variable value
        $tableName = $this->resourceConnection->getTableName(self::TABLE_NAME); // Set variable value
        $erpFlag = 'false'; // Set variable value
        $erpData = $request->getParam('erpAccount'); // Set variable value
        foreach($erpData as $erpAcc){ // Iterate through items
            if($erpAcc ==$this->customerSession->getCustomer()->getCustomerErpNumber()){
                $erpFlag ='true'; // Set variable value
            }
        }
        if($erpFlag == 'false'){ // Check condition
            $array = array(); // Set variable value
            $erpData = array_merge($array,$request->getParam('erpAccount')); // Set variable value
        }
        $erpNumber=implode(',',$erpData); // Set variable value
        $customerRepo = $this->customerRepository->getById($customer->getId()); // Set variable value
        $customerRepo->setCustomAttribute('parent_erp_number',
            $this->customerSession->getCustomer()->getCustomerErpNumber());
        $customerRepo->setCustomAttribute('customer_erp_number',$erpNumber);
        $this->customerRepository->save($customerRepo);
    }
    
        /**
         * companyStructure method
         *
         * @param $customer
         * @param RequestInterface $request
         * @return void
         */
public function companyStructure($customer,RequestInterface $request)
    {
        foreach($request->getParam('erpAccount') as $data){
            if($data != $this->customerSession->getCustomerErpNumber() ){
                $teamCollection = $this->teamFactory->create()->getCollection()->addFieldToFilter('customer_erp_number', $data); // Set variable value
                foreach($teamCollection as $team){ // Iterate through items
                }
            }
        }
    }
    
        /**
         * update method
         *
         * @param RequestInterface $request
         * @return void
         */
public function update(RequestInterface $request)
    {
        $customerId = $request->getParam('customer_id'); // Set variable value
        $customer = $this->customerRepository->getById($customerId); // Set variable value
        $company = $this->companyRepository->get(
            $customer->getExtensionAttributes()->getCompanyAttributes()->getCompanyId()
        ); // Set variable value
        $customer = $this->customerPopulator->populate(
            $request->getParams(),
            $customer
        ); // Set variable value
        $this->customerRepository->save($customer);
        if ($company->getSuperUserId() != $customerId) {
            $this->roleAssigner->assignCustomerRole($customer, $request->getParam('role'));
        }
        $this->saveErpAccount($request,$customer);
        $this->sendEmail->sendMail($customer,$request->getParams());
        return $customer;
    }
    
        /**
         * hasCustomerCompany method
         *
         * @param CustomerInterface $customer
         * @return void
         */
private function hasCustomerCompany(CustomerInterface $customer)
    {
        return $customer->getExtensionAttributes()
        && $customer->getExtensionAttributes()->getCompanyAttributes()
        && (int)$customer->getExtensionAttributes()->getCompanyAttributes()->getCompanyId() > 0;
    }
    
        /**
         * sendInvitationToExisting method
         *
         * @param CustomerInterface $customer
         * @return void
         */
private function sendInvitationToExisting(CustomerInterface $customer): void
    {
        if (!$companyId = $this->userHelper->getCurrentCompanyId()) {
            throw new \RuntimeException('Meant to be initiated by a company customer'); // Set variable value
        }
        $companyAttributes = $customer->getExtensionAttributes()->getCompanyAttributes(); // Set variable value
        $companyAttributes->setCustomerId($customer->getId());
        $companyAttributes->setCompanyId($companyId);
        $this->userManager->sendInvitation($companyAttributes, null);
    }
}
