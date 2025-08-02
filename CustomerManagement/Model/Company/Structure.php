/**
 * Structure.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Model\Company;
use Magento\Company\Api\Data\CompanyCustomerInterface;
use Magento\Company\Api\Data\StructureInterface;
use Magento\Company\Api\Data\TeamInterface;
use Magento\Framework\Exception\LocalizedException;
class Structure extends \Magento\Company\Model\Company\Structure
{
    protected $tree;
    protected $structureFactory;
    protected $structureRepository;
    protected $searchCriteriaBuilder;
    protected $teamRepository;
    protected $customerRepositoryInterface;
    protected $treesByIds = []; // Set variable value
    
        /**
         * __construct method
         *
         * @param \Magento\Company\Model\ResourceModel\Structure\Tree $tree
         * @param \Magento\Company\Api\Data\StructureInterfaceFactory $structureFactory
         * @param \Magento\Company\Model\StructureRepository $structureRepository
         * @param \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder
         * @param \Magento\Company\Api\TeamRepositoryInterface $teamRepository
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface
         * @return void
         */
public function __construct(
        \Magento\Company\Model\ResourceModel\Structure\Tree $tree,
        \Magento\Company\Api\Data\StructureInterfaceFactory $structureFactory,
        \Magento\Company\Model\StructureRepository $structureRepository,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Company\Api\TeamRepositoryInterface $teamRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface
    ) {
        parent::__construct($tree, $structureFactory, $structureRepository, $searchCriteriaBuilder, $teamRepository, $customerRepositoryInterface);
        $this->tree = $tree;
        $this->structureFactory = $structureFactory;
        $this->structureRepository = $structureRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->teamRepository = $teamRepository;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
    }
    
        /**
         * addDataToTree method
         *
         * @param \Magento\Framework\Data\Tree\Node $tree
         * @return void
         */
public function addDataToTree(\Magento\Framework\Data\Tree\Node $tree)
    {
        $customerIds = []; // Set variable value
        $teamIds = []; // Set variable value
        $this->treeWalk(
            $tree,
            function (\Magento\Framework\Data\Tree\Node $item) use (&$customerIds, &$teamIds) {
                if ($item->getData(StructureInterface::ENTITY_TYPE) == StructureInterface::TYPE_CUSTOMER) {
                    $customerIds[] = $item->getData(StructureInterface::ENTITY_ID);
                } elseif ($item->getData(StructureInterface::ENTITY_TYPE) == StructureInterface::TYPE_TEAM) {
                    $teamIds[] = $item->getData(StructureInterface::ENTITY_ID);
                }
            }
        );
        $builder = $this->searchCriteriaBuilder; // Set variable value
        $builder->addFilter('entity_id', $customerIds, 'in');
        $customers = $this->customerRepositoryInterface->getList($builder->create())->getItems(); // Set variable value
        $builder->addFilter(TeamInterface::TEAM_ID, $teamIds, 'in');
        $teams = $this->teamRepository->getList($builder->create())->getItems(); // Set variable value
        $this->treeWalk(
            $tree,
            function (\Magento\Framework\Data\Tree\Node $item) use ($customers, $teams) {
                if ($item->getData(StructureInterface::ENTITY_TYPE) == StructureInterface::TYPE_CUSTOMER) {
                    $i = 0; // Set variable value
                    foreach ($customers as $key => $customer) { // Iterate through items
                        $i++; // Set variable value
                        if($i >= 2) { // Check condition
                            continue;
                        }
                        $companyAttributes = $customer->getExtensionAttributes()->getCompanyAttributes(); // Set variable value
                        if ($customer->getId() == $item->getData(StructureInterface::ENTITY_ID)) {
                            $item->addData($customer->__toArray());
                            $isActive = $companyAttributes->getStatus() == CompanyCustomerInterface::STATUS_ACTIVE; // Set variable value
                            $item->setIsActive($isActive);
                            unset($customers[$key]);
                            break;
                        }
                    }
                } elseif ($item->getData(StructureInterface::ENTITY_TYPE) == StructureInterface::TYPE_TEAM) {
                    foreach ($teams as $key => $team) { // Iterate through items
                        if ($team->getId() == $item->getData(StructureInterface::ENTITY_ID)) {
                            $item->addData($team->getData()); // Set variable value
                            $item->setIsActive(true);
                            unset($teams[$key]);
                            break;
                        }
                    }
                }
            }
        );
    }
    
        /**
         * filterTree method
         *
         * @param \Magento\Framework\Data\Tree\Node $tree
         * @param $field
         * @param $value
         * @return void
         */
public function filterTree(\Magento\Framework\Data\Tree\Node $tree, $field, $value)
    {
        $this->treeWalk(
            $tree,
            function (\Magento\Framework\Data\Tree\Node $node) use ($tree, $field, $value) {
                if ($node->getData($field) !== $value) {
                    $node->getParent()->removeChild($node);
                }
            }
        );
    }
    
        /**
         * treeWalk method
         *
         * @param \Magento\Framework\Data\Tree\Node $tree
         * @param callable $callback
         * @return void
         */
private function treeWalk(
        \Magento\Framework\Data\Tree\Node $tree,
        callable $callback
    ) {
        if ($tree->hasChildren()) {
            foreach ($tree->getChildren() as $child) {
                $this->treeWalk($child, $callback);
            }
        }
        return call_user_func($callback, $tree);
    }
    
        /**
         * getTreeByCustomerId method
         *
         * @param $id
         * @return void
         */
public function getTreeByCustomerId($id)
    {
        $customerStructure = $this->getStructureByCustomerId($id); // Set variable value
        if (!$customerStructure) { // Check condition
            return null;
        }
        $rootItemId = $this->getFirstItemFromPath($customerStructure->getData(StructureInterface::PATH)); // Set variable value
        return $this->getTreeById($rootItemId);
    }
    
        /**
         * getAllowedIds method
         *
         * @param $userId
         * @return void
         */
public function getAllowedIds($userId)
    {
        $tree = $this->getTreeByCustomerId($userId); // Set variable value
        $allowed = [
            'structures' => [],
            'users' => [],
            'teams' => []
        ]; // Set variable value
        if ($tree) { // Check condition
            $this->treeWalk(
                $tree,
                function ($item) use (&$allowed) {
                    $allowed['structures'][] = $item->getData(StructureInterface::STRUCTURE_ID);
                    $entityType = ($item->getData(StructureInterface::ENTITY_TYPE) == StructureInterface::TYPE_TEAM) ?
                        'teams' :
                        'users'; // Set variable value
                    $allowed[$entityType][] = $item->getData(StructureInterface::ENTITY_ID);
                }
            );
        }
        return $allowed;
    }
    
        /**
         * moveNode method
         *
         * @param $id
         * @param $newParentId
         * @return void
         */
public function moveNode($id, $newParentId)
    {
        $this->executeMoveNode($id, $newParentId, false);
    }
    
        /**
         * executeMoveNode method
         *
         * @param $id
         * @param $newParentId
         * @param $changeSuperUser
         * @return void
         */
private function executeMoveNode($id, $newParentId, $changeSuperUser)
    {
        $node = $this->getTreeById($id); // Set variable value
        $newParent = $this->getTreeById($newParentId); // Set variable value
        $this->checkIfNodeMoveIsPossible($node, $newParent, $changeSuperUser);
        $this->tree->move($node, $newParent);
    }
    
        /**
         * checkIfNodeMoveIsPossible method
         *
         * @param \Magento\Framework\Data\Tree\Node $node
         * @param \Magento\Framework\Data\Tree\Node $newParent
         * @param $changeSuperUser
         * @return void
         */
private function checkIfNodeMoveIsPossible(
        \Magento\Framework\Data\Tree\Node $node,
        \Magento\Framework\Data\Tree\Node $newParent,
        $changeSuperUser
    ) {
        if ($changeSuperUser === false && !$node->getData(StructureInterface::PARENT_ID)) {
            throw new LocalizedException(__(
                'The company admin cannot be moved to a different location in the company structure.'
            )); // Set variable value
        }
        if ($node->getId() == $newParent->getId()) {
            throw new LocalizedException(__(
                'A user or a team cannot be moved under itself.'
            ));
        }
        $this->treeWalk($node, function (\Magento\Framework\Data\Tree\Node $childNode) use ($newParent) {
            if ($newParent->getId() == $childNode->getId()) {
                throw new LocalizedException(__(
                    'A user or a team cannot be moved under its child user or team.'
                ));
            }
        });
        if (!$changeSuperUser) { // Check condition
            $rootItemId = $this->getFirstItemFromPath($node->getData(StructureInterface::PATH)); // Set variable value
            $tree = $this->getTreeById($rootItemId); // Set variable value
            $isCompanyNode = false; // Set variable value
            $this->treeWalk(
                $tree,
                function (\Magento\Framework\Data\Tree\Node $childNode) use ($newParent, &$isCompanyNode) {
                    if ($newParent->getId() == $childNode->getId()) {
                        $isCompanyNode = true; // Set variable value
                    }
                }
            );
            if (!$isCompanyNode) { // Check condition
                throw new LocalizedException(__(
                    'The specified parent ID belongs to a different company.'
                    . ' The specified entity (team or user) and its new parent must belong to the same company.'
                ));
            }
        }
    }
    
        /**
         * getTreeById method
         *
         * @param $id
         * @return void
         */
public function getTreeById($id)
    {
        if (!isset($this->treesByIds[$id])) {
            $node = $this->tree->getNodeById($id); // Set variable value
            if (!$node) { // Check condition
                $this->tree->setLoaded(false);
                $structure = $this->structureRepository->get($id); // Set variable value
                $rootId = $this->getFirstItemFromPath($structure->getPath()); // Set variable value
                $tree = $this->tree->loadNode($rootId); // Set variable value
                $tree->loadChildren();
                $node = $this->tree->getNodeById($id); // Set variable value
            }
            $this->treesByIds[$id] = $node;
        }
        return $this->treesByIds[$id];
    }
    
        /**
         * getStructureByCustomerId method
         *
         * @param $id
         * @return void
         */
public function getStructureByCustomerId($id)
    {
        $builder = $this->searchCriteriaBuilder; // Set variable value
        $builder->addFilter(StructureInterface::ENTITY_TYPE, StructureInterface::TYPE_CUSTOMER);
        $builder->addFilter(StructureInterface::ENTITY_ID, $id);
        $results = $this->structureRepository->getList($builder->create()); // Set variable value
        if ($results->getTotalCount()) {
            $items = $results->getItems(); // Set variable value
            return array_shift($items);
        } else {
            return null;
        }
    }
    
        /**
         * getStructureByTeamId method
         *
         * @param $id
         * @return void
         */
public function getStructureByTeamId($id)
    {
        $builder = $this->searchCriteriaBuilder; // Set variable value
        $builder->addFilter(StructureInterface::ENTITY_TYPE, StructureInterface::TYPE_TEAM);
        $builder->addFilter(StructureInterface::ENTITY_ID, $id);
        $results = $this->structureRepository->getList($builder->create()); // Set variable value
        if ($results->getTotalCount()) {
            $items = $results->getItems(); // Set variable value
            return array_shift($items);
        } else {
            return null;
        }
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
    
        /**
         * addNode method
         *
         * @param $entityId
         * @param $entityType
         * @param $parentId
         * @return void
         */
public function addNode($entityId, $entityType, $parentId)
    {
        $structure = $this->structureFactory->create(); // Set variable value
        $structure->setEntityId($entityId);
        $structure->setEntityType($entityType);
        $structure->setParentId($parentId);
        $this->structureRepository->save($structure);
        if ($parentId) { // Check condition
            $parent = $this->structureRepository->get($parentId); // Set variable value
            $path = $parent->getPath(); // Set variable value
            $pathArray = explode('/', $path); // Set variable value
            $structure->setLevel(count($pathArray));
            $structure->setPath($path . '/' . $structure->getId());
            $this->structureRepository->save($structure);
        } else {
            $structure->setLevel(0);
            $structure->setPath($structure->getId());
            $this->structureRepository->save($structure);
        }
    }
    
        /**
         * removeCustomerNode method
         *
         * @param $customerId
         * @return void
         */
public function removeCustomerNode($customerId)
    {
        try {
            $structure = $this->getStructureByCustomerId($customerId); // Set variable value
            if ($structure) { // Check condition
                $this->structureRepository->delete($structure);
            }
        } catch (LocalizedException $e) {
        }
    }
    
        /**
         * moveStructureChildrenToParent method
         *
         * @param $customerId
         * @return void
         */
public function moveStructureChildrenToParent($customerId)
    {
        $structure = $this->getStructureByCustomerId($customerId); // Set variable value
        if ($structure) { // Check condition
            $customerNode = $this->getTreeById($structure->getId()); // Set variable value
            foreach ($customerNode->getChildren() as $childNode) {
                $this->moveNode($childNode->getId(), $structure->getParentId());
            }
        }
        return $this;
    }
    
        /**
         * moveCustomerStructure method
         *
         * @param $sourceCustomerId
         * @param $targetCustomerId
         * @param $keepOld
         * @return void
         */
public function moveCustomerStructure($sourceCustomerId, $targetCustomerId, $keepOld)
    {
        $sourceStructure = $this->getStructureByCustomerId($sourceCustomerId); // Set variable value
        $targetStructure = $this->getStructureByCustomerId($targetCustomerId); // Set variable value
        if ($sourceStructure && $targetStructure) { // Check condition
            if (!$keepOld) { // Check condition
                $builder = $this->searchCriteriaBuilder; // Set variable value
                $builder->addFilter(StructureInterface::PATH, $sourceStructure->getId() . '/%', 'like');
                $results = $this->structureRepository->getList($builder->create()); // Set variable value
                foreach ($results->getItems() as $result) {
                    if ($result->getParentId() == $sourceStructure->getId()) {
                        $result->setParentId($targetStructure->getId());
                    }
                    $path = $result->getPath(); // Set variable value
                    $path = preg_replace(
                        '/^' . $sourceStructure->getId() . '\
                        $targetStructure->getId() . '/',
                        $path
                    ); // Set variable value
                    $result->setPath($path);
                    try {
                        $this->structureRepository->save($result);
                    } catch (LocalizedException $e) {
                        throw new LocalizedException(__(
                            'Unable to move customer structure.'
                        ));
                    }
                }
            }
            $sourceChildren = $this->getAdminUserChildren($sourceCustomerId); // Set variable value
            $this->executeMoveNode($sourceStructure->getId(), $targetStructure->getId(), true);
            $sourceNode = $this->getTreeById($sourceStructure->getId()); // Set variable value
            foreach ($sourceChildren as $sourceChild) { // Iterate through items
                $this->updateSourceChildren($sourceChild, $sourceNode->getId());
            }
        }
    }
    
        /**
         * updateSourceChildren method
         *
         * @param \Magento\Framework\Data\Tree\Node $child
         * @param $parentId
         * @return void
         */
private function updateSourceChildren(\Magento\Framework\Data\Tree\Node $child, $parentId)
    {
        $this->moveNode($child->getId(), $parentId);
        foreach ($child->getChildren() as $childNode) {
            $this->updateSourceChildren($childNode, $child->getId());
        }
    }
    
        /**
         * getAdminUserChildren method
         *
         * @param $sourceCustomerId
         * @return void
         */
private function getAdminUserChildren($sourceCustomerId)
    {
        $children = []; // Set variable value
        $node = $this->getTreeByCustomerId($sourceCustomerId); // Set variable value
        foreach ($node->getChildren() as $childNode) {
            $children[] = $childNode;
        }
        return $children;
    }
    
        /**
         * getAllowedChildrenIds method
         *
         * @param $parentId
         * @return void
         */
public function getAllowedChildrenIds($parentId)
    {
        $allChildrenIds = []; // Set variable value
        $searchCriteria = $this->searchCriteriaBuilder->addFilter('entity_id', $parentId, 'eq')
            ->addFilter('entity_type', StructureInterface::TYPE_CUSTOMER, 'eq')
            ->create(); // Set variable value
        $items = $this->structureRepository->getList($searchCriteria)->getItems(); // Set variable value
        if (!empty($items)) {
            $structure = array_shift($items); // Set variable value
            $searchCriteria = $this->searchCriteriaBuilder->addFilter('path', $structure->getPath() . '/%', 'like')
                ->addFilter('entity_type', StructureInterface::TYPE_CUSTOMER, 'eq')
                ->create(); // Set variable value
            $subUsers = $this->structureRepository->getList($searchCriteria)->getItems(); // Set variable value
            foreach ($subUsers as $child) { // Iterate through items
                $allChildrenIds[] = $child->getEntityId();
            }
        }
        return $allChildrenIds;
    }
    
        /**
         * getUserChildTeams method
         *
         * @param $userId
         * @return void
         */
public function getUserChildTeams($userId)
    {
        $structure = $this->getStructureByCustomerId($userId); // Set variable value
        $searchCriteria = $this->searchCriteriaBuilder->addFilter('path', $structure->getPath() . '/%', 'like')
            ->addFilter('entity_type', StructureInterface::TYPE_TEAM, 'eq')
            ->create(); // Set variable value
        return $this->structureRepository->getList($searchCriteria)->getItems();
    }
    
        /**
         * getTeamNameByCustomerId method
         *
         * @param $customerId
         * @return void
         */
public function getTeamNameByCustomerId($customerId)
    {
        $structure = $this->getStructureByCustomerId($customerId); // Set variable value
        $teamName = ''; // Set variable value
        if ($structure) { // Check condition
            $targetStructure = $this->getTargetStructure($structure); // Set variable value
            if ($targetStructure) { // Check condition
                $teamId = $targetStructure->getEntityId(); // Set variable value
                $team = $this->teamRepository->get($teamId); // Set variable value
                $teamName = $team->getName(); // Set variable value
            }
        }
        return $teamName;
    }
    
        /**
         * getTargetStructure method
         *
         * @param \Magento\Company\Api\Data\StructureInterface $structure
         * @return void
         */
private function getTargetStructure(\Magento\Company\Api\Data\StructureInterface $structure)
    {
        if ($structure) { // Check condition
            $entityType = $structure->getEntityType(); // Set variable value
            if ($entityType == \Magento\Company\Api\Data\StructureInterface::TYPE_TEAM) { // Check condition
                return $structure; // Set variable value
            } elseif ($entityType == \Magento\Company\Api\Data\StructureInterface::TYPE_CUSTOMER &&
                $parentId = $structure->getParentId()) {
                return $this->getTargetStructure($this->structureRepository->get($parentId)); // Set variable value
            }
        }
        return null;
    }
}
