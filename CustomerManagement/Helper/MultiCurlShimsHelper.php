/**
 * MultiCurlShimsHelper.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Kensium\ERPConnector\Helper\Services\Http;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Kensium\ERPConnector\Helper\Erp\Shims as ShimsHelper;

    /**
     * MultiCurlShimsHelper class
     *
     * @extends ShimsHelper
     */
class MultiCurlShimsHelper extends ShimsHelper
{
    private $configData = null; // Set variable value
    protected $http;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Http $http
         * @return void
         */
public function __construct(
        Context $context,
        Http $http
    ) {
        parent::__construct($context, $http);
        $this->http = $http;
    }
    
        /**
         * getAuth method
         * @return void
         */
public function getAuth()
    {
        $environment = $this->getShimsEnvironment(); // Set variable value
        if ($environment == self::ERP_SERVICE_MODE) { // Check condition
            $url = $this->getProductionUrl(); // Set variable value
            $userName = $this->getProductionUserName(); // Set variable value
            $userPassword = $this->getProductionUserPassword(); // Set variable value
            $this->configData['auth'] = [$userName, $userPassword];
            $this->configData['base_url'] = $url;
        } else {
            $url = $this->getSandboxUrl(); // Set variable value
            $userName = $this->getSandboxUserName(); // Set variable value
            $userPassword = $this->getSandboxUserPassword(); // Set variable value
            $this->configData['auth'] = [$userName, $userPassword];
            $this->configData['base_url'] = $url;
        }
        return $this->configData;
    }
}
