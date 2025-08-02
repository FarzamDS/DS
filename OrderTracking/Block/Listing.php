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
namespace DS\OrderTracking\Block;
use Magento\Framework\Data\CollectionFactory;
use Magento\Framework\DataObject;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Template;
use DS\OrderTracking\Helper\Data;
use Kensium\Invoice\Helper\Data as InvoiceHelper;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Kensium\Customer\Helper\CustomerHelper;

    /**
     * Listing class
     *
     * @extends Template
     */
class Listing extends Template
{
    const DEFAULT_COUNTRY_NAME = 'United States';
    private $collectionFactory;
    private $orderHelper;
    private $invoiceHelper;
    private $currency;
    private $request;
    private $currentcontext;
    protected $customerSession;
    protected $orderCollection;
    protected $orderCollectionFactory;
    protected $scopeConfig;
    protected $productRepository;
    protected $customerHelper;
    
        /**
         * __construct method
         *
         * @param CollectionFactory $collectionFactory
         * @param Template\Context $context
         * @param Data $orderHelper
         * @param InvoiceHelper $invoiceHelper
         * @param PriceCurrencyInterface $currency
         * @param Context $currentcontext
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
         * @param ScopeConfigInterface $scopeConfig
         * @param \Magento\Sales\Model\ResourceModel\Order\Collection $ordersCollection
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param OrderCollectionFactory $orderCollectionFactory
         * @param CustomerHelper $customerHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        CollectionFactory $collectionFactory,
        Template\Context $context,
        Data $orderHelper,
        InvoiceHelper $invoiceHelper,
        PriceCurrencyInterface $currency,
        Context $currentcontext,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        ScopeConfigInterface $scopeConfig,
        \Magento\Sales\Model\ResourceModel\Order\Collection $ordersCollection,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        OrderCollectionFactory $orderCollectionFactory,
        CustomerHelper $customerHelper,
        array $data = []
    ) {
        $this->ordersCollection = $ordersCollection; // Set variable value
        $this->collectionFactory = $collectionFactory;
        $this->orderHelper = $orderHelper;
        $this->invoiceHelper = $invoiceHelper;
        $this->currency = $currency;
        $this->currentcontext = $currentcontext;
        $this->request = $context->getRequest();
        $this->customerSession = $customerSession;
        $this->orderRepository = $orderRepository;
        $this->scopeConfig = $scopeConfig;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->productRepository = $productRepository;
        $this->customerHelper = $customerHelper;
        parent::__construct($context, $data);
    }
    
        /**
         * getOpenOrderCollection method
         *
         * @param $type
         * @param $pastdays
         * @return void
         */
public function getOpenOrderCollection($type,$pastdays)
    {
        $pagination = 'pagination'; // Set variable value
        $orderLimit = $this->orderHelper->getOrderCount($type,$this->getCurrentPage(),'',$pagination,$pastdays); // Set variable value
        $openOrders = $this->orderHelper->getOrderResponse($type,$this->getCurrentPage(),'',$pagination,$pastdays); // Set variable value
        $collection = $this->collectionFactory->create(); // Set variable value
        $count = 0; // Set variable value
        if ($openOrders && count($openOrders)) {            
            foreach ($openOrders as $openOrder) { // Iterate through items
                $count++;
                $openOrderObj = new DataObject(); // Set variable value
                $openOrderObj->setData($openOrder);
                $collection->addItem($openOrderObj);
            }
        }
        $collection->setPageSize($orderLimit);
        $this->orderCollection[$type] = $collection;
        return $collection;
    }
    
        /**
         * getOrderList method
         *
         * @param $page
         * @param $type
         * @param $pastdays
         * @return void
         */
public function getOrderList($page, $type, $pastdays)
    {
        $orderLimit = $this->getOrderListLimit(); // Set variable value
        $count = 0; // Set variable value
        if ($page == 1) { // Check condition
            $start = $orderLimit; // Set variable value
        } else {
            $start = $orderLimit * ($page - 1); // Set variable value
        }
        $openOrders = $this->orderHelper->getOrderResponse($type,$page,'','',$pastdays); // Set variable value
        $collection = $this->collectionFactory->create(); // Set variable value
        try {            
            foreach ($openOrders as $openOrder) { // Iterate through items
                if ($count < $start) { // Check condition
                    $openOrderObj = new DataObject(); // Set variable value
                    $openOrderObj->setData($openOrder);
                    $collection->addItem($openOrderObj);
                }
                $count++;
            }
        } catch (\Exception $e) {
            $openOrderObj = new DataObject(); // Set variable value
            $collection->addItem($openOrderObj);
        }
        return $collection;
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
        $invoiceLimit = $this->getOrderListLimit(); // Set variable value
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
        $invoicesData = $this->getInvoiceCollection($type,$pastdays); // Set variable value
        $invoiceLimit = $this->getOrderListLimit(); // Set variable value
        $count = 0; // Set variable value
        if ($page > 1) { // Check condition
            $start = $invoiceLimit * ($page - 1); // Set variable value
            $invoiceArr = $this->invoiceHelper->getInvoiceResponse($type,$page,'',$pagination,$pastdays); // Set variable value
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
         * getCustomerOrderDetails method
         *
         * @param $orderNumber
         * @return void
         */
public function getCustomerOrderDetails($orderNumber)
    {
        $orderdata = $this->orderHelper->getOrderDetail(); // Set variable value
        $prepaidPayment = $this->scopeConfig->getValue('open_order/orderstatus/codes_prepaid_payment'); // Set variable value
        $postpaidPayment = $this->scopeConfig->getValue('open_order/orderstatus/codes_terms_payment'); // Set variable value
        $prepaidcodes = explode(',',$prepaidPayment); // Set variable value
        $postpaidcodes = explode(',',$postpaidPayment); // Set variable value
        $orderdata['magento_order_payment'] = '';
        if (empty($order['order_date'])) {
            return $orderdata;
        }
        if ($orderdata['order_code'] =='B') { // Check condition
            $order_collection = $this->ordersCollection->addAttributeToSelect('entity_id')
                ->addFieldToFilter('erp_order_number', $orderdata['order_number'])
                ->getFirstItem(); // Set variable value
            if($order_collection['entity_id']) { // Check condition
                $orderId = $order_collection['entity_id']; // Set variable value
                $orderData = $this->orderRepository->get($orderId); // Set variable value
                $payment = $orderData->getPayment(); // Set variable value
                $method = $payment->getMethodInstance(); // Set variable value
                $methodTitle = $method->getTitle(); // Set variable value
                $methodcode = $method->getCode(); // Set variable value
                if ($methodcode == 'purchaseorder') { // Check condition
                    $orderdata['magento_order_payment'] = 'Terms Payment'; // Set variable value
                } else {
                    $orderdata['magento_order_payment'] = 'Prepaid Payment';
                }
            }
        } else if (in_array($orderdata['order_code'], $prepaidcodes)) {
            $orderdata['magento_order_payment'] = 'Prepaid Payment';
        } else if (in_array($orderdata['order_code'], $postpaidcodes)) {
            $orderdata['magento_order_payment'] = 'Terms Payment';
        }
        return $orderdata;
    }
    
        /**
         * getDateInFormat method
         *
         * @param $date
         * @return void
         */
public function getDateInFormat($date){
        return !empty($date)? date("M d, Y", strtotime($date)):'';
    }
    
        /**
         * _prepareLayout method
         * @return void
         */
protected function _prepareLayout()
    {
        $pageLimit = $this->getOrderListLimit(); // Set variable value
        parent::_prepareLayout();
        $pastdays = $this->customerSession->getPastDays(); // Set variable value
        if (!$pastdays){ // Check condition
            $pastdays = $this->customerSession->setPastDays(30); // Set variable value
        }
        $requestUrl = $this->currentcontext->getRequest()->getFullActionName(); // Set variable value
        try {
            if ($requestUrl == 'sales_openorder_listing') { // Check condition
                $currentCollection = $this->getInvoiceCollection('current', ''); // Set variable value
            }
            if ($requestUrl == 'sales_order_listing') { // Check condition
                $currentCollection = $this->getOpenOrderCollection('current',''); // Set variable value
            }
            if ($requestUrl == 'sales_order_pastorder') { // Check condition
                $lastYearCollection = $this->getOpenOrderCollection('lastyear',$pastdays); // Set variable value
            }
            if ($requestUrl == 'sales_openorder_listing' && $currentCollection) { // Check condition
                $pager = $this->getLayout()
                    ->createBlock('Magento\Theme\Block\Html\Pager', 'vp.openorder.pager')
                    ->setAvailableLimit(array($pageLimit => $pageLimit))->setShowPerPage(true); // Set variable value
                $pager->setCollection($currentCollection);
                $this->setChild('pager', $pager);
                $currentCollection->load();
            }
            if ($requestUrl == 'sales_order_listing' && $currentCollection) { // Check condition
                $pager = $this->getLayout()
                    ->createBlock('Magento\Theme\Block\Html\Pager', 'vp.order.pager')
                    ->setAvailableLimit(array($pageLimit => $pageLimit))->setShowPerPage(true); // Set variable value
                $pager->setCollection($currentCollection);
                $this->setChild('pager', $pager);
                $currentCollection->load();
            }
            if ($requestUrl == 'sales_order_pastorder' && $lastYearCollection) { // Check condition
                $pager = $this->getLayout()
                    ->createBlock('Magento\Theme\Block\Html\Pager', 'vp.order.pager')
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
         * getOrderListLimit method
         * @return void
         */
public function getOrderListLimit()
    {
        return $this->orderHelper->getLimitOrderList();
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
         * getRecentOrderAction method
         * @return void
         */
public function getRecentOrderAction()
    {
        return $this->getUrl('sales/order/listing');
    }
    
        /**
         * getOpenOrderAction method
         * @return void
         */
public function getOpenOrderAction()
    {
        return $this->getUrl('sales/openorder/pastorder');
    }
    
        /**
         * getLastYearOrderAction method
         * @return void
         */
public function getLastYearOrderAction()
    {
        return $this->getUrl('sales/order/pastorder');
    }
    
        /**
         * getViewUrl method
         *
         * @param $orderId
         * @return void
         */
public function getViewUrl($orderId)
    {
        return $this->getUrl('sales/order/detail', ['order_id' => $orderId]);
    }
    
        /**
         * getViewInvoiceUrl method
         *
         * @param $invoiceId
         * @return void
         */
public function getViewInvoiceUrl($invoiceId)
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
         * getOrderId method
         * @return void
         */
public function getOrderId()
    {
        return (int)$this->request->getParam('order_id');
    }
    
        /**
         * getCountryName method
         * @return void
         */
public function getCountryName()
    {
        return self::DEFAULT_COUNTRY_NAME;
    }
    
        /**
         * getBackUrl method
         * @return void
         */
public function getBackUrl()
    {
        return $this->getUrl('sales/order/pastorder');
    }
    
        /**
         * getPastOrderDays method
         * @return void
         */
public function getPastOrderDays()
    {
        return $this->customerSession->getPastDays();
    }
    
        /**
         * getAccountNumber method
         * @return void
         */
public function getAccountNumber()
    {
        return $this->customerSession->getAccountNumber();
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
         * getFromDate method
         * @return void
         */
public function getFromDate()
    {
        return $this->customerSession->getFromDate();
    }
    
        /**
         * getToDate method
         * @return void
         */
public function getToDate()
    {
        return $this->customerSession->getToDate();
    }
    
        /**
         * getOrderStatus method
         * @return void
         */
public function getOrderStatus()
    {
        return $this->customerSession->getOrderStatus();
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
         * getEditOrderLink method
         * @return void
         */
public function getEditOrderLink()
    {
        return $this->getUrl('sales/order/editorder');
    }
    
        /**
         * getReturnOrderLink method
         * @return void
         */
public function getReturnOrderLink()
    {
        return $this->getUrl('sales/order/returnorder');
    }
    
        /**
         * getCancelOrderLink method
         * @return void
         */
public function getCancelOrderLink()
    {
        return $this->getUrl('sales/order/cancelorder');
    }
    
        /**
         * checkMagentoOrder method
         * @return void
         */
public function checkMagentoOrder()
    {
        $m2Order = true; // Set variable value
        $order_collection = $this->ordersCollection->addAttributeToSelect('entity_id')
            ->addFieldToFilter('erp_order_number', $this->getOrderId())
            ->getFirstItem(); // Set variable value
        if(empty($order_collection['entity_id'])){
           $m2Order = false; // Set variable value
        }
        return $m2Order;
    }
    
        /**
         * getPayOverageAmountUrl method
         * @return void
         */
public function getPayOverageAmountUrl()
    {
        return $this->getUrl('sales/openorder/overageamount');
    }
    
        /**
         * getOverageAmount method
         * @return void
         */
public function getOverageAmount()
    {
        $erpOrderNumber = $this->getOrderId(); // Set variable value
        $salesOrderCollection = $this->orderCollectionFactory->create()
           ->addAttributeToSelect('*')
           ->addFieldToFilter('erp_order_number', $erpOrderNumber); // Set variable value
        $orderObject =  $salesOrderCollection->getFirstItem(); // Set variable value
        return $orderObject->getOverageAmount();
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
         * isCustomerAllowedToViewOrder method
         *
         * @param $order
         * @return void
         */
public function isCustomerAllowedToViewOrder($order)
    {
        $loggedInCustomer = $this->customerSession->getCustomer(); // Set variable value
        return $this->customerHelper->isShimsErpNumberValidForCustomer($order["customer_number"], $loggedInCustomer);
    }
}
