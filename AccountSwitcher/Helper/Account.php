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
namespace DS\AccountSwitcher\Helper;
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
    
        /**
         * __construct method
         *
         * @param StructureFactory $structureFactory
         * @param \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder
         * @param \Magento\Company\Model\StructureRepository $structureRepository
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollection
         * @return void
         */
public function __construct(
        StructureFactory $structureFactory,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Company\Model\StructureRepository $structureRepository,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Company\Model\ResourceModel\Company\CollectionFactory $companyCollection
    ) {
        $this->structureFactory = $structureFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->structureRepository = $structureRepository;
        $this->customerSession = $customerSession;
        $this->companyCollection = $companyCollection;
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
        $pathArray = explode('/', $customerStructure->getData(StructureInterface::PATH)); // Set variable value
        if (isset($pathArray[1])) {
            return false;
        }
        return true;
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
