/**
 * EditPasswordPost.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Account;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Api\SessionCleanerInterface;
use Magento\Customer\Model\AccountConfirmation;
use Magento\Customer\Model\AddressRegistry;
use Magento\Customer\Model\Url;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Customer\Model\AuthenticationInterface;
use Magento\Customer\Model\Customer\Mapper;
use Magento\Customer\Model\EmailNotificationInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerExtractor;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\InvalidEmailOrPasswordException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\SessionException;
use Magento\Framework\Exception\State\UserLockedException;
use Magento\Customer\Controller\AbstractAccount;
use Magento\Framework\Phrase;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

    /**
     * EditPasswordPost class
     *
     * @extends AbstractAccount
     * @implements CsrfAwareActionInterface, HttpPostActionInterface
     */
class EditPasswordPost extends AbstractAccount implements CsrfAwareActionInterface, HttpPostActionInterface
{
    public const FORM_DATA_EXTRACTOR_CODE = 'customer_account_edit';
    protected $accountManagement;
    protected $customerRepository;
    protected $formKeyValidator;
    protected $customerExtractor;
    protected $session;
    private $emailNotification;
    private $authentication;
    private $customerMapper;
    private $escaper;
    private $addressRegistry;
    private $filesystem;
    private $sessionCleaner;
    private $accountConfirmation;
    private Url $customerUrl;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Session $customerSession
         * @param AccountManagementInterface $accountManagement
         * @param CustomerRepositoryInterface $customerRepository
         * @param Validator $formKeyValidator
         * @param CustomerExtractor $customerExtractor
         * @param ?Escaper $escaper = null
         * @param ?AddressRegistry $addressRegistry = null
         * @param ?Filesystem $filesystem = null
         * @param ?SessionCleanerInterface $sessionCleaner = null
         * @param ?AccountConfirmation $accountConfirmation = null
         * @param ?Url $customerUrl = null
         * @return void
         */
public function __construct(
        Context $context,
        Session $customerSession,
        AccountManagementInterface $accountManagement,
        CustomerRepositoryInterface $customerRepository,
        Validator $formKeyValidator,
        CustomerExtractor $customerExtractor,
        ?Escaper $escaper = null,
        ?AddressRegistry $addressRegistry = null,
        ?Filesystem $filesystem = null,
        ?SessionCleanerInterface $sessionCleaner = null,
        ?AccountConfirmation $accountConfirmation = null,
        ?Url $customerUrl = null
    ) {
        parent::__construct($context); // Set variable value
        $this->session = $customerSession;
        $this->accountManagement = $accountManagement;
        $this->customerRepository = $customerRepository;
        $this->formKeyValidator = $formKeyValidator;
        $this->customerExtractor = $customerExtractor;
        $this->escaper = $escaper ?: ObjectManager::getInstance()->get(Escaper::class);
        $this->addressRegistry = $addressRegistry ?: ObjectManager::getInstance()->get(AddressRegistry::class);
        $this->filesystem = $filesystem ?: ObjectManager::getInstance()->get(Filesystem::class);
        $this->sessionCleaner = $sessionCleaner ?: ObjectManager::getInstance()->get(SessionCleanerInterface::class);
        $this->accountConfirmation = $accountConfirmation ?: ObjectManager::getInstance()
            ->get(AccountConfirmation::class);
        $this->customerUrl = $customerUrl ?: ObjectManager::getInstance()->get(Url::class);
    }
    
        /**
         * getAuthentication method
         * @return void
         */
private function getAuthentication()
    {
        if (!($this->authentication instanceof AuthenticationInterface)) {
            return ObjectManager::getInstance()->get(AuthenticationInterface::class);
        } else {
            return $this->authentication;
        }
    }
    
        /**
         * getEmailNotification method
         * @return void
         */
private function getEmailNotification()
    {
        if (!($this->emailNotification instanceof EmailNotificationInterface)) {
            return ObjectManager::getInstance()->get(EmailNotificationInterface::class);
        } else {
            return $this->emailNotification;
        }
    }
    
        /**
         * createCsrfValidationException method
         *
         * @param RequestInterface $request
         * @return void
         */
public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        $resultRedirect->setPath('*/*/edit');
        return new InvalidRequestException(
            $resultRedirect,
            [new Phrase('Invalid Form Key. Please refresh the page.')]
        );
    }
    
        /**
         * validateForCsrf method
         *
         * @param RequestInterface $request
         * @return void
         */
public function validateForCsrf(RequestInterface $request): ?bool
    {
        return null;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        $validFormKey = true; // Set variable value
        if ($validFormKey && $this->getRequest()->isPost()) {
            $customer = $this->getCustomerDataObject($this->session->getCustomerId()); // Set variable value
            try {
                $isPasswordChanged = $this->changeCustomerPassword($customer->getEmail()); // Set variable value
                $updatedCustomer = $this->customerRepository->getById($customer->getId()); // Set variable value
                $this->getEmailNotification()->credentialsChanged(
                    $updatedCustomer,
                    $customer->getEmail(),
                    $isPasswordChanged
                );
                $this->messageManager->addSuccessMessage(__('Password updated successfully.'));
                return $resultRedirect->setPath('customer/account');
            } catch (InvalidEmailOrPasswordException $e) {
                $this->messageManager->addErrorMessage($this->escaper->escapeHtml($e->getMessage()));
            } catch (UserLockedException $e) {
                $message = __(
                    'The account sign-in was incorrect or your account is disabled temporarily. '
                    . 'Please wait and try again later.'
                ); // Set variable value
                $this->session->logout();
                $this->session->start();
                $this->messageManager->addErrorMessage($message);
                return $resultRedirect->setPath('customer/account/login');
            } catch (InputException $e) {
                $this->messageManager->addErrorMessage($this->escaper->escapeHtml($e->getMessage()));
                foreach ($e->getErrors() as $error) {
                    $this->messageManager->addErrorMessage($this->escaper->escapeHtml($error->getMessage()));
                }
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addException($e, __('We can\'t save the customer.'));
            }
            $this->session->setCustomerFormData($this->getRequest()->getPostValue());
        }
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        $resultRedirect->setPath('customer/account/edit');
        return $resultRedirect;
    }
    
        /**
         * addComplexSuccessMessage method
         *
         * @param CustomerInterface $outdatedCustomer
         * @param CustomerInterface $updatedCustomer
         * @return void
         */
private function addComplexSuccessMessage(
        CustomerInterface $outdatedCustomer,
        CustomerInterface $updatedCustomer
    ): void {
        if (($outdatedCustomer->getEmail() !== $updatedCustomer->getEmail())
            && $this->accountConfirmation->isCustomerEmailChangedConfirmRequired($updatedCustomer)) {
            $this->messageManager->addComplexSuccessMessage(
                'confirmAccountSuccessMessage',
                ['url' => $this->customerUrl->getEmailConfirmationUrl($updatedCustomer->getEmail())]
            );
        }
    }
    
        /**
         * dispatchSuccessEvent method
         *
         * @param CustomerInterface $customerCandidateDataObject
         * @return void
         */
private function dispatchSuccessEvent(CustomerInterface $customerCandidateDataObject)
    {
        $this->_eventManager->dispatch(
            'customer_account_edited',
            ['email' => $customerCandidateDataObject->getEmail()]
        );
    }
    
        /**
         * getCustomerDataObject method
         *
         * @param $customerId
         * @return void
         */
private function getCustomerDataObject($customerId)
    {
        return $this->customerRepository->getById($customerId);
    }
    
        /**
         * populateNewCustomerDataObject method
         *
         * @param RequestInterface $inputData
         * @param CustomerInterface $currentCustomerData
         * @return void
         */
private function populateNewCustomerDataObject(
        RequestInterface $inputData,
        CustomerInterface $currentCustomerData
    ) {
        $attributeValues = $this->getCustomerMapper()->toFlatArray($currentCustomerData); // Set variable value
        $customerDto = $this->customerExtractor->extract(
            self::FORM_DATA_EXTRACTOR_CODE,
            $inputData,
            $attributeValues
        ); // Set variable value
        $customerDto->setId($currentCustomerData->getId());
        if (!$customerDto->getAddresses()) {
            $customerDto->setAddresses($currentCustomerData->getAddresses());
        }
        if (!$inputData->getParam('change_email')) {
            $customerDto->setEmail($currentCustomerData->getEmail());
        }
        return $customerDto;
    }
    
        /**
         * changeCustomerPassword method
         *
         * @param $email
         * @return void
         */
protected function changeCustomerPassword($email)
    {
        $isPasswordChanged = false; // Set variable value
        if ($this->getRequest()->getParam('change_password')) {
            $currPass = $this->getRequest()->getPost('current_password'); // Set variable value
            $newPass = $this->getRequest()->getPost('password'); // Set variable value
            $confPass = $this->getRequest()->getPost('password_confirmation'); // Set variable value
            if ($newPass != $confPass) { // Check condition
                throw new InputException(__('Password confirmation doesn\'t match entered password.'));
            }
            $isPasswordChanged = $this->accountManagement->changePassword($email, $currPass, $newPass); // Set variable value
        }
        return $isPasswordChanged;
    }
    
        /**
         * processChangeEmailRequest method
         *
         * @param CustomerInterface $currentCustomerDataObject
         * @return void
         */
private function processChangeEmailRequest(CustomerInterface $currentCustomerDataObject)
    {
        if ($this->getRequest()->getParam('change_email')) {
            try {
                $this->getAuthentication()->authenticate(
                    $currentCustomerDataObject->getId(),
                    $this->getRequest()->getPost('current_password')
                );
                $this->sessionCleaner->clearFor((int) $currentCustomerDataObject->getId());
                return true;
            } catch (InvalidEmailOrPasswordException $e) {
                throw new InvalidEmailOrPasswordException(
                    __("The password doesn't match this account. Verify the password and try again.")
                );
            }
        }
        return false;
    }
    
        /**
         * getCustomerMapper method
         * @return void
         */
private function getCustomerMapper()
    {
        if ($this->customerMapper === null) { // Check condition
            $this->customerMapper = ObjectManager::getInstance()->get(Mapper::class);
        }
        return $this->customerMapper;
    }
    
        /**
         * disableAddressValidation method
         *
         * @param $customer
         * @return void
         */
private function disableAddressValidation($customer)
    {
        foreach ($customer->getAddresses() as $address) {
            $addressModel = $this->addressRegistry->retrieve($address->getId()); // Set variable value
            $addressModel->setShouldIgnoreValidation(true);
        }
    }
    
        /**
         * deleteCustomerFileAttribute method
         *
         * @param CustomerInterface $customerCandidateDataObject
         * @param string $attributeToDelete
         * @return void
         */
private function deleteCustomerFileAttribute(
        CustomerInterface $customerCandidateDataObject,
        string $attributeToDelete
    ) : void {
        if ($attributeToDelete !== '') { // Check condition
            if (strpos($attributeToDelete, ',') !== false) {
                $attributes = explode(',', $attributeToDelete); // Set variable value
            } else {
                $attributes[] = $attributeToDelete;
            }
            foreach ($attributes as $attr) { // Iterate through items
                $attributeValue = $customerCandidateDataObject->getCustomAttribute($attr); // Set variable value
                if ($attributeValue!== null) { // Check condition
                    if ($attributeValue->getValue() !== '') {
                        $mediaDirectory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA); // Set variable value
                        $fileName = $attributeValue->getValue(); // Set variable value
                        $path = $mediaDirectory->getAbsolutePath('customer' . $fileName); // Set variable value
                        if ($fileName && $mediaDirectory->isFile($path)) {
                            $mediaDirectory->delete($path);
                        }
                        $customerCandidateDataObject->setCustomAttribute(
                            $attr,
                            ''
                        );
                    }
                }
            }
        }
    }
}
