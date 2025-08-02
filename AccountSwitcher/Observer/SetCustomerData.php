/**
 * SetCustomerData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Observer;
use Magento\Company\Model\Company;
use Magento\Company\Model\ResourceModel\Company\CollectionFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Customer;
use Magento\Customer\Model\Session;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer as EventObserver;

    /**
     * SetCustomerData class
     * @implements ObserverInterface
     */
class SetCustomerData implements ObserverInterface
{
    private $customerSession;
    private $customerRepository;
    
        /**
         * __construct method
         *
         * @param Session $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param Company $companyCollection
         * @param CollectionFactory $companyCollectionFactory
         * @param Customer $customer
         * @return void
         */
public function __construct(
        Session $customerSession,
        CustomerRepositoryInterface $customerRepository,
        Company $companyCollection,
        CollectionFactory $companyCollectionFactory,
        Customer $customer
    ) {
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->companyCollection = $companyCollection;
        $this->companyCollectionFactory = $companyCollectionFactory;
        $this->customer = $customer;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $customer = $observer->getEvent()->getCustomer(); // Set variable value
        $customerData = $this->customerRepository->getById($customer->getId()); // Set variable value
        $customerSessionData = $this->getMasterData($customerData->getCustomAttribute(
            'customer_erp_number')->getValue()); // Set variable value
        if($customerSessionData) { // Check condition
            $customerRepository = $this->customerRepository->getById($customerSessionData); // Set variable value
            if ($customerRepository->getId()) {
                if($customerRepository->getCustomAttribute('customer_erp_number') && $customerRepository->getCustomAttribute('customer_erp_number')->getValue()) {
                    $this->customerSession->setCustomerErpNumber($customerRepository
                        ->getCustomAttribute('customer_erp_number')
                        ->getValue());
                }
                if($customerRepository->getCustomAttribute('customer_truck_shipping_flag') && $customerRepository->getCustomAttribute('customer_truck_shipping_flag')->getValue()) {
                    $this->customerSession->setVpTruckAvailable($customerRepository
                        ->getCustomAttribute('customer_truck_shipping_flag')
                        ->getValue());
                }
                if($customerRepository->getCustomAttribute('customer_truck_shipping_cost') && $customerRepository->getCustomAttribute('customer_truck_shipping_cost')->getValue()) {
                    $this->customerSession->setVpTruckShippingCost(null);
                }
                if($customerRepository->getCustomAttribute('customer_warehouse') && $customerRepository->getCustomAttribute('customer_warehouse')->getValue()) {
                    $this->customerSession->setDefaultBranchcode($customerRepository
                        ->getCustomAttribute('customer_warehouse')
                        ->getValue());
                }
                if($customerRepository->getCustomAttribute('term_code') && $customerRepository->getCustomAttribute('term_code')->getValue()) {
                    $this->customerSession->setPaymentTerms($customerRepository
                        ->getCustomAttribute('term_code')->getValue());
                }
                $this->customerSession->setInvoicePrice('0');
                $this->customerSession->setInvoiceAmount('0');
            }
        } else {
            $this->customerSession->setCustomerErpNumber(null);
            $this->customerSession->setVpTruckAvailable(null);
            $this->customerSession->setVpTruckShippingCost(null);
            $this->customerSession->setDefaultBranchcode(null);
            $this->customerSession->setPaymentTerms(null);
            $this->customerSession->setInvoicePrice('0');
            $this->customerSession->setInvoiceAmount('0');
        }
    }
    
        /**
         * getMasterData method
         *
         * @param $erpNumber
         * @return void
         */
public function getMasterData($erpNumber)
    {
        $dataErpNumber = explode(",",$erpNumber.''); // Set variable value
        if(isset($dataErpNumber[0])){
            foreach($dataErpNumber as $erp){ // Iterate through items
                $customerRepository = $this->customer->getCollection()->addFieldToFilter(
                    'customer_erp_number',$erp)->load(); // Set variable value
                if ($customerRepository->getSize()) {
                    foreach($customerRepository as $custrepo){ // Iterate through items
                        return $custrepo->getId();
                    }
                }
            }
        }
        return false;
    }
}
