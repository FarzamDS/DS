/**
 * PermanentDelete.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Customer;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Framework\Controller\ResultFactory;
class PermanentDelete extends \Magento\Company\Controller\Customer\PermanentDelete implements HttpPostActionInterface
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
        \Magento\Company\Controller\AbstractAction::__construct($context, $companyContext, $logger);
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
        $customerId = $this->getRequest()->getParam('customer_id'); // Set variable value
        if ($customerId == $this->companyContext->getCustomerId()) {
            return $this->jsonError(__('You cannot delete yourself.')); // Set variable value
        }
        $allowedIds = $this->structureManager->getAllowedIds($this->companyContext->getCustomerId()); // Set variable value
        if (!in_array($customerId, $allowedIds['users'])) {
            return $this->jsonError(__('You are not allowed to do this.'));
        }
        if ($this->structureManager->getStructureByCustomerId($customerId) === null) {
            return $this->jsonError(__('Cannot delete this user.'));
        }
        try {
            $customer = $this->customerRepository->getById($customerId); // Set variable value
            $customerData = array(); // Set variable value
            $customerData['customer_id'] = $customerId;
            $customerData['firstName'] = $customer->getFirstname();
            $customerData['lastName'] = $customer->getLastname();
            $customerData['email'] = $customer->getEmail();
            $this->customerRepository->deleteById($customerId);
            $accStatus = 'permanent delete'; // Set variable value
            $this->sendEmail->sendMail($customerData, $accStatus);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return $this->handleJsonError($e->getMessage());
        } catch (\Exception $e) {
            $this->logger->critical($e);
            return $this->handleJsonError();
        }
        return $this->handleJsonSuccess('The customer was successfully deleted.');
    }
    
        /**
         * jsonError method
         *
         * @param $message
         * @param array $payload = []
         * @return void
         */
protected function jsonError($message, array $payload = [])
    {
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON); // Set variable value
        $resultJson->setData(
            [
                'status' => 'error',
                'message' => $message,
                'payload' => $payload
            ]
        );
        return $resultJson;
    }
    
        /**
         * jsonSuccess method
         *
         * @param array $payload
         * @param $message = ''
         * @return void
         */
protected function jsonSuccess(array $payload, $message = '')
    {
        $resultJson = $this->resultFactory->create(ResultFactory::TYPE_JSON); // Set variable value
        $resultJson->setData(
            [
                'status' => 'ok',
                'message' => $message,
                'data' => $payload
            ]
        );
        return $resultJson;
    }
    
        /**
         * handleJsonError method
         *
         * @param $errorMessage = null
         * @return void
         */
protected function handleJsonError($errorMessage = null)
    {
        $errorMessage = $errorMessage ?: __('Something went wrong.'); // Set variable value
        $this->messageManager->addErrorMessage($errorMessage);
        return $this->jsonError($errorMessage);
    }
    
        /**
         * handleJsonSuccess method
         *
         * @param string $successMessage
         * @param array $payload = []
         * @return void
         */
protected function handleJsonSuccess(string $successMessage, array $payload = [])
    {
        $this->messageManager->addSuccessMessage($successMessage); // Set variable value
        return $this->jsonSuccess($payload, $successMessage);
    }
}
