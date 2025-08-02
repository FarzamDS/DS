/**
 * OrderSave.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\OrderSynchronization\Plugin;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderRepositoryInterface;

    /**
     * OrderSave class
     */
class OrderSave
{
    
        /**
         * afterSave method
         *
         * @param OrderRepositoryInterface $subject
         * @param OrderInterface $resultOrder
         * @return void
         */
public function afterSave(
        OrderRepositoryInterface $subject,
        OrderInterface $resultOrder
    ) {
        $resultOrder = $this->saveAccountNumber($resultOrder); // Set variable value
        return $resultOrder;
    }
    
        /**
         * saveAccountNumber method
         *
         * @param OrderInterface $order
         * @return void
         */
private function saveAccountNumber(OrderInterface $order)
    {
        $extensionAttributes = $order->getExtensionAttributes(); // Set variable value
        if ( null !== $extensionAttributes ) { // Check condition
            $customPoNumber = $extensionAttributes->getPoNumber(); // Set variable value
            $requestDate = $extensionAttributes->getRequestDate(); // Set variable value
            $requestTime = $extensionAttributes->getRequestTime(); // Set variable value
            $accountNumber= $extensionAttributes->getAccountNumber(); // Set variable value
            $onsiteContactName = $extensionAttributes->getOnsiteContactName(); // Set variable value
            $onsitePhoneNumber = $extensionAttributes->getOnsitePhoneNumber(); // Set variable value
            try {
                $order->setPoNumber($customPoNumber);
                $order->setRequestDate($requestDate);
                $order->setRequestTime($requestTime);
                $order->setAccountNumber($accountNumber);
                $order->setOnsiteContactName($onsiteContactName);
                $order->setOnsitePhoneNumber($onsitePhoneNumber);
                $order->save();
            } catch (\Exception $e) {
                throw new CouldNotSaveException(
                    __('Could not add attribute to order: "%1"', $e->getMessage()),
                    $e
                );
            }
        }
        return $order;
    }
}
