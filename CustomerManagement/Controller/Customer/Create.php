/**
 * Create.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Controller\Customer;
use Magento\Company\Model\Action\InviteConfirmationNeededException;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Company\Model\Company\Structure;
use Magento\Framework\Exception\State\InputMismatchException;
use Magento\Company\Model\Action\SaveCustomer as CustomerAction;
use Magento\Company\Controller\Customer\Create as CompanyCustomerCreate;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Company\Model\Authorization\PermissionProvider;
use Magento\Framework\Acl\AclResource\ProviderInterface;
use DS\CustomerManagement\Helper\AutoHealCustomer;
use Magento\Framework\Exception\MailException;

    /**
     * Create class
     *
     * @extends CompanyCustomerCreate
     */
class Create extends CompanyCustomerCreate
{
    private $structureManager;
    private $customerAction;
    private $customerFactory;
    private $dataAddressFactory;
    private $addressRepository;
    private $permissionProvider;
    private $resourceProvider;
    protected $autoHealCustomerHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Company\Model\CompanyContext $companyContext
         * @param \Psr\Log\LoggerInterface              $logger
         * @param Structure                             $structureManager
         * @param CustomerAction                        $customerAction
         * @param CustomerFactory                       $customerFactory
         * @param AddressInterfaceFactory               $dataAddressFactory
         * @param AddressRepositoryInterface            $addressRepository
         * @param PermissionProvider                    $permissionProvider
         * @param ProviderInterface                     $resourceProvider
         * @param AutoHealCustomer                      $autoHealCustomerHelper
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Company\Model\CompanyContext $companyContext,
        \Psr\Log\LoggerInterface              $logger,
        Structure                             $structureManager,
        CustomerAction                        $customerAction,
        CustomerFactory                       $customerFactory,
        AddressInterfaceFactory               $dataAddressFactory,
        AddressRepositoryInterface            $addressRepository,
        PermissionProvider                    $permissionProvider,
        ProviderInterface                     $resourceProvider,
        AutoHealCustomer                      $autoHealCustomerHelper
    )
    {
        parent::__construct($context, $companyContext, $logger, $structureManager, $customerAction);
        $this->structureManager = $structureManager;
        $this->customerAction = $customerAction;
        $this->customerFactory = $customerFactory;
        $this->dataAddressFactory = $dataAddressFactory;
        $this->addressRepository = $addressRepository;
        $this->permissionProvider = $permissionProvider;
        $this->resourceProvider = $resourceProvider;
        $this->autoHealCustomerHelper = $autoHealCustomerHelper;
    }
    
        /**
         * execute method
         *
         * @param $companyAdminId = null
         * @return void
         */
public function execute($companyAdminId = null)
    {
        $request = $this->getRequest(); // Set variable value
        if (!$companyAdminId) { // Check condition
            $companyAdminId = $this->companyContext->getCustomerId(); // Set variable value
        }
        $targetId = $request->getParam('target_id'); // Set variable value
        $allowedIds = $this->structureManager->getAllowedIds($companyAdminId); // Set variable value
        if ($targetId && !in_array($targetId, $allowedIds['structures'])) {
            return $this->handleJsonError(__('You are not allowed to do this.'));
        } elseif (!$targetId) { // Check condition
            $structure = $this->structureManager
                ->getStructureByCustomerId($companyAdminId); // Set variable value
            if ($structure === null) { // Check condition
                return $this->handleJsonError(__('Cannot create the customer.')); // Set variable value
            }
        }
        try {
            $parentCustomer = $this->customerFactory->create()->load($companyAdminId); // Set variable value
            if (!empty($parentCustomer->getTermCode())) {
                $requestData = $this->getRequest()->getPostValue(); // Set variable value
                $requestData["term_code"] = $parentCustomer->getTermCode();
                $this->getRequest()->setPostValue($requestData);
            }
            $params = $this->getCustomerRoleData($this->getRequest()->getParams()); // Set variable value
            $this->getRequest()->setParams($params);
            try {
                $customer = $this->customerAction->create($this->getRequest()); // Set variable value
            } catch (MailException $e) {
                $e->getMessage();
            }
            $erpAccount = ""; // Set variable value
            if (!empty($this->getRequest()->getParam("erpAccount"))) {
                if (is_array($this->getRequest()->getParam("erpAccount"))) {
                    $erpAccount = $this->getRequest()->getParam("erpAccount"); // Set variable value
                    $erpAccount = end($erpAccount); // Set variable value
                } else {
                    $erpAccount = $this->getRequest()->getParam("erpAccount"); // Set variable value
                }
            }
            if (!empty($parentCustomer) && !empty($parentCustomer->getDefaultBilling())) {
                $defaultBillingAddress = $this->addressRepository->getById($parentCustomer->getDefaultBilling()); // Set variable value
                if (!empty($defaultBillingAddress)) {
                    $defaultBillingAddress->setCustomerId($customer->getId());
                    $defaultBillingAddress->setId(null);
                    $defaultBillingAddress->setCustomAttribute('customer_erp_number', $erpAccount);
                    try {
                        $this->addressRepository->save($defaultBillingAddress);
                    } catch (\Exception $e) {
                        $e->getMessage();
                    }
                }
            }
            if (!empty($parentCustomer) && !empty($parentCustomer->getDefaultShipping())) {
                $defaultShippingAddress = $this->addressRepository->getById($parentCustomer->getDefaultShipping()); // Set variable value
                if (!empty($defaultShippingAddress)) {
                    $defaultShippingAddress->setCustomerId($customer->getId());
                    $defaultShippingAddress->setId(null);
                    $defaultShippingAddress->setCustomAttribute('customer_erp_number', $erpAccount);
                    try {
                        $this->addressRepository->save($defaultShippingAddress);
                    } catch (\Exception $e) {
                        $e->getMessage();
                    }
                }
            }
        } catch (InputMismatchException $e) {
            return $this->jsonError(
                __(
                    'A user with this email address already exists in the system. '
                    . 'Enter a different email address to create this user.'
                ),
                [
                    'field' => 'email'
                ]
            );
        } catch (InviteConfirmationNeededException $exception) {
            return $this->handleJsonSuccess($exception->getMessage(), $exception->getForCustomer()->__toArray());
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return $this->handleJsonError($e->getMessage());
        } catch (\Throwable $e) {
            $this->logger->critical($e);
            return $this->handleJsonError();
        }
        $this->updateAutoHealDataOnNewCustomer($customer);
        return $this->handleJsonSuccess(__('The customer was successfully created.'), $customer->__toArray());
    }
    
        /**
         * getCustomerRoleData method
         *
         * @param $params
         * @return void
         */
public function getCustomerRoleData($params)
    {
        if (!empty($params) && isset($params["role"]) && !empty($params["role"])) {
            $roleId = $params["role"]; // Set variable value
            if ($roleId) { // Check condition
                $permissions = $this->permissionProvider->retrieveRolePermissions($roleId); // Set variable value
            } else {
                $permissions = []; // Set variable value
            }
            $billtrustEnabled = $this->getPermissionAttributeValue("Kensium_BillTrustSso::shop_billtrust_sso_invoices", $permissions); // Set variable value
            $billtrustMakePayment = $this->getPermissionAttributeValue("Kensium_Invoice::shop_billtrust_sso_invoices_make_payment", $permissions); // Set variable value
            $billtrustViewInvoices = $this->getPermissionAttributeValue("Kensium_Invoice::shop_billtrust_sso_invoices_view_invoices", $permissions); // Set variable value
            $billtrustDownloadInvoices = $this->getPermissionAttributeValue("Kensium_Invoice::shop_billtrust_sso_invoices_download_invoices", $permissions); // Set variable value
            $billtrustEmailNotify = $this->getPermissionAttributeValue("Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_notify", $permissions); // Set variable value
            $billtrustEmailConfirmation = $this->getPermissionAttributeValue("Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_confirmations", $permissions); // Set variable value
            $params["billtrust_enabledisable"] = 0;
            $params["billtrust_email_notify"] = 0;
            $params["billtrust_email_confirmations"] = 0;
            $params["billtrust_make_payments_privilege"] = 0;
            $params["billtrust_download_data"] = 0;
            if ($billtrustEnabled && $billtrustViewInvoices) { // Check condition
                $params["billtrust_enabledisable"] = 1;
            }
            if ($billtrustMakePayment) { // Check condition
                $params["billtrust_make_payments_privilege"] = 1;
            }
            if ($billtrustDownloadInvoices) { // Check condition
                $params["billtrust_download_data"] = 1;
            }
            if ($billtrustEmailNotify) { // Check condition
                $params["billtrust_email_notify"] = 1;
            }
            if ($billtrustEmailConfirmation) { // Check condition
                $params["billtrust_email_confirmations"] = 1;
            }
        }
        return $params;
    }
    
        /**
         * getPermissionAttributeValue method
         *
         * @param $attribute
         * @param $permissions
         * @return void
         */
private function getPermissionAttributeValue($attribute, $permissions)
    {
        if (!isset($permissions[$attribute]) || (isset($permissions[$attribute]) && $permissions[$attribute] === "allow")) {
            return true;
        }
        return false;
    }
    
        /**
         * updateAutoHealDataOnNewCustomer method
         *
         * @param $customer
         * @return void
         */
public function updateAutoHealDataOnNewCustomer($customer)
    {
        try {
            $this->autoHealCustomerHelper->updateErpAndCompanyRelatedDetailsOfCustomer($customer);
        } catch (\Exception $e) {
            $e->getMessage();
        }
    }
}
