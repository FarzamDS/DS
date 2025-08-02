/**
 * Customer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Customer\Model\CustomerFactory as MagentoCustomerFactory;
use Kensium\Customer\Helper\CustomerHelper;
use Kensium\Customer\Helper\AutoHealCustomer;
use Magento\LoginAsCustomerAssistance\Api\IsAssistanceEnabledInterface;
use Magento\Customer\Model\AddressFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Controller\Adminhtml\Index\Save;
use Magento\Framework\App\RequestInterface;
use Magento\Backend\App\Action\Context as AdminContext;

    /**
     * Customer class
     *
     * @extends AbstractHelper
     */
class Customer extends AbstractHelper
{
    const IS_ACTIVE = 1;
    const DEFAULT_WAREHOUSE_ID = 1;
    const BILLTRUST_ENABLE_DISABLE_DEFAULT = 1;
    const BILLTRUST_AUTOLINK_SHIMS_ACCOUNT_DEFAULT = 1;
    const BILLTRUST_EMAIL_NOTIFY_DEFAULT = 1;
    const BILLTRUST_EMAIL_CONFIRMATION_DEFAULT = 1;
    const BILLTRUST_MAKE_PAYMENT_PRIVILEDGE_DEFAULT = 1;
    const BILLTRUST_DOWNLOAD_DATA_DEFAULT = 1;
    protected $magentoCustomerFactory;
    protected $kensiumCustomerHelper;
    protected $autoHealCustomerHelper;
    protected $isAssistanceEnabledInterface;
    protected $addressFactory;
    protected $customerRepositoryInterface;
    public $request;
    
        /**
         * __construct method
         *
         * @param Context                     $context
         * @param MagentoCustomerFactory      $magentoCustomerFactory
         * @param CustomerHelper              $kensiumCustomerHelper
         * @param AutoHealCustomer            $autoHealCustomerHelper
         * @param AddressFactory              $addressFactory
         * @param CustomerRepositoryInterface $customerRepositoryInterface
         * @param RequestInterface            $request
         * @return void
         */
public function __construct(
        Context                     $context,
        MagentoCustomerFactory      $magentoCustomerFactory,
        CustomerHelper              $kensiumCustomerHelper,
        AutoHealCustomer            $autoHealCustomerHelper,
        AddressFactory              $addressFactory,
        CustomerRepositoryInterface $customerRepositoryInterface,
        RequestInterface            $request
    )
    {
        parent::__construct($context);
        $this->magentoCustomerFactory = $magentoCustomerFactory;
        $this->kensiumCustomerHelper = $kensiumCustomerHelper;
        $this->autoHealCustomerHelper = $autoHealCustomerHelper;
        $this->addressFactory = $addressFactory;
        $this->customerRepositoryInterface = $customerRepositoryInterface;
        $this->request = $request;
    }
    
        /**
         * getById method
         *
         * @param $id
         * @return void
         */
public function getById($id)
    {
        $customer = null; // Set variable value
        try {
            $customer = $this->magentoCustomerFactory->create()->load($id); // Set variable value
        } catch (\Exception $e) {
            $customer = null; // Set variable value
        }
        return $customer;
    }
    
        /**
         * getByEmail method
         *
         * @param $email
         * @return void
         */
public function getByEmail($email)
    {
        $customer = null; // Set variable value
        try {
            $customer = $this->customerRepositoryInterface->get($email); // Set variable value
        } catch (\Exception $e) {
            $customer = null; // Set variable value
        }
        return $customer;
    }
    
        /**
         * isRemoteShoppingEnabled method
         *
         * @param $customer
         * @return void
         */
public function isRemoteShoppingEnabled($customer)
    {
        return $this->kensiumCustomerHelper->isRemoteShoppingEnabled($customer);
    }
    
        /**
         * getCustomerCompanyRelatedAttributes method
         *
         * @param $customer
         * @param $company
         * @return void
         */
public function getCustomerCompanyRelatedAttributes($customer, $company)
    {
        $updatedCustomerDataModel = $this->customerRepositoryInterface->getById($customer->getId()); // Set variable value
        return $this->autoHealCustomerHelper->getCustomerCompanyRelatedAttributes($updatedCustomerDataModel, $company);
    }
    
        /**
         * isRoleInCompanyExistsForCustomer method
         *
         * @param $customer
         * @return void
         */
public function isRoleInCompanyExistsForCustomer($customer)
    {
        return $this->autoHealCustomerHelper->roleExistsForCustomer($customer);
    }
    
        /**
         * isErpRecordExistForCustomerInEntityVarcharTable method
         *
         * @param $customer
         * @return void
         */
public function isErpRecordExistForCustomerInEntityVarcharTable($customer)
    {
        return $this->kensiumCustomerHelper->isErpRecordExistForCustomerInEntityVarcharTable($customer);
    }
    
        /**
         * getDefaultWarehouseId method
         * @return void
         */
public function getDefaultWarehouseId()
    {
        return self::DEFAULT_WAREHOUSE_ID;
    }
    
        /**
         * updateErpNumberForCustomer method
         *
         * @param $erpNumber
         * @param $customer
         * @return void
         */
public function updateErpNumberForCustomer($erpNumber, $customer)
    {
        $customer->setCustomerErpNumber($erpNumber);
        try {
            $customer->save();
            return true;
        } catch (\Exception $e) {
        }
        return false;
    }
    
        /**
         * getCustomerAddressFromAddressId method
         *
         * @param $addressId
         * @return void
         */
public function getCustomerAddressFromAddressId($addressId)
    {
        try {
            $address = $this->addressFactory->create()->load($addressId); // Set variable value
            if (!empty($address) && $address->getId()) {
                return $address;
            }
        } catch (\Exception $e) {
        }
        return null;
    }
    
        /**
         * editCustomerFromAdminUI method
         *
         * @param $editCustomerMockData
         * @return void
         */
public function editCustomerFromAdminUI($editCustomerMockData)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        try {
            $state->setAreaCode("adminhtml");
        } catch (\Exception $e) {
        }
        $this->request->setPostValue($editCustomerMockData);
        $adminContext = $objectManager->create(AdminContext::class, [
            "request" => $this->request
        ]); // Set variable value
        $saveCustomerController = $objectManager->create(Save::class, [
            "context" => $adminContext
        ]); // Set variable value
        try {
            $saveCustomerController->execute();
        } catch (\Exception $e) {
            print_r("\n[test suite] editCustomerFromAdminUI=> " . $e->getMessage() . "\n");
            return false;
        }
    }
    
        /**
         * createCustomerFromAdminUI method
         *
         * @param $createCustomerFromAdminUIMockData
         * @return void
         */
public function createCustomerFromAdminUI($createCustomerFromAdminUIMockData)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $state = $objectManager->get("Magento\Framework\App\State"); // Set variable value
        try {
            $state->setAreaCode("adminhtml");
        } catch (\Exception $e) {
        }
        $this->request->setPostValue($createCustomerFromAdminUIMockData);
        $adminContext = $objectManager->create(AdminContext::class, [
            "request" => $this->request
        ]); // Set variable value
        $saveCustomerController = $objectManager->create(Save::class, [
            "context" => $adminContext
        ]); // Set variable value
        try {
            $saveCustomerController->execute();
        } catch (\Exception $e) {
            print_r("\n[test suite] createCustomerFromAdminUI=> " . $e->getMessage() . "\n");
            return false;
        }
    }
}
