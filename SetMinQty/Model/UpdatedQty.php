/**
 * UpdatedQty.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\SetMinQty\Model;
use GoMage\MageWorxOptionModification\Model\Product\Option\Value\AdditionalHtml;

    /**
     * UpdatedQty class
     *
     * @extends AdditionalHtml
     */
class UpdatedQty extends AdditionalHtml{
    
        /**
         * addHtmlToMultiSelectionOption method
         * @return void
         */
protected function addHtmlToMultiSelectionOption()
    {
        $count = 1; // Set variable value
        foreach ($this->option->getValues() as $value) {
            $count++;
            $optionValueQty = $this->getOptionQty($value->getOptionTypeId()); // Set variable value
            $optionQtyLabel = $this->getDefaultQtyLabel($this->option->getProduct()->getStoreId()); // Set variable value
            $qtyInput       = '<div class="label-qty">' .
                '<input name="options_qty[' . $this->option->getId() . '][' . $value->getOptionTypeId() . ']"' .
                ' id="options_' . $this->option->getId() . '_' . $value->getOptionTypeId() . '_qty"' .
                ' class="qty mageworx-option-qty" type="number" '; // Set variable value
            if (empty($this->hiddenDependents['preselected_values'][$value->getOptionId()])
                || !in_array(
                    $value->getOptionTypeId(),
                    array_values($this->hiddenDependents['preselected_values'][$value->getOptionId()])
                )
            ) {
                $qtyInput .= 'value="' . $optionValueQty . '" disabled';
            } else {
                $qty      = $optionValueQty ?: '1'; // Set variable value
                $qtyInput .= 'value="' . $qty . '"';
            }
            $qtyInput .= ' min="0" style="width: 3em; text-align: center; vertical-align: middle;"' .
                ' data-parent-selector="options[' . $this->option->getId() . '][' . $value->getOptionTypeId() . ']" />' .
                ' <button class="qty-decrease" onclick="(() => { let qty = this.closest(\'.label-qty\').querySelector(\'input\'); qty.value = Number(qty.value) - 1 < 1 ? 0 : Number(qty.value) - 1; })()"><span></span></button>' .
                ' <button class="qty-increase" onclick="(() => { let qty = this.closest(\'.label-qty\').querySelector(\'input\'); qty.value = Number(qty.value) + 1; })()"><span></span></button></div>';
            $tpl = new \DOMDocument('1.0', 'UTF-8'); // Set variable value
            $tpl->loadHtml($qtyInput);
            $xpath    = new \DOMXPath($this->dom); // Set variable value
            $idString = 'options_' . $this->option->getId() . '_' . $count; // Set variable value
            $input    = $xpath->query("
            $input->setAttribute('style', 'vertical-align: middle'); // Set variable value
            $input->parentNode->appendChild($this->dom->importNode($tpl->documentElement, true));
        }
    }
}
