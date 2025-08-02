/**
 * CustomerAddressDataProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Model\Address;
use Magento\Customer\Api\Data\CustomerInterface;
class CustomerAddressDataProvider extends \Magento\Customer\Model\Address\CustomerAddressDataProvider
{
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    private $customerAddresses = []; // Set variable value
    private $customerAddressDataFormatter;
    
        /**
         * __construct method
         *
         * @param \Magento\Customer\Model\Address\CustomerAddressDataFormatter $customerAddressDataFormatter
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Customer\Api\AddressRepositoryInterface $addressRepository
         * @param \Magento\Customer\Api\Data\AddressInterfaceFactory $addressDataFactory
         * @param \Magento\Customer\Model\AddressFactory $addressFactory
         * @return void
         */
public function __construct(
        \Magento\Customer\Model\Address\CustomerAddressDataFormatter $customerAddressDataFormatter,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Customer\Api\AddressRepositoryInterface $addressRepository,
        \Magento\Customer\Api\Data\AddressInterfaceFactory $addressDataFactory,
        \Magento\Customer\Model\AddressFactory $addressFactory
    ) {
        $this->customerAddressDataFormatter = $customerAddressDataFormatter;
        $this->customerSession = $customerSession;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->addressFactory = $addressFactory;
    }
    
        /**
         * getAddressDataByCustomer method
         *
         * @param CustomerInterface $customer
         * @return void
         */
public function getAddressDataByCustomer(
        CustomerInterface $customer
    ): array {
        if (!empty($this->customerAddresses)) {
            return $this->customerAddresses;
        }
        $customerOriginAddresses = $customer->getAddresses(); // Set variable value
        if (!$customerOriginAddresses) { // Check condition
            return [];
        }
        $customerAddresses = []; // Set variable value
        foreach ($customerOriginAddresses as $address) { // Iterate through items
            $data = $this->addressFactory->create()->load($address->getId()); // Set variable value
            if ($customer->getDefaultShipping() == $address->getId()) {
                $customerAddresses[$address->getId()] = $this->customerAddressDataFormatter->prepareAddress($address);
            }
            if ($this->customerSession->getCustomerErpNumber() != $customer->getCustomAttribute(
                    self::CUSTOMER_ERP_NUMBER)->getValue()) {
                if (($data->getCustomAttribute(self::CUSTOMER_ERP_NUMBER))
                    && ($data->getCustomAttribute(
                        self::CUSTOMER_ERP_NUMBER)->getValue()) == $this->customerSession->getCustomerErpNumber()) {
                    $customerAddresses[$address->getId()] = $this->customerAddressDataFormatter->prepareAddress($address);
                }
            } else {
                if ((!$data->getCustomAttribute(self::CUSTOMER_ERP_NUMBER))
                    || ($data->getCustomAttribute(
                        self::CUSTOMER_ERP_NUMBER)->getValue()) == $this->customerSession->getCustomerErpNumber()) {
                    $customerAddresses[$address->getId()] = $this->customerAddressDataFormatter->prepareAddress($address);
                }
            }
        }
        $this->customerAddresses = $customerAddresses;
        return $this->customerAddresses;
    }
}
