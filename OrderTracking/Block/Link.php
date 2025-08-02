/**
 * Link.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderTracking\Block;
use DS\OrderTracking\Helper\Data;
use Magento\Framework\App\DefaultPathInterface;
use Magento\Framework\View\Element\Html\Link\Current as CurrentLink;
use Magento\Framework\View\Element\Template\Context;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Company\Model\CompanyContext;
use Magento\Customer\Block\Account\SortLinkInterface;

    /**
     * Link class
     *
     * @extends CurrentLink
     * @implements SortLinkInterface
     */
class Link extends CurrentLink implements SortLinkInterface
{
    protected $orderHelper = null; // Set variable value
    private $session;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param DefaultPathInterface $defaultPath
         * @param Data $orderHelper
         * @param CustomerSession $session
         * @param CompanyContext $companyContext
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        DefaultPathInterface $defaultPath,
        Data $orderHelper,
        CustomerSession $session,
        CompanyContext $companyContext,
        array $data = []
    ) {
        parent::__construct($context, $defaultPath, $data); // Set variable value
        $this->orderHelper = $orderHelper;
        $this->session = $session;
        $this->companyContext = $companyContext;
        if (isset($data['resource'])) {
            $this->resource = $data['resource'];
        }
    }
    
        /**
         * _toHtml method
         * @return void
         */
protected function _toHtml()
    {
        $customerErpNumber = $this->session->getCustomerErpNumber(); // Set variable value
        if ($this->orderHelper->isEnabled() && $customerErpNumber && $this->isVisible()) {
            return parent::_toHtml();
        } else {
            return '';
        }
    }
    
        /**
         * isVisible method
         * @return void
         */
protected function isVisible()
    {
        return $this->companyContext->isResourceAllowed($this->resource);
    }
    
        /**
         * getSortOrder method
         * @return void
         */
public function getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }
}
