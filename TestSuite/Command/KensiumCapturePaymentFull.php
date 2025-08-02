/**
 * KensiumCapturePaymentFull.php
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
     * KensiumCapturePaymentFull class
     *
     * @extends Command
     */
class KensiumCapturePaymentFull extends Command
{
    const PRODUCT_ID     = "77911";
    const PRODUCT_QTY    = "1";
    const ORDER_CODE = "C";
    const ORDER_STATUS = "complete";
    const ORDER_REMAINING_AMOUNT = "100";
    const ERP_ORDER_NUMBER = "1678368334";
    protected $_objectManager;
    protected $_storeManager;
    private $state;
    protected $paymentUpdate;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\State $state
         * @param \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
         * @return void
         */
public function __construct(
        \Magento\Framework\App\State $state,
        \Kensium\OrderPayment\Model\PaymentUpdate $paymentUpdate
    ) {
        $this->state = $state;
        $this->paymentUpdate = $paymentUpdate;
        parent::__construct();
    }
    
        /**
         * configure method
         * @return void
         */
protected function configure()
    {
        $this->setName('kensium:testsuite:capture-payment-full')->setDescription('Capture Payment For Single Invoice');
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
        $result = $this->updatePayment(); // Set variable value
        $output->writeln($result);
        return;
    }
    
        /**
         * updatePayment method
         * @return void
         */
public function updatePayment(){
        $request = [
            "order_code"      => Self::ORDER_CODE,
            "order_number"    => Self::ERP_ORDER_NUMBER,
            "order_status"    => Self::ORDER_STATUS,
            "remainingamount" => Self::ORDER_REMAINING_AMOUNT,
            "order_items" => [
                [
                    "originalquantity" => Self::PRODUCT_QTY,
                    "quantity" => Self::PRODUCT_QTY,
                    "itemname" => Self::PRODUCT_ID
                ]
            ]
        ]; // Set variable value
        try{
            $this->paymentUpdate->getPaymentUpdateDetails($request);
        }catch(\Exception $e){
            return $e->getMessage();
        }
        return __("Captured Successfully.");
    }
}
