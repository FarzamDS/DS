/**
 * Company.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Block\Link;
use Magento\Framework\View\Element\Html\Link;

    /**
     * Company class
     *
     * @extends Link
     * @implements \Magento\Customer\Block\Account\SortLinkInterface
     */
class Company extends Link implements \Magento\Customer\Block\Account\SortLinkInterface
{
    protected $httpContext;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Framework\App\Http\Context $httpContext
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->httpContext = $httpContext;
    }
    
        /**
         * getHref method
         * @return void
         */
public function getHref()
    {
        return $this->getUrl('sales/order/pastorder/');
    }
    
        /**
         * getLabel method
         * @return void
         */
public function getLabel()
    {
        return __('Open Orders');
    }
    
        /**
         * getSortOrder method
         * @return void
         */
public function getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }
    
        /**
         * isLoggedIn method
         * @return void
         */
public function isLoggedIn()
    {
        return $this->httpContext->getValue(Context::CONTEXT_AUTH);
    }
}
