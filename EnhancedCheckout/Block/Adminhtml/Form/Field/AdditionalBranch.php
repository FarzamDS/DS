/**
 * AdditionalBranch.php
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
use DS\EnhancedCheckout\Block\Adminhtml\Form\Field\BranchOptions;
use Magento\Framework\DataObject;

    /**
     * AdditionalBranch class
     *
     * @extends AbstractFieldArray
     */
class AdditionalBranch extends AbstractFieldArray
{
    
        /**
         * _prepareToRender method
         * @return void
         */
protected function _prepareToRender()
    {
        $this->addColumn('Branch',['label' => __('Branch Name'), 'size' => '20px', 'class' => 'required-entry messaage']);
        $this->addColumn('Message',['label' => __('Message'), 'size' => '50px', 'class' => 'required-entry messaage']);
        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add Message');
    }
    
        /**
         * _prepareArrayRow method
         *
         * @param DataObject $row
         * @return void
         */
protected function _prepareArrayRow(DataObject $row): void
    {
        $options = []; // Set variable value
        $tax = $row->getBranch(); // Set variable value
        if ($tax !== null) { // Check condition
            $options['0'] = 'selected="selected"';
        }
        $row->setData('option_extra_attrs', $options);
    }
}
