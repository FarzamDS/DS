/**
 * KensiumUpdateCustomer.php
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

    /**
     * KensiumUpdateCustomer class
     *
     * @extends Command
     */
class KensiumUpdateCustomer extends Command
{
    protected $_objectManager;
    protected $_storeManager;
    const CUSTOMER_UPADTE_URL = 'http:
    
        /**
         * __construct method
         *
         * @param ObjectManagerInterface $objectManager
         * @param StoreManagerInterface  $storeManager
         * @return void
         */
public function __construct(
        ObjectManagerInterface $objectManager,
        StoreManagerInterface  $storeManager
    ){
        $this->_objectManager = $objectManager;
        $this->_storeManager  = $storeManager;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:updatecustomer')->setDescription('Update customer test');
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
        $customerData = $this->getCustomersData(); // Set variable value
        $response = $this->executeUpdateCustomerRequest($customerData); // Set variable value
        $output->writeln("Success!!!");
        return;
    }
    
        /**
         * executeUpdateCustomerRequest method
         *
         * @param $customerData
         * @return void
         */
public function executeUpdateCustomerRequest($customerData){
        $url = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB) . 'index.php/rest/V1/kensium/update-customers'; // Set variable value
        print_r("\nCustomer Data\n");
        print_r($customerData);
        print_r();
        exit;
        $response = $this->sendRequest($url, $customerData); // Set variable value
        print_r("\nResponse: \n");
        print_r($response);
        print_r("\n\n");
        return $response;
    }
    
        /**
         * getCustomersData method
         * @return void
         */
public function getCustomersData(){
        $id = "10"; // Set variable value
        $firstname = "Farzam" . $id; // Set variable value
        $lastname  = "Moeen" . $id; // Set variable value
        $accountNumber = "987655-" . $id; // Set variable value
        $email      = "farzammoeen1993+" . $id . "@gmail.com"; // Set variable value
        $adminEmail = "farzammoeen1993+" . $id . "@gmail.com"; // Set variable value
        $phone = "000000000" . $id; // Set variable value
        return [
            "customers" => [
                [
                    "firstname" => $firstname,
                    "lastname" => $lastname,
                    "account_number" => $accountNumber,
                    "account_name" => $firstname . " " . $lastname,
                    "account_addr1" => "House 60, Lhr",
                    "account_addr2" => "",
                    "account_city" => "ERIE",
                    "account_state" => "PA",
                    "account_zip" => "16510",
                    "billaccount_name" => $firstname . " " . $lastname,
                    "billaccount_addr1" => "2420 ST",
                    "billaccount_addr2" => "",
                    "billaccount_city" => "ERIE",
                    "billaccount_state" => "PA",
                    "billaccount_zip" => "16510",
                    "is_parent" =>  "true",
                    "parent_account_number" => "",
                    "magento_id" =>  "",
                    "account_dba" => "D DARLIN DLUMBING DNC",
                    "account_country" => "US",
                    "account_email" => $email,
                    "account_tax_id" => "25-222222",
                    "account_reseller_id" => "",
                    "account_sales_contact" => "Farzam Moeen",
                    "account_credit_contact" => "Farzam Moeen",
                    "admin_email" => $adminEmail,
                    "admin_first_name" => $firstname,
                    "admin_last_name" => $lastname,
                    "is_tax_exempt" => "true",
                    "payment_terms" => "credit",
                    "shop_truck_shipping_cost" => " 30.00",
                    "shop_truck_available" => "true",
                    "created_date" => "",
                    "updated_date" => "02/23/23",
                    "default_branchcode" => "7",
                    "phone" => $phone,
                    "magento_customer_id" => ""
                ]
            ],
            "exportcount" => "1",
            "status" => "ok",
            "message" => ""
        ];
    }
    
        /**
         * sendRequest method
         *
         * @param $url
         * @param $data
         * @return void
         */
public function sendRequest($url, $data){
        $jsonData = json_encode($data); // Set variable value
        $url = str_replace("https:
        $curl = curl_init(); // Set variable value
        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $jsonData,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer m366cgzbhbg4ayjzf697t2dwj07s3ta0',
            'Cookie: PHPSESSID=f445dc3761a9e79035bd658b2265f670; private_content_version=a7239994318f338db3b22e466b9f9dc5'
          ),
        ));
        $response = curl_exec($curl); // Set variable value
        return $response;
    }
}
