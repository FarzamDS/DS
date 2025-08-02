/**
 * PersonalInfo.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Block\Adminhtml\Edit\Tab\View;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Customer\Model\Address\Mapper;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Customer\Model\Customer;
use Magento\Customer\Block\Adminhtml\Edit\Tab\View\PersonalInfo as MagentoPersonalInfo;

    /**
     * PersonalInfo class
     *
     * @extends MagentoPersonalInfo
     */
class PersonalInfo extends MagentoPersonalInfo
{
    
        /**
         * getBillTrustLastLoginDate method
         * @return void
         */
public function getBillTrustLastLoginDate(){
        $lastBTLoginDate = $this->getCustomer()->getCustomAttribute('billtrust_last_login_date'); // Set variable value
        if(!empty($lastBTLoginDate)){
            $lastBTLoginDate = $lastBTLoginDate->getValue(); // Set variable value
            if(!empty($lastBTLoginDate)){
                return $this->formatDate($lastBTLoginDate, \IntlDateFormatter::MEDIUM, true);
            }
        }
        return '';
    }
}
