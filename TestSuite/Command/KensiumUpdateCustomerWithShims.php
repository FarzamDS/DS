/**
 * KensiumUpdateCustomerWithShims.php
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
use Kensium\Customer\Model\UpdateCustomer;
use Magento\Framework\App\State;

    /**
     * KensiumUpdateCustomerWithShims class
     *
     * @extends Command
     */
class KensiumUpdateCustomerWithShims extends Command
{
    protected $_objectManager;
    protected $_storeManager;
    protected $updateCustomerModel;
    private $state;
    
        /**
         * __construct method
         *
         * @param ObjectManagerInterface $objectManager
         * @param StoreManagerInterface  $storeManager
         * @param UpdateCustomer $updateCustomerModel
         * @param State $state
         * @return void
         */
public function __construct(
        ObjectManagerInterface $objectManager,
        StoreManagerInterface  $storeManager,
        UpdateCustomer $updateCustomerModel,
        State $state
    ){
        $this->_objectManager = $objectManager;
        $this->_storeManager  = $storeManager;
        $this->updateCustomerModel = $updateCustomerModel;
        $this->state = $state;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:updatecustomerwithshims')->setDescription('Update customer test');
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
        $this->updateCustomerModel->run();
        $output->writeln("Success!!!");
        return;
    }
}
