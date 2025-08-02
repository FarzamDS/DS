/**
 * CompanyManagement.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Company;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Company\Api\AuthorizationInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Block\Company\Management;
use Magento\Company\Model\Company\Structure;
use Magento\Company\Model\CompanyContext;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Json\Helper\Data;
use Magento\Framework\View\Element\Template\Context;

    /**
     * CompanyManagement class
     *
     * @extends Management
     */
class CompanyManagement extends Management
{
    private $customerContext;
    private $treeManagement;
    private $teamRepository;
    private $companyContext;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param UserContextInterface $customerContext
         * @param Structure $treeManagement
         * @param Data $jsonHelper
         * @param CustomerRepositoryInterface $customerRepository
         * @param CompanyManagementInterface $companyManagement
         * @param AuthorizationInterface $authorization
         * @param TeamRepositoryInterface $teamRepository
         * @param CompanyContext $companyContext
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        UserContextInterface $customerContext,
        Structure $treeManagement,
        Data $jsonHelper,
        CustomerRepositoryInterface $customerRepository,
        CompanyManagementInterface $companyManagement,
        AuthorizationInterface $authorization,
        TeamRepositoryInterface $teamRepository,
        CompanyContext $companyContext,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $customerContext,
            $treeManagement,
            $jsonHelper,
            $customerRepository,
            $companyManagement,
            $authorization,
            $data
        ); // Set variable value
        $this->teamRepository = $teamRepository;
        $this->companyContext = $companyContext;
    }
    
        /**
         * getCompanyTeamInfo method
         * @return void
         */
public function getCompanyTeamInfo()
    {
        $teamData = []; // Set variable value
        $customerId = $this->companyContext->getCustomerId(); // Set variable value
        if ($customerId) { // Check condition
            $allowedIds = $this->treeManagement->getAllowedIds(102); // Set variable value
            if (!empty($allowedIds)) {
                foreach ($allowedIds as $teamId) { // Iterate through items
                    $teamData['team_info'] = $this->teamRepository->get($teamId);
                }
            }
        }
        return $this->teamRepository->get(23)->getName();
    }
}
