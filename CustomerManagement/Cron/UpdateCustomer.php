/**
 * UpdateCustomer.php
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Cron;
use DS\CustomerManagement\Helper\GetUsAccount;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\TeamFactory;
use Magento\Customer\Model\AddressFactory;
use Magento\Company\Api\TeamRepositoryInterface;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Directory\Model\RegionFactory;
use Magento\Framework\App\Area;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Customer\Api\Data\CustomerInterfaceFactory;
use Magento\Customer\Api\AccountManagementInterface;
use Magento\Company\Api\Data\CompanyInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Reflection\DataObjectProcessor;
use Magento\Company\Model\CompanySuperUserGet;
use Magento\Company\Api\Data\CompanyInterfaceFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use DS\CustomerManagement\Helper\AccountApprovedEmail;
use DS\CustomerManagement\Model\UpdateCustomer as CustomerUpdate;
Class UpdateCustomer
{
    protected $accountApproved;
    protected $customerUpdate;
    const DEFAULT_SALES_REPRESENTATIVE = 'erpconnector/connectsalesperson/default_sales_person';
    
        /**
         * __construct method
         *
         * @param GetUsAccount $getUsAccount
         * @param CustomerRepositoryInterface $customerRepository
         * @param CustomerFactory $customerFactory
         * @param AddressFactory $addressFactory
         * @param TeamRepositoryInterface $teamRepository
         * @param TeamInterfaceFactory $teamFactory
         * @param AddressRepositoryInterface $addressRepository
         * @param AddressInterfaceFactory $addressDataFactory
         * @param CompanyRepositoryInterface $companyRepository
         * @param CompanyManagementInterface $companyManagement
         * @param DataObjectHelper $objectHelper
         * @param RegionFactory $regionFactory
         * @param StoreManagerInterface $storeManager
         * @param CustomerInterfaceFactory $customerDataFactory
         * @param AccountManagementInterface $customerAccountManagement
         * @param DataObjectProcessor $dataObjectProcessor
         * @param CompanySuperUserGet $superUser
         * @param CompanyInterfaceFactory $companyDataFactory
         * @param ScopeConfigInterface $scopeConfig
         * @param AccountApprovedEmail $accountApproved
         * @param CustomerUpdate $customerUpdate
         * @return void
         */
public function __construct(
        GetUsAccount $getUsAccount,
        CustomerRepositoryInterface $customerRepository,
        CustomerFactory $customerFactory,
        AddressFactory $addressFactory,
        TeamRepositoryInterface $teamRepository,
        TeamInterfaceFactory $teamFactory,
        AddressRepositoryInterface $addressRepository,
        AddressInterfaceFactory $addressDataFactory,
        CompanyRepositoryInterface $companyRepository,
        CompanyManagementInterface $companyManagement,
        DataObjectHelper $objectHelper,
        RegionFactory $regionFactory,
        StoreManagerInterface $storeManager,
        CustomerInterfaceFactory $customerDataFactory,
        AccountManagementInterface $customerAccountManagement,
        DataObjectProcessor $dataObjectProcessor,
        CompanySuperUserGet $superUser,
        CompanyInterfaceFactory $companyDataFactory,
        ScopeConfigInterface $scopeConfig,
        AccountApprovedEmail $accountApproved,
        CustomerUpdate $customerUpdate
    ) {
        $this->getUsAccount = $getUsAccount;
        $this->customerRepository = $customerRepository;
        $this->customerFactory = $customerFactory;
        $this->addressFactory = $addressFactory;
        $this->teamRepository = $teamRepository;
        $this->teamFactory = $teamFactory;
        $this->regionFactory = $regionFactory;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->companyRepository = $companyRepository;
        $this->companyManagement = $companyManagement;
        $this->objectHelper = $objectHelper;
        $this->storeManager = $storeManager;
        $this->customerDataFactory = $customerDataFactory;
        $this->customerAccountManagement = $customerAccountManagement;
        $this->dataObjectProcessor = $dataObjectProcessor;
        $this->superUser = $superUser;
        $this->companyDataFactory = $companyDataFactory;
        $this->scopeConfig = $scopeConfig;
        $this->accountApproved = $accountApproved;
        $this->customerUpdate = $customerUpdate;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->customerUpdate->run();
    }
}
