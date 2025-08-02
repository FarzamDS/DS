/**
 * Delete.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Customer;
use Magento\Company\Controller\AbstractAction;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Company\Api\Data\CompanyCustomerInterface;
use Magento\Framework\Exception\LocalizedException;
class Delete extends \Magento\Company\Controller\Customer\Delete implements HttpPostActionInterface
{
    const COMPANY_RESOURCE = 'Magento_Company::users_edit';
    private $structureManager;
    private $customerRepository;
    private $sendEmail;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Company\Model\CompanyContext $companyContext
         * @param \Psr\Log\LoggerInterface $logger
         * @param \Magento\Company\Model\Company\Structure $structureManager
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Kensium\Customer\Helper\AccountStatusEmail $sendEmail
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Company\Model\CompanyContext $companyContext,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Company\Model\Company\Structure $structureManager,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Kensium\Customer\Helper\AccountStatusEmail $sendEmail
    ) {
        AbstractAction::__construct($context, $companyContext, $logger);
        $this->structureManager = $structureManager;
        $this->customerRepository = $customerRepository;
        $this->sendEmail = $sendEmail;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $request = $this->getRequest(); // Set variable value
        $allowedIds = $this->structureManager->getAllowedIds($this->companyContext->getCustomerId()); // Set variable value
        $customerId = $request->getParam('customer_id'); // Set variable value
        if ($customerId == $this->companyContext->getCustomerId()) {
            return $this->jsonError(__('You cannot delete yourself.')); // Set variable value
        }
        if (!in_array($customerId, $allowedIds['users'])) {
            return $this->jsonError(__('You are not allowed to do this.'));
        }
        $structure = $this->structureManager->getStructureByCustomerId($customerId); // Set variable value
        if ($structure === null) { // Check condition
            return $this->jsonError(__('Cannot delete this user.')); // Set variable value
        }
        try {
            $customer = $this->customerRepository->getById($customerId); // Set variable value
            $companyAttributes = $customer->getExtensionAttributes()->getCompanyAttributes(); // Set variable value
            $companyAttributes->setStatus(CompanyCustomerInterface::STATUS_INACTIVE);
            $this->customerRepository->save($customer);
            $accStatus = 'delete'; // Set variable value
            $this->sendEmail->sendMail($customer,$accStatus);
        } catch (LocalizedException $e) {
            return $this->handleJsonError($e->getMessage());
        } catch (\Exception $e) {
            $this->logger->critical($e);
            return $this->handleJsonError();
        }
        return $this->handleJsonSuccess('The customer was successfully deleted.');
    }
}
