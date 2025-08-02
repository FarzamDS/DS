/**
 * ApiSuite.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Model;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\ObjectManagerInterface;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * ApiSuite class
     *
     * @extends Command
     */
class ApiSuite extends Command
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
        $this->setName('kensium:testsuite')->setDescription('Test suite for kensium api testing');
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
        $question = $this->_objectManager->create(\Symfony\Component\Console\Question\ConfirmationQuestion::class, ['question'=> $this->getQuestion(), 'default' => FALSE]); // Set variable value
        $helper = $this->getHelper('question'); // Set variable value
        echo $ans = $helper->ask($input, $output, $question); // Set variable value
        $this->executeApi($ans, $output);
    }
    
        /**
         * executeApi method
         *
         * @param $option
         * @param $output
         * @return void
         */
public function executeApi($option, $output){
        switch($option){
            default:
                $customerData = $this->getCustomersData(); // Set variable value
                $output->writeln("Customer data: \n");
                $output->writeln(json_encode($customerData));
                $output->writeln("\n");
                $response = $this->executeUpdateCustomerRequest($customerData); // Set variable value
                $output->writeln(json_encode($response));
                $output->writeln("Api Successful");
        }
    }
    
        /**
         * executeUpdateCustomerRequest method
         *
         * @param $customerData
         * @return void
         */
public function executeUpdateCustomerRequest($customerData){
        $curl = curl_init(); // Set variable value
        curl_setopt_array($curl, array(
          CURLOPT_URL => $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB) . 'index.php/rest/V1/kensium/update-customers',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => json_encode($customerData),
          CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'Authorization: Bearer m366cgzbhbg4ayjzf697t2dwj07s3ta0',
            'Cookie: PHPSESSID=b994fbaa2488da47557838e3a90d91e1; private_content_version=a7239994318f338db3b22e466b9f9dc5'
          ),
        ));
        $response = curl_exec($curl); // Set variable value
        curl_close($curl);
        return $response;
    }
    
        /**
         * getQuestion method
         * @return void
         */
public function getQuestion(){
        $text = "Please select an option\n"; // Set variable value
        $text .= "1 - Update Customer\n";
        return $text;
    }
    
        /**
         * getCustomersData method
         * @return void
         */
public function getCustomersData(){
        return [
            "customers" => [
                [
                    "firstname" => "Farzam",
                    "lastname" => "Moeen",
                    "account_number" => "987654",
                    "account_name" => "Farzam Moeen",
                    "account_addr1" => "House 60, Lhr",
                    "account_addr2" => "",
                    "account_city" => "ERIE",
                    "account_state" => "PA",
                    "account_zip" => "16510",
                    "billaccount_name" => "Farzam Moeen",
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
                    "account_email" => "farzammoeen1993@gmail.com",
                    "account_tax_id" => "25-222222",
                    "account_reseller_id" => "",
                    "account_sales_contact" => "Farzam Moeen",
                    "account_credit_contact" => "Farzam Moeen",
                    "admin_email" => "farzammoeen1993@gmail.com",
                    "admin_first_name" => "Farzam",
                    "admin_last_name" => "Moeen",
                    "is_tax_exempt" => "true",
                    "payment_terms" => "credit",
                    "shop_truck_shipping_cost" => " 30.00",
                    "shop_truck_available" => "true",
                    "created_date" => "",
                    "updated_date" => "02/23/23",
                    "default_branchcode" => "7",
                    "phone" => "03320046686",
                    "magento_customer_id" => ""
                ]
            ],
            "exportcount" => "1",
            "status" => "ok",
            "message" => ""
        ];
    }
}
