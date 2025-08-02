/**
 * ShimsCustomerSync.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Console;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use DS\CustomerManagement\Model\UpdateCustomer;

    /**
     * ShimsCustomerSync class
     *
     * @extends Command
     */
class ShimsCustomerSync extends Command
{
    protected $customerUpdate;
    
        /**
         * __construct method
         *
         * @param UpdateCustomer $customerUpdate
         * @return void
         */
public function __construct(UpdateCustomer $customerUpdate) {
        $this->customerUpdate = $customerUpdate;
        parent::__construct();
    }
    
        /**
         * execute method
         *
         * @param InputInterface $input
         * @param OutputInterface $output
         * @return void
         */
protected function execute(
        InputInterface $input,
        OutputInterface $output
    ) {
        $this->customerUpdate->run();
        $output->writeln("Customer get Updated");
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName("shims:customer:sync");
        $this->setDescription("Add/Update customer data from SHIMS");
        parent::configure();
    }
