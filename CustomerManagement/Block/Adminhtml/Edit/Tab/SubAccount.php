/**
 * SubAccount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Adminhtml\Edit\Tab;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Framework\Registry;
use Magento\Ui\Component\Layout\Tabs\TabInterface;

    /**
     * SubAccount class
     *
     * @extends Template
     * @implements TabInterface
     */
class SubAccount extends Template implements TabInterface
{
    protected $_coreRegistry;
    private $registry;
    private $companyManagement;
    private $companyRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Registry $registry
         * @param CompanyManagementInterface $companyManagement
         * @param CompanyRepositoryInterface $companyRepository
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        Registry $registry,
        CompanyManagementInterface $companyManagement,
        CompanyRepositoryInterface $companyRepository,
        array $data = []
    ) {
        $this->registry = $registry; // Set variable value
        $this->companyManagement = $companyManagement;
        $this->companyRepository = $companyRepository;
        parent::__construct($context, $data);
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
         * getTabLabel method
         * @return void
         */
public function getTabLabel()
    {
        return __('SubAccount');
    }
    
        /**
         * getTabTitle method
         * @return void
         */
public function getTabTitle()
    {
        return __('SubAccount');
    }
    
        /**
         * canShowTab method
         * @return void
         */
public function canShowTab()
    {
        if(empty($this->getCustomerId())){
            return false;
        }
        $getMasterId = $this->getMasterId(); // Set variable value
        if ($getMasterId == $this->getCustomerId()) {
            return true; // Set variable value
        }
        return false;
    }
    
        /**
         * isHidden method
         * @return void
         */
public function isHidden()
    {
        if ($this->getCustomerId()) {
            return false;
        }
        return true;
    }
    
        /**
         * getTabClass method
         * @return void
         */
public function getTabClass()
    {
        return '';
    }
    
        /**
         * getTabUrl method
         * @return void
         */
public function getTabUrl()
    {
        return $this->getUrl('subaccount/*/index', ['_current' => true]);
    }
    
        /**
         * isAjaxLoaded method
         * @return void
         */
public function isAjaxLoaded()
    {
        return true;
    }
    
        /**
         * getMasterId method
         * @return void
         */
public function getMasterId()
    {
        if(!empty($this->getCustomerId())){
            $companyData = $this->companyManagement->getByCustomerId($this->getCustomerId()); // Set variable value
            if ($companyData) { // Check condition
                try {
                    $companyId = $this->companyManagement->getByCustomerId($this->getCustomerId())->getId(); // Set variable value
                    $company = $this->companyRepository->get($companyId); // Set variable value
                } catch (NoSuchEntityException $e) {
                    $company = null; // Set variable value
                }
                return $company['super_user_id'];
            } 
        }
    }
}
