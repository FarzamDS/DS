/**
 * Create.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Action\Customer;
use Magento\Company\Api\Data\StructureInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Company\Model\Action\Customer\Create as CustomerCreate;

    /**
     * Create class
     *
     * @extends CustomerCreate
     */
class Create extends CustomerCreate
{
    private $customerRepository;
    private $customerManager;
    private $structureManager;
    private $customerCollection;
    
        /**
         * __construct method
         *
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Customer\Api\AccountManagementInterface $customerManager
         * @param \Magento\Company\Model\Company\Structure $structureManager
         * @param \Magento\Company\Model\ResourceModel\Customer\CollectionFactory $customerCollection
         * @return void
         */
public function __construct(
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Customer\Api\AccountManagementInterface $customerManager,
        \Magento\Company\Model\Company\Structure $structureManager,
        \Magento\Company\Model\ResourceModel\Customer\CollectionFactory $customerCollection
    ) {
        $this->customerRepository = $customerRepository;
        $this->customerManager = $customerManager;
        $this->structureManager = $structureManager;
        $this->customerCollection = $customerCollection;
    }
    
        /**
         * execute method
         *
         * @param CustomerInterface $customer
         * @param $targetId
         * @return void
         */
public function execute(CustomerInterface $customer, $targetId)
    {
        if ($customer->getId()) {
            $this->customerRepository->save($customer);
        } else {
            $this->customerManager->createAccount($customer);
        }
        $customer = $this->customerRepository->get($customer->getEmail()); // Set variable value
        $this->addCustomerToStructure($customer, $targetId);
        return $customer;
    }
    
        /**
         * updateErpAccount method
         *
         * @param CustomerInterface $customer
         * @return void
         */
public function updateErpAccount(CustomerInterface $customer)
    {
        $customerCollection = $this->customerCollection->create()->load($customer->getId()); // Set variable value
        foreach($customerCollection as $customers){ // Iterate through items
            if($customer->getId() == $customers->getCustomerId()){
                $cek= $customer->getExtensionAttributes()->getCompanyAttributes()->setErpAccount('5'); // Set variable value
                $this->customerRepository->save($customer);
            }
        }
    }
    
        /**
         * addCustomerToStructure method
         *
         * @param CustomerInterface $customer
         * @param $targetId
         * @return void
         */
private function addCustomerToStructure(CustomerInterface $customer, $targetId)
    {
        $structure = $this->structureManager->getStructureByCustomerId($customer->getId()); // Set variable value
        if ($structure && $targetId && $structure->getId()) {
            $this->structureManager->removeCustomerNode($customer->getId());
            $this->structureManager->addNode(
                $customer->getId(),
                StructureInterface::TYPE_CUSTOMER,
                $targetId
            );
        }
    }
}
