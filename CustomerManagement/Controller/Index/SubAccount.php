/**
 * SubAccount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Controller\Index;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Action\Action;

    /**
     * SubAccount class
     *
     * @extends Action
     * @implements HttpPostActionInterface, HttpGetActionInterface
     */
class SubAccount extends Action implements HttpPostActionInterface, HttpGetActionInterface
{
    private $searchCriteriaBuilder;
    private $teamRepository;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder
         * @param \Magento\Company\Api\TeamRepositoryInterface $teamRepository
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Company\Api\TeamRepositoryInterface $teamRepository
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
        $resultJson->setData([
            'subaccount_email' => $this->validateEmail($this->getRequest()->getParam('subaccount_email'))
        ]);
        return $resultJson;
    }
    
        /**
         * validateEmail method
         *
         * @param $email
         * @return void
         */
private function validateEmail($email)
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter(CustomerInterface::EMAIL, $email)
            ->create(); // Set variable value
        return !$this->teamRepository->getList($searchCriteria)->getTotalCount();
    }
}
