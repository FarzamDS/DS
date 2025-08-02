/**
 * EmailTemplateVars.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Observer;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Sales\Model\OrderFactory;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * EmailTemplateVars class
     * @implements ObserverInterface
     */
class EmailTemplateVars implements ObserverInterface
{
    private $timezone;
    private $storeManager;
    private $orderFactory;
    private $orderRepository;
    
        /**
         * __construct method
         *
         * @param TimezoneInterface $timezone
         * @param StoreManagerInterface $storeManager
         * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
         * @param OrderFactory $orderFactory
         * @return void
         */
public function __construct(
        TimezoneInterface $timezone,
        StoreManagerInterface $storeManager,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        OrderFactory $orderFactory
    ) {
        $this->timezone = $timezone;
        $this->storeManager = $storeManager;
        $this->orderFactory = $orderFactory;
        $this->orderRepository = $orderRepository;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        $transport = $observer->getEvent()->getTransport(); // Set variable value
        $order = $transport->getOrder(); // Set variable value
        $orderData = $this->orderFactory->create()->loadByIncrementId($order->getIncrementId()); // Set variable value
        if (!$orderData->getId()) {
            $orderData = $this->orderRepository->get($order->getId()); // Set variable value
        }
        $transport['account_number'] = $orderData->getAccountNumber();
        $transport['delivery_date_time'] = $this->getDataTimeDelivery($orderData->getRequestDate(), $orderData->getRequestTime(), $orderData->getStoreId());
        $transport['order_comment'] = $order->getBoldOrderComment();
        $transport['po_number'] = $orderData->getPoNumber();
        $transport['custom_status'] = "Received";
        $transport['custom_note'] = " ";
        if($orderData->getStatus() == 'approved') {
            $transport['custom_status'] = "Approved";
            $transport['custom_note'] = "";
        }
    }
    
        /**
         * getDataTimeDelivery method
         *
         * @param $requestDate
         * @param $requestTime
         * @param $storeId
         * @return void
         */
public function getDataTimeDelivery($requestDate, $requestTime, $storeId)
    {
        $date = $this->timezone->formatDateTime(
            new \DateTime($requestDate),
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::NONE,
            false,
            $this->timezone->getConfigTimezone('store', $this->getStore($storeId))
        ); // Set variable value
        $datetime = $date . ',' . $requestTime; // Set variable value
        return $datetime;
    }
    
        /**
         * getStore method
         *
         * @param $storeId
         * @return void
         */
public function getStore($storeId)
    {
        if ($storeId) { // Check condition
            return $this->storeManager->getStore($storeId);
        }
        return $this->storeManager->getStore();
    }
}
