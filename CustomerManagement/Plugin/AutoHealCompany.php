/**
 * AutoHealCompany.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Plugin;
use Magento\Company\Api\CompanyRepositoryInterface;
use DS\CustomerManagement\Helper\AutoHealCompany as AutoHealCompanyHelper;
use Magento\Company\Model\Company;
use DS\CustomerManagement\Model\UpdateCustomer as ShimsUpdateCustomerModel;
use Magento\Customer\Model\CustomerFactory;
use DS\CustomerManagement\Helper\AutoHealCustomer;
use Exception;

    /**
     * AutoHealCompany class
     */
class AutoHealCompany
{
    protected $autoHealCompanyHelper;
    protected $customerFactory;
    protected $shimsUpdateCustomerModel;
    protected $autoHealCustomer;
    
        /**
         * __construct method
         *
         * @param AutoHealCompanyHelper    $autoHealCompanyHelper
         * @param CustomerFactory          $customerFactory
         * @param ShimsUpdateCustomerModel $shimsUpdateCustomerModel
         * @param AutoHealCustomer         $autoHealCustomer
         * @return void
         */
public function __construct(
        AutoHealCompanyHelper    $autoHealCompanyHelper,
        CustomerFactory          $customerFactory,
        ShimsUpdateCustomerModel $shimsUpdateCustomerModel,
        AutoHealCustomer         $autoHealCustomer
    )
    {
        $this->autoHealCompanyHelper = $autoHealCompanyHelper;
        $this->customerFactory = $customerFactory;
        $this->shimsUpdateCustomerModel = $shimsUpdateCustomerModel;
        $this->autoHealCustomer = $autoHealCustomer;
    }
    
        /**
         * afterSave method
         *
         * @param CompanyRepositoryInterface $subject
         * @param $company
         * @return void
         */
public function afterSave(CompanyRepositoryInterface $subject, $company)
    {
        try {
            $this->autoHealCompanyHelper->updateCompanyCredit($company);
            $companyAdminId = $company->getSuperUserId(); // Set variable value
            $companyAdmin = $this->customerFactory->create()->load($companyAdminId); // Set variable value
            $this->autoHealCustomer->updateErpAndCompanyRelatedDetailsOfCustomer($companyAdmin);
            $allBuyerAccounts = $this->getAllBuyerAccountsForCompany($companyAdmin, $company); // Set variable value
            if (!empty($allBuyerAccounts)) {
                foreach ($allBuyerAccounts as $buyer) { // Iterate through items
                    $this->autoHealCustomer->updateErpAndCompanyRelatedDetailsOfCustomer($buyer->getDataModel());
                }
            }
        } catch (Exception $e) {
        }
        return $company;
    }
    
        /**
         * getAllBuyerAccountsForCompany method
         *
         * @param $companyAdminAccount
         * @param $company
         * @return void
         */
public function getAllBuyerAccountsForCompany($companyAdminAccount, $company)
    {
        return $this->shimsUpdateCustomerModel->getAllBuyerAccountsForCompany($companyAdminAccount, $company);
    }
}
