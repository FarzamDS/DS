/**
 * UpdateParentErpNumber.php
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

    /**
     * UpdateParentErpNumber class
     * @implements ObserverInterface
     */
class UpdateParentErpNumber implements ObserverInterface
{
    protected $customerRepository;
    
        /**
         * __construct method
         *
         * @param CustomerRepositoryInterface $customerRepository
         * @return void
         */
public function __construct(
        CustomerRepositoryInterface $customerRepository
    ) {
        $this->customerRepository = $customerRepository;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $customer = $observer->getCustomer(); // Set variable value
        $request  = $observer->getRequest(); // Set variable value
        if(!empty($customer) && !empty($request)){  
            $postData = $request->getPostValue(); // Set variable value
            if(
                !empty($postData)
                && isset($postData["customer"])
                && isset($postData["customer"]["parent_erp_number"])
            ){
                $customer->setCustomAttribute('parent_erp_number', $postData["customer"]["parent_erp_number"]);
                try{
                    $this->customerRepository->save($customer);
                }catch(\Exception $e){
                }
            }
        }
        return $this;
    }
}
