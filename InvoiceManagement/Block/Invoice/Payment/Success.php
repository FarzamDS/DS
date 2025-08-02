/**
 * Success.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Block\Invoice\Payment;
use Magento\Framework\View\Element\Template;

    /**
     * Success class
     *
     * @extends Template
     */
class Success extends Template
{
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param array $data = []
         * @return void
         */
public function __construct(Template\Context $context, array $data = [])
    {
        parent::__construct($context, $data); // Set variable value
    }
}
