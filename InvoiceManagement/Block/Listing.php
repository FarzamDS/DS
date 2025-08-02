/**
 * Listing.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Block;
use Magento\Framework\Data\CollectionFactory;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;
use DS\InvoiceManagement\Helper\Data;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Kensium\Customer\Helper\CustomerHelper;

    /**
     * Listing class
     *
     * @extends Template
     */
class Listing extends Template
{
    private $collectionFactory;
    private $invoiceHelper;
    private $currency;
    private $request;
    private $currentcontext;
    protected $customerSession;
    protected $productRepository;
    protected $customerHelper;
    
        /**
         * __construct method
         *
         * @param CollectionFactory               $collectionFactory
         * @param Template\Context                $context
         * @param Data                            $invoiceHelper
         * @param PriceCurrencyInterface          $currency
         * @param Context                         $currentcontext
         * @param \Magento\Customer\Model\Session $customerSession
         * @param ProductRepositoryInterface      $productRepository
         * @param CustomerHelper                  $customerHelper
         * @param array                           $data = []
         * @return void
         */
public function __construct(
        CollectionFactory               $collectionFactory,
        Template\Context                $context,
        Data                            $invoiceHelper,
        PriceCurrencyInterface          $currency,
        Context                         $currentcontext,
        \Magento\Customer\Model\Session $customerSession,
        ProductRepositoryInterface      $productRepository,
        CustomerHelper                  $customerHelper,
        array                           $data = []
    )
    {
        $this->collectionFactory = $collectionFactory; // Set variable value
        $this->invoiceHelper = $invoiceHelper;
        $this->currency = $currency;
        $this->currentcontext = $currentcontext;
        $this->request = $context->getRequest();
        $this->customerSession = $customerSession;
        $this->productRepository = $productRepository;
        $this->customerHelper = $customerHelper;
        parent::__construct($context, $data);
    }
    
        /**
         * getPaymentAction method
         * @return void
         */
public function getPaymentAction()
    {
        return $this->getUrl(
            'customer/balance_invoice/payment'
        );
    }
    
        /**
         * getInvoiceCollection method
         *
         * @param $type
         * @param $pastdays
         * @return void
         */
public function getInvoiceCollection($type, $pastdays)
    {
        $pagination = 'pagination'; // Set variable value
        $invoices = $this->invoiceHelper->getInvoiceResponse($type, $this->getCurrentPage(), '', $pagination, $pastdays); // Set variable value
        $invoiceLimit = $this->getInvoiceListLimit(); // Set variable value
        $collection = $this->collectionFactory->create(); // Set variable value
        $count = 0; // Set variable value
        foreach ($invoices as $invoice) { // Iterate through items
            $count++;
            $InvoicesObj = new DataObject(); // Set variable value
            $InvoicesObj->setData($invoice);
            $collection->addItem($InvoicesObj);
        }
        $collection->setPageSize($invoiceLimit);
        return $collection;
    }
    
        /**
         * getInvoiceList method
         *
         * @param $page
         * @param $type
         * @param $pastdays
         * @return void
         */
public function getInvoiceList($page, $type, $pastdays)
    {
        $pagination = 'pagination'; // Set variable value
        $invoicesData = $this->getInvoiceCollection($type, $pastdays); // Set variable value
        $invoiceLimit = $this->getInvoiceListLimit(); // Set variable value
        $count = 0; // Set variable value
        if ($page > 1) { // Check condition
            $start = $invoiceLimit * ($page - 1); // Set variable value
            $invoiceArr = $this->invoiceHelper->getInvoiceResponse($type, $page, '', $pagination, $pastdays); // Set variable value
            $collection = $this->collectionFactory->create(); // Set variable value
            foreach ($invoiceArr as $invoice) { // Iterate through items
                $count++;
                if ($count > $start) { // Check condition
                    $InvoicesObj = new DataObject(); // Set variable value
                    $InvoicesObj->setData($invoice);
                    $collection->addItem($InvoicesObj);
                }
            }
            return $collection;
        }
        return $invoicesData;
    }
    
        /**
         * getCustomerInvoiceDetails method
         *
         * @param $invoiceNumber
         * @return void
         */
public function getCustomerInvoiceDetails($invoiceNumber)
    {
        try {
            $invoiceDetail = $this->invoiceHelper->getInvoiceDetailFromList($invoiceNumber); // Set variable value
            $this->customerSession->setInvoiceAmount(isset($invoiceDetail['invoicetotal']) ? $invoiceDetail['invoicetotal'] : '');
            $this->customerSession->setInvoiceId(isset($invoiceDetail['invoice_number']) ? $invoiceDetail['invoice_number'] : '');
            $this->customerSession->setErpOrderId(isset($invoiceDetail['order_number']) ? $invoiceDetail['order_number'] : '');
            $this->customerSession->setRemainingAmount(isset($invoiceDetail['remainingamount']) ? $invoiceDetail['remainingamount'] : '');
            $this->customerSession->setInvoicedate(isset($invoiceDetail['invoicedate']) ? $invoiceDetail['invoicedate'] : '');
            $this->customerSession->setInvoicetotal(isset($invoiceDetail['invoicetotal']) ? $invoiceDetail['invoicetotal'] : '');
            $this->customerSession->setBranchlocation(isset($invoiceDetail['branchlocation']) ? $invoiceDetail['branchlocation'] : '');
            $this->customerSession->setInvoiceStatus(isset($invoiceDetail['invoice_status']) ? $invoiceDetail['invoice_status'] : '');
            $this->customerSession->setErpusername(isset($invoiceDetail['username']) ? $invoiceDetail['username'] : '');
            $this->customerSession->setMessage(isset($invoiceDetail['message']) ? $invoiceDetail['message'] : '');
            return $invoiceDetail;
        } catch (Exception $e) {
            return $this;
        }
    }
    
        /**
         * getDateInFormat method
         *
         * @param $date
         * @return void
         */
public function getDateInFormat($date)
    {
        return !empty($date) ? date("M d, Y", strtotime($date)) : '';
    }
    
        /**
         * _prepareLayout method
         * @return void
         */
protected function _prepareLayout()
    {
        $pageLimit = $this->getInvoiceListLimit(); // Set variable value
        parent::_prepareLayout();
        $pastdays = $this->customerSession->getPastDaysInvoices(); // Set variable value
        if (!$pastdays) { // Check condition
            $pastdays = $this->customerSession->setPastDaysInvoices(365); // Set variable value
        }
        $requestUrl = $this->currentcontext->getRequest()->getFullActionName(); // Set variable value
        try {
            if ($requestUrl == 'customer_invoice_listing') { // Check condition
                $currentCollection = $this->getInvoiceCollection('current', ''); // Set variable value
            }
            if ($requestUrl == 'customer_invoice_pastorder') { // Check condition
                $lastYearCollection = $this->getInvoiceCollection('lastyear', $pastdays); // Set variable value
            }
            if ($requestUrl == 'customer_invoice_listing' && $currentCollection) { // Check condition
                $pager = $this->getLayout()
                    ->createBlock('Magento\Theme\Block\Html\Pager', 'vp.invoice.pager')
                    ->setAvailableLimit(array($pageLimit => $pageLimit)); // Set variable value
                $pager->setCollection($currentCollection);
                $this->setChild('pager', $pager);
                $currentCollection->load();
            }
            if ($requestUrl == 'customer_invoice_pastorder' && $lastYearCollection) { // Check condition
                $pager = $this->getLayout()
                    ->createBlock('Magento\Theme\Block\Html\Pager', 'vp.invoice.pager')
                    ->setAvailableLimit(array($pageLimit => $pageLimit))->setShowPerPage(true); // Set variable value
                $pager->setCollection($lastYearCollection);
                $this->setChild('pager', $pager);
                $lastYearCollection->load();
            }
        } catch (Exception $e) {
            return $this;
        }
        return $this;
    }
    
        /**
         * getPagerHtml method
         * @return void
         */
public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }
    
        /**
         * getLastYearPageHtml method
         * @return void
         */
public function getLastYearPageHtml()
    {
        return $this->getChildHtml('lastYearPager');
    }
    
        /**
         * getInvoiceListLimit method
         * @return void
         */
public function getInvoiceListLimit()
    {
        return $this->invoiceHelper->getLimitInvoiceList();
    }
    
        /**
         * getCurrentPage method
         * @return void
         */
public function getCurrentPage()
    {
        $page = $this->getRequest()->getParam('p'); // Set variable value
        if (!$page) { // Check condition
            $page = 1; // Set variable value
        }
        return $page;
    }
    
        /**
         * getRecentInvoiceAction method
         * @return void
         */
public function getRecentInvoiceAction()
    {
        $this->customerSession->setTypeInvoice('current');
        return $this->getUrl('customer/invoice/pastorder');
    }
    
        /**
         * getLastYearInvoiceAction method
         * @return void
         */
public function getLastYearInvoiceAction()
    {
        $this->customerSession->setTypeInvoice('lastyear');
        return $this->getUrl('customer/invoice/pastorder');
    }
    
        /**
         * getViewUrl method
         *
         * @param $invoiceId
         * @return void
         */
public function getViewUrl($invoiceId)
    {
        return $this->getUrl('customer/invoice/view', ['invoice_id' => $invoiceId]);
    }
    
        /**
         * getFormattedPrice method
         *
         * @param $amount
         * @return void
         */
public function getFormattedPrice($amount)
    {
        return $this->currency->convertAndFormat($amount);
    }
    
        /**
         * getBackUrl method
         * @return void
         */
public function getBackUrl()
    {
        return $this->getUrl('customer/invoice/pastorder');
    }
    
        /**
         * getPayInvoiceUrl method
         * @return void
         */
public function getPayInvoiceUrl()
    {
        return $this->getUrl('customer/invoice/payinvoice');
    }
    
        /**
         * getPayInvoicesUrl method
         * @return void
         */
public function getPayInvoicesUrl()
    {
        return $this->getUrl('customer/invoice/paymultipleinvoices');
    }
    
        /**
         * getPayOrderUrl method
         * @return void
         */
public function getPayOrderUrl()
    {
        return $this->getUrl('sales/order/detail/');
    }
    
        /**
         * getActionView method
         * @return void
         */
public function getActionView()
    {
        $param = $this->getRequest()->getParams(); // Set variable value
        return $param;
    }
    
        /**
         * getPastInvoiceDays method
         * @return void
         */
public function getPastInvoiceDays()
    {
        return $this->customerSession->getPastDaysInvoices();
    }
    
        /**
         * getProductUrl method
         *
         * @param $sku
         * @return void
         */
public function getProductUrl($sku)
    {
        try {
            $_product = $this->productRepository->get($sku); // Set variable value
            if ($_product) { // Check condition
                return $_product->getProductUrl();
            } else {
                return false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }
    
        /**
         * getInvoiceStatus method
         * @return void
         */
public function getInvoiceStatus()
    {
        $invoicesStatus = $this->invoiceHelper->getInvoiceStatus(); // Set variable value
        return $invoicesStatus;
    }
    
        /**
         * getInvStatus method
         * @return void
         */
public function getInvStatus()
    {
        return $this->customerSession->getInvStatus();
    }
    
        /**
         * getInvoiceAccountNumber method
         * @return void
         */
public function getInvoiceAccountNumber()
    {
        return $this->customerSession->getInvoiceAccountNumber();
    }
    
        /**
         * getInvoiceFromDate method
         * @return void
         */
public function getInvoiceFromDate()
    {
        return $this->customerSession->getInvoiceFromDate();
    }
    
        /**
         * getInvoiceToDate method
         * @return void
         */
public function getInvoiceToDate()
    {
        return $this->customerSession->getInvoiceToDate();
    }
    
        /**
         * getOrdNumber method
         * @return void
         */
public function getOrdNumber()
    {
        return $this->customerSession->getOrdNumber();
    }
    
        /**
         * getInvoiceNumber method
         * @return void
         */
public function getInvoiceNumber()
    {
        return $this->customerSession->getInvoiceNumber();
    }
    
        /**
         * getPoNumber method
         * @return void
         */
public function getPoNumber()
    {
        return $this->customerSession->getPoNumber();
    }
    
        /**
         * getSortBy method
         * @return void
         */
public function getSortBy()
    {
        return $this->customerSession->getSortBy();
    }
    
        /**
         * getSortType method
         * @return void
         */
public function getSortType()
    {
        return $this->customerSession->getSorttype();
    }
    
        /**
         * getCustomerErpNumber method
         * @return void
         */
public function getCustomerErpNumber()
    {
        return $this->customerSession->getCustomer()->getCustomerErpNumber();
    }
    
        /**
         * isCustomerAllowedToViewInvoice method
         *
         * @param $invoice
         * @return void
         */
public function isCustomerAllowedToViewInvoice($invoice)
    {
        $loggedInCustomer = $this->customerSession->getCustomer(); // Set variable value
        return $this->customerHelper->isShimsErpNumberValidForCustomer($invoice["customer_number"], $loggedInCustomer);
    }
}
