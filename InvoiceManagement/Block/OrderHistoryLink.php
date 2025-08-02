/**
 * OrderHistoryLink.php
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
use Magento\Company\Model\Authorization\RoleLocator;
use Magento\Company\Model\Authorization\PermissionProvider;

    /**
     * OrderHistoryLink class
     *
     * @extends CurrentLink
     * @implements SortLinkInterface
     */
class OrderHistoryLink extends CurrentLink implements SortLinkInterface
{
    protected $invoiceHelper = null; // Set variable value
    private $session;
    private $roleLocator;
    private $permissionProvider;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param DefaultPathInterface $defaultPath
         * @param Data $invoiceHelper
         * @param CustomerSession $session
         * @param CompanyContext $companyContext
         * @param RoleLocator $roleLocator
         * @param PermissionProvider $permissionProvider
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        DefaultPathInterface $defaultPath,
        Data $invoiceHelper,
        CustomerSession $session,
        CompanyContext $companyContext,
        RoleLocator $roleLocator,
        PermissionProvider $permissionProvider,
        array $data = []
    ) {
        $this->invoiceHelper = $invoiceHelper; // Set variable value
        $this->session = $session;
        parent::__construct($context, $defaultPath, $data);
        $this->companyContext = $companyContext;
        $this->permissionProvider = $permissionProvider;
        $this->roleLocator = $roleLocator;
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
        $roleId = $this->roleLocator->getAclRoleId(); // Set variable value
        $permissions = []; // Set variable value
        if ($roleId) { // Check condition
            $permissions = $this->permissionProvider->retrieveRolePermissions($roleId); // Set variable value
        }
        $btPermissions = $this->getBillTrustPermissions(); // Set variable value
        if($roleId > 0){ // Check condition
            if(in_array($this->resource, $btPermissions) && !isset($permissions[$this->resource])){
                return true;
            }
        }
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
    
        /**
         * getRole method
         * @return void
         */
public function getRole() {
        return $this->session->getCustomer()->getData();
    }
    
        /**
         * getBillTrustPermissions method
         * @return void
         */
private function getBillTrustPermissions(){
        return [
                "Kensium_BillTrustSso::shop_billtrust_sso_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_make_payment",
                "Kensium_Invoice::shop_billtrust_sso_invoices_view_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_download_invoices",
                "Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_notify",
                "Kensium_Invoice::shop_billtrust_sso_invoices_receive_email_confirmations",
                "Magento_Sales::kensium_orders",
                "Kensium_Invoice::shop_invoice"
        ];
    }
}
