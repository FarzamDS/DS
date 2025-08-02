/**
 * CompanyHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Company\Model\ResourceModel\Company\CollectionFactory as CompanyCollectionFactory;
use Magento\Company\Model\ResourceModel\Company\Collection as CompanyCollection;
use Magento\Company\Model\Company;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\Customer;
use Magento\CompanyCredit\Api\CreditLimitManagementInterface;

    /**
     * CompanyHelper class
     *
     * @extends AbstractHelper
     */
class CompanyHelper extends AbstractHelper
{
    const COMPANY_STATUS_ACTIVE = 1;
    protected $companyCollectionFactory;
    protected $customerFactory;
    protected $creditLimitManagement;
    
        /**
         * __construct method
         *
         * @param CompanyCollectionFactory $companyCollectionFactory
         * @param CustomerFactory          $customerFactory
         * @param CreditLimitManagementInterface $creditLimitManagement
         * @return void
         */
public function __construct(
        CompanyCollectionFactory $companyCollectionFactory,
        CustomerFactory          $customerFactory,
        CreditLimitManagementInterface $creditLimitManagement
    )
    {
        $this->companyCollectionFactory = $companyCollectionFactory;
        $this->customerFactory = $customerFactory;
        $this->creditLimitManagement = $creditLimitManagement;
    }
    
        /**
         * getCompanyCollection method
         * @return void
         */
public function getCompanyCollection()
    {
        $companyCollection = $this->companyCollectionFactory->create(); // Set variable value
        return $companyCollection;
    }
    
        /**
         * setStatusFilter method
         *
         * @param $collection
         * @param $status
         * @return void
         */
public function setStatusFilter($collection, $status)
    {
        if ($collection) { // Check condition
            $collection->addFieldToFilter("status", [
                "eq" => $status
            ]);
        }
        return $collection;
    }
    
        /**
         * getAdminFromCompany method
         *
         * @param $company
         * @return void
         */
public function getAdminFromCompany($company)
    {
        $companyAdmin = null; // Set variable value
        if ($company) { // Check condition
            try {
                $superUserId = $company->getSuperUserId(); // Set variable value
                $companyAdmin = $this->customerFactory->create()->load($superUserId); // Set variable value
                if (!$companyAdmin->getId()) {
                    $companyAdmin = null; // Set variable value
                }
            } catch (\Exception $e) {
                $companyAdmin = null; // Set variable value
            }
        }
        return $companyAdmin;
    }
    
        /**
         * getCreditLimitByCompanyId method
         *
         * @param $company
         * @return void
         */
public function getCreditLimitByCompanyId($company){
        $companyCreditRecord = null; // Set variable value
        if (!$company) { // Check condition
            return null;
        }
        $companyId = $company->getId(); // Set variable value
        try{
            $companyCreditRecord = $this->creditLimitManagement->getCreditByCompanyId($companyId); // Set variable value
        } catch (NoSuchEntityException $e) {
            $companyCreditRecord = null; // Set variable value
        } catch(Exception $e){
            $companyCreditRecord = null; // Set variable value
        }
        return $companyCreditRecord;
    }
}
