/**
 * SaveAndCloseButton.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Adminhtml\Edit;
use Magento\Backend\Block\Widget\Context;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Customer\Block\Adminhtml\Edit\GenericButton;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

    /**
     * SaveAndCloseButton class
     *
     * @extends GenericButton
     * @implements ButtonProviderInterface
     */
class SaveAndCloseButton extends GenericButton implements ButtonProviderInterface
{
    protected $customerAccountManagement;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Registry $registry
         * @param AccountManagementInterface $customerAccountManagement
         * @return void
         */
public function __construct(
        Context $context,
        Registry $registry,
        AccountManagementInterface $customerAccountManagement
    ) {
        GenericButton::__construct($context, $registry);
        $this->customerAccountManagement = $customerAccountManagement;
    }
    
        /**
         * getButtonData method
         * @return void
         */
public function getButtonData()
    {
        $customerId = $this->getCustomerId(); // Set variable value
        $canModify = !$customerId || !$this->customerAccountManagement->isReadonly($this->getCustomerId()); // Set variable value
        $data = []; // Set variable value
        if ($canModify) { // Check condition
            $data = [
                'label' => __('Save and Create New'),
                'class' => 'save',
                'data_attribute' => [
                    'mage-init' => [
                        'button' => ['event' => 'saveAndContinueEdit'],
                    ],
                ],
                'sort_order' => 80,
                'url'
            ]; // Set variable value
        }
        return $data;
    }
}
