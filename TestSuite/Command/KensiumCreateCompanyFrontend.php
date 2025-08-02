/**
 * KensiumCreateCompanyFrontend.php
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

    /**
     * KensiumCreateCompanyFrontend class
     *
     * @extends Command
     */
class KensiumCreateCompanyFrontend extends Command
{
    protected $_objectManager;
    protected $_storeManager;
    public $request;
    protected $createPostController;
    private $state;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param RequestInterface $request
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        RequestInterface $request
    ) {
        $this->state = $state;
        $this->request = $request;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:create-company-frontend')->setDescription('Create Company Frontend.');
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
        $this->request->setPostValue($companyData);
        $createPostController = $objectManager->create(CreatePost::class); // Set variable value
        $createPostController->setRequestObject($this->request);
        $createPostController->execute(true);
        $output->writeln("Successfully created company!!");
        $output->writeln("Email: " . $companyData['email']);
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
                "company_email" => "farzammoeen.company".$dynamicKey."@gmail.com",
                "vat_tax_id" => "1231",
                "reseller_id" => "1231",
                "company_sales_contact" => "abcd".$dynamicKey."@gmail.com",
                "company_credit_contact" => "abcd".$dynamicKey."@gmail.com",
                "is_tax_exempt" => "1",
                "street" => [
                    "1234",
                    ""
                ],
                "city" => "Texas",
                "country_id" => "US",
                "region_id" => "172", 
                "postcode" => "73301",
                "telephone" => "111111111",
                "fax" => "11111111",
            ],
            "email" => "farzammoeen.abcd".$dynamicKey."@gmail.com",
            "firstname" => "Farzam".$dynamicKey,
            "lastname" => "CompanyC3".$dynamicKey,
            "captcha" => [
                "company_create" => "1"
            ]
        ];
    }
}
