/**
 * SaveCompany.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Adminhtml\Index;
use DS\CustomerManagement\Helper\AccountApprovedEmail;
use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Company\Api\Data\CompanyInterface;
use Magento\Backend\App\Action\Context;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Company\Model\CompanySuperUserGet;
use Magento\Company\Api\Data\CompanyInterfaceFactory;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\Api\DataObjectHelper;
use DS\CustomerManagement\Helper\RegistrationCompanyFromAdmin as KensiumRegistrationEmail;
use DS\CustomerManagement\Helper\CustomerHelper;

    /**
     * SaveCompany class
     *
     * @extends Action
     * @implements HttpPostActionInterface
     */
class SaveCompany extends Action implements HttpPostActionInterface
{
    const ADMIN_RESOURCE = 'Magento_Company::index';
    private $dataObjectProcessor;
    private $superUser;
    private $companyDataFactory;
    private $companyRepository;
    private $dataObjectHelper;
    private $sendEmail;
    private $kensiumRegistrationEmail;
    
        /**
         * __construct method
         *
         * @param Context                    $context
         * @param DataObjectProcessor        $dataObjectProcessor
         * @param CompanySuperUserGet        $superUser
         * @param CompanyRepositoryInterface $companyRepository
         * @param CompanyInterfaceFactory    $companyDataFactory
         * @param DataObjectHelper           $dataObjectHelper
         * @param AccountApprovedEmail       $sendEmail
         * @param KensiumRegistrationEmail   $kensiumRegistrationEmail
         * @return void
         */
public function __construct(
        Context                    $context,
        DataObjectProcessor        $dataObjectProcessor,
        CompanySuperUserGet        $superUser,
        CompanyRepositoryInterface $companyRepository,
        CompanyInterfaceFactory    $companyDataFactory,
        DataObjectHelper           $dataObjectHelper,
        AccountApprovedEmail       $sendEmail,
        KensiumRegistrationEmail   $kensiumRegistrationEmail
    )
    {
        $this->kensiumRegistrationEmail = $kensiumRegistrationEmail;
        $this->dataObjectProcessor = $dataObjectProcessor;
        $this->superUser = $superUser;
        $this->companyRepository = $companyRepository;
        $this->companyDataFactory = $companyDataFactory;
        $this->dataObjectHelper = $dataObjectHelper;
        $this->sendEmail = $sendEmail;
        parent::__construct($context);
    }
    
        /**
         * storeCompanyDataToSession method
         *
         * @param CompanyInterface $company
         * @return void
         */
private function storeCompanyDataToSession(CompanyInterface $company)
    {
        $companyData = $this->dataObjectProcessor->buildOutputDataArray(
            $company,
            CompanyInterface::class
        ); // Set variable value
        $this->_getSession()->setCompanyData($companyData);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $company = null; // Set variable value
        $request = $this->getRequest(); // Set variable value
        $id = $request->getParam('id') ? $request->getParam('id') : null; // Set variable value
        try {
            $company = $this->saveCompany($id); // Set variable value
            $statusNow = $this->companyRepository->get($company->getId()); // Set variable value
            $this->_eventManager->dispatch(
                'adminhtml_company_save_after',
                ['company' => $company, 'request' => $request]
            );
            $companyData = ['companyName' => $company->getCompanyName()]; // Set variable value
            $this->messageManager->addSuccessMessage(
                $id
                    ? __('You have saved company %companyName.', $companyData)
                    : __('You have created company %companyName.', $companyData)
            );
            if ($statusNow->getStatus() != '1' && $request->getParam('general')['status'] == '1') {
                $this->sendEmail->sendMail($request->getParams());
            }
            if (empty($id)) {
                $this->kensiumRegistrationEmail->sendMail($request->getParams(), $company->getId());
            }
            $returnToEdit = (bool)$this->getRequest()->getParam('back', false); // Set variable value
        } catch (LocalizedException $e) {
            $returnToEdit = true; // Set variable value
            $this->messageManager->addErrorMessage($e->getMessage());
            if ($company instanceof CompanyInterface) { // Check condition
                $this->storeCompanyDataToSession($company);
            }
        } catch (\Exception $e) {
            $returnToEdit = true; // Set variable value
            $this->messageManager->addExceptionMessage($e, __('Something went wrong. Please try again later.'));
            if ($company instanceof CompanyInterface) { // Check condition
                $this->storeCompanyDataToSession($company);
            }
        }
        return $this->getRedirect($returnToEdit, $company);
    }
    
        /**
         * getRedirect method
         *
         * @param $returnToEdit
         * @param CompanyInterface $company = null
         * @return void
         */
private function getRedirect($returnToEdit, CompanyInterface $company = null)
    {
        $resultRedirect = $this->resultRedirectFactory->create(); // Set variable value
        if ($returnToEdit) { // Check condition
            if (($company != null) && $company->getId()) {
                $resultRedirect->setPath(
                    'company/index/edit',
                    ['id' => $company->getId()]
                );
            } else {
                $resultRedirect->setPath(
                    'company/index/new'
                );
            }
        } else {
            $resultRedirect->setPath('company/index');
        }
        return $resultRedirect;
    }
    
        /**
         * extractData method
         * @return void
         */
private function extractData()
    {
        $allFormFields = [
            CompanyInterface::COMPANY_ID,
            CompanyInterface::STATUS,
            CompanyInterface::NAME,
            CompanyInterface::LEGAL_NAME,
            CompanyInterface::COMPANY_EMAIL,
            CompanyInterface::EMAIL,
            CompanyInterface::VAT_TAX_ID,
            CompanyInterface::RESELLER_ID,
            CompanyInterface::COMMENT,
            CompanyInterface::STREET,
            CompanyInterface::CITY,
            CompanyInterface::COUNTRY_ID,
            CompanyInterface::REGION,
            CompanyInterface::REGION_ID,
            CompanyInterface::POSTCODE,
            CompanyInterface::TELEPHONE,
            CompanyInterface::JOB_TITLE,
            CompanyInterface::PREFIX,
            CompanyInterface::FIRSTNAME,
            CompanyInterface::MIDDLENAME,
            CompanyInterface::LASTNAME,
            CompanyInterface::SUFFIX,
            CompanyInterface::GENDER,
            CompanyInterface::CUSTOMER_GROUP_ID,
            CompanyInterface::SALES_REPRESENTATIVE_ID,
            CompanyInterface::REJECT_REASON,
            CustomerInterface::WEBSITE_ID,
            CustomerHelper::TERM_CODE,
            CustomerHelper::CUSTOMER_WAREHOUSE,
            CustomerHelper::BILLTRUST_ENABLEDISABLE,
            CustomerHelper::BILLTRUST_ACCOUNT_NUMBERS,
            CustomerHelper::BILLTRUST_AUTOLINK_SHIMS_ACCOUNT,
            CustomerHelper::BILLTRUST_EMAIL_NOTIFY,
            CustomerHelper::BILLTRUST_EMAIL_CONFIMATIONS,
            CustomerHelper::BILLTRUST_MAKE_PAYMENTS_PRIVILEGE,
            CustomerHelper::BILLTRUST_DOWNLOAD_DATA,
            CustomerHelper::CUSTOMER_TRUCK_SHIPPING_FLAG,
            CustomerHelper::CUSTOMER_TRUCK_SHIPPING_COST,
            'extension_attributes',
        ]; // Set variable value
        $result = []; // Set variable value
        $request = $this->getRequest()->getParams(); // Set variable value
        unset($request['use_default']);
        if (is_array($request)) {
            foreach ($request as $fields) { // Iterate through items
                if (!is_array($fields)) {
                    continue;
                }
                $result = array_merge_recursive($result, $fields); // Set variable value
            }
        }
        $result = array_intersect_key($result, array_flip($allFormFields)); // Set variable value
        return $result;
    }
    
        /**
         * saveCompany method
         *
         * @param $id
         * @return void
         */
private function saveCompany($id)
    {
        $data = $this->extractData(); // Set variable value
        $customer = $this->superUser->getUserForCompanyAdmin($data); // Set variable value
        if ($id !== null) { // Check condition
            $company = $this->companyRepository->get((int)$id); // Set variable value
        } else {
            $company = $this->companyDataFactory->create(); // Set variable value
        }
        $this->setCompanyRequestData($company, $data);
        $company->setSuperUserId($customer->getId());
        $this->companyRepository->save($company);
        return $company;
    }
    
        /**
         * setCompanyRequestData method
         *
         * @param CompanyInterface $company
         * @param array $data
         * @return void
         */
public function setCompanyRequestData(CompanyInterface $company, array $data)
    {
        $this->dataObjectHelper->populateWithArray(
            $company,
            $data,
            CompanyInterface::class
        );
        return $company;
    }
}
