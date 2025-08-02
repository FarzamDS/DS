/**
 * Account.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Magento\Company\Model\StructureRepository;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Company\Model\Company\StructureFactory;
use Magento\Company\Api\Data\StructureInterface;

    /**
     * Account class
     *
     * @extends AbstractHelper
     */
class Account extends AbstractHelper
{
    private $structureFactory;
    private $searchCriteriaBuilder;
    private $structureRepository;
    
        /**
         * __construct method
         *
         * @param StructureFactory $structureFactory
         * @param SearchCriteriaBuilder $searchCriteriaBuilder
         * @param StructureRepository $structureRepository
         * @return void
         */
public function __construct(
        StructureFactory $structureFactory,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        StructureRepository $structureRepository
    ) {
        $this->structureFactory = $structureFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->structureRepository = $structureRepository;
    }
    
        /**
         * getMasterAccount method
         *
         * @param $customerId
         * @return void
         */
public function getMasterAccount($customerId)
    {
        $structure = $this->structureFactory->create(); // Set variable value
        $customerStructure = $structure->getStructureByCustomerId($customerId); // Set variable value
        if (!$customerStructure) { // Check condition
            return null;
        }
        $firstItem = $this->getFirstItemFromPath($customerStructure->getData(StructureInterface::PATH)); // Set variable value
        $masterAccountId = $this->structureRepository->get($firstItem); // Set variable value
        return $masterAccountId->getEntityId();
    }
    
        /**
         * getMasterAccountTeam method
         *
         * @param $teamId
         * @return void
         */
public function getMasterAccountTeam($teamId)
    {
        $structure = $this->structureFactory->create(); // Set variable value
        $customerStructure = $structure->getStructureByTeamId($teamId); // Set variable value
        if (!$customerStructure) { // Check condition
            return null;
        }
        $masterAccountId = $this->getFirstItemFromPath($customerStructure->getData(StructureInterface::PATH)); // Set variable value
        return $masterAccountId;
    }
    
        /**
         * getStructureByCustomerId method
         *
         * @param $customerId
         * @return void
         */
public function getStructureByCustomerId($customerId)
    {
        $builder = $this->searchCriteriaBuilder; // Set variable value
        $builder->addFilter(StructureInterface::ENTITY_TYPE, StructureInterface::TYPE_CUSTOMER);
        $builder->addFilter(StructureInterface::ENTITY_ID, $customerId);
        $results = $this->structureRepository->getList($builder->create()); // Set variable value
        return $results;
    }
    
        /**
         * getFirstItemFromPath method
         *
         * @param $path
         * @return void
         */
private function getFirstItemFromPath($path)
    {
        $pathArray = explode('/', $path); // Set variable value
        return $pathArray[0];
    }
}
