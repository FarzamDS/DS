/**
 * KensiumCreateCompanyFrontendWithShimsEdit.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Command;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\ObjectManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Kensium\Customer\Controller\Account\CreatePost;
use Magento\Framework\App\RequestInterface;
use Kensium\Customer\Model\UpdateCustomer;
use Magento\Customer\Model\CustomerFactory;

    /**
     * KensiumCreateCompanyFrontendWithShimsEdit class
     *
     * @extends Command
     */
class KensiumCreateCompanyFrontendWithShimsEdit extends Command
{
    protected $_objectManager;
    protected $_storeManager;
    public $request;
    protected $createPostController;
    private $state;
    protected $updateCustomerModel;
    protected $customerModel;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param RequestInterface $request
         * @param UpdateCustomer $updateCustomerModel
         * @param CustomerFactory $customerModel
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        RequestInterface $request,
        UpdateCustomer $updateCustomerModel,
        CustomerFactory $customerModel
    ) {
        $this->state = $state;
        $this->request = $request;
        $this->updateCustomerModel = $updateCustomerModel;
        $this->customerModel = $customerModel;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:create-company-frontend-shims-edit')->setDescription('Create Company Frontend With Shims Update.');
        parent::configure();
    }
    
        /**
         * execute method
         *
         * @param InputInterface $input
         * @param OutputInterface $output
         * @return void
         */
protected function execute(InputInterface $input, OutputInterface $output)
    {
        $this->state->setAreaCode(\Magento\Framework\App\Area::AREA_FRONTEND);
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
        $companyData = $this->getCustomerData(); // Set variable value
        print_r("Company Data\n");
        print_r($companyData);
        $this->request->setPostValue($companyData);
        $createPostController = $objectManager->create(CreatePost::class); // Set variable value
        $createPostController->setRequestObject($this->request);
        $createPostController->execute(true);
        $output->writeln("Successfully created company!!");
        $output->writeln("Email: " . $companyData['email']);
        $shimsData = $this->getShimsData($companyData); // Set variable value
        $shimsPayload = $this->getPayload($shimsData); // Set variable value
        $this->updateCustomerModel->run($shimsPayload);
        $customer = $this->customerModel->create()->setWebsiteId(1)->loadByEmail($shimsData["account_email"]); // Set variable value
        if(!empty($customer)){
            if($customer->getCustomerErpNumber() != $shimsData["account_number"])
            {
                $output->writeln("Customer ERP number didn't match.");
            }
        } else {
            $output->writeln("Customer account was not updated successfully.");
        }
        print_r($customer->getData());
        return;
    }
    
        /**
         * getCustomerData method
         * @return void
         */
public function getCustomerData(){
        $dynamicKey = time() . "TestScript"; // Set variable value
        return [
            "company" => [
                "company_name" => "Test" . $dynamicKey,
                "legal_name" => "Test" . $dynamicKey,
            ],
            "email" => "farzammoeen.abcd".$dynamicKey."@gmail.com",
            "firstname" => "Farzam".$dynamicKey,
            "lastname" => "CompanyC3".$dynamicKey,
            "captcha" => [
                "company_create" => "1"
            ]
        ];
    }
    
        /**
         * getShimsData method
         *
         * @param $customer
         * @return void
         */
public function getShimsData($customer){
        $dynamicKey = time(); // Set variable value
        $customerData = [
            "firstname" => "Farzam",
            "lastname"  => "Moeen",
            "account_number"=> $dynamicKey,
            "account_name"  => "UDS Test Customer",
            "account_addr1" => "BOX 1522",
            "account_addr2" => "TEST CUSTOMER",
            "account_city"  => "NY",
            "account_state" => "NY",
            "account_zip"   => "10007",
            "billaccount_name"  => "UDS Test Customer",
            "billaccount_addr1" => "BOX 1522",
            "billaccount_addr2" => "TEST CUSTOMER",
            "billaccount_city"  => "NY",
            "billaccount_state" => "NY",
            "billaccount_zip"   => "10007",
            "is_parent" => "true",
            "parent_account_number"=> "",
            "magento_id"=> "",
            "account_dba"   => "UDS DBA",
            "account_country"   => "US",
            "account_email" => $customer["email"],
            "account_tax_id"    => "",
            "account_reseller_id"   => "",
            "account_sales_contact" => "Farzam M",
            "account_credit_contact"    => "Farzam A",
            "admin_email"   => $customer["email"],
            "admin_first_name"  => "Farzam",
            "admin_last_name"   => "Abbasi",
            "is_tax_exempt" => "false",
            "payment_terms" => "credit",
            "shop_truck_shipping_cost"    => "25.00",
            "shop_truck_available"    => "true",
            "created_date"  => "08/29/23",
            "updated_date"  => "08/29/23",
            "default_branchcode"    => "1",
            "phone" => "111-111-1111",
            "magento_customer_id"   => ""
        ]; // Set variable value
        return $customerData;
    }
    
        /**
         * getPayload method
         *
         * @param $customerData
         * @return void
         */
public function getPayload($customerData){
        $data = [
            "customers" => [
                $customerData
            ],
            "exportcount" => "1",
            "status" => "ok",
            "message" => ""
        ]; // Set variable value
        return $data;
    }
}
