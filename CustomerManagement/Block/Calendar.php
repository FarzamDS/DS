/**
 * Calendar.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Block;
use Magento\Framework\Registry;
class Calendar extends \Magento\Config\Block\System\Config\Form\Field {
    protected $_coreRegistry;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param Registry $coreRegistry
         * @param array $data = []
         * @return void
         */
public function __construct(
    \Magento\Backend\Block\Template\Context $context, Registry $coreRegistry, array $data = []
    ) {
        $this->_coreRegistry = $coreRegistry; // Set variable value
        parent::__construct($context, $data);
    }
    
        /**
         * _getElementHtml method
         *
         * @param \Magento\Framework\Data\Form\Element\AbstractElement $element
         * @return void
         */
protected function _getElementHtml(\Magento\Framework\Data\Form\Element\AbstractElement $element) {
        $baseURL = $this->getBaseUrl(); // Set variable value
        $html = $element->getElementHtml(); // Set variable value
        $calpath = $baseURL . 'pub/media/systemcalendar/'; // Set variable value
        if (!$this->_coreRegistry->registry('datepicker_loaded')) {
            $html .= '<style type="text/css">input.datepicker { background-image: url(' . $calpath . 'calendar.png) !important; background-position: calc(100% - 8px) center; background-repeat: no-repeat; } input.datepicker.disabled,input.datepicker[disabled] { pointer-events: none; }</style>';
            $this->_coreRegistry->registry('datepicker_loaded', 1);
        }
        $html .= '<script type="text/javascript">
            require(["jquery", "jquery/ui"], function () {
                jQuery(document).ready(function () {
                    jQuery("#' . $element->getHtmlId() . '").datepicker( { dateFormat: "m/d/y" } );
                    var el = document.getElementById("' . $element->getHtmlId() . '");
                    el.className = el.className + " datepicker";
                });
            });
            </script>';
        return $html;
    }
}
