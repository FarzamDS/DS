/**
 * LinksPlugin.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Plugin;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Html\Links;

    /**
     * LinksPlugin class
     */
class LinksPlugin
{
    private $customerRepository;
    private $customer;
    private $customerSession;
    
        /**
         * __construct method
         *
         * @param CustomerRepositoryInterface $customerRepository
         * @param Customer $customer
         * @param Session $customerSession
         * @return void
         */
public function __construct(
        CustomerRepositoryInterface $customerRepository,
        Customer $customer,
        Session $customerSession
    ) {
        $this->customerRepository = $customerRepository;
        $this->customer = $customer;
        $this->customerSession = $customerSession;
    }
    
        /**
         * afterRenderLink method
         *
         * @param Links $subject
         * @param $result
         * @param AbstractBlock $link
         * @return void
         */
public function afterRenderLink(Links $subject, $result, AbstractBlock $link)
    {
        if ($this->customerSession->isLoggedIn()) {
            $customer = $this->customerRepository->getById($this->customerSession->getCustomer()->getId()); // Set variable value
            $erpNumber = explode(",", $customer->getCustomAttribute('customer_erp_number')->getValue() . ''); // Set variable value
            if ($this->customerSession->getCustomerErpNumber() != $erpNumber[0]) {
                $navigation = substr($link->getNameInLayout(), 0, 27); // Set variable value
                if ($navigation == 'customer-account-navigation') { // Check condition
                    if (($link->getNameInLayout() != 'customer-account-navigation-invoice-permission-link') &&
                        ($link->getNameInLayout() != 'customer-account-navigation-order-permission-link')) {
                        $result = ''; // Set variable value
                    }
                }
            }
        }
        return $result;
    }
}