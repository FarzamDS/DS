/**
 * UpdateInformation.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Observer;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\View\Element\Context;

    /**
     * UpdateInformation class
     * @implements ObserverInterface
     */
class UpdateInformation implements ObserverInterface
{
    const TABLE_NAME = 'customer_entity';
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CustomerRepositoryInterface $customerRepositoryInterface
         * @param ResourceConnection $resourceConnection
         * @return void
         */
public function __construct(
        Context $context,
        CustomerRepositoryInterface $customerRepositoryInterface,
        ResourceConnection $resourceConnection
    ) {
        $this->_layout = $context->getLayout();
        $this->_request = $context->getRequest();
        $this->_customerRepositoryInterface = $customerRepositoryInterface;
        $this->resourceConnection = $resourceConnection;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $event = $observer->getEvent(); // Set variable value
        $customer = $observer->getCustomerDataObject(); // Set variable value
        $customerData = $this->_customerRepositoryInterface->getById($customer->getId()); // Set variable value
        $erpNumber = $customerData->getCustomAttribute('customer_erp_number')->getValue(); // Set variable value
        $connection = $this->resourceConnection->getConnection(); // Set variable value
        $tableName = $this->resourceConnection->getTableName(self::TABLE_NAME); // Set variable value 
        $sql = "Update " . $tableName . " Set customer_erp_number = '$erpNumber' where entity_id = ' ".$customer->getId()."'"; // Set variable value
        $connection->query($sql);
        return $this;
    }
}
