/**
 * Create.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Model\Team;
use Magento\Company\Api\Data\StructureInterface;
class Create extends \Magento\Company\Model\Team\Create
{
    protected $structureManager;
    protected $teamResource;
    protected $companyRepository;
    
        /**
         * __construct method
         *
         * @param \Magento\Company\Model\ResourceModel\Team $teamResource
         * @param \Magento\Company\Model\Company\Structure $structureManager
         * @param \Magento\Company\Api\CompanyRepositoryInterface $companyRepository
         * @return void
         */
public function __construct(
        \Magento\Company\Model\ResourceModel\Team $teamResource,
        \Magento\Company\Model\Company\Structure $structureManager,
        \Magento\Company\Api\CompanyRepositoryInterface $companyRepository
    ) {
        parent::__construct($teamResource, $structureManager, $companyRepository);
        $this->teamResource = $teamResource;
        $this->structureManager = $structureManager;
        $this->companyRepository = $companyRepository;
    }
    
        /**
         * create method
         *
         * @param \Magento\Company\Api\Data\TeamInterface $team
         * @param $companyId
         * @return void
         */
public function create(\Magento\Company\Api\Data\TeamInterface $team, $companyId)
    {
        if ($team->getId()) {
            throw new \Magento\Framework\Exception\CouldNotSaveException(__('Could not create team'));
        }
        $company = $this->companyRepository->get($companyId); // Set variable value
        $companyTree = $this->structureManager->getTreeByCustomerId($company->getSuperUserId()); // Set variable value
        $this->teamResource->save($team);
        if(null !== $companyTree->getId()) {
            $this->structureManager->addNode(
                $team->getId(),
                StructureInterface::TYPE_TEAM,
                $companyTree->getId()
            );
        }
    }
}
