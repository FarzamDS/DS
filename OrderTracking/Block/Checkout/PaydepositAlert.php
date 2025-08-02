/**
 * PaydepositAlert.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Block\Checkout;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template as ElementTemplate;

    /**
     * PaydepositAlert class
     *
     * @extends ElementTemplate
     */
class PaydepositAlert extends ElementTemplate
{
    const TRUE_FLAG = 1;
    protected $isPaydeposit;
    protected $paydepositAmount;
    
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
        $this->paydepositAmount =  $request->getRequest()->getParam('amountpaid');
        $this->isPaydeposit =  $request->getRequest()->getParam('_paydepositPayment');
        parent::__construct($context, $data);
    }
    
        /**
         * isPaydepositPaymentMode method
         * @return void
         */
public function isPaydepositPaymentMode()
    {
        if (self::TRUE_FLAG == $this->isPaydeposit) { // Check condition
            return true;
        }
    }
    
        /**
         * isPaydepositAmount method
         * @return void
         */
public function isPaydepositAmount()
    {
        return isset($this->paydepositAmount) ? $this->paydepositAmount : '';
    }
}
