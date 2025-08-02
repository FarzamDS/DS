/**
 * AutoHealCustomer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Observer;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use DS\CustomerManagement\Helper\AutoHealCustomer as AutoHealCustomerHelper;

    /**
     * AutoHealCustomer class
     * @implements ObserverInterface
     */
class AutoHealCustomer implements ObserverInterface
{
    protected $customerRepository;
    protected $autoHealCustomerHelper;
    
        /**
         * __construct method
         *
         * @param CustomerRepositoryInterface $customerRepository
         * @param AutoHealCustomerHelper $autoHealCustomerHelper
         * @return void
         */
public function __construct(
        CustomerRepositoryInterface $customerRepository,
        AutoHealCustomerHelper $autoHealCustomerHelper
    ) {
        $this->customerRepository = $customerRepository;
        $this->autoHealCustomerHelper = $autoHealCustomerHelper;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $customerId = null; // Set variable value
        try{
            $originalCustomer = $observer->getCustomer(); // Set variable value
            $customerId = $originalCustomer->getId(); // Set variable value
            $customer = $this->customerRepository->getById($customerId); // Set variable value
            $this->autoHealCustomerHelper->updateErpAndCompanyRelatedDetailsOfCustomer($customer);
        }catch(\Exception $e){
            $this->autoHealHelper->addLog("ErrorAutoHealingCustomerFromAdminSave(customerId: ".$customerId."): " . $e->getMessage());
        }
        return $this;
    }
}
