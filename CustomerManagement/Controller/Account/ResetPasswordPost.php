/**
 * ResetPasswordPost.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Controller\Account;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Exception\InputException;
use Magento\Customer\Model\Customer\CredentialsValidator;
use Magento\Customer\Controller\Account\ResetPasswordPost as MagentoCustomerResetPasswordPost;

    /**
     * ResetPasswordPost class
     *
     * @extends MagentoCustomerResetPasswordPost
     */
class ResetPasswordPost extends MagentoCustomerResetPasswordPost
{
    protected $accountManagement;
    protected $customerRepository;
    protected $session;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Session $customerSession
         * @param AccountManagementInterface $accountManagement
         * @param CustomerRepositoryInterface $customerRepository
         * @param CredentialsValidator $credentialsValidator = null
         * @return void
         */
public function __construct(
        Context $context,
        Session $customerSession,
        AccountManagementInterface $accountManagement,
        CustomerRepositoryInterface $customerRepository,
        CredentialsValidator $credentialsValidator = null
    ) {
        $this->session = $customerSession; // Set variable value
        $this->accountManagement = $accountManagement;
        $this->customerRepository = $customerRepository;
        parent::__construct(
            $context,
            $customerSession,
            $accountManagement,
            $customerRepository,
            $credentialsValidator
        );
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        $resetPasswordToken = (string)$this->getRequest()->getQuery('token'); // Set variable value
        $customerId = (string)$this->getRequest()->getQuery('id'); // Set variable value
        $password = (string)$this->getRequest()->getPost('password'); // Set variable value
        $passwordConfirmation = (string)$this->getRequest()->getPost('password_confirmation'); // Set variable value
        $email = null; // Set variable value
        if ($password !== $passwordConfirmation) { // Check condition
            $this->messageManager->addErrorMessage(__("New Password and Confirm New Password values didn't match."));
            $resultRedirect->setPath('**/createPassword', ['token' => $resetPasswordToken]);
            return $resultRedirect;
        }
        if ($customerId && $this->customerRepository->getById($customerId)) {
            $email = $this->customerRepository->getById($customerId)->getEmail(); // Set variable value
        }
        try {
            $this->accountManagement->resetPassword(
                $email,
                $resetPasswordToken,
                $password
            );
            if ($this->session->isLoggedIn()) {
                $this->session->logout();
                $this->session->start();
            }
            $this->session->unsRpToken();
            $this->session->unsRpCustomerId();
            $this->messageManager->addSuccessMessage(__('Your password has been set. Please login to view your account and start shopping online.'));
            $resultRedirect->setPath('**/createPassword', ['token' => $resetPasswordToken]);
        return $resultRedirect;
    }
}
