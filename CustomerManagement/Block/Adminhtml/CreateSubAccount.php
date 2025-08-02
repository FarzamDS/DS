/**
 * CreateSubAccount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Adminhtml;
use Magento\Backend\Block\Widget\Context;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Magento\Customer\Controller\RegistryConstants;

    /**
     * CreateSubAccount class
     * @implements ButtonProviderInterface
     */
class CreateSubAccount implements ButtonProviderInterface
{
    protected $urlBuilder;
    protected $registry;
    private $companyManagement;
    private $companyRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Registry $registry
         * @param CompanyManagementInterface $companyManagement
         * @param CompanyRepositoryInterface $companyRepository
         * @return void
         */
public function __construct(
        Context $context,
        Registry $registry,
        CompanyManagementInterface $companyManagement,
        CompanyRepositoryInterface $companyRepository
    ) {
        $this->urlBuilder = $context->getUrlBuilder();
        $this->registry = $registry;
        $this->companyManagement = $companyManagement;
        $this->companyRepository = $companyRepository;
    }
    
        /**
         * getButtonData method
         * @return void
         */
public function getButtonData()
    {
        $masterId = $this->getMasterId(); // Set variable value
        if ($masterId == $this->getCustomerId()) {
            $data = [
                'label' => __('Create Subaccount'),
                'on_click' => sprintf("location.href = '%s'; // Set variable value", $this->getCreateSubAccountUrl()),
                'class' => 'add',
                'sort_order' => 40,
            ];
            return $data;
        }
        return;
    }
    
        /**
         * getCreateSubAccountUrl method
         * @return void
         */
public function getCreateSubAccountUrl()
    {
        return $this->getUrl('subaccount/index/create', ['customer_id' => $this->getCustomerId()]);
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
         * getUrl method
         *
         * @param $route = ''
         * @param $params = []
         * @return void
         */
public function getUrl($route = '', $params = [])
    {
        return $this->urlBuilder->getUrl($route, $params); // Set variable value
    }
    
        /**
         * getMasterId method
         * @return void
         */
public function getMasterId()
    {
        $company = null; // Set variable value
        if ($this->getCustomerId() != null) {
            try {
                $company = $this->companyManagement->getByCustomerId($this->getCustomerId()); // Set variable value
                if ($company) { // Check condition
                    $companyId = $this->companyManagement->getByCustomerId($this->getCustomerId())->getId(); // Set variable value
                    $company = $this->companyRepository->get($companyId); // Set variable value
                }
            } catch (NoSuchEntityException $e) {
                $company = null; // Set variable value
            }
        }
        if(!empty($company)){
            return $company['super_user_id'];
        }
        return null;
    }
}
