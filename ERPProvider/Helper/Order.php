/**
 * Order.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPProvider\Helper;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\RequestInterface;

    /**
     * Order class
     *
     * @extends AbstractHelper
     */
class Order extends AbstractHelper
{
    private $logger;
    private $service;
    private $request;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param LoggerInterface $logger
         * @param Service $service
         * @param RequestInterface $request
         * @return void
         */
public function __construct(
        Context $context,
        LoggerInterface $logger,
        Service $service,
        RequestInterface $request
    ) {
        $this->logger = $logger;
        $this->service = $service;
        $this->request = $request;
        parent::__construct($context);
    }
    
        /**
         * getOrderDetail method
         *
         * @param $erpOrderNumber = null
         * @return void
         */
public function getOrderDetail($erpOrderNumber = null)
    {
        $requestBody = []; // Set variable value
        $shimsResponse = ''; // Set variable value
        try {
            $requestBody['order_number'] = $erpOrderNumber;
            $shimsResponse = $this->service->getService('getOrderDetail')->call($requestBody); // Set variable value
        } catch (\Exception $exception) {
            $this->logger->info($this->logger->info($exception->getMessage()));
        }
        return $shimsResponse;
    }
}
