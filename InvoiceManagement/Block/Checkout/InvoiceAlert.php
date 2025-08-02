/**
 * InvoiceAlert.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Block\Checkout;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template as ElementTemplate;

    /**
     * InvoiceAlert class
     *
     * @extends ElementTemplate
     */
class InvoiceAlert extends ElementTemplate
{
    const TRUE_FLAG = 1;
    protected $isInvoice;
    protected $invoiceAmount;
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param Context $request
         * @param array $data
         * @return void
         */
public function __construct(
        Template\Context $context,
        Context $request,
        array $data
    ) {
        $this->invoiceAmount =  $request->getRequest()->getParam('amountpaid');
        $this->isInvoice =  $request->getRequest()->getParam('_invoicePayment');
        parent::__construct($context, $data);
    }
    
        /**
         * isInvoicePaymentMode method
         * @return void
         */
public function isInvoicePaymentMode()
    {
        if (self::TRUE_FLAG == $this->isInvoice) { // Check condition
            return true;
        }
    }
    
        /**
         * isInvoiceAmount method
         * @return void
         */
public function isInvoiceAmount()
    {
        return isset($this->invoiceAmount) ? $this->invoiceAmount : '';
    }
}
