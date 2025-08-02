/**
 * DatetimeRequestConfigProvider.php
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

    /**
     * DatetimeRequestConfigProvider class
     * @implements ConfigProviderInterface
     */
class DatetimeRequestConfigProvider implements ConfigProviderInterface
{
    const FUTURE_DATE = 'checkout_integration/general/future_date';
    const BRANCH = 'checkout_integration/general/branch';
    protected $scopeConfig;
    private $serializer;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param SerializerInterface $serializer
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        SerializerInterface $serializer
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->serializer = $serializer;
    }
    
        /**
         * getConfig method
         * @return void
         */
public function getConfig()
    {
        $output['future_date'] = (int)$this->getFutureDate();
        $output['branch'] = $this->getBranch();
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
        $returnBranch = __("Date and Time is not guaranteed on Shop"); // Set variable value
        $config = $this->scopeConfig->getValue(
            self::BRANCH,
            ScopeInterface::SCOPE_STORE,
            0); // Set variable value
        if ($config != "") { // Check condition
            $dataBranch = $this->serializer->unserialize($config); // Set variable value
            foreach ($dataBranch as $value) { // Iterate through items
                $returnBranch = $value['Message']; // Set variable value
            }
        }
        return $returnBranch;
    }
}
