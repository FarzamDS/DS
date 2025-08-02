/**
 * Validate.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Adminhtml\Email;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Action\HttpGetActionInterface as HttpGetActionInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Controller\ResultFactory;

    /**
     * Validate class
     *
     * @extends Action
     * @implements HttpGetActionInterface
     */
class Validate extends Action implements HttpGetActionInterface
{
    private $searchCriteriaBuilder;
    private $teamRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param SearchCriteriaBuilder $searchCriteriaBuilder
         * @param TeamRepositoryInterface $teamRepository
         * @return void
         */
public function __construct(
        Context $context,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        TeamRepositoryInterface $teamRepository
    ) {
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->teamRepository = $teamRepository;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON); // Set variable value
        $validEmail = $this->subAccountEmail($this->getRequest()->getParam('subaccount_email')); // Set variable value
        $resultJson->setData(
            [
                'is_subaccount_email_available' => $validEmail,
            ]
        );
        return $resultJson;
    }
    
        /**
         * subAccountEmail method
         *
         * @param $email
         * @return void
         */
private function subAccountEmail($email)
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter(CustomerInterface::EMAIL, $email)
            ->create(); // Set variable value
        return !$this->teamRepository->getList($searchCriteria)->getTotalCount();
    }
}
