/**
 * ChangePrice.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\InvoiceManagement\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\RequestInterface;

    /**
     * ChangePrice class
     * @implements ObserverInterface
     */
class ChangePrice implements ObserverInterface
{
	
        /**
         * execute method
         *
         * @param \Magento\Framework\Event\Observer $observer
         * @return void
         */
public function execute(\Magento\Framework\Event\Observer $observer)
	{
		$item = $observer->getEvent()->getData('quote_item'); // Set variable value
		$item = ($item->getParentItem() ? $item->getParentItem() : $item); // Set variable value
		if ($item->getProduct()->getSku() == '4CC90')
		{
			$item->setCustomPrice(10);
			$item->setOriginalCustomPrice(10);
			$item->getProduct()->setIsSuperMode(true);
		}
		return $this;
	}
