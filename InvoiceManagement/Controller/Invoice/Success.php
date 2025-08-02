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
namespace DS\InvoiceManagement\Controller\Balance\Invoice\Payment;
use DS\InvoiceManagement\Controller\AbstractInvoice;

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
            __('Customer/Invoice Payment/Success')
        );
        return $resultPage;
    }
}
