/**
 * Pager.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Block\Html;
class Pager extends \Magento\Theme\Block\Html\Pager
{
    protected $_template = 'Kensium_Invoice::html/pager.phtml'; // Set variable value
    
        /**
         * _construct method
         * @return void
         */
protected function _construct()
    {
        parent::_construct();
        $this->setData('show_amounts', true);
        $this->setData('use_container', true);
    }
    
        /**
         * getCustomLastNum method
         *
         * @param $firstNumber
         * @return void
         */
public function getCustomLastNum($firstNumber)
    {
        $limit = $this->getLimit(); // Set variable value
        return $firstNumber+($limit-1);
    }
}
