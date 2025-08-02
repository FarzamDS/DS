/**
 * BackButton.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Adminhtml\Edit;
use Magento\Customer\Block\Adminhtml\Edit\GenericButton;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

    /**
     * BackButton class
     *
     * @extends GenericButton
     * @implements ButtonProviderInterface
     */
class BackButton extends GenericButton implements ButtonProviderInterface
{
    
        /**
         * getButtonData method
         * @return void
         */
public function getButtonData()
    {
        return [
            'label' => __('Back'),
            'on_click' => sprintf("location.href = '%s';", $this->getBackUrl()),
            'class' => 'back',
            'sort_order' => 10
        ];
    }
    
        /**
         * getBackUrl method
         * @return void
         */
public function getBackUrl()
    {
        return $this->getUrl('customer/*/');
    }
}
