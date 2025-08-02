/**
 * Save.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Adminhtml\Index;
use DS\CustomerManagement\Helper\Account;
use DS\CustomerManagement\Helper\DocuSignConfig;
use DS\CustomerManagement\Helper\SubAccountEmail;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Company\Api\Data\TeamInterface;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\Response\RedirectInterface;
use Magento\Framework\Registry;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * Save class
     *
     * @extends Action
     */
class Save extends Action
{
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    private $teamRepository;
    private $teamFactory;
    protected $_coreRegistry;
    private $registry;
    private $request;
    private $storeManager;
    private $account;
    private $redirect;
    private $customerRepositoryInterface;
    private $objectHelper;
    private $subAccountEmail;
    private $docuSignConfig;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param TeamRepositoryInterface $teamRepository
         * @param TeamInterfaceFactory $teamFactory
         * @param SubAccountEmail $subAccountEmail
         * @param Registry $registry
         * @param Http $request
         * @param StoreManagerInterface $storeManager
         * @param Account $account
         * @param RedirectInterface $redirect
         * @param CustomerRepositoryInterface $customerRepositoryInterface
         * @param DataObjectHelper $objectHelper
         * @param DocuSignConfig $docuSignConfig
         * @return void
         */
public function __construct(
        Context $context,
        TeamRepositoryInterface $teamRepository,
        TeamInterfaceFactory $teamFactory,
        SubAccountEmail $subAccountEmail,
        Registry $registry,
        Http $request,
        StoreManagerInterface $storeManager,
        Account $account,
        RedirectInterface $redirect,
        CustomerRepositoryInterface $customerRepositoryInterface,
        DataObjectHelper $objectHelper,
        DocuSignConfig $docuSignConfig
    ) {
        $this->teamRepository = $teamRepository;
        $this->teamFactory = $teamFactory;
        $this->registry = $registry;
        $this->request = $request;
        $this->storeManager = $storeManager;
        $this->account = $account;
        $this->redirect = $redirect;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
        $this->objectHelper = $objectHelper;
        $this->subAccountEmail = $subAccountEmail;
        $this->docuSignConfig = $docuSignConfig;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $customerId = $this->getId(); // Set variable value
        $customer = $this->customerRepositoryInterface->getById($customerId); // Set variable value
        $companyId = $customer->getExtensionAttributes()->getCompanyAttributes()->getCompanyId(); // Set variable value
        $formData = (array)$this->getRequest()->getPostValue()['subaccount']; // Set variable value
        $collection = $this->teamFactory->create()->getCollection()->addFieldToFilter('customer_erp_number', $formData['customer_erp_number']); // Set variable value
        foreach ($collection as $data) { // Iterate through items
            $dataId = $data->getId(); // Set variable value
            if (isset($dataId)) {
                $this->messageManager->addErrorMessage(
                    __('A customer with the account number ' . $formData['customer_erp_number'] . ' already exists ')
                );
                return $this->resultRedirectFactory->create()->setPath($this->redirect->getRefererUrl());
            }
        }
        $team = $this->teamFactory->create(); // Set variable value
        $this->objectHelper->populateWithArray(
            $team,
            $formData,
            TeamInterface::class
        );
        $this->teamRepository->create($team, $companyId);
        $teamData = $this->teamRepository->get($team->getId()); // Set variable value
        $teamData->setCustomerId($customerId);
        $teamData->setId($team->getId());
        $teamData->setEmail($formData['email']);
        $teamData->setJobLocationName($formData['job_location_name']);
        $teamData->setPoNumber($formData['po_number']);
        $teamData->setStreet($formData['street']);
        $teamData->setCity($formData['city']);
        $teamData->setCountryId($formData['country_id']);
        $teamData->setRegionId($formData['region_id']);
        $teamData->setRegion($formData['region']);
        $teamData->setPostcode($formData['postcode']);
        $teamData->setFax($formData['fax']);
        $teamData->setContactName($formData['contact_name']);
        $teamData->setContactPhone($formData['contact_phone']);
        $teamData->setIsTaxExempt($formData['is_tax_exempt']);
        $teamData->setTelephone($formData['telephone']);
        $teamData->setMasterAccount((int)$customerId);
        $teamData->setCustomerErpNumber($formData['customer_erp_number']);
        $teamData->setStatus($formData['status']);
        $teamData->setParentErpNumber($customer->getCustomAttribute(self::CUSTOMER_ERP_NUMBER)->getValue());
        $teamData->setTeamId($team->getId());
        $this->teamRepository->save($teamData);
        $this->subAccountEmail->sendMail($teamData);
        if ($formData['is_tax_exempt'] && $team->getId()) {
            $recipientName = $formData['contact_name']; // Set variable value
            $recipientEmail = $formData['email']; // Set variable value
            try{
                $this->docuSignConfig->createEnvelope($recipientName, $recipientEmail);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(
                    __($e->getMessage())
                );
            }
        }
        $this->messageManager->addSuccessMessage(__('Thank you! We\'re reviewing your request and will contact you soon.'));
        if ($this->getRequest()->getParam('back')) {
            return $this->resultRedirectFactory->create()->setPath($this->redirect->getRefererUrl());
        }
        return $this->resultRedirectFactory->create()->setPath('customer/index/edit', ['id' => $customerId]);
    }
    
        /**
         * getCustomerId method
         * @return void
         */
public function getCustomerId()
    {
        return $this->registry->registry(RegistryConstants::CURRENT_CUSTOMER_ID);
    }
    
        /**
         * getId method
         * @return void
         */
public function getId()
    {
        $redirectUrl = $this->redirect->getRefererUrl(); // Set variable value
        $getIdFromUrl = explode('customer_id/', (string)$redirectUrl); // Set variable value
        $customerId = explode('/', (string)$getIdFromUrl[1]); // Set variable value
        return (int)$customerId[0];
    }
}
