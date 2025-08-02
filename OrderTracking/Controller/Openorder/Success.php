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
namespace DS\OrderTracking\Controller\Openorder;
use Kensium\Invoice\Controller\AbstractInvoice;

    /**
     * Success class
     *
     * @extends AbstractInvoice
     */
class Success extends AbstractInvoice
{
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $resultPage = $this->pageFactory->create(); // Set variable value
        $resultPage->getConfig()->getTitle()->set(
            __('Sales/Openorder Payment/Success')
        );
        return $resultPage;
    }
}
