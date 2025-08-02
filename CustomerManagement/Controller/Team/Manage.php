/**
 * Manage.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Team;
use DS\CustomerManagement\Helper\DocuSignConfig;
use Magento\Company\Api\Data\TeamInterface;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Customer\Helper\Session\CurrentCustomer;
class Manage extends \Magento\Company\Controller\AbstractAction implements HttpPostActionInterface
{
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    const COMPANY_RESOURCE = 'Magento_Company::users_edit';
    private $teamRepository;
    private $teamFactory;
    private $objectHelper;
    private $structureManager;
    private $customerRepository;
    private $sendSubaccountRegistartion;
    private $docuSignConfig;
    private $subAccountEmail;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Company\Model\CompanyContext $companyContext
         * @param \Psr\Log\LoggerInterface $logger
         * @param \Magento\Company\Model\Company\Structure $structureManager
         * @param \Magento\Company\Api\TeamRepositoryInterface $teamRepository
         * @param \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory
         * @param \Kensium\Customer\Helper\SubAccountEmail $subAccountEmail
         * @param \Magento\Framework\Api\DataObjectHelper $objectHelper
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Kensium\Customer\Helper\Account $account
         * @param CurrentCustomer $currentCustomer
         * @param DocuSignConfig $docuSignConfig
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Company\Model\CompanyContext $companyContext,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Company\Model\Company\Structure $structureManager,
        \Magento\Company\Api\TeamRepositoryInterface $teamRepository,
        \Magento\Company\Api\Data\TeamInterfaceFactory $teamFactory,
        \Kensium\Customer\Helper\SubAccountEmail $subAccountEmail,
        \Magento\Framework\Api\DataObjectHelper $objectHelper,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Kensium\Customer\Helper\Account $account,
        CurrentCustomer $currentCustomer,
        DocuSignConfig $docuSignConfig
    ) {
        parent::__construct($context, $companyContext, $logger);
        $this->structureManager = $structureManager;
        $this->teamRepository = $teamRepository;
        $this->teamFactory = $teamFactory;
        $this->objectHelper = $objectHelper;
        $this->customerRepository = $customerRepository;
        $this->helperAccount = $account;
        $this->currentCustomer = $currentCustomer;
        $this->docuSignConfig = $docuSignConfig;
        $this->subAccountEmail = $subAccountEmail;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $request = $this->getRequest(); // Set variable value
        $allowedIds = $this->structureManager->getAllowedIds($this->companyContext->getCustomerId()); // Set variable value
        $teamId = $request->getParam('team_id'); // Set variable value
        if ((int)$teamId) {
            return $this->edit($allowedIds, $teamId);
        } else {
            return $this->create($allowedIds);
        }
    }
    
        /**
         * edit method
         *
         * @param array $allowedIds
         * @param $teamId
         * @return void
         */
private function edit(array $allowedIds, $teamId)
    {
        $request = $this->getRequest(); // Set variable value
        if ($this->isAccountNumberIsExist($teamId)) {
            return $this->jsonError(__('A customer with the account number already exists'));
        }
        if (!in_array($teamId, $allowedIds['teams'])) {
            return $this->jsonError(__('You are not allowed to do this.'));
        }
        try {
            $team = $this->teamFactory->create(); // Set variable value
            $this->objectHelper->populateWithArray(
                $team,
                $request->getParams(),
                TeamInterface::class
            );
            $team->setId($teamId);
            $this->teamRepository->save($team);
            $team = $this->teamRepository->get($teamId); // Set variable value
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return $this->jsonError($e->getMessage());
        } catch (\Exception $e) {
            $this->logger->critical($e);
            return $this->jsonError(__('Something went wrong.'));
        }
        $message = __('The team was successfully updated.'); // Set variable value
        return $this->jsonSuccess($team->getData(), $message);
    }
    
        /**
         * create method
         *
         * @param array $allowedIds
         * @return void
         */
private function create(array $allowedIds)
    {
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/test3.log'); // Set variable value
        $logger = new \Zend\Log\Logger(); // Set variable value
        $logger->addWriter($writer);
        $logger->info('create');
        $request = $this->getRequest(); // Set variable value
        if ($this->isAccountNumberIsExist()) {
            return $this->jsonError(__('A customer with the account number already exists'));
        }
        $targetId = $request->getParam('target_id'); // Set variable value
        if ($targetId && !in_array($targetId, $allowedIds['structures'])) {
            return $this->jsonError(__('You are not allowed to do this.'));
        }
        try {
            $team = $this->teamFactory->create(); // Set variable value
            $this->objectHelper->populateWithArray(
                $team,
                $request->getParams(),
                TeamInterface::class
            );
            $customer = $this->customerRepository->getById($this->companyContext->getCustomerId()); // Set variable value
            $companyId = $customer->getExtensionAttributes()->getCompanyAttributes()->getCompanyId(); // Set variable value
            $this->teamRepository->create($team, $companyId);
            if ($targetId) { // Check condition
                $teamStructure = $this->structureManager->getStructureByTeamId($team->getId()); // Set variable value
                $this->structureManager->moveNode($teamStructure->getId(), $targetId);
            }
            $formData = $request->getParams(); // Set variable value
            $teamId = $team->getId(); // Set variable value
            $request->setParam('team_id', $teamId);
            $this->addTeamExtension($formData, $teamId);
            $this->subAccountEmail->sendMail($request->getParams());
            if ($formData['is_tax_exempt'] && $team->getId()) {
                $recipientName = $formData['name']; // Set variable value
                $recipientEmail = $formData['email']; // Set variable value
                try {
                    $this->docuSignConfig->createEnvelope($recipientName, $recipientEmail);
                } catch (\Exception $e) {
                    $this->messageManager->addErrorMessage(
                        __($e->getMessage())
                    );
                }
            }
            $this->messageManager->addSuccessMessage(
                __('Thank you! We\'re reviewing your request and will contact you soon.')
            );
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return $this->jsonError($e->getMessage());
        } catch (\Exception $e) {
            $logger->info($e->getMessage());
            $this->logger->critical($e);
            return $this->jsonError(__('An error occurred on the server. Your changes have not been saved.'));
        }
        $message = __('Thank you! We\'re reviewing your request and will contact you soon.'); // Set variable value
        return $this->jsonSuccess($team->getData(), $message);
    }
    
        /**
         * addTeamExtension method
         *
         * @param $formData
         * @param $teamId
         * @return void
         */
private function addTeamExtension($formData, $teamId)
    {
        if (!isset($formData['region_id'])) {
            $region = array('region_id' => ''); // Set variable value
            $formData = array_merge($formData, $region); // Set variable value
        }
        $teamData = $this->teamRepository->get($teamId); // Set variable value
        $teamData->setId($teamId);
        $teamData->setJobLocationName($formData['job_location_name']);
        $teamData->setPoNumber($formData['po_number']);
        $teamData->setStreet($formData['street']);
        $teamData->setCity($formData['city']);
        $teamData->setCountryId($formData['country_id']);
        $teamData->setRegionId($formData['region_id']);
        $teamData->setRegion($formData['region']);
        $teamData->setPostcode($formData['postcode']);
        $teamData->setEmail($formData['email']);
        $teamData->setContactName($formData['contact_name']);
        $teamData->setContactPhone($formData['contact_phone']);
        $teamData->setIsTaxExempt($formData['is_tax_exempt']);
        $teamData->setTelephone($formData['telephone']);
        $teamData->setStatus($formData['status']);
        $teamData->setCustomerErpNumber($formData['customer_erp_number']);
        $teamData->setMasterAccount((int)$this->getCustomer()->getId());
        $teamData->setParentErpNumber($this->getCustomer()->getCustomAttribute(self::CUSTOMER_ERP_NUMBER)->getValue());
        return $this->teamRepository->save($teamData);
    }
    
        /**
         * getCustomer method
         * @return void
         */
public function getCustomer()
    {
        try {
            return $this->currentCustomer->getCustomer();
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }
    
        /**
         * isAccountNumberIsExist method
         *
         * @param $teamId = null
         * @return void
         */
private function isAccountNumberIsExist($teamId = null)
    {
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/test3.log'); // Set variable value
        $logger = new \Zend\Log\Logger(); // Set variable value
        $logger->addWriter($writer);
        $logger->info('isAccountNumberIsExist');
        $params = $this->getRequest()->getParams(); // Set variable value
        if (isset($params["customer_erp_number"]) && $params["customer_erp_number"]) {
            $teamCollection = $this->teamFactory->create()
                ->getCollection()
                ->addFieldToFilter("customer_erp_number", $params["customer_erp_number"]); // Set variable value
            if ($teamId != null) { // Check condition
                $teamCollection->addFieldToFilter("team_id", ["neq" => $teamId]);
            }
            $logger->info('count ' . $teamCollection->count());
            if ($teamCollection->count() == 0) {
                $logger->info('not exist');
                return false;
            }
        }
        $logger->info('exist');
        return true;
    }
}