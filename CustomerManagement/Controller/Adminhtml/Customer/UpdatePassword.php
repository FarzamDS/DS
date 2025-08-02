/**
 * UpdatePassword.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Controller\Adminhtml\Customer;
use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerRegistry;
use Magento\Framework\Encryption\EncryptorInterface;

    /**
     * UpdatePassword class
     *
     * @extends Action
     */
class UpdatePassword extends Action
{
    protected $customerRepository;
    protected $customerRegistry;
    protected $encryptor;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CustomerRepositoryInterface $customerRepository
         * @param CustomerRegistry $customerRegistry
         * @param EncryptorInterface $encryptor
         * @return void
         */
public function __construct(
        Context $context,
        CustomerRepositoryInterface $customerRepository,
        CustomerRegistry $customerRegistry,
        EncryptorInterface $encryptor
    ) {
        $this->customerRepository = $customerRepository;
        $this->customerRegistry = $customerRegistry;
        $this->encryptor = $encryptor;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        $customerId = (int)$this->getRequest()->getPost('customer_id'); // Set variable value
        $password = trim($this->getRequest()->getPost('new_customer_pwd')); // Set variable value
        if ($customerId) { // Check condition
            try {
                if (empty($password)) {
                    $this->messageManager->addErrorMessage(__('Password can not be empty'));
                } else {
                    $customer = $this->customerRepository->getById($customerId); // Set variable value
                    $customerSecureRegistry = $this->customerRegistry->retrieveSecureData($customerId); // Set variable value
                    $customerSecureRegistry->setRpToken(null);
                    $customerSecureRegistry->setRpTokenCreatedAt(null);
                    $customerSecureRegistry->setPasswordHash($this->createPasswordHash($password));
                    $this->customerRepository->save($customer, $this->createPasswordHash($password));
                    $this->messageManager->addSuccessMessage(__('Password has been updated successfully.'));
                }
            } catch (Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Error: %1', $e->getMessage()));
            }
            return $resultRedirect->setPath('customer/index/edit', ['id' => $customerId, '_current' => true]);
        }
        return $resultRedirect->setPath('*/*/');
    }
    
        /**
         * createPasswordHash method
         *
         * @param string $password
         * @return void
         */
protected function createPasswordHash(string $password)
    {
        return $this->encryptor->getHash($password, true);
    }
    
        /**
         * _isAllowed method
         * @return void
         */
protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Magento_Customer::manage');
    }
}
