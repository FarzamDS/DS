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
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\CompanyCredit\Api\CreditLimitManagementInterface;
use Magento\CompanyCredit\Model\CreditLimitFactory;
use Magento\CompanyCredit\Model\CreditLimit;
use Magento\CompanyCredit\Api\CreditLimitRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Exception;
use DS\CustomerManagement\Helper\AutoHealHelperLib;

    /**
     * AutoHealCompany class
     *
     * @extends AbstractHelper
     */
class AutoHealCompany extends AbstractHelper
{
    const DEFAULT_COMPANY_CREDIT_CURRENCY_CODE = "USD";
    const LOG_FILE_NAME = "AutoHeal.log";
    protected $creditLimitManagement;
    protected $creditLimitRepository;
    protected $creditLimitFactory;
    protected $autoHealHelperLib;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CreditLimitManagementInterface $creditLimitManagement
         * @param CreditLimitFactory $creditLimitFactory
         * @param CreditLimitRepositoryInterface $creditLimitRepository
         * @param AutoHealHelperLib $autoHealHelperLib
         * @return void
         */
public function __construct(
        Context $context,
        CreditLimitManagementInterface $creditLimitManagement,
        CreditLimitFactory $creditLimitFactory,
        CreditLimitRepositoryInterface $creditLimitRepository,
        AutoHealHelperLib $autoHealHelperLib
    ) {
        parent::__construct($context);
        $this->creditLimitManagement = $creditLimitManagement;
        $this->creditLimitFactory = $creditLimitFactory;
        $this->creditLimitRepository = $creditLimitRepository;
        $this->autoHealHelperLib = $autoHealHelperLib;
    }
    
        /**
         * updateCompanyCredit method
         *
         * @param $company
         * @return void
         */
public function updateCompanyCredit($company){
        if (empty($company)) {
            return false;
        }
        try{
            if (!$this->isCompanyCreditExists($company)) {
                $this->addCompanyCreditRecord($company);
            }
        } catch (Exception $e){
            $this->addLog("[autoheal company] " . $e->getMessage());
            return false;
        }
        return true;
    }
    
        /**
         * isCompanyCreditExists method
         *
         * @param $company
         * @return void
         */
public function isCompanyCreditExists($company){
        if(!$company){ // Check condition
            return;
        }
        $companyCredit = $this->getCreditByCompanyId($company); // Set variable value
        return !empty($companyCredit);
    }
    
        /**
         * getCreditByCompanyId method
         *
         * @param $company
         * @return void
         */
public function getCreditByCompanyId($company){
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
            throw new Exception("ErrorGetCreditByCompany(CompanyId: ".$companyId.") An error occured while getting credit data, " . $e->getMessage());
        }
        return $companyCreditRecord;
    }
    
        /**
         * addCompanyCreditRecord method
         *
         * @param $company
         * @return void
         */
public function addCompanyCreditRecord($company){
        if (!$company) { // Check condition
            return;
        }
        $newCreditRecord = $this->creditLimitFactory->create(); // Set variable value
        $newCreditRecord->setCompanyId($company->getId());
        $newCreditRecord->setCurrencyCode(self::DEFAULT_COMPANY_CREDIT_CURRENCY_CODE);
        try{
            $this->saveCompanyCredit($newCreditRecord);
        } catch (Exception $e){
            throw new Exception("ErrorAddingCompanyCredit(CompanyId: ".$company->getId()."): " . $e->getMessage());
        }
    }
    
        /**
         * saveCompanyCredit method
         *
         * @param $creditRecord
         * @return void
         */
public function saveCompanyCredit($creditRecord){
        return $this->creditLimitRepository->save($creditRecord);
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @return void
         */
public function addLog($msg){
        $this->autoHealHelperLib->addLog($msg, self::LOG_FILE_NAME);
    }
