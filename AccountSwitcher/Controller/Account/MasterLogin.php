/**
 * MasterLogin.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Controller\Account;
class MasterLogin extends \Magento\Framework\App\Action\Action
{
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Checkout\Model\Session $checkoutSessionMaster
         * @param \Magento\Checkout\Model\Cart $cart
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Checkout\Model\Session $checkoutSessionMaster,
        \Magento\Checkout\Model\Cart $cart,
        array $data = []
    ) {
        $this->customerSession = $customerSession; // Set variable value
        $this->customerRepositoryInterface = $customerRepositoryInterface;
        $this->storeManager = $storeManager;
        $this->checkoutSessionMaster = $checkoutSessionMaster;
        $this->cart = $cart;
        return parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $customer = $this->customerRepositoryInterface->getById($this->customerSession->getCustomer()->getId()); // Set variable value
        if ($customer->getId()) {
            $this->customerSession->setCustomerErpNumber($customer
                ->getCustomAttribute('customer_erp_number')
                ->getValue());
            $this->customerSession->setVpTruckAvailable($customer
                ->getCustomAttribute('customer_truck_shipping_flag')
                ->getValue());
            $this->customerSession->setVpTruckShippingCost(null);
            $this->customerSession->setDefaultBranchcode($customer
                ->getCustomAttribute('customer_warehouse')
                ->getValue());
            $this->customerSession->setPaymentTerms($customer
                ->getCustomAttribute('term_code')->getValue());
        }
        $allItems = $this->checkoutSessionMaster->getQuote()->getAllVisibleItems(); // Set variable value
        foreach ($allItems as $item) { // Iterate through items
            $itemId = $item->getItemId(); // Set variable value
            $this->cart->removeItem($itemId)->save();
        }
        return $this->resultRedirectFactory->create()->setPath($this->storeManager->getStore()->getBaseUrl());
    }
}
