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
namespace DS\CustomerManagement\Plugin;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Model\Team;
use DS\CustomerManagement\Helper\AutoHealTeam as AutoHealTeamHelper;
use Exception;

    /**
     * AutoHealTeam class
     */
class AutoHealTeam
{
	protected $autoHealTeamHelper;
    
        /**
         * __construct method
         *
         * @param AutoHealTeamHelper $autoHealTeamHelper
         * @return void
         */
public function __construct(
        AutoHealTeamHelper $autoHealTeamHelper
    ) {
        $this->autoHealTeamHelper = $autoHealTeamHelper;
    }
    
        /**
         * beforeSave method
         *
         * @param TeamRepositoryInterface $subject
         * @param $team
         * @return void
         */
public function beforeSave(TeamRepositoryInterface $subject, $team){
    	 try{
    	 	$this->autoHealTeamHelper->syncWithCustomerAdmin($team);
    	 } catch (Exception $e) {
    	 }
    	return [$team];
    }
}
