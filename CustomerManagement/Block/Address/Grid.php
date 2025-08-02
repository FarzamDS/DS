/**
 * Grid.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Address;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterface;
use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Customer\Model\AddressFactory;
use Magento\Customer\Model\ResourceModel\Address\Collection;
use Magento\Customer\Model\ResourceModel\Address\CollectionFactory as AddressCollectionFactory;
use Magento\Customer\Model\Session;
use Magento\Directory\Model\CountryFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Theme\Block\Html\Pager;

    /**
     * Grid class
     *
     * @extends Template
     */
class Grid extends Template
{
    const CUSTOMER_ERP_NUMBER = 'customer_erp_number';
    private $currentCustomer;
    private $addressCollectionFactory;
    private $addressCollection;
    private $countryFactory;
    private $customerSession;
    private $customerRepository;
    private $addressFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CurrentCustomer $currentCustomer
         * @param AddressCollectionFactory $addressCollectionFactory
         * @param CountryFactory $countryFactory
         * @param Session $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param AddressFactory $addressFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        CurrentCustomer $currentCustomer,
        AddressCollectionFactory $addressCollectionFactory,
        CountryFactory $countryFactory,
        Session $customerSession,
        CustomerRepositoryInterface $customerRepository,
        AddressFactory $addressFactory,
        array $data = []
    ) {
        $this->currentCustomer = $currentCustomer; // Set variable value
        $this->addressCollectionFactory = $addressCollectionFactory;
        $this->countryFactory = $countryFactory;
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->addressFactory = $addressFactory;
        parent::__construct($context, $data);
    }
    
        /**
         * _prepareLayout method
         * @return void
         */
protected function _prepareLayout(): void
    {
        parent::_prepareLayout();
        $this->preparePager();
    }
    
        /**
         * getAddAddressUrl method
         * @return void
         */
public function getAddAddressUrl(): string
    {
        return $this->getUrl('customer/address/new', ['_secure' => true]);
    }
    
        /**
         * getDeleteUrl method
         * @return void
         */
public function getDeleteUrl(): string
    {
        return $this->getUrl('customer/address/delete');
    }
    
        /**
         * getAddressEditUrl method
         *
         * @param $addressId
         * @return void
         */
public function getAddressEditUrl($addressId): string
    {
        return $this->getUrl('customer/address/edit', ['_secure' => true, 'id' => $addressId]);
    }
    
        /**
         * getAdditionalAddresses method
         * @return void
         */
public function getAdditionalAddresses(): array
    {
        $additional = []; // Set variable value
        $addresses = $this->getAddressCollection(); // Set variable value
        $primaryAddressIds = [$this->getDefaultBilling(), $this->getDefaultShipping()]; // Set variable value
        foreach ($addresses as $address) { // Iterate through items
                $accountAddress = $this->setAddressAccount(); // Set variable value
                if ($accountAddress) { // Check condition
                    $additional[] = $address->getDataModel();
                }
        }
        return $additional;
    }
    
        /**
         * setAddressAccount method
         * @return void
         */
public function setAddressAccount()
    {
        if ($this->customerSession->getCustomerErpNumber()) {
            return true;
        }
        return false;
    }
    
        /**
         * getCustomer method
         * @return void
         */
public function getCustomer(): \Magento\Customer\Api\Data\CustomerInterface
    {
        $customer = $this->getData('customer'); // Set variable value
        if ($customer === null) { // Check condition
            $customer = $this->currentCustomer->getCustomer(); // Set variable value
            $this->setData('customer', $customer);
        }
        return $customer;
    }
    
        /**
         * getStreetAddress method
         *
         * @param AddressInterface $address
         * @return void
         */
public function getStreetAddress(AddressInterface $address): string
    {
        $street = $address->getStreet(); // Set variable value
        if (is_array($street)) {
            $street = implode(', ', $street); // Set variable value
        }
        return $street;
    }
    
        /**
         * getCountryByCode method
         *
         * @param string $countryCode
         * @return void
         */
public function getCountryByCode(string $countryCode): string
    {
        $country = $this->countryFactory->create(); // Set variable value
        return $country->loadByCode($countryCode)->getName();
    }
    
        /**
         * getDefaultBilling method
         * @return void
         */
public function getDefaultBilling(): int
    {
        $customer = $this->getCustomer(); // Set variable value
        return (int)$customer->getDefaultBilling();
    }
    
        /**
         * getDefaultShipping method
         * @return void
         */
public function getDefaultShipping(): int
    {
        $customer = $this->getCustomer(); // Set variable value
        return (int)$customer->getDefaultShipping();
    }
    
        /**
         * preparePager method
         * @return void
         */
private function preparePager(): void
    {
        $addressCollection = $this->getAddressCollection(); // Set variable value
        if (null !== $addressCollection) { // Check condition
            $pager = $this->getLayout()->createBlock(
                Pager::class,
                'customer.addresses.pager'
            )->setCollection($addressCollection); // Set variable value
            $this->setChild('pager', $pager);
        }
    }
    
        /**
         * getAddressCollection method
         * @return void
         */
private function getAddressCollection(): Collection
    {
        if (null === $this->addressCollection) { // Check condition
            if (null === $this->getCustomer()) {
                throw new NoSuchEntityException(__('Customer not logged in'));
            }
            $collection = $this->addressCollectionFactory->create(); // Set variable value
            $collection->setOrder('entity_id', 'desc');
            $collection->setCustomerFilter([$this->getCustomer()->getId()]);
            $this->addressCollection = $collection;
        }
        return $this->addressCollection;
    }
}
