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
namespace DS\InvoiceManagement\Block;
use DS\InvoiceManagement\Helper\Data;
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
    protected $invoiceHelper = null; // Set variable value
    private $session;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param DefaultPathInterface $defaultPath
         * @param Data $invoiceHelper
         * @param CustomerSession $session
         * @param CompanyContext $companyContext
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        DefaultPathInterface $defaultPath,
        Data $invoiceHelper,
        CustomerSession $session,
        CompanyContext $companyContext,
        array $data = []
    ) {
        $this->invoiceHelper = $invoiceHelper; // Set variable value
        $this->session = $session;
        parent::__construct($context, $defaultPath, $data);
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
        if ($this->invoiceHelper->isEnabled() && $customerErpNumber && $this->isVisible()) {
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
