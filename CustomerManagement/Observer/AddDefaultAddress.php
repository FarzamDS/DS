/**
 * AddDefaultAddress.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Observer;
use Magento\Company\Model\Company\StructureFactory;
use Magento\Company\Api\Data\StructureInterface;
use Magento\Company\Model\ResourceModel\Structure\CollectionFactory;
use Magento\Company\Model\StructureRepository;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Customer\Model\AddressFactory;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\Event\ObserverInterface;

    /**
     * AddDefaultAddress class
     * @implements ObserverInterface
     */
class AddDefaultAddress implements ObserverInterface
{
    const DEFAULT_SHIPPING = 'shipping';
    const DEFAULT_BILLING = 'billing';
    const SAME_ADDRESS = 'same_address';
    private $structureFactory;
    private $structureCollection;
    private $customerRepository;
    private $customerFactory;
    private $addressFactory;
    private $addressRepository;
    private $addressDataFactory;
    private $structureRepository;
    
        /**
         * __construct method
         *
         * @param CollectionFactory $structureCollection
         * @param CustomerRepositoryInterface $customerRepository
         * @param StructureFactory $structureFactory
         * @param CustomerFactory $customerFactory
         * @param AddressFactory $addressFactory
         * @param AddressRepositoryInterface $addressRepository
         * @param AddressInterfaceFactory $addressDataFactory
         * @param StructureRepository $structureRepository
         * @return void
         */
public function __construct(
        CollectionFactory $structureCollection,
        CustomerRepositoryInterface $customerRepository,
        StructureFactory $structureFactory,
        CustomerFactory $customerFactory,
        AddressFactory $addressFactory,
        AddressRepositoryInterface $addressRepository,
        AddressInterfaceFactory $addressDataFactory,
        StructureRepository $structureRepository
    ) {
        $this->structureCollection = $structureCollection;
        $this->customerRepository = $customerRepository;
        $this->structureFactory = $structureFactory;
        $this->customerFactory = $customerFactory;
        $this->addressFactory = $addressFactory;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->structureRepository = $structureRepository;
    }
    
        /**
         * execute method
         *
         * @param \Magento\Framework\Event\Observer $observer
         * @return void
         */
public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $customer = $observer->getEvent()->getCustomer(); // Set variable value
        $masterAccountId = $this->getMasterAccount($customer->getId()); // Set variable value
        if ($masterAccountId != $customer->getId()) {
            $customerShipAddress = $customer->getDefaultShipping(); // Set variable value
            $customerBillAddress = $customer->getDefaultBilling(); // Set variable value
            $masterData = $this->customerFactory->create()->load($masterAccountId); // Set variable value
            if ($masterData->getDefaultShipping() == NULL) {
                if ($masterData->getDefaultBilling() == NULL) {
                    if ($customerShipAddress != NULL && $customerBillAddress != NULL) { // Check condition
                        if ($customerShipAddress == $customerBillAddress) { // Check condition
                            $this->deleteAddress($customer, self::SAME_ADDRESS); // Set variable value
                        } else {
                            $this->deleteAddress($customer, self::DEFAULT_SHIPPING);
                            $this->deleteAddress($customer, self::DEFAULT_BILLING);
                        }
                    } else {
                        if ($customerBillAddress != NULL) { // Check condition
                            $this->deleteAddress($customer, self::DEFAULT_BILLING);
                        }
                        if ($customerShipAddress != NULL) { // Check condition
                            $this->deleteAddress($customer, self::DEFAULT_SHIPPING);
                        }
                    }
                } else {
                    $masterBillingData = $this->addressRepository->getById($masterData->getDefaultBilling()); // Set variable value
                    if ($customerBillAddress == NULL) { // Check condition
                        $this->assignAddress($customer, $masterBillingData, self::DEFAULT_BILLING); // Set variable value
                    } else {
                        $this->updateAddress($customer, $masterBillingData, self::DEFAULT_BILLING);
                    }
                    if ($customerShipAddress != NULL) { // Check condition
                        $this->deleteAddress($customer, self::DEFAULT_SHIPPING);
                    }
                }
            } else {
                $masterShippingData = $this->addressRepository->getById($masterData->getDefaultShipping()); // Set variable value
                if ($masterData->getDefaultBilling() != NULL) {
                    $masterBillingData = $this->addressRepository->getById($masterData->getDefaultBilling()); // Set variable value
                    if ($masterData->getDefaultShipping() == $masterData->getDefaultBilling()) {
                        if ($customerShipAddress != NULL && $customerBillAddress != NULL) { // Check condition
                            if ($customerShipAddress == $customerBillAddress) { // Check condition
                                $this->deleteAddress($customer, self::DEFAULT_SHIPPING); // Set variable value
                                $this->assignAddress($customer, $masterShippingData, self::SAME_ADDRESS);
                            } else {
                                $this->deleteAddress($customer, self::DEFAULT_SHIPPING);
                                $this->deleteAddress($customer, self::DEFAULT_BILLING);
                                $this->assignAddress($customer, $masterShippingData, self::SAME_ADDRESS);
                            }
                        } else {
                            if ($customerShipAddress != NULL) { // Check condition
                                $this->deleteAddress($customer, self::DEFAULT_SHIPPING);
                            }
                            if ($customerBillAddress != NULL) { // Check condition
                                $this->deleteAddress($customer, self::DEFAULT_BILLING);
                            }
                            $this->assignAddress($customer, $masterShippingData, self::SAME_ADDRESS);
                        }
                    } else {
                        if ($customerShipAddress == NULL) { // Check condition
                            $this->assignAddress($customer, $masterShippingData, self::DEFAULT_SHIPPING); // Set variable value
                        } else {
                            $this->updateAddress($customer, $masterShippingData, self::DEFAULT_SHIPPING);
                        }
                        if ($customerBillAddress == NULL) { // Check condition
                            $this->assignAddress($customer, $masterBillingData, self::DEFAULT_BILLING); // Set variable value
                        } else {
                            $this->updateAddress($customer, $masterBillingData, self::DEFAULT_BILLING);
                        }
                    }
                } else {
                    if ($customerBillAddress != NULL) { // Check condition
                        $this->deleteAddress($customer, self::DEFAULT_BILLING);
                    }
                    if ($customerShipAddress == NULL) { // Check condition
                        $this->assignAddress($customer, $masterShippingData, self::DEFAULT_SHIPPING); // Set variable value
                    } else {
                        $this->updateAddress($customer, $masterShippingData, self::DEFAULT_SHIPPING);
                    }
                }
            }
        }
    }
    
        /**
         * deleteAddress method
         *
         * @param $customer
         * @param $defaultAddress
         * @return void
         */
private function deleteAddress($customer, $defaultAddress)
    {
        if ($customer->getDefaultBilling() != '0' || $customer->getDefaultShipping() != '0') {
            if ($defaultAddress == self::DEFAULT_SHIPPING) { // Check condition
                $address = $this->addressFactory->create()->load($customer->getDefaultShipping()); // Set variable value
                $address->delete();
            } else if ($defaultAddress == self::DEFAULT_BILLING) { // Check condition
                $address = $this->addressFactory->create()->load($customer->getDefaultBilling()); // Set variable value
                $address->delete();
            } else {
                $address->delete();
            }
        }
    }
    
        /**
         * assignAddress method
         *
         * @param $customer
         * @param $masterData
         * @param $defaultAddress
         * @return void
         */
private function assignAddress($customer, $masterData, $defaultAddress)
    {
        $address = $this->addressDataFactory->create(); // Set variable value
        $address->setFirstname($masterData->getFirstname());
        $address->setLastname($masterData->getLastname());
        $address->setCompany($masterData->getCompany());
        $address->setCountryId($masterData->getCountryId());
        $address->setRegionId($masterData->getRegionId());
        $address->setPostcode($masterData->getPostCode());
        $address->setCity($masterData->getCity());
        $address->setTelephone($masterData->getTelephone());
        $street = array(); // Set variable value
        foreach ($masterData->getStreet() as $masterStreet) {
            $street[] = $masterStreet;
        }
        $address->setStreet($street);
        $address->setCustomerId($customer->getId());
        if ($defaultAddress == self::DEFAULT_SHIPPING) { // Check condition
            $address->setIsDefaultBilling(0); // Set variable value
            $address->setIsDefaultShipping(1);
        } else if ($defaultAddress == self::DEFAULT_BILLING) { // Check condition
            $address->setIsDefaultBilling(1); // Set variable value
            $address->setIsDefaultShipping(0);
        } else {
            $address->setIsDefaultBilling(1);
            $address->setIsDefaultShipping(1);
        }
        $this->addressRepository->save($address);
    }
    
        /**
         * updateAddress method
         *
         * @param $customer
         * @param $masterData
         * @param $defaultAddress
         * @return void
         */
private function updateAddress($customer, $masterData, $defaultAddress)
    {
        if ($customer->getDefaultBilling() != '0' || $customer->getDefaultShipping() != '0') {
            if ($defaultAddress == self::DEFAULT_SHIPPING) { // Check condition
                $address = $this->addressFactory->create()->load($customer->getDefaultShipping()); // Set variable value
                $address->setIsDefaultBilling(0);
                $address->setIsDefaultShipping(1);
            } else if ($defaultAddress == self::DEFAULT_BILLING) { // Check condition
                $address = $this->addressFactory->create()->load($customer->getDefaultBilling()); // Set variable value
                $address->setIsDefaultBilling(1);
                $address->setIsDefaultShipping(0);
            } else {
                $address = $this->addressFactory->create()->load($customer->getDefaultShipping()); // Set variable value
                $address->setIsDefaultBilling(1);
                $address->setIsDefaultShipping(1);
            }
            $address->setFirstname($masterData->getFirstname());
            $address->setLastname($masterData->getLastname());
            $address->setCompany($masterData->getCompany());
            $address->setCountryId($masterData->getCountryId());
            $address->setRegionId($masterData->getRegionId());
            $address->setPostcode($masterData->getPostCode());
            $address->setCity($masterData->getCity());
            $address->setTelephone($masterData->getTelephone());
            $street = array(); // Set variable value
            foreach ($masterData->getStreet() as $masterStreet) {
                $street[] = $masterStreet;
            }
            $address->setStreet($street);
            $address->setCustomerId($customer->getId());
            $address->save();
        } else {
            $this->assignAddress($customer, $masterData, $defaultAddress);
        }
    }
    
        /**
         * getTeamName method
         *
         * @param $customerId
         * @return void
         */
private function getTeamName($customerId)
    {
        $structure = $this->structureFactory->create(); // Set variable value
        return $structure->getTeamNameByCustomerId($customerId);
    }
    
        /**
         * getMasterAccount method
         *
         * @param $customerId
         * @return void
         */
public function getMasterAccount($customerId)
    {
        $structure = $this->structureFactory->create(); // Set variable value
        $customerStructure = $structure->getStructureByCustomerId($customerId); // Set variable value
        if (!$customerStructure) { // Check condition
            return null;
        }
        $firstItem = $this->getFirstItemFromPath($customerStructure->getData(StructureInterface::PATH)); // Set variable value
        $masterAccountId = $this->structureRepository->get($firstItem); // Set variable value
        return $masterAccountId->getEntityId();
    }
    
        /**
         * getFirstItemFromPath method
         *
         * @param $path
         * @return void
         */
private function getFirstItemFromPath($path)
    {
        $pathArray = explode('/', $path); // Set variable value
        return $pathArray[0];
    }
}