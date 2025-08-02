/**
 * DateTimeConfigProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Model;
use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Cms\Api\BlockRepositoryInterface;

    /**
     * DateTimeConfigProvider class
     * @implements ConfigProviderInterface
     */
class DateTimeConfigProvider implements ConfigProviderInterface
{
    const FUTURE_DATE = 'checkout_integration/general/future_date';
    const SHIPPING_MESSAGE = 'checkout_integration/general/shipping_message';
    const BRANCH = 'checkout_integration/general/branch';
    const DATE_TIME_MESSAGE = 'checkout_integration/general/datetimemessage';
    const CHECKOUT_DELIVERY_TIME_MESSAGE_BLOCK_ID = 'shopupply-checkout-delivery-time-message';
    const US_EASTERN_TIMEZONE = 'US/Eastern';
    protected $scopeConfig;
    private $serializer;
    protected $customerSession;
    protected $customerRepository;
    protected $blockRepositoryInterface;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param SerializerInterface $serializer
         * @param CustomerSession $customerSession
         * @param CustomerRepositoryInterface $customerRepository
         * @param BlockRepositoryInterface $blockRepositoryInterface
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        SerializerInterface $serializer,
        CustomerSession $customerSession,
        CustomerRepositoryInterface $customerRepository,
        BlockRepositoryInterface $blockRepositoryInterface
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->serializer = $serializer;
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->blockRepositoryInterface = $blockRepositoryInterface;
    }
    
        /**
         * getConfig method
         * @return void
         */
public function getConfig()
    {
        $output['future_date'] = (int)$this->getFutureDate();
        $output['branch'] = $this->getBranch();
        $output['current_date_and_time'] = $this->getCurrentEastCostTime();
        return $output;
    }
    
        /**
         * getFutureDate method
         * @return void
         */
public function getFutureDate()
    {
        $future_date = $this->scopeConfig->getValue(
            self::FUTURE_DATE,
            ScopeInterface::SCOPE_STORE, 0
        ); // Set variable value
        return $future_date;
    }
    
        /**
         * getBranch method
         * @return void
         */
public function getBranch()
    {
        $returnBranch = []; // Set variable value
        $returnBranch[] = $this->getShippingMessage();
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $customerDetails = $this->customerRepository->getById($customerId); // Set variable value
        $customerBranchCode = ''; // Set variable value
        if(!empty($customerDetails->getCustomAttribute('customer_warehouse'))) {
            $customerBranchCode = $customerDetails->getCustomAttribute('customer_warehouse')->getValue(); // Set variable value
        }
        $config = $this->scopeConfig->getValue(
            self::BRANCH,
            ScopeInterface::SCOPE_STORE,
            0); // Set variable value
        if ($config != "") { // Check condition
            $dataBranch = $this->serializer->unserialize($config); // Set variable value
            foreach ($dataBranch as $value) { // Iterate through items
                if($value['branchcode'] == $customerBranchCode) { // Check condition
                    $returnBranch[] = $value['message'];
                }
            }
        }
        return $returnBranch;
    }
    
        /**
         * getShippingMessage method
         * @return void
         */
public function getShippingMessage(){
        try{
            $shippingBlock = $this->blockRepositoryInterface->getById(self::CHECKOUT_DELIVERY_TIME_MESSAGE_BLOCK_ID); // Set variable value
            if($shippingBlock){ // Check condition
                return $shippingBlock->getContent();
            }
        }
        catch(\Exception $e){
        }
        return "";
    }
    
        /**
         * getCurrentEastCostTime method
         * @return void
         */
public function getCurrentEastCostTime(){
        try {
            $date = new \DateTime(); // Set variable value 
            $date->setTimezone(new \DateTimeZone(self::US_EASTERN_TIMEZONE)); 
            return $date->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
        }
        return null;
    }
}
