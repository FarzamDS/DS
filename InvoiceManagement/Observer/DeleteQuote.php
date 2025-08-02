/**
 * DeleteQuote.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Psr\Log\LoggerInterface as Logger;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Catalog\Model\Product;
use Magento\Quote\Model\ResourceModel\Quote\CollectionFactory as QuoteCollectionFactor;
use Magento\Quote\Model\ResourceModel\Quote\Item\CollectionFactory as  QuoteCollection;

    /**
     * DeleteQuote class
     * @implements ObserverInterface
     */
class DeleteQuote implements ObserverInterface
{
	
        /**
         * __construct method
         *
         * @param Logger $logger
         * @param QuoteCollection $quoteCollection
         * @param CustomerSession $customerSession
         * @param Product $product
         * @param CartRepositoryInterface $quoteRepository
         * @param QuoteFactory $quoteFactory
         * @param QuoteCollectionFactor  $quoteCollectionFactor
         * @return void
         */
public function __construct
	(
        Logger $logger,
        QuoteCollection $quoteCollection,
        CustomerSession $customerSession,
        Product $product,
        CartRepositoryInterface $quoteRepository,
        QuoteFactory $quoteFactory,
        QuoteCollectionFactor  $quoteCollectionFactor
    ) 
    {
        $this->logger = $logger;
        $this->customerSession = $customerSession;
        $this->quoteRepository = $quoteRepository;  
        $this->product = $product;
        $this->quoteFactory = $quoteFactory;
        $this->quoteCollectionFactor = $quoteCollectionFactor;
        $this->quoteCollection = $quoteCollection;  
    }
    
        /**
         * execute method
         *
         * @param \Magento\Framework\Event\Observer $observer
         * @return void
         */
public function execute(\Magento\Framework\Event\Observer $observer)
    {       
   		$hasInvoice = $this->hasInvoiceProduct(); // Set variable value
   		if ($hasInvoice == true) 
	    { // Check condition
	    	try {
	    		$this->activatedPreviousQuote(); // Set variable value
                $this->deleteCurrentQuote();
	    	} catch (Exception $e) {
	    	}	
	    }
     }
    
        /**
         * getQuote method
         * @return void
         */
private function getQuote()
    {
        $sharedStoreIds = array(1); // Set variable value
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        if ($customerId) { // Check condition
            $quotes = $this->quoteRepository->getForCustomer($customerId,$sharedStoreIds); // Set variable value
            return $quotes;
        }
    }
    
        /**
         * hasInvoiceProduct method
         * @return void
         */
private function hasInvoiceProduct()
    {
    	$invoiceProductId = $this->product->getIdBySku('4CC90'); // Set variable value
    	$quote = $this->getQuote(); // Set variable value
    	$quoteId = $quote->getId(); // Set variable value
    	$collection = $this->quoteCollection->create()->addFieldToFilter('quote_id',$quoteId)->addFieldToFilter('product_id',$invoiceProductId); // Set variable value
    	if ($collection->getSize()) {
            return true;
        }
    	return false;
    }
    
        /**
         * deleteCurrentQuote method
         * @return void
         */
private function deleteCurrentQuote()
    {
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/deletedQuote.log'); // Set variable value
        $logger = new \Zend\Log\Logger(); // Set variable value
        $logger->addWriter($writer);
        $logger->info('deleted');
    	$quote = $this->getQuote(); // Set variable value
        $logger->info($quote->getId());
    	try {
    		$quote->delete();
    	} catch (Exception $e) {
    	}
        return $this;
    }
    
        /**
         * activatedPreviousQuote method
         * @return void
         */
private function activatedPreviousQuote()
    {
        $prevQuote = $this->getPreviousQuote(); // Set variable value
        $prevQuoteId = $prevQuote->getId(); // Set variable value
        $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/deletedQuote.log'); // Set variable value
        $logger = new \Zend\Log\Logger(); // Set variable value
        $logger->addWriter($writer);
        $logger->info('prev quote');
        $logger->info($prevQuoteId);
        if ($prevQuoteId != false) { // Check condition
            $quote = $this->quoteFactory->create()->load($prevQuoteId); // Set variable value
            $quote->setIsActive(1);
            try {
                $quote->save();
            } catch (Exception $e) {
            }
        }
        return $this;
    }
    
        /**
         * getPreviousQuote method
         * @return void
         */
private function getPreviousQuote()
    {
        $customerId = $this->customerSession->getCustomer()->getId(); // Set variable value
        $collection = $this->quoteCollectionFactor->create()->addFieldToFilter('customer_id', $customerId)->setPageSize(2)->setOrder('entity_id'); // Set variable value
        if ($collection->getSize()) {
            return $collection->getLastItem();
        } else {
            return false;
        }
    }
}
