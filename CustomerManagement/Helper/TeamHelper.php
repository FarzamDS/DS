/**
 * TeamHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Company\Model\ResourceModel\Team\CollectionFactory as TeamCollectionFactory;
use Magento\Company\Model\ResourceModel\Team\Collection as TeamCollection;
use Magento\Company\Model\Team;
use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory as CustomerCollectionFactory;
use Magento\Customer\Model\Customer;
use DS\CustomerManagement\Helper\GetUsAccount as ShimsErpSyncHelper;

    /**
     * TeamHelper class
     *
     * @extends AbstractHelper
     */
class TeamHelper extends AbstractHelper
{
	const TEAM_STATUS_ACTIVE = 1;
	protected $teamCollectionFactory;
	protected $customerCollectionFactory;
	protected $shimsErpSyncHelper;
	
        /**
         * __construct method
         *
         * @param TeamCollectionFactory $teamCollectionFactory
         * @param CustomerCollectionFactory $customerCollectionFactory
         * @param ShimsErpSyncHelper $shimsErpSyncHelper
         * @return void
         */
public function __construct(
		TeamCollectionFactory $teamCollectionFactory,
		CustomerCollectionFactory $customerCollectionFactory,
		ShimsErpSyncHelper $shimsErpSyncHelper
	){
		$this->teamCollectionFactory = $teamCollectionFactory;
		$this->customerCollectionFactory = $customerCollectionFactory;
		$this->shimsErpSyncHelper = $shimsErpSyncHelper;
	}
	
        /**
         * getTeamCollection method
         * @return void
         */
public function getTeamCollection(){
		$teamCollectionFactory = $this->teamCollectionFactory->create(); // Set variable value
		return $teamCollectionFactory;
	}
	
        /**
         * setStatusFilter method
         *
         * @param $collection
         * @param $status
         * @return void
         */
public function setStatusFilter($collection, $status){
		if ($collection) { // Check condition
			$collection->addFieldToFilter("status", [
				"eq" => $status
			]);
		}
		return $collection;
	}
	
        /**
         * getFirstCustomerByErpNumber method
         *
         * @param $erpNumber
         * @return void
         */
public function getFirstCustomerByErpNumber($erpNumber){
		$customerCollection = $this->customerCollectionFactory
			->create()                        
	        ->addAttributeToSelect("customer_erp_number")
	        ->addAttributeToFilter("customer_erp_number", [
	        	"eq" => $erpNumber
	        ])
	        ->load(); // Set variable value
	    if (!empty($customerCollection)) {
	    	return $customerCollection->getFirstItem();
	    }
	    return null;
	}
	
        /**
         * getAdminAccountFromTeam method
         *
         * @param $team
         * @return void
         */
public function getAdminAccountFromTeam($team){
		$customerErpNumber = $team->getCustomerErpNumber(); // Set variable value
		$parentErpNumber = $team->getParentErpNumber(); // Set variable value
		$adminAccount = null; // Set variable value
		try{
			if ($customerErpNumber) { // Check condition
				$adminAccount = $this->getFirstCustomerByErpNumber($customerErpNumber); // Set variable value
				if($adminAccount && !$adminAccount->getId()){
					$adminAccount = null; // Set variable value	
				}
			}
			if (!$adminAccount && $parentErpNumber) { // Check condition
				$adminAccount = $this->getFirstCustomerByErpNumber($parentErpNumber); // Set variable value
			}
			if($adminAccount && !$adminAccount->getId()){
				$adminAccount = null; // Set variable value	
			}
		} catch(\Exception $e){
			$adminAccount = null; // Set variable value
		}
		return $adminAccount;
	}
    
        /**
         * getMagentoTeamsByAdminErpNumber method
         *
         * @param $erpNumber
         * @return void
         */
public function getMagentoTeamsByAdminErpNumber($erpNumber)
    {
        return $this->shimsErpSyncHelper->getMagentoTeamsByShimsId($erpNumber);
    }
