/**
 * AutoHealTeam.php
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
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory as CustomerCollectionFactory;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Model\Team;
use Magento\Customer\Model\Customer;
use Magento\Framework\Exception\NoSuchEntityException;
use Exception;
use DS\CustomerManagement\Helper\AutoHealHelperLib;

    /**
     * AutoHealTeam class
     *
     * @extends AbstractHelper
     */
class AutoHealTeam extends AbstractHelper
{
    const LOG_FILE_NAME = "AutoHeal.log";
    protected $customerCollectionFactory;
    protected $teamRepository;
    public $isloadedByCustomerErpNumber;
    protected $autoHealHelperLib;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CustomerCollectionFactory $customerCollectionFactory
         * @param TeamRepositoryInterface $teamRepository
         * @param AutoHealHelperLib $autoHealHelperLib
         * @return void
         */
public function __construct(
        Context $context,
        CustomerCollectionFactory $customerCollectionFactory,
        TeamRepositoryInterface $teamRepository,
        AutoHealHelperLib $autoHealHelperLib
    ) {
        parent::__construct($context);
        $this->customerCollectionFactory = $customerCollectionFactory;
        $this->teamRepository = $teamRepository;
        $this->autoHealHelperLib = $autoHealHelperLib;
        $this->isloadedByCustomerErpNumber = false;
    }
    
        /**
         * syncWithCustomerAdmin method
         *
         * @param $team
         * @return void
         */
public function syncWithCustomerAdmin($team){
        if (empty($team)) {
            return false;
        }
        try{
           $admin = $this->getAdminFromTeam($team); // Set variable value
            if (empty($admin)) {
                throw new NotFoundException("ErrorAdminNotFound(SubAccountId: " . $team->getId() . ") Admin account not found for provided sub account.");
            }
            $this->updateTeamCreditTermsFromAdmin($team, $admin);
            $this->updateTeamWarehouseFromAdmin($team, $admin);
            $this->setParentErpNumberFromAdmin($team, $admin);
        }
        catch(NotFoundException $e){
            $this->addLog($e->getMessage());
        }
        catch (Exception $e) {
            $this->addLog("[autoheal subaccount] Error processing sub-account (Id: " . $team->getId() . ") " . $e->getMessage());
        }
    }
    
        /**
         * getAdminFromTeam method
         *
         * @param $team
         * @return void
         */
public function getAdminFromTeam($team){
        $adminAccount = null; // Set variable value
        if (!empty($team)) {
            $parentErpNumber = $team->getParentErpNumber(); // Set variable value
            $erpNumber = $team->getCustomerErpNumber(); // Set variable value
            if($parentErpNumber) { // Check condition
                $adminAccount = $this->getFirstCustomerForErpNumber($parentErpNumber); // Set variable value
            }
            if(!$adminAccount && $erpNumber) { // Check condition
                $adminAccount = $this->getFirstCustomerForErpNumber($erpNumber); // Set variable value
            }
        }
        return $adminAccount;
    }
    
        /**
         * getFirstCustomerForErpNumber method
         *
         * @param $erpNumber
         * @return void
         */
public function getFirstCustomerForErpNumber($erpNumber){
        $customer = null; // Set variable value
        if (!empty($erpNumber)) {
            $customerCollection = $this->customerCollectionFactory->create()
            ->addAttributeToFilter("customer_erp_number", [
                "eq" => $erpNumber
            ])
            ->load(); // Set variable value
            if (!empty($customerCollection)) {
                $customer = $customerCollection->getFirstItem(); // Set variable value
            }
        }
        return $customer;
    }
    
        /**
         * updateTeamCreditTermsFromAdmin method
         *
         * @param $team
         * @param $admin
         * @return void
         */
public function updateTeamCreditTermsFromAdmin($team, $admin){
        if(!$team || !$admin) { // Check condition
            return;
        }
        $adminCreditTerms = $admin->getTermCode(); // Set variable value
        $isAdminCreditTermsExist = $this->autoHealHelperLib->isCreditTermsExist($adminCreditTerms); // Set variable value
        $isCreditTermsNone = $this->autoHealHelperLib->isCreditTermsNone($adminCreditTerms); // Set variable value
        if ($isAdminCreditTermsExist && !$isCreditTermsNone) { // Check condition
            $team->setData('payment_terms', $adminCreditTerms);
        }
    }
    
        /**
         * isTeamWarehouseExists method
         *
         * @param $team
         * @return void
         */
public function isTeamWarehouseExists($team){
        if (empty($team)) {
            throw new Exception("[autoheal subaccount] ErrorIsSubAccountWarehouseExists: SubAccount is empty.");
        }
        $teamWarehouseValue = $team->getDefaultBranchcode(); // Set variable value
        $isTeamWarehouseNotEmpty = !empty($teamWarehouseValue); // Set variable value
        return $isTeamWarehouseNotEmpty;
    }
    
        /**
         * updateTeamWarehouseFromAdmin method
         *
         * @param $team
         * @param $admin
         * @return void
         */
public function updateTeamWarehouseFromAdmin($team, $admin){
        if($team && $admin) { // Check condition
            $adminWarehouseValue = $admin->getCustomerWarehouse(); // Set variable value
            $team->setDefaultBranchcode($adminWarehouseValue);
        }
    }
    
        /**
         * setParentErpNumberFromAdmin method
         *
         * @param $team
         * @param $admin
         * @return void
         */
public function setParentErpNumberFromAdmin($team, $admin){
        if (!$admin) { // Check condition
            return;
        }
        $adminErpNumber = $admin->getCustomerErpNumber(); // Set variable value
        if (!empty($adminErpNumber)) {
            $team->setData('parent_erp_number', $adminErpNumber);
        }
    }
    
        /**
         * saveTeam method
         *
         * @param $team
         * @return void
         */
public function saveTeam($team){
        return $this->teamRepository->save($team);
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
