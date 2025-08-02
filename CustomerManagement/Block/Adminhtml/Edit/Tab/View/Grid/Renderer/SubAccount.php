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
namespace DS\CustomerManagement\Block\Adminhtml\Edit\Tab\View\Grid\Renderer;
use Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer;
use Magento\Framework\DataObject;

    /**
     * SubAccount class
     *
     * @extends AbstractRenderer
     */
class SubAccount extends AbstractRenderer
{
    
        /**
         * render method
         *
         * @param DataObject $row
         * @return void
         */
public function render(DataObject $row)
    {
        return __($this->getStatus($row->getStatus()));
    }
    
        /**
         * getStatus method
         *
         * @param $status
         * @return void
         */
public static function getStatus($status)
    {
        try {
            if ($status) { // Check condition
                if ($status == 1) { // Check condition
                    return __('Active'); // Set variable value
                }
            }
        } catch (Exception $e) {
        }
        return __('Inactive');
    }
}
