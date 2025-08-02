/**
 * Branch.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Block\Adminhtml\Form\Field;
use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;

    /**
     * Branch class
     *
     * @extends AbstractFieldArray
     */
class Branch extends AbstractFieldArray
{
    
        /**
         * _prepareToRender method
         * @return void
         */
protected function _prepareToRender()
    {
        $this->addColumn('branch', ['label' => __('Branch Name'), 'class' => 'required-entry']);
        $this->addColumn('branchcode', ['label' => __('Branch Code'), 'class' => 'required-entry']);
        $this->addColumn('message', ['label' => __('Message'), 'class' => 'required-entry']);
        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add Message');
    }
}
