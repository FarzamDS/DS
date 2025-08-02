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
namespace DS\EnhancedCheckout\Model;
use Magento\Directory\Model\Currency;
use Magento\Framework\Api\AttributeValueFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Api\Data\OrderStatusHistoryInterface;
use Magento\Sales\Model\Order\Payment;
use Magento\Sales\Model\Order\ProductOption;
use Magento\Sales\Model\ResourceModel\Order\Address\Collection;
use Magento\Sales\Model\ResourceModel\Order\Creditmemo\Collection as CreditmemoCollection;
use Magento\Sales\Model\ResourceModel\Order\Invoice\Collection as InvoiceCollection;
use Magento\Sales\Model\ResourceModel\Order\Item\Collection as ItemCollection;
use Magento\Sales\Model\ResourceModel\Order\Payment\Collection as PaymentCollection;
use Magento\Sales\Model\ResourceModel\Order\Shipment\Collection as ShipmentCollection;
use Magento\Sales\Model\ResourceModel\Order\Shipment\Track\Collection as TrackCollection;
use Magento\Sales\Model\ResourceModel\Order\Status\History\Collection as HistoryCollection;
use Magento\Sales\Api\OrderItemRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
class Order extends \Magento\Sales\Model\Order implements \Magento\Sales\Model\EntityInterface, OrderInterface
{
    const ENTITY = 'order';
    const STATE_NEW = 'new';
    const STATE_PENDING_PAYMENT = 'pending_payment';
    const STATE_PROCESSING = 'processing';
    const STATE_COMPLETE = 'complete';
    const STATE_CLOSED = 'closed';
    const STATE_CANCELED = 'canceled';
    const STATE_HOLDED = 'holded';
    const STATE_PAYMENT_REVIEW = 'payment_review';
    const STATUS_FRAUD = 'fraud';
    const ACTION_FLAG_CANCEL = 'cancel';
    const ACTION_FLAG_HOLD = 'hold';
    const ACTION_FLAG_UNHOLD = 'unhold';
    const ACTION_FLAG_EDIT = 'edit';
    const ACTION_FLAG_CREDITMEMO = 'creditmemo';
    const ACTION_FLAG_INVOICE = 'invoice';
    const ACTION_FLAG_REORDER = 'reorder';
    const ACTION_FLAG_SHIP = 'ship';
    const ACTION_FLAG_COMMENT = 'comment';
    const REPORT_DATE_TYPE_CREATED = 'created';
    const REPORT_DATE_TYPE_UPDATED = 'updated';
    protected $_eventPrefix = 'sales_order'; // Set variable value
    protected $_eventObject = 'order'; // Set variable value
    protected $_invoices;
    protected $_tracks;
    protected $_shipments;
    protected $_creditmemos;
    protected $_relatedObjects = []; // Set variable value
    protected $_orderCurrency = null; // Set variable value
    protected $_baseCurrency = null; // Set variable value
    protected $_actionFlag = []; // Set variable value
    protected $_canSendNewEmailFlag = true; // Set variable value
    protected $entityType = 'order'; // Set variable value
    protected $_storeManager;
    protected $_orderConfig;
    protected $productRepository;
    protected $productListFactory;
    protected $_orderItemCollectionFactory;
    protected $_productVisibility;
    protected $invoiceManagement;
    protected $_currencyFactory;
    private $_eavConfig;
    protected $_orderHistoryFactory;
    protected $_addressCollectionFactory;
    protected $_paymentCollectionFactory;
    protected $_historyCollectionFactory;
    protected $_invoiceCollectionFactory;
    protected $_shipmentCollectionFactory;
    protected $_memoCollectionFactory;
    protected $_trackCollectionFactory;
    protected $salesOrderCollectionFactory;
    protected $priceCurrency;
    protected $timezone;
    private $localeResolver;
    private $productOption;
    private $itemRepository;
    private $searchCriteriaBuilder;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\Model\Context $context
         * @param \Magento\Framework\Registry $registry
         * @param \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory
         * @param AttributeValueFactory $customAttributeFactory
         * @param \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezone
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Sales\Model\Order\Config $orderConfig
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Sales\Model\ResourceModel\Order\Item\CollectionFactory $orderItemCollectionFactory
         * @param \Magento\Catalog\Model\Product\Visibility $productVisibility
         * @param \Magento\Sales\Api\InvoiceManagementInterface $invoiceManagement
         * @param \Magento\Directory\Model\CurrencyFactory $currencyFactory
         * @param \Magento\Eav\Model\Config $eavConfig
         * @param \Magento\Sales\Model\Order\Status\HistoryFactory $orderHistoryFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory $addressCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Payment\CollectionFactory $paymentCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Status\History\CollectionFactory $historyCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Invoice\CollectionFactory $invoiceCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Shipment\CollectionFactory $shipmentCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Creditmemo\CollectionFactory $memoCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\Shipment\Track\CollectionFactory $trackCollectionFactory
         * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $salesOrderCollectionFactory
         * @param PriceCurrencyInterface $priceCurrency
         * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productListFactory
         * @param \Magento\Framework\Model\ResourceModel\AbstractResource $resource
         * @param \Magento\Framework\Data\Collection\AbstractDb $resourceCollection
         * @param array $data
         * @param ResolverInterface $localeResolver
         * @param ProductOption $productOption
         * @param OrderItemRepositoryInterface $itemRepository
         * @param SearchCriteriaBuilder $searchCriteriaBuilder
         * @param \Magento\Customer\Model\Session $customerSession
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
         * @return void
         */
public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory,
        AttributeValueFactory $customAttributeFactory,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezone,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Sales\Model\Order\Config $orderConfig,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Sales\Model\ResourceModel\Order\Item\CollectionFactory $orderItemCollectionFactory,
        \Magento\Catalog\Model\Product\Visibility $productVisibility,
        \Magento\Sales\Api\InvoiceManagementInterface $invoiceManagement,
        \Magento\Directory\Model\CurrencyFactory $currencyFactory,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Sales\Model\Order\Status\HistoryFactory $orderHistoryFactory,
        \Magento\Sales\Model\ResourceModel\Order\Address\CollectionFactory $addressCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Payment\CollectionFactory $paymentCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Status\History\CollectionFactory $historyCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Invoice\CollectionFactory $invoiceCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Shipment\CollectionFactory $shipmentCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Creditmemo\CollectionFactory $memoCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\Shipment\Track\CollectionFactory $trackCollectionFactory,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $salesOrderCollectionFactory,
        PriceCurrencyInterface $priceCurrency,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productListFactory,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection,
        array $data,
        ResolverInterface $localeResolver,
        ProductOption $productOption,
        OrderItemRepositoryInterface $itemRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
    ) {
        $this->_storeManager = $storeManager;
        $this->_orderConfig = $orderConfig;
        $this->productRepository = $productRepository;
        $this->productListFactory = $productListFactory;
        $this->timezone = $timezone;
        $this->_orderItemCollectionFactory = $orderItemCollectionFactory;
        $this->_productVisibility = $productVisibility;
        $this->invoiceManagement = $invoiceManagement;
        $this->_currencyFactory = $currencyFactory;
        $this->_eavConfig = $eavConfig;
        $this->_orderHistoryFactory = $orderHistoryFactory;
        $this->_addressCollectionFactory = $addressCollectionFactory;
        $this->_paymentCollectionFactory = $paymentCollectionFactory;
        $this->_historyCollectionFactory = $historyCollectionFactory;
        $this->_invoiceCollectionFactory = $invoiceCollectionFactory;
        $this->_shipmentCollectionFactory = $shipmentCollectionFactory;
        $this->_memoCollectionFactory = $memoCollectionFactory;
        $this->_trackCollectionFactory = $trackCollectionFactory;
        $this->salesOrderCollectionFactory = $salesOrderCollectionFactory;
        $this->priceCurrency = $priceCurrency;
        $this->localeResolver = $localeResolver ?: ObjectManager::getInstance()->get(ResolverInterface::class);
        $this->productOption = $productOption ?: ObjectManager::getInstance()->get(ProductOption::class);
        $this->itemRepository = $itemRepository ?: ObjectManager::getInstance()
            ->get(OrderItemRepositoryInterface::class);
        $this->searchCriteriaBuilder = $searchCriteriaBuilder ?: ObjectManager::getInstance()
            ->get(SearchCriteriaBuilder::class);
        $this->customerSession = $customerSession;
        $this->customerRepository = $customerRepository;
        $this->orderRepository = $orderRepository;
        \Magento\Sales\Model\AbstractModel::__construct(
            $context,
            $registry,
            $extensionFactory,
            $customAttributeFactory,
            $resource,
            $resourceCollection,
            $data
        );
    }
    
        /**
         * _construct method
         * @return void
         */
protected function _construct()
    {
        $this->_init(\Magento\Sales\Model\ResourceModel\Order::class);
    }
    
        /**
         * getErpNumber method
         * @return void
         */
public function getErpNumber()
    {
        $customer = $this->customerSession->getCustomer(); // Set variable value
        return $this->customerSession->getCustomerErpNumber();
    }
    
        /**
         * getDataTimeDelivery method
         * @return void
         */
public function getDataTimeDelivery()
    {
        $order =$this->orderRepository->get($this->getData(OrderInterface::ENTITY_ID)); // Set variable value
        $date =  $this->timezone->formatDateTime(
            new \DateTime($order->getRequestDate()),
            \IntlDateFormatter::MEDIUM,
            \IntlDateFormatter::NONE,
            false,
            $this->timezone->getConfigTimezone('store', $this->getStore())
        ); // Set variable value
        $datetime = $date.','.$order->getRequestTime(); // Set variable value
        return $datetime;
    }
    
        /**
         * getOrderComment method
         * @return void
         */
public function getOrderComment()
    {
        $order =$this->orderRepository->get($this->getData(OrderInterface::ENTITY_ID)); // Set variable value
        return $order->getBoldOrderComment();
    }
    
        /**
         * unsetData method
         *
         * @param $key = null
         * @return void
         */
public function unsetData($key = null)
    {
        parent::unsetData($key); // Set variable value
        if ($key === null) { // Check condition
            $this->setItems(null); // Set variable value
        }
        return $this;
    }
    
        /**
         * getActionFlag method
         *
         * @param $action
         * @return void
         */
public function getActionFlag($action)
    {
        if (isset($this->_actionFlag[$action])) {
            return $this->_actionFlag[$action];
        }
        return null;
    }
    
        /**
         * setActionFlag method
         *
         * @param $action
         * @param $flag
         * @return void
         */
public function setActionFlag($action, $flag)
    {
        $this->_actionFlag[$action] = (bool)$flag;
        return $this;
    }
    
        /**
         * getCanSendNewEmailFlag method
         * @return void
         */
public function getCanSendNewEmailFlag()
    {
        return $this->_canSendNewEmailFlag;
    }
    
        /**
         * setCanSendNewEmailFlag method
         *
         * @param $flag
         * @return void
         */
public function setCanSendNewEmailFlag($flag)
    {
        $this->_canSendNewEmailFlag = (bool)$flag;
        return $this;
    }
    
        /**
         * loadByIncrementId method
         *
         * @param $incrementId
         * @return void
         */
public function loadByIncrementId($incrementId)
    {
        return $this->loadByAttribute('increment_id', $incrementId);
    }
    
        /**
         * loadByIncrementIdAndStoreId method
         *
         * @param $incrementId
         * @param $storeId
         * @return void
         */
public function loadByIncrementIdAndStoreId($incrementId, $storeId)
    {
        $orderCollection = $this->getSalesOrderCollection(
            [
                'increment_id' => $incrementId,
                'store_id' => $storeId
            ]
        ); // Set variable value
        return $orderCollection->getFirstItem();
    }
    
        /**
         * getSalesOrderCollection method
         *
         * @param array $filters = []
         * @return void
         */
protected function getSalesOrderCollection(array $filters = [])
    {
        $salesOrderCollection = $this->salesOrderCollectionFactory->create(); // Set variable value
        foreach ($filters as $field => $condition) { // Iterate through items
            $salesOrderCollection->addFieldToFilter($field, $condition); // Set variable value
        }
        return $salesOrderCollection->load();
    }
    
        /**
         * loadByAttribute method
         *
         * @param $attribute
         * @param $value
         * @return void
         */
public function loadByAttribute($attribute, $value)
    {
        $this->load($value, $attribute);
        return $this;
    }
    
        /**
         * getStore method
         * @return void
         */
public function getStore()
    {
        $storeId = $this->getStoreId(); // Set variable value
        if ($storeId) { // Check condition
            return $this->_storeManager->getStore($storeId);
        }
        return $this->_storeManager->getStore();
    }
    
        /**
         * canCancel method
         * @return void
         */
public function canCancel()
    {
        if (!$this->_canVoidOrder()) {
            return false;
        }
        if ($this->canUnhold()) {
            return false;
        }
        if (!$this->canReviewPayment() && $this->canFetchPaymentReviewUpdate()) {
            return false;
        }
        $allInvoiced = true; // Set variable value
        foreach ($this->getAllItems() as $item) {
            if ($item->getQtyToInvoice()) {
                $allInvoiced = false; // Set variable value
                break;
            }
        }
        if ($allInvoiced) { // Check condition
            return false;
        }
        $state = $this->getState(); // Set variable value
        if ($this->isCanceled() || $state === self::STATE_COMPLETE || $state === self::STATE_CLOSED) {
            return false; // Set variable value
        }
        if ($this->getActionFlag(self::ACTION_FLAG_CANCEL) === false) {
            return false;
        }
        return true;
    }
    
        /**
         * canVoidPayment method
         * @return void
         */
public function canVoidPayment()
    {
        return $this->_canVoidOrder() ? $this->getPayment()->canVoid() : false;
    }
    
        /**
         * _canVoidOrder method
         * @return void
         */
protected function _canVoidOrder()
    {
        return !($this->isCanceled() || $this->canUnhold() || $this->isPaymentReview());
    }
    
        /**
         * canInvoice method
         * @return void
         */
public function canInvoice()
    {
        if ($this->canUnhold() || $this->isPaymentReview()) {
            return false;
        }
        $state = $this->getState(); // Set variable value
        if ($this->isCanceled() || $state === self::STATE_COMPLETE || $state === self::STATE_CLOSED) {
            return false; // Set variable value
        }
        if ($this->getActionFlag(self::ACTION_FLAG_INVOICE) === false) {
            return false;
        }
        foreach ($this->getAllItems() as $item) {
            if ($item->getQtyToInvoice() > 0 && !$item->getLockedDoInvoice()) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * canCreditmemo method
         * @return void
         */
public function canCreditmemo()
    {
        if ($this->hasForcedCanCreditmemo()) {
            return $this->getForcedCanCreditmemo();
        }
        if ($this->canUnhold() || $this->isPaymentReview() ||
            $this->isCanceled() || $this->getState() === self::STATE_CLOSED) {
            return false;
        }
        $totalRefunded = $this->priceCurrency->round($this->getTotalPaid()) - $this->getTotalRefunded(); // Set variable value
        if (abs($this->getGrandTotal()) < .0001) {
            return $this->canCreditmemoForZeroTotal($totalRefunded);
        }
        return $this->canCreditmemoForZeroTotalRefunded($totalRefunded);
    }
    
        /**
         * canCreditmemoForZeroTotalRefunded method
         *
         * @param $totalRefunded
         * @return void
         */
private function canCreditmemoForZeroTotalRefunded($totalRefunded)
    {
        $isRefundZero = abs($totalRefunded) < .0001; // Set variable value
        $hasAdjustmentFee = abs($totalRefunded - $this->getAdjustmentNegative()) < .0001; // Set variable value
        $hasActionFlag = $this->getActionFlag(self::ACTION_FLAG_EDIT) === false; // Set variable value
        if ($isRefundZero || $hasAdjustmentFee || $hasActionFlag) { // Check condition
            return false;
        }
        return true;
    }
    
        /**
         * canCreditmemoForZeroTotal method
         *
         * @param $totalRefunded
         * @return void
         */
private function canCreditmemoForZeroTotal($totalRefunded)
    {
        $totalPaid = $this->getTotalPaid(); // Set variable value
        $checkAmtTotalPaid = $totalPaid <= $this->getGrandTotal(); // Set variable value
        $hasDueAmount = $this->canInvoice() && ($checkAmtTotalPaid); // Set variable value
        $creditmemos = ($this->getCreditmemosCollection() === false) ?
             true : (count($this->getCreditmemosCollection()) > 0); // Set variable value
        $paidAmtIsRefunded = $this->getTotalRefunded() == $totalPaid && $creditmemos; // Set variable value
        if (($hasDueAmount || $paidAmtIsRefunded) ||
            (!$checkAmtTotalPaid &&
            abs($totalRefunded - $this->getAdjustmentNegative()) < .0001)) {
            return false;
        }
        return true;
    }
    
        /**
         * canHold method
         * @return void
         */
public function canHold()
    {
        $notHoldableStates = [
            self::STATE_CANCELED,
            self::STATE_PAYMENT_REVIEW,
            self::STATE_COMPLETE,
            self::STATE_CLOSED,
            self::STATE_HOLDED
        ]; // Set variable value
        if (in_array($this->getState(), $notHoldableStates)) {
            return false;
        }
        if ($this->getActionFlag(self::ACTION_FLAG_HOLD) === false) {
            return false;
        }
        return true;
    }
    
        /**
         * canUnhold method
         * @return void
         */
public function canUnhold()
    {
        if ($this->getActionFlag(self::ACTION_FLAG_UNHOLD) === false || $this->isPaymentReview()) {
            return false;
        }
        return $this->getState() === self::STATE_HOLDED;
    }
    
        /**
         * canComment method
         * @return void
         */
public function canComment()
    {
        if ($this->getActionFlag(self::ACTION_FLAG_COMMENT) === false) {
            return false;
        }
        return true;
    }
    
        /**
         * canShip method
         * @return void
         */
public function canShip()
    {
        if ($this->canUnhold() || $this->isPaymentReview()) {
            return false;
        }
        if ($this->getIsVirtual() || $this->isCanceled()) {
            return false;
        }
        if ($this->getActionFlag(self::ACTION_FLAG_SHIP) === false) {
            return false;
        }
        foreach ($this->getAllItems() as $item) {
            if ($item->getQtyToShip() > 0 && !$item->getIsVirtual() &&
                !$item->getLockedDoShip() && !$this->isRefunded($item)) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * isRefunded method
         *
         * @param OrderItemInterface $item
         * @return void
         */
private function isRefunded(OrderItemInterface $item)
    {
        return $item->getQtyRefunded() == $item->getQtyOrdered();
    }
    
        /**
         * canEdit method
         * @return void
         */
public function canEdit()
    {
        if ($this->canUnhold()) {
            return false;
        }
        $state = $this->getState(); // Set variable value
        if ($this->isCanceled() ||
            $this->isPaymentReview() ||
            $state === self::STATE_COMPLETE ||
            $state === self::STATE_CLOSED
        ) {
            return false; // Set variable value
        }
        if ($this->hasInvoices()) {
            return false;
        }
        if (!$this->getPayment()->getMethodInstance()->canEdit()) {
            return false;
        }
        if ($this->getActionFlag(self::ACTION_FLAG_EDIT) === false) {
            return false;
        }
        return true;
    }
    
        /**
         * canReorder method
         * @return void
         */
public function canReorder()
    {
        return $this->_canReorder(false);
    }
    
        /**
         * canReorderIgnoreSalable method
         * @return void
         */
public function canReorderIgnoreSalable()
    {
        return $this->_canReorder(true);
    }
    
        /**
         * _canReorder method
         *
         * @param $ignoreSalable = false
         * @return void
         */
protected function _canReorder($ignoreSalable = false)
    {
        if ($this->canUnhold() || $this->isPaymentReview()) {
            return false; // Set variable value
        }
        if ($this->getActionFlag(self::ACTION_FLAG_REORDER) === false) {
            return false;
        }
        $products = []; // Set variable value
        $itemsCollection = $this->getItemsCollection(); // Set variable value
        foreach ($itemsCollection as $item) { // Iterate through items
            $products[] = $item->getProductId();
        }
        if (!empty($products)) {
            $productsCollection = $this->productListFactory->create()
                ->setStoreId($this->getStoreId())
                ->addIdFilter($products)
                ->addAttributeToSelect('status')
                ->load(); // Set variable value
            foreach ($itemsCollection as $item) { // Iterate through items
                $product = $productsCollection->getItemById($item->getProductId()); // Set variable value
                if (!$product) { // Check condition
                    return false;
                }
                if (!$ignoreSalable && !$product->isSalable()) {
                    return false;
                }
            }
        }
        return true;
    }
    
        /**
         * isPaymentReview method
         * @return void
         */
public function isPaymentReview()
    {
        return $this->getState() === self::STATE_PAYMENT_REVIEW;
    }
    
        /**
         * canReviewPayment method
         * @return void
         */
public function canReviewPayment()
    {
        return $this->isPaymentReview() && $this->getPayment()->canReviewPayment();
    }
    
        /**
         * canFetchPaymentReviewUpdate method
         * @return void
         */
public function canFetchPaymentReviewUpdate()
    {
        return $this->isPaymentReview() && $this->getPayment()->canFetchTransactionInfo();
    }
    
        /**
         * getConfig method
         * @return void
         */
public function getConfig()
    {
        return $this->_orderConfig;
    }
    
        /**
         * _placePayment method
         * @return void
         */
protected function _placePayment()
    {
        $this->getPayment()->place();
        return $this;
    }
    
        /**
         * getPayment method
         * @return void
         */
public function getPayment()
    {
        $payment = $this->getData(OrderInterface::PAYMENT); // Set variable value
        if ($payment === null) { // Check condition
            $paymentItems = $this->getPaymentsCollection()->getItems(); // Set variable value
            if (count($paymentItems)) {
                $payment = reset($paymentItems); // Set variable value
                $this->setData(
                    OrderInterface::PAYMENT,
                    $payment
                );
            }
        }
        if ($payment) { // Check condition
            $payment->setOrder($this);
        }
        return $payment;
    }
    
        /**
         * setBillingAddress method
         *
         * @param \Magento\Sales\Api\Data\OrderAddressInterface $address = null
         * @return void
         */
public function setBillingAddress(\Magento\Sales\Api\Data\OrderAddressInterface $address = null)
    {
        $old = $this->getBillingAddress(); // Set variable value
        if (!empty($old) && !empty($address)) {
            $address->setId($old->getId());
        }
        if (!empty($address)) {
            $address->setEmail($this->getCustomerEmail());
            $this->addAddress($address->setAddressType('billing'));
        }
        return $this;
    }
    
        /**
         * setShippingAddress method
         *
         * @param \Magento\Sales\Api\Data\OrderAddressInterface $address = null
         * @return void
         */
public function setShippingAddress(\Magento\Sales\Api\Data\OrderAddressInterface $address = null)
    {
        $old = $this->getShippingAddress(); // Set variable value
        if (!empty($old) && !empty($address)) {
            $address->setId($old->getId());
        }
        if (!empty($address)) {
            $address->setEmail($this->getCustomerEmail());
            $this->addAddress($address->setAddressType('shipping'));
        }
        return $this;
    }
    
        /**
         * getBillingAddress method
         * @return void
         */
public function getBillingAddress()
    {
        foreach ($this->getAddresses() as $address) {
            if ($address->getAddressType() == 'billing' && !$address->isDeleted()) {
                return $address;
            }
        }
        return null;
    }
    
        /**
         * getShippingAddress method
         * @return void
         */
public function getShippingAddress()
    {
        foreach ($this->getAddresses() as $address) {
            if ($address->getAddressType() == 'shipping' && !$address->isDeleted()) {
                return $address;
            }
        }
        return null;
    }
    
        /**
         * setState method
         *
         * @param $state
         * @return void
         */
public function setState($state)
    {
        return $this->setData(self::STATE, $state);
    }
    
        /**
         * getFrontendStatusLabel method
         * @return void
         */
public function getFrontendStatusLabel()
    {
        return $this->getConfig()->getStatusFrontendLabel($this->getStatus());
    }
    
        /**
         * getStatusLabel method
         * @return void
         */
public function getStatusLabel()
    {
        return $this->getConfig()->getStatusLabel($this->getStatus());
    }
    
        /**
         * addStatusToHistory method
         *
         * @param $status
         * @param $comment = ''
         * @param $isCustomerNotified = false
         * @return void
         */
public function addStatusToHistory($status, $comment = '', $isCustomerNotified = false)
    {
        $this->addStatusHistoryComment($comment, $status)->setIsCustomerNotified($isCustomerNotified); // Set variable value
        return $this;
    }
    
        /**
         * addStatusHistoryComment method
         *
         * @param $comment
         * @param $status = false
         * @return void
         */
public function addStatusHistoryComment($comment, $status = false)
    {
        return $this->addCommentToStatusHistory($comment, $status, false); // Set variable value
    }
    
        /**
         * addCommentToStatusHistory method
         *
         * @param $comment
         * @param $status = false
         * @param $isVisibleOnFront = false
         * @return void
         */
public function addCommentToStatusHistory($comment, $status = false, $isVisibleOnFront = false)
    {
        if (false === $status) { // Check condition
            $status = $this->getStatus(); // Set variable value
        } elseif (true === $status) { // Check condition
            $status = $this->getConfig()->getStateDefaultStatus($this->getState()); // Set variable value
        } else {
            $this->setStatus($status);
        }
        $history = $this->_orderHistoryFactory->create()->setStatus(
            $status
        )->setComment(
            $comment
        )->setEntityName(
            $this->entityType
        )->setIsVisibleOnFront(
            $isVisibleOnFront
        ); // Set variable value
        $this->addStatusHistory($history);
        return $history;
    }
    
        /**
         * setHistoryEntityName method
         *
         * @param $entityName
         * @return void
         */
public function setHistoryEntityName($entityName)
    {
        $this->entityType = $entityName;
        return $this;
    }
    
        /**
         * getEntityType method
         * @return void
         */
public function getEntityType()
    {
        return $this->entityType;
    }
    
        /**
         * place method
         * @return void
         */
public function place()
    {
        $this->_eventManager->dispatch('sales_order_place_before', ['order' => $this]);
        $this->_placePayment();
        $this->_eventManager->dispatch('sales_order_place_after', ['order' => $this]);
        return $this;
    }
    
        /**
         * hold method
         * @return void
         */
public function hold()
    {
        if (!$this->canHold()) {
            throw new LocalizedException(__('A hold action is not available.'));
        }
        $this->setHoldBeforeState($this->getState());
        $this->setHoldBeforeStatus($this->getStatus());
        $this->setState(self::STATE_HOLDED)
            ->setStatus($this->getConfig()->getStateDefaultStatus(self::STATE_HOLDED));
        return $this;
    }
    
        /**
         * unhold method
         * @return void
         */
public function unhold()
    {
        if (!$this->canUnhold()) {
            throw new LocalizedException(__('You cannot remove the hold.'));
        }
        $this->setState($this->getHoldBeforeState())
            ->setStatus($this->getHoldBeforeStatus());
        $this->setHoldBeforeState(null);
        $this->setHoldBeforeStatus(null);
        return $this;
    }
    
        /**
         * cancel method
         * @return void
         */
public function cancel()
    {
        if ($this->canCancel()) {
            $this->getPayment()->cancel();
            $this->registerCancellation();
            $this->_eventManager->dispatch('order_cancel_after', ['order' => $this]);
        }
        return $this;
    }
    
        /**
         * isFraudDetected method
         * @return void
         */
public function isFraudDetected()
    {
        return $this->getOrigData(self::STATE) == self::STATE_PAYMENT_REVIEW
            && $this->getOrigData(self::STATUS) == self::STATUS_FRAUD;
    }
    
        /**
         * registerCancellation method
         *
         * @param $comment = ''
         * @param $graceful = true
         * @return void
         */
public function registerCancellation($comment = '', $graceful = true)
    {
        if ($this->canCancel() || $this->isPaymentReview() || $this->isFraudDetected()) {
            $state = self::STATE_CANCELED; // Set variable value
            foreach ($this->getAllItems() as $item) {
                if ($state != self::STATE_PROCESSING && $item->getQtyToRefund()) {
                    if ($item->isProcessingAvailable()) {
                        $state = self::STATE_PROCESSING; // Set variable value
                    } else {
                        $state = self::STATE_COMPLETE; // Set variable value
                    }
                }
                $item->cancel();
            }
            $this->setSubtotalCanceled($this->getSubtotal() - $this->getSubtotalInvoiced());
            $this->setBaseSubtotalCanceled($this->getBaseSubtotal() - $this->getBaseSubtotalInvoiced());
            $this->setTaxCanceled($this->getTaxAmount() - $this->getTaxInvoiced());
            $this->setBaseTaxCanceled($this->getBaseTaxAmount() - $this->getBaseTaxInvoiced());
            $this->setShippingCanceled($this->getShippingAmount() - $this->getShippingInvoiced());
            $this->setBaseShippingCanceled($this->getBaseShippingAmount() - $this->getBaseShippingInvoiced());
            $this->setDiscountCanceled(abs($this->getDiscountAmount()) - $this->getDiscountInvoiced());
            $this->setBaseDiscountCanceled(abs($this->getBaseDiscountAmount()) - $this->getBaseDiscountInvoiced());
            $this->setTotalCanceled($this->getGrandTotal() - $this->getTotalPaid());
            $this->setBaseTotalCanceled($this->getBaseGrandTotal() - $this->getBaseTotalPaid());
            $this->setState($state)
                ->setStatus($this->getConfig()->getStateDefaultStatus($state));
            if (!empty($comment)) {
                $this->addStatusHistoryComment($comment, false);
            }
        } elseif (!$graceful) { // Check condition
            throw new LocalizedException(__('We cannot cancel this order.'));
        }
        return $this;
    }
    
        /**
         * getTrackingNumbers method
         * @return void
         */
public function getTrackingNumbers()
    {
        if ($this->getData('tracking_numbers')) {
            return explode(',', $this->getData('tracking_numbers'));
        }
        return [];
    }
    
        /**
         * getShippingMethod method
         *
         * @param $asObject = false
         * @return void
         */
public function getShippingMethod($asObject = false)
    {
        $shippingMethod = parent::getShippingMethod(); // Set variable value
        if (!$asObject || !$shippingMethod) { // Check condition
            return $shippingMethod;
        } else {
            list($carrierCode, $method) = explode('_', $shippingMethod, 2);
            return new \Magento\Framework\DataObject(['carrier_code' => $carrierCode, 'method' => $method]);
        }
    }
    
        /**
         * getAddressesCollection method
         * @return void
         */
public function getAddressesCollection()
    {
        $collection = $this->_addressCollectionFactory->create()->setOrderFilter($this); // Set variable value
        if ($this->getId()) {
            foreach ($collection as $address) { // Iterate through items
                $address->setOrder($this);
            }
        }
        return $collection;
    }
    
        /**
         * getAddressById method
         *
         * @param $addressId
         * @return void
         */
public function getAddressById($addressId)
    {
        foreach ($this->getAddressesCollection() as $address) {
            if ($address->getId() == $addressId) {
                return $address;
            }
        }
        return false;
    }
    
        /**
         * addAddress method
         *
         * @param \Magento\Sales\Model\Order\Address $address
         * @return void
         */
public function addAddress(\Magento\Sales\Model\Order\Address $address)
    {
        $address->setOrder($this)->setParentId($this->getId());
        if (!$address->getId()) {
            $this->setAddresses(array_merge($this->getAddresses(), [$address]));
            $this->setDataChanges(true);
        }
        return $this;
    }
    
        /**
         * getItemsCollection method
         *
         * @param $filterByTypes = []
         * @param $nonChildrenOnly = false
         * @return void
         */
public function getItemsCollection($filterByTypes = [], $nonChildrenOnly = false)
    {
        $collection = $this->_orderItemCollectionFactory->create()->setOrderFilter($this); // Set variable value
        if ($filterByTypes) { // Check condition
            $collection->filterByTypes($filterByTypes);
        }
        if ($nonChildrenOnly) { // Check condition
            $collection->filterByParent();
        }
        if ($this->getId()) {
            foreach ($collection as $item) { // Iterate through items
                $item->setOrder($this);
                $this->productOption->add($item);
            }
        }
        return $collection;
    }
    
        /**
         * getParentItemsRandomCollection method
         *
         * @param $limit = 1
         * @return void
         */
public function getParentItemsRandomCollection($limit = 1)
    {
        return $this->_getItemsRandomCollection($limit, true); // Set variable value
    }
    
        /**
         * _getItemsRandomCollection method
         *
         * @param $limit
         * @param $nonChildrenOnly = false
         * @return void
         */
protected function _getItemsRandomCollection($limit, $nonChildrenOnly = false)
    {
        $collection = $this->_orderItemCollectionFactory->create()
            ->setOrderFilter($this)
            ->setRandomOrder()
            ->setPageSize($limit); // Set variable value
        if ($nonChildrenOnly) { // Check condition
            $collection->filterByParent();
        }
        $products = []; // Set variable value
        foreach ($collection as $item) { // Iterate through items
            $products[] = $item->getProductId();
        }
        $productsCollection = $this->productListFactory->create()->addIdFilter(
            $products
        )->setVisibility(
            $this->_productVisibility->getVisibleInSiteIds()
        )->addPriceData()->load(); // Set variable value
        foreach ($collection as $item) { // Iterate through items
            $product = $productsCollection->getItemById($item->getProductId()); // Set variable value
            if ($product) { // Check condition
                $item->setProduct($product);
            }
        }
        return $collection;
    }
    
        /**
         * getAllItems method
         * @return void
         */
public function getAllItems()
    {
        $items = []; // Set variable value
        foreach ($this->getItems() as $item) {
            if (!$item->isDeleted()) {
                $items[] = $item;
            }
        }
        return $items;
    }
    
        /**
         * getAllVisibleItems method
         * @return void
         */
public function getAllVisibleItems()
    {
        $items = []; // Set variable value
        foreach ($this->getItems() as $item) {
            if (!$item->isDeleted() && !$item->getParentItemId()) {
                $items[] = $item;
            }
        }
        return $items;
    }
    
        /**
         * getItemById method
         *
         * @param $itemId
         * @return void
         */
public function getItemById($itemId)
    {
        $items = $this->getItems(); // Set variable value
        if (isset($items[$itemId])) {
            return $items[$itemId];
        }
        return null;
    }
    
        /**
         * getItemByQuoteItemId method
         *
         * @param $quoteItemId
         * @return void
         */
public function getItemByQuoteItemId($quoteItemId)
    {
        foreach ($this->getItems() as $item) {
            if ($item->getQuoteItemId() == $quoteItemId) {
                return $item;
            }
        }
        return null;
    }
    
        /**
         * addItem method
         *
         * @param \Magento\Sales\Model\Order\Item $item
         * @return void
         */
public function addItem(\Magento\Sales\Model\Order\Item $item)
    {
        $item->setOrder($this);
        if (!$item->getId()) {
            $this->setItems(array_merge($this->getItems(), [$item]));
        }
        return $this;
    }
    
        /**
         * getPaymentsCollection method
         * @return void
         */
public function getPaymentsCollection()
    {
        $collection = $this->_paymentCollectionFactory->create()->setOrderFilter($this); // Set variable value
        if ($this->getId()) {
            foreach ($collection as $payment) { // Iterate through items
                $payment->setOrder($this);
            }
        }
        return $collection;
    }
    
        /**
         * getAllPayments method
         * @return void
         */
public function getAllPayments()
    {
        $payments = []; // Set variable value
        foreach ($this->getPaymentsCollection() as $payment) {
            if (!$payment->isDeleted()) {
                $payments[] = $payment;
            }
        }
        return $payments;
    }
    
        /**
         * getPaymentById method
         *
         * @param $paymentId
         * @return void
         */
public function getPaymentById($paymentId)
    {
        foreach ($this->getPaymentsCollection() as $payment) {
            if ($payment->getId() == $paymentId) {
                return $payment;
            }
        }
        return false;
    }
    
        /**
         * setPayment method
         *
         * @param \Magento\Sales\Api\Data\OrderPaymentInterface $payment = null
         * @return void
         */
public function setPayment(\Magento\Sales\Api\Data\OrderPaymentInterface $payment = null)
    {
        $this->setData(OrderInterface::PAYMENT, $payment); // Set variable value
        if ($payment !== null) { // Check condition
            $payment->setOrder($this)->setParentId($this->getId());
            if (!$payment->getId()) {
                $this->setDataChanges(true);
            }
        }
        return $payment;
    }
    
        /**
         * getStatusHistoryCollection method
         * @return void
         */
public function getStatusHistoryCollection()
    {
        $collection = $this->_historyCollectionFactory->create()->setOrderFilter($this)
            ->setOrder('created_at', 'desc')
            ->setOrder('entity_id', 'desc'); // Set variable value
        if ($this->getId()) {
            foreach ($collection as $status) { // Iterate through items
                $status->setOrder($this);
            }
        }
        return $collection;
    }
    
        /**
         * getAllStatusHistory method
         * @return void
         */
public function getAllStatusHistory()
    {
        $history = []; // Set variable value
        foreach ($this->getStatusHistoryCollection() as $status) {
            if (!$status->isDeleted()) {
                $history[] = $status;
            }
        }
        return $history;
    }
    
        /**
         * getVisibleStatusHistory method
         * @return void
         */
public function getVisibleStatusHistory()
    {
        $history = []; // Set variable value
        foreach ($this->getStatusHistoryCollection() as $status) {
            if (!$status->isDeleted() && $status->getComment() && $status->getIsVisibleOnFront()) {
                $history[] = $status;
            }
        }
        return $history;
    }
    
        /**
         * getStatusHistoryById method
         *
         * @param $statusId
         * @return void
         */
public function getStatusHistoryById($statusId)
    {
        foreach ($this->getStatusHistoryCollection() as $status) {
            if ($status->getId() == $statusId) {
                return $status;
            }
        }
        return false;
    }
    
        /**
         * addStatusHistory method
         *
         * @param \Magento\Sales\Model\Order\Status\History $history
         * @return void
         */
public function addStatusHistory(\Magento\Sales\Model\Order\Status\History $history)
    {
        $history->setOrder($this);
        $this->setStatus($history->getStatus());
        if (!$history->getId()) {
            $this->setStatusHistories(array_merge($this->getStatusHistories(), [$history]));
            $this->setDataChanges(true);
        }
        return $this;
    }
    
        /**
         * getRealOrderId method
         * @return void
         */
public function getRealOrderId()
    {
        $id = $this->getData('real_order_id'); // Set variable value
        if ($id === null) { // Check condition
            $id = $this->getIncrementId(); // Set variable value
        }
        return $id;
    }
    
        /**
         * getOrderCurrency method
         * @return void
         */
public function getOrderCurrency()
    {
        if ($this->_orderCurrency === null) { // Check condition
            $this->_orderCurrency = $this->_currencyFactory->create();
            $this->_orderCurrency->load($this->getOrderCurrencyCode());
        }
        return $this->_orderCurrency;
    }
    
        /**
         * formatPrice method
         *
         * @param $price
         * @param $addBrackets = false
         * @return void
         */
public function formatPrice($price, $addBrackets = false)
    {
        return $this->formatPricePrecision($price, 2, $addBrackets); // Set variable value
    }
    
        /**
         * formatPricePrecision method
         *
         * @param $price
         * @param $precision
         * @param $addBrackets = false
         * @return void
         */
public function formatPricePrecision($price, $precision, $addBrackets = false)
    {
        return $this->getOrderCurrency()->formatPrecision($price, $precision, [], true, $addBrackets); // Set variable value
    }
    
        /**
         * formatPriceTxt method
         *
         * @param $price
         * @return void
         */
public function formatPriceTxt($price)
    {
        return $this->getOrderCurrency()->formatTxt($price);
    }
    
        /**
         * getBaseCurrency method
         * @return void
         */
public function getBaseCurrency()
    {
        if ($this->_baseCurrency === null) { // Check condition
            $this->_baseCurrency = $this->_currencyFactory->create()->load($this->getBaseCurrencyCode());
        }
        return $this->_baseCurrency;
    }
    
        /**
         * formatBasePrice method
         *
         * @param $price
         * @return void
         */
public function formatBasePrice($price)
    {
        return $this->formatBasePricePrecision($price, 2);
    }
    
        /**
         * formatBasePricePrecision method
         *
         * @param $price
         * @param $precision
         * @return void
         */
public function formatBasePricePrecision($price, $precision)
    {
        return $this->getBaseCurrency()->formatPrecision($price, $precision);
    }
    
        /**
         * isCurrencyDifferent method
         * @return void
         */
public function isCurrencyDifferent()
    {
        return $this->getOrderCurrencyCode() != $this->getBaseCurrencyCode();
    }
    
        /**
         * getTotalDue method
         * @return void
         */
public function getTotalDue()
    {
        $total = $this->getGrandTotal() - $this->getTotalPaid(); // Set variable value
        $total = $this->priceCurrency->round($total); // Set variable value
        return max($total, 0);
    }
    
        /**
         * getBaseTotalDue method
         * @return void
         */
public function getBaseTotalDue()
    {
        $total = $this->getBaseGrandTotal() - $this->getBaseTotalPaid(); // Set variable value
        $total = $this->priceCurrency->round($total); // Set variable value
        return max($total, 0);
    }
    
        /**
         * getData method
         *
         * @param $key = ''
         * @param $index = null
         * @return void
         */
public function getData($key = '', $index = null)
    {
        if ($key == 'total_due') { // Check condition
            return $this->getTotalDue(); // Set variable value
        }
        if ($key == 'base_total_due') { // Check condition
            return $this->getBaseTotalDue(); // Set variable value
        }
        return parent::getData($key, $index);
    }
    
        /**
         * getInvoiceCollection method
         * @return void
         */
public function getInvoiceCollection()
    {
        if ($this->_invoices === null) { // Check condition
            $this->_invoices = $this->_invoiceCollectionFactory->create()->setOrderFilter($this);
            if ($this->getId()) {
                foreach ($this->_invoices as $invoice) { // Iterate through items
                    $invoice->setOrder($this);
                }
            }
        }
        return $this->_invoices;
    }
    
        /**
         * setInvoiceCollection method
         *
         * @param InvoiceCollection $invoices
         * @return void
         */
public function setInvoiceCollection(InvoiceCollection $invoices)
    {
        $this->_invoices = $invoices;
        return $this;
    }
    
        /**
         * getShipmentsCollection method
         * @return void
         */
public function getShipmentsCollection()
    {
        if (empty($this->_shipments)) {
            if ($this->getId()) {
                $this->_shipments = $this->_shipmentCollectionFactory->create()->setOrderFilter($this)->load();
            } else {
                return false;
            }
        }
        return $this->_shipments;
    }
    
        /**
         * getCreditmemosCollection method
         * @return void
         */
public function getCreditmemosCollection()
    {
        if (empty($this->_creditmemos)) {
            if ($this->getId()) {
                $this->_creditmemos = $this->_memoCollectionFactory->create()->setOrderFilter($this)->load();
            } else {
                return false;
            }
        }
        return $this->_creditmemos;
    }
    
        /**
         * getTracksCollection method
         * @return void
         */
public function getTracksCollection()
    {
        if (empty($this->_tracks)) {
            $this->_tracks = $this->_trackCollectionFactory->create()->setOrderFilter($this);
            if ($this->getId()) {
                $this->_tracks->load();
            }
        }
        return $this->_tracks;
    }
    
        /**
         * hasInvoices method
         * @return void
         */
public function hasInvoices()
    {
        return (bool)$this->getInvoiceCollection()->count();
    }
    
        /**
         * hasShipments method
         * @return void
         */
public function hasShipments()
    {
        return (bool)$this->getShipmentsCollection()->count();
    }
    
        /**
         * hasCreditmemos method
         * @return void
         */
public function hasCreditmemos()
    {
        return (bool)$this->getCreditmemosCollection()->count();
    }
    
        /**
         * getRelatedObjects method
         * @return void
         */
public function getRelatedObjects()
    {
        return $this->_relatedObjects;
    }
    
        /**
         * getCustomerName method
         * @return void
         */
public function getCustomerName()
    {
        if ($this->getCustomerFirstname()) {
            $customerName = $this->getCustomerFirstname() . ' ' . $this->getCustomerLastname(); // Set variable value
        } else {
            $customerName = (string)__('Guest'); // Set variable value
        }
        return $customerName;
    }
    
        /**
         * addRelatedObject method
         *
         * @param \Magento\Framework\Model\AbstractModel $object
         * @return void
         */
public function addRelatedObject(\Magento\Framework\Model\AbstractModel $object)
    {
        $this->_relatedObjects[] = $object;
        return $this;
    }
    
        /**
         * getCreatedAtFormatted method
         *
         * @param $format
         * @return void
         */
public function getCreatedAtFormatted($format)
    {
        return $this->timezone->formatDateTime(
            new \DateTime($this->getCreatedAt()),
            $format,
            $format,
            $this->localeResolver->getDefaultLocale(),
            $this->timezone->getConfigTimezone('store', $this->getStore())
        );
    }
    
        /**
         * getEmailCustomerNote method
         * @return void
         */
public function getEmailCustomerNote()
    {
        if ($this->getCustomerNoteNotify()) {
            return $this->getCustomerNote();
        }
        return '';
    }
    
        /**
         * getStoreGroupName method
         * @return void
         */
public function getStoreGroupName()
    {
        $storeId = $this->getStoreId(); // Set variable value
        if ($storeId === null) { // Check condition
            return $this->getStoreName(1); // Set variable value
        }
        return $this->getStore()->getGroup()->getName();
    }
    
        /**
         * reset method
         * @return void
         */
public function reset()
    {
        $this->unsetData();
        $this->_actionFlag = [];
        $this->setAddresses(null);
        $this->setItems(null);
        $this->setPayment(null);
        $this->setStatusHistories(null);
        $this->_invoices = null;
        $this->_tracks = null;
        $this->_shipments = null;
        $this->_creditmemos = null;
        $this->_relatedObjects = [];
        $this->_orderCurrency = null;
        $this->_baseCurrency = null;
        return $this;
    }
    
        /**
         * getIsNotVirtual method
         * @return void
         */
public function getIsNotVirtual()
    {
        return !$this->getIsVirtual();
    }
    
        /**
         * prepareInvoice method
         *
         * @param $qtys = []
         * @return void
         */
public function prepareInvoice($qtys = [])
    {
        return $this->invoiceManagement->prepareInvoice($this, $qtys); // Set variable value
    }
    
        /**
         * isCanceled method
         * @return void
         */
public function isCanceled()
    {
        return $this->getState() === self::STATE_CANCELED;
    }
    
        /**
         * getIncrementId method
         * @return void
         */
public function getIncrementId()
    {
        return $this->getData('increment_id');
    }
    
        /**
         * getItems method
         * @return void
         */
public function getItems()
    {
        if ($this->getData(OrderInterface::ITEMS) == null) {
            $this->searchCriteriaBuilder->addFilter(OrderItemInterface::ORDER_ID, $this->getId());
            $searchCriteria = $this->searchCriteriaBuilder->create(); // Set variable value
            $this->setData(
                OrderInterface::ITEMS,
                $this->itemRepository->getList($searchCriteria)->getItems()
            );
        }
        return $this->getData(OrderInterface::ITEMS);
    }
    
        /**
         * setItems method
         *
         * @param $items
         * @return void
         */
public function setItems($items)
    {
        return $this->setData(OrderInterface::ITEMS, $items);
    }
    
        /**
         * getAddresses method
         * @return void
         */
public function getAddresses()
    {
        if ($this->getData('addresses') == null) {
            $this->setData(
                'addresses',
                $this->getAddressesCollection()->getItems()
            );
        }
        return $this->getData('addresses');
    }
    
        /**
         * getStatusHistories method
         * @return void
         */
public function getStatusHistories()
    {
        if ($this->getData(OrderInterface::STATUS_HISTORIES) == null) {
            $this->setData(
                OrderInterface::STATUS_HISTORIES,
                $this->getStatusHistoryCollection()->getItems()
            );
        }
        return $this->getData(OrderInterface::STATUS_HISTORIES);
    }
    
        /**
         * getExtensionAttributes method
         * @return void
         */
public function getExtensionAttributes()
    {
        return $this->_getExtensionAttributes();
    }
    
        /**
         * setExtensionAttributes method
         *
         * @param \Magento\Sales\Api\Data\OrderExtensionInterface $extensionAttributes
         * @return void
         */
public function setExtensionAttributes(\Magento\Sales\Api\Data\OrderExtensionInterface $extensionAttributes)
    {
        return $this->_setExtensionAttributes($extensionAttributes);
    }
    
        /**
         * getAdjustmentNegative method
         * @return void
         */
public function getAdjustmentNegative()
    {
        return $this->getData(OrderInterface::ADJUSTMENT_NEGATIVE);
    }
    
        /**
         * getAdjustmentPositive method
         * @return void
         */
public function getAdjustmentPositive()
    {
        return $this->getData(OrderInterface::ADJUSTMENT_POSITIVE);
    }
    
        /**
         * getAppliedRuleIds method
         * @return void
         */
public function getAppliedRuleIds()
    {
        return $this->getData(OrderInterface::APPLIED_RULE_IDS);
    }
    
        /**
         * getBaseAdjustmentNegative method
         * @return void
         */
public function getBaseAdjustmentNegative()
    {
        return $this->getData(OrderInterface::BASE_ADJUSTMENT_NEGATIVE);
    }
    
        /**
         * getBaseAdjustmentPositive method
         * @return void
         */
public function getBaseAdjustmentPositive()
    {
        return $this->getData(OrderInterface::BASE_ADJUSTMENT_POSITIVE);
    }
    
        /**
         * getBaseCurrencyCode method
         * @return void
         */
public function getBaseCurrencyCode()
    {
        return $this->getData(OrderInterface::BASE_CURRENCY_CODE);
    }
    
        /**
         * getBaseDiscountAmount method
         * @return void
         */
public function getBaseDiscountAmount()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_AMOUNT);
    }
    
        /**
         * getBaseDiscountCanceled method
         * @return void
         */
public function getBaseDiscountCanceled()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_CANCELED);
    }
    
        /**
         * getBaseDiscountInvoiced method
         * @return void
         */
public function getBaseDiscountInvoiced()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_INVOICED);
    }
    
        /**
         * getBaseDiscountRefunded method
         * @return void
         */
public function getBaseDiscountRefunded()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_REFUNDED);
    }
    
        /**
         * getBaseGrandTotal method
         * @return void
         */
public function getBaseGrandTotal()
    {
        return $this->getData(OrderInterface::BASE_GRAND_TOTAL);
    }
    
        /**
         * getBaseDiscountTaxCompensationAmount method
         * @return void
         */
public function getBaseDiscountTaxCompensationAmount()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_AMOUNT);
    }
    
        /**
         * getBaseDiscountTaxCompensationInvoiced method
         * @return void
         */
public function getBaseDiscountTaxCompensationInvoiced()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_INVOICED);
    }
    
        /**
         * getBaseDiscountTaxCompensationRefunded method
         * @return void
         */
public function getBaseDiscountTaxCompensationRefunded()
    {
        return $this->getData(OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_REFUNDED);
    }
    
        /**
         * getBaseShippingAmount method
         * @return void
         */
public function getBaseShippingAmount()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_AMOUNT);
    }
    
        /**
         * getBaseShippingCanceled method
         * @return void
         */
public function getBaseShippingCanceled()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_CANCELED);
    }
    
        /**
         * getBaseShippingDiscountAmount method
         * @return void
         */
public function getBaseShippingDiscountAmount()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_DISCOUNT_AMOUNT);
    }
    
        /**
         * getBaseShippingDiscountTaxCompensationAmnt method
         * @return void
         */
public function getBaseShippingDiscountTaxCompensationAmnt()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_DISCOUNT_TAX_COMPENSATION_AMNT);
    }
    
        /**
         * getBaseShippingInclTax method
         * @return void
         */
public function getBaseShippingInclTax()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_INCL_TAX);
    }
    
        /**
         * getBaseShippingInvoiced method
         * @return void
         */
public function getBaseShippingInvoiced()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_INVOICED);
    }
    
        /**
         * getBaseShippingRefunded method
         * @return void
         */
public function getBaseShippingRefunded()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_REFUNDED);
    }
    
        /**
         * getBaseShippingTaxAmount method
         * @return void
         */
public function getBaseShippingTaxAmount()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_TAX_AMOUNT);
    }
    
        /**
         * getBaseShippingTaxRefunded method
         * @return void
         */
public function getBaseShippingTaxRefunded()
    {
        return $this->getData(OrderInterface::BASE_SHIPPING_TAX_REFUNDED);
    }
    
        /**
         * getBaseSubtotal method
         * @return void
         */
public function getBaseSubtotal()
    {
        return $this->getData(OrderInterface::BASE_SUBTOTAL);
    }
    
        /**
         * getBaseSubtotalCanceled method
         * @return void
         */
public function getBaseSubtotalCanceled()
    {
        return $this->getData(OrderInterface::BASE_SUBTOTAL_CANCELED);
    }
    
        /**
         * getBaseSubtotalInclTax method
         * @return void
         */
public function getBaseSubtotalInclTax()
    {
        return $this->getData(OrderInterface::BASE_SUBTOTAL_INCL_TAX);
    }
    
        /**
         * getBaseSubtotalInvoiced method
         * @return void
         */
public function getBaseSubtotalInvoiced()
    {
        return $this->getData(OrderInterface::BASE_SUBTOTAL_INVOICED);
    }
    
        /**
         * getBaseSubtotalRefunded method
         * @return void
         */
public function getBaseSubtotalRefunded()
    {
        return $this->getData(OrderInterface::BASE_SUBTOTAL_REFUNDED);
    }
    
        /**
         * getBaseTaxAmount method
         * @return void
         */
public function getBaseTaxAmount()
    {
        return $this->getData(OrderInterface::BASE_TAX_AMOUNT);
    }
    
        /**
         * getBaseTaxCanceled method
         * @return void
         */
public function getBaseTaxCanceled()
    {
        return $this->getData(OrderInterface::BASE_TAX_CANCELED);
    }
    
        /**
         * getBaseTaxInvoiced method
         * @return void
         */
public function getBaseTaxInvoiced()
    {
        return $this->getData(OrderInterface::BASE_TAX_INVOICED);
    }
    
        /**
         * getBaseTaxRefunded method
         * @return void
         */
public function getBaseTaxRefunded()
    {
        return $this->getData(OrderInterface::BASE_TAX_REFUNDED);
    }
    
        /**
         * getBaseTotalCanceled method
         * @return void
         */
public function getBaseTotalCanceled()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_CANCELED);
    }
    
        /**
         * getBaseTotalInvoiced method
         * @return void
         */
public function getBaseTotalInvoiced()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_INVOICED);
    }
    
        /**
         * getBaseTotalInvoicedCost method
         * @return void
         */
public function getBaseTotalInvoicedCost()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_INVOICED_COST);
    }
    
        /**
         * getBaseTotalOfflineRefunded method
         * @return void
         */
public function getBaseTotalOfflineRefunded()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_OFFLINE_REFUNDED);
    }
    
        /**
         * getBaseTotalOnlineRefunded method
         * @return void
         */
public function getBaseTotalOnlineRefunded()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_ONLINE_REFUNDED);
    }
    
        /**
         * getBaseTotalPaid method
         * @return void
         */
public function getBaseTotalPaid()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_PAID);
    }
    
        /**
         * getBaseTotalQtyOrdered method
         * @return void
         */
public function getBaseTotalQtyOrdered()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_QTY_ORDERED);
    }
    
        /**
         * getBaseTotalRefunded method
         * @return void
         */
public function getBaseTotalRefunded()
    {
        return $this->getData(OrderInterface::BASE_TOTAL_REFUNDED);
    }
    
        /**
         * getBaseToGlobalRate method
         * @return void
         */
public function getBaseToGlobalRate()
    {
        return $this->getData(OrderInterface::BASE_TO_GLOBAL_RATE);
    }
    
        /**
         * getBaseToOrderRate method
         * @return void
         */
public function getBaseToOrderRate()
    {
        return $this->getData(OrderInterface::BASE_TO_ORDER_RATE);
    }
    
        /**
         * getBillingAddressId method
         * @return void
         */
public function getBillingAddressId()
    {
        return $this->getData(OrderInterface::BILLING_ADDRESS_ID);
    }
    
        /**
         * getCanShipPartially method
         * @return void
         */
public function getCanShipPartially()
    {
        return $this->getData(OrderInterface::CAN_SHIP_PARTIALLY);
    }
    
        /**
         * getCanShipPartiallyItem method
         * @return void
         */
public function getCanShipPartiallyItem()
    {
        return $this->getData(OrderInterface::CAN_SHIP_PARTIALLY_ITEM);
    }
    
        /**
         * getCouponCode method
         * @return void
         */
public function getCouponCode()
    {
        return $this->getData(OrderInterface::COUPON_CODE);
    }
    
        /**
         * getCreatedAt method
         * @return void
         */
public function getCreatedAt()
    {
        return $this->getData(OrderInterface::CREATED_AT);
    }
    
        /**
         * setCreatedAt method
         *
         * @param $createdAt
         * @return void
         */
public function setCreatedAt($createdAt)
    {
        return $this->setData(OrderInterface::CREATED_AT, $createdAt);
    }
    
        /**
         * getCustomerDob method
         * @return void
         */
public function getCustomerDob()
    {
        return $this->getData(OrderInterface::CUSTOMER_DOB);
    }
    
        /**
         * getCustomerEmail method
         * @return void
         */
public function getCustomerEmail()
    {
        return $this->getData(OrderInterface::CUSTOMER_EMAIL);
    }
    
        /**
         * getCustomerFirstname method
         * @return void
         */
public function getCustomerFirstname()
    {
        return $this->getData(OrderInterface::CUSTOMER_FIRSTNAME);
    }
    
        /**
         * getCustomerGender method
         * @return void
         */
public function getCustomerGender()
    {
        return $this->getData(OrderInterface::CUSTOMER_GENDER);
    }
    
        /**
         * getCustomerGroupId method
         * @return void
         */
public function getCustomerGroupId()
    {
        return $this->getData(OrderInterface::CUSTOMER_GROUP_ID);
    }
    
        /**
         * getCustomerId method
         * @return void
         */
public function getCustomerId()
    {
        return $this->getData(OrderInterface::CUSTOMER_ID);
    }
    
        /**
         * getCustomerIsGuest method
         * @return void
         */
public function getCustomerIsGuest()
    {
        return $this->getData(OrderInterface::CUSTOMER_IS_GUEST);
    }
    
        /**
         * getCustomerLastname method
         * @return void
         */
public function getCustomerLastname()
    {
        return $this->getData(OrderInterface::CUSTOMER_LASTNAME);
    }
    
        /**
         * getCustomerMiddlename method
         * @return void
         */
public function getCustomerMiddlename()
    {
        return $this->getData(OrderInterface::CUSTOMER_MIDDLENAME);
    }
    
        /**
         * getCustomerNote method
         * @return void
         */
public function getCustomerNote()
    {
        return $this->getData(OrderInterface::CUSTOMER_NOTE);
    }
    
        /**
         * getCustomerNoteNotify method
         * @return void
         */
public function getCustomerNoteNotify()
    {
        return $this->getData(OrderInterface::CUSTOMER_NOTE_NOTIFY);
    }
    
        /**
         * getCustomerPrefix method
         * @return void
         */
public function getCustomerPrefix()
    {
        return $this->getData(OrderInterface::CUSTOMER_PREFIX);
    }
    
        /**
         * getCustomerSuffix method
         * @return void
         */
public function getCustomerSuffix()
    {
        return $this->getData(OrderInterface::CUSTOMER_SUFFIX);
    }
    
        /**
         * getCustomerTaxvat method
         * @return void
         */
public function getCustomerTaxvat()
    {
        return $this->getData(OrderInterface::CUSTOMER_TAXVAT);
    }
    
        /**
         * getDiscountAmount method
         * @return void
         */
public function getDiscountAmount()
    {
        return $this->getData(OrderInterface::DISCOUNT_AMOUNT);
    }
    
        /**
         * getDiscountCanceled method
         * @return void
         */
public function getDiscountCanceled()
    {
        return $this->getData(OrderInterface::DISCOUNT_CANCELED);
    }
    
        /**
         * getDiscountDescription method
         * @return void
         */
public function getDiscountDescription()
    {
        return $this->getData(OrderInterface::DISCOUNT_DESCRIPTION);
    }
    
        /**
         * getDiscountInvoiced method
         * @return void
         */
public function getDiscountInvoiced()
    {
        return $this->getData(OrderInterface::DISCOUNT_INVOICED);
    }
    
        /**
         * getDiscountRefunded method
         * @return void
         */
public function getDiscountRefunded()
    {
        return $this->getData(OrderInterface::DISCOUNT_REFUNDED);
    }
    
        /**
         * getEditIncrement method
         * @return void
         */
public function getEditIncrement()
    {
        return $this->getData(OrderInterface::EDIT_INCREMENT);
    }
    
        /**
         * getEmailSent method
         * @return void
         */
public function getEmailSent()
    {
        return $this->getData(OrderInterface::EMAIL_SENT);
    }
    
        /**
         * getExtCustomerId method
         * @return void
         */
public function getExtCustomerId()
    {
        return $this->getData(OrderInterface::EXT_CUSTOMER_ID);
    }
    
        /**
         * getExtOrderId method
         * @return void
         */
public function getExtOrderId()
    {
        return $this->getData(OrderInterface::EXT_ORDER_ID);
    }
    
        /**
         * getForcedShipmentWithInvoice method
         * @return void
         */
public function getForcedShipmentWithInvoice()
    {
        return $this->getData(OrderInterface::FORCED_SHIPMENT_WITH_INVOICE);
    }
    
        /**
         * getGlobalCurrencyCode method
         * @return void
         */
public function getGlobalCurrencyCode()
    {
        return $this->getData(OrderInterface::GLOBAL_CURRENCY_CODE);
    }
    
        /**
         * getGrandTotal method
         * @return void
         */
public function getGrandTotal()
    {
        return $this->getData(OrderInterface::GRAND_TOTAL);
    }
    
        /**
         * getDiscountTaxCompensationAmount method
         * @return void
         */
public function getDiscountTaxCompensationAmount()
    {
        return $this->getData(OrderInterface::DISCOUNT_TAX_COMPENSATION_AMOUNT);
    }
    
        /**
         * getDiscountTaxCompensationInvoiced method
         * @return void
         */
public function getDiscountTaxCompensationInvoiced()
    {
        return $this->getData(OrderInterface::DISCOUNT_TAX_COMPENSATION_INVOICED);
    }
    
        /**
         * getDiscountTaxCompensationRefunded method
         * @return void
         */
public function getDiscountTaxCompensationRefunded()
    {
        return $this->getData(OrderInterface::DISCOUNT_TAX_COMPENSATION_REFUNDED);
    }
    
        /**
         * getHoldBeforeState method
         * @return void
         */
public function getHoldBeforeState()
    {
        return $this->getData(OrderInterface::HOLD_BEFORE_STATE);
    }
    
        /**
         * getHoldBeforeStatus method
         * @return void
         */
public function getHoldBeforeStatus()
    {
        return $this->getData(OrderInterface::HOLD_BEFORE_STATUS);
    }
    
        /**
         * getIsVirtual method
         * @return void
         */
public function getIsVirtual()
    {
        return $this->getData(OrderInterface::IS_VIRTUAL);
    }
    
        /**
         * getOrderCurrencyCode method
         * @return void
         */
public function getOrderCurrencyCode()
    {
        return $this->getData(OrderInterface::ORDER_CURRENCY_CODE);
    }
    
        /**
         * getOriginalIncrementId method
         * @return void
         */
public function getOriginalIncrementId()
    {
        return $this->getData(OrderInterface::ORIGINAL_INCREMENT_ID);
    }
    
        /**
         * getPaymentAuthorizationAmount method
         * @return void
         */
public function getPaymentAuthorizationAmount()
    {
        return $this->getData(OrderInterface::PAYMENT_AUTHORIZATION_AMOUNT);
    }
    
        /**
         * getPaymentAuthExpiration method
         * @return void
         */
public function getPaymentAuthExpiration()
    {
        return $this->getData(OrderInterface::PAYMENT_AUTH_EXPIRATION);
    }
    
        /**
         * getProtectCode method
         * @return void
         */
public function getProtectCode()
    {
        return $this->getData(OrderInterface::PROTECT_CODE);
    }
    
        /**
         * getQuoteAddressId method
         * @return void
         */
public function getQuoteAddressId()
    {
        return $this->getData(OrderInterface::QUOTE_ADDRESS_ID);
    }
    
        /**
         * getQuoteId method
         * @return void
         */
public function getQuoteId()
    {
        return $this->getData(OrderInterface::QUOTE_ID);
    }
    
        /**
         * getRelationChildId method
         * @return void
         */
public function getRelationChildId()
    {
        return $this->getData(OrderInterface::RELATION_CHILD_ID);
    }
    
        /**
         * getRelationChildRealId method
         * @return void
         */
public function getRelationChildRealId()
    {
        return $this->getData(OrderInterface::RELATION_CHILD_REAL_ID);
    }
    
        /**
         * getRelationParentId method
         * @return void
         */
public function getRelationParentId()
    {
        return $this->getData(OrderInterface::RELATION_PARENT_ID);
    }
    
        /**
         * getRelationParentRealId method
         * @return void
         */
public function getRelationParentRealId()
    {
        return $this->getData(OrderInterface::RELATION_PARENT_REAL_ID);
    }
    
        /**
         * getRemoteIp method
         * @return void
         */
public function getRemoteIp()
    {
        return $this->getData(OrderInterface::REMOTE_IP);
    }
    
        /**
         * getShippingAmount method
         * @return void
         */
public function getShippingAmount()
    {
        return $this->getData(OrderInterface::SHIPPING_AMOUNT);
    }
    
        /**
         * getShippingCanceled method
         * @return void
         */
public function getShippingCanceled()
    {
        return $this->getData(OrderInterface::SHIPPING_CANCELED);
    }
    
        /**
         * getShippingDescription method
         * @return void
         */
public function getShippingDescription()
    {
        return $this->getData(OrderInterface::SHIPPING_DESCRIPTION);
    }
    
        /**
         * getShippingDiscountAmount method
         * @return void
         */
public function getShippingDiscountAmount()
    {
        return $this->getData(OrderInterface::SHIPPING_DISCOUNT_AMOUNT);
    }
    
        /**
         * getShippingDiscountTaxCompensationAmount method
         * @return void
         */
public function getShippingDiscountTaxCompensationAmount()
    {
        return $this->getData(OrderInterface::SHIPPING_DISCOUNT_TAX_COMPENSATION_AMOUNT);
    }
    
        /**
         * getShippingInclTax method
         * @return void
         */
public function getShippingInclTax()
    {
        return $this->getData(OrderInterface::SHIPPING_INCL_TAX);
    }
    
        /**
         * getShippingInvoiced method
         * @return void
         */
public function getShippingInvoiced()
    {
        return $this->getData(OrderInterface::SHIPPING_INVOICED);
    }
    
        /**
         * getShippingRefunded method
         * @return void
         */
public function getShippingRefunded()
    {
        return $this->getData(OrderInterface::SHIPPING_REFUNDED);
    }
    
        /**
         * getShippingTaxAmount method
         * @return void
         */
public function getShippingTaxAmount()
    {
        return $this->getData(OrderInterface::SHIPPING_TAX_AMOUNT);
    }
    
        /**
         * getShippingTaxRefunded method
         * @return void
         */
public function getShippingTaxRefunded()
    {
        return $this->getData(OrderInterface::SHIPPING_TAX_REFUNDED);
    }
    
        /**
         * getState method
         * @return void
         */
public function getState()
    {
        return $this->getData(OrderInterface::STATE);
    }
    
        /**
         * getStatus method
         * @return void
         */
public function getStatus()
    {
        return $this->getData(OrderInterface::STATUS);
    }
    
        /**
         * getStoreCurrencyCode method
         * @return void
         */
public function getStoreCurrencyCode()
    {
        return $this->getData(OrderInterface::STORE_CURRENCY_CODE);
    }
    
        /**
         * getStoreId method
         * @return void
         */
public function getStoreId()
    {
        return $this->getData(OrderInterface::STORE_ID);
    }
    
        /**
         * getStoreName method
         * @return void
         */
public function getStoreName()
    {
        return $this->getData(OrderInterface::STORE_NAME);
    }
    
        /**
         * getStoreToBaseRate method
         * @return void
         */
public function getStoreToBaseRate()
    {
        return $this->getData(OrderInterface::STORE_TO_BASE_RATE);
    }
    
        /**
         * getStoreToOrderRate method
         * @return void
         */
public function getStoreToOrderRate()
    {
        return $this->getData(OrderInterface::STORE_TO_ORDER_RATE);
    }
    
        /**
         * getSubtotal method
         * @return void
         */
public function getSubtotal()
    {
        return $this->getData(OrderInterface::SUBTOTAL);
    }
    
        /**
         * getSubtotalCanceled method
         * @return void
         */
public function getSubtotalCanceled()
    {
        return $this->getData(OrderInterface::SUBTOTAL_CANCELED);
    }
    
        /**
         * getSubtotalInclTax method
         * @return void
         */
public function getSubtotalInclTax()
    {
        return $this->getData(OrderInterface::SUBTOTAL_INCL_TAX);
    }
    
        /**
         * getSubtotalInvoiced method
         * @return void
         */
public function getSubtotalInvoiced()
    {
        return $this->getData(OrderInterface::SUBTOTAL_INVOICED);
    }
    
        /**
         * getSubtotalRefunded method
         * @return void
         */
public function getSubtotalRefunded()
    {
        return $this->getData(OrderInterface::SUBTOTAL_REFUNDED);
    }
    
        /**
         * getTaxAmount method
         * @return void
         */
public function getTaxAmount()
    {
        return $this->getData(OrderInterface::TAX_AMOUNT);
    }
    
        /**
         * getTaxCanceled method
         * @return void
         */
public function getTaxCanceled()
    {
        return $this->getData(OrderInterface::TAX_CANCELED);
    }
    
        /**
         * getTaxInvoiced method
         * @return void
         */
public function getTaxInvoiced()
    {
        return $this->getData(OrderInterface::TAX_INVOICED);
    }
    
        /**
         * getTaxRefunded method
         * @return void
         */
public function getTaxRefunded()
    {
        return $this->getData(OrderInterface::TAX_REFUNDED);
    }
    
        /**
         * getTotalCanceled method
         * @return void
         */
public function getTotalCanceled()
    {
        return $this->getData(OrderInterface::TOTAL_CANCELED);
    }
    
        /**
         * getTotalInvoiced method
         * @return void
         */
public function getTotalInvoiced()
    {
        return $this->getData(OrderInterface::TOTAL_INVOICED);
    }
    
        /**
         * getTotalItemCount method
         * @return void
         */
public function getTotalItemCount()
    {
        return $this->getData(OrderInterface::TOTAL_ITEM_COUNT);
    }
    
        /**
         * getTotalOfflineRefunded method
         * @return void
         */
public function getTotalOfflineRefunded()
    {
        return $this->getData(OrderInterface::TOTAL_OFFLINE_REFUNDED);
    }
    
        /**
         * getTotalOnlineRefunded method
         * @return void
         */
public function getTotalOnlineRefunded()
    {
        return $this->getData(OrderInterface::TOTAL_ONLINE_REFUNDED);
    }
    
        /**
         * getTotalPaid method
         * @return void
         */
public function getTotalPaid()
    {
        return $this->getData(OrderInterface::TOTAL_PAID);
    }
    
        /**
         * getTotalQtyOrdered method
         * @return void
         */
public function getTotalQtyOrdered()
    {
        return $this->getData(OrderInterface::TOTAL_QTY_ORDERED);
    }
    
        /**
         * getTotalRefunded method
         * @return void
         */
public function getTotalRefunded()
    {
        return $this->getData(OrderInterface::TOTAL_REFUNDED);
    }
    
        /**
         * getUpdatedAt method
         * @return void
         */
public function getUpdatedAt()
    {
        return $this->getData(OrderInterface::UPDATED_AT);
    }
    
        /**
         * getWeight method
         * @return void
         */
public function getWeight()
    {
        return $this->getData(OrderInterface::WEIGHT);
    }
    
        /**
         * getXForwardedFor method
         * @return void
         */
public function getXForwardedFor()
    {
        return $this->getData(OrderInterface::X_FORWARDED_FOR);
    }
    
        /**
         * setStatusHistories method
         *
         * @param array $statusHistories = null
         * @return void
         */
public function setStatusHistories(array $statusHistories = null)
    {
        return $this->setData(OrderInterface::STATUS_HISTORIES, $statusHistories); // Set variable value
    }
    
        /**
         * setStatus method
         *
         * @param $status
         * @return void
         */
public function setStatus($status)
    {
        return $this->setData(OrderInterface::STATUS, $status);
    }
    
        /**
         * setCouponCode method
         *
         * @param $code
         * @return void
         */
public function setCouponCode($code)
    {
        return $this->setData(OrderInterface::COUPON_CODE, $code);
    }
    
        /**
         * setProtectCode method
         *
         * @param $code
         * @return void
         */
public function setProtectCode($code)
    {
        return $this->setData(OrderInterface::PROTECT_CODE, $code);
    }
    
        /**
         * setShippingDescription method
         *
         * @param $description
         * @return void
         */
public function setShippingDescription($description)
    {
        return $this->setData(OrderInterface::SHIPPING_DESCRIPTION, $description);
    }
    
        /**
         * setIsVirtual method
         *
         * @param $isVirtual
         * @return void
         */
public function setIsVirtual($isVirtual)
    {
        return $this->setData(OrderInterface::IS_VIRTUAL, $isVirtual);
    }
    
        /**
         * setStoreId method
         *
         * @param $id
         * @return void
         */
public function setStoreId($id)
    {
        return $this->setData(OrderInterface::STORE_ID, $id);
    }
    
        /**
         * setCustomerId method
         *
         * @param $id
         * @return void
         */
public function setCustomerId($id)
    {
        return $this->setData(OrderInterface::CUSTOMER_ID, $id);
    }
    
        /**
         * setBaseDiscountAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseDiscountAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_DISCOUNT_AMOUNT, $amount);
    }
    
        /**
         * setBaseDiscountCanceled method
         *
         * @param $baseDiscountCanceled
         * @return void
         */
public function setBaseDiscountCanceled($baseDiscountCanceled)
    {
        return $this->setData(OrderInterface::BASE_DISCOUNT_CANCELED, $baseDiscountCanceled);
    }
    
        /**
         * setBaseDiscountInvoiced method
         *
         * @param $baseDiscountInvoiced
         * @return void
         */
public function setBaseDiscountInvoiced($baseDiscountInvoiced)
    {
        return $this->setData(OrderInterface::BASE_DISCOUNT_INVOICED, $baseDiscountInvoiced);
    }
    
        /**
         * setBaseDiscountRefunded method
         *
         * @param $baseDiscountRefunded
         * @return void
         */
public function setBaseDiscountRefunded($baseDiscountRefunded)
    {
        return $this->setData(OrderInterface::BASE_DISCOUNT_REFUNDED, $baseDiscountRefunded);
    }
    
        /**
         * setBaseGrandTotal method
         *
         * @param $amount
         * @return void
         */
public function setBaseGrandTotal($amount)
    {
        return $this->setData(OrderInterface::BASE_GRAND_TOTAL, $amount);
    }
    
        /**
         * setBaseShippingAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseShippingAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_AMOUNT, $amount);
    }
    
        /**
         * setBaseShippingCanceled method
         *
         * @param $baseShippingCanceled
         * @return void
         */
public function setBaseShippingCanceled($baseShippingCanceled)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_CANCELED, $baseShippingCanceled);
    }
    
        /**
         * setBaseShippingInvoiced method
         *
         * @param $baseShippingInvoiced
         * @return void
         */
public function setBaseShippingInvoiced($baseShippingInvoiced)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_INVOICED, $baseShippingInvoiced);
    }
    
        /**
         * setBaseShippingRefunded method
         *
         * @param $baseShippingRefunded
         * @return void
         */
public function setBaseShippingRefunded($baseShippingRefunded)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_REFUNDED, $baseShippingRefunded);
    }
    
        /**
         * setBaseShippingTaxAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseShippingTaxAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_TAX_AMOUNT, $amount);
    }
    
        /**
         * setBaseShippingTaxRefunded method
         *
         * @param $baseShippingTaxRefunded
         * @return void
         */
public function setBaseShippingTaxRefunded($baseShippingTaxRefunded)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_TAX_REFUNDED, $baseShippingTaxRefunded);
    }
    
        /**
         * setBaseSubtotal method
         *
         * @param $amount
         * @return void
         */
public function setBaseSubtotal($amount)
    {
        return $this->setData(OrderInterface::BASE_SUBTOTAL, $amount);
    }
    
        /**
         * setBaseSubtotalCanceled method
         *
         * @param $baseSubtotalCanceled
         * @return void
         */
public function setBaseSubtotalCanceled($baseSubtotalCanceled)
    {
        return $this->setData(OrderInterface::BASE_SUBTOTAL_CANCELED, $baseSubtotalCanceled);
    }
    
        /**
         * setBaseSubtotalInvoiced method
         *
         * @param $baseSubtotalInvoiced
         * @return void
         */
public function setBaseSubtotalInvoiced($baseSubtotalInvoiced)
    {
        return $this->setData(OrderInterface::BASE_SUBTOTAL_INVOICED, $baseSubtotalInvoiced);
    }
    
        /**
         * setBaseSubtotalRefunded method
         *
         * @param $baseSubtotalRefunded
         * @return void
         */
public function setBaseSubtotalRefunded($baseSubtotalRefunded)
    {
        return $this->setData(OrderInterface::BASE_SUBTOTAL_REFUNDED, $baseSubtotalRefunded);
    }
    
        /**
         * setBaseTaxAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseTaxAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_TAX_AMOUNT, $amount);
    }
    
        /**
         * setBaseTaxCanceled method
         *
         * @param $baseTaxCanceled
         * @return void
         */
public function setBaseTaxCanceled($baseTaxCanceled)
    {
        return $this->setData(OrderInterface::BASE_TAX_CANCELED, $baseTaxCanceled);
    }
    
        /**
         * setBaseTaxInvoiced method
         *
         * @param $baseTaxInvoiced
         * @return void
         */
public function setBaseTaxInvoiced($baseTaxInvoiced)
    {
        return $this->setData(OrderInterface::BASE_TAX_INVOICED, $baseTaxInvoiced);
    }
    
        /**
         * setBaseTaxRefunded method
         *
         * @param $baseTaxRefunded
         * @return void
         */
public function setBaseTaxRefunded($baseTaxRefunded)
    {
        return $this->setData(OrderInterface::BASE_TAX_REFUNDED, $baseTaxRefunded);
    }
    
        /**
         * setBaseToGlobalRate method
         *
         * @param $rate
         * @return void
         */
public function setBaseToGlobalRate($rate)
    {
        return $this->setData(OrderInterface::BASE_TO_GLOBAL_RATE, $rate);
    }
    
        /**
         * setBaseToOrderRate method
         *
         * @param $rate
         * @return void
         */
public function setBaseToOrderRate($rate)
    {
        return $this->setData(OrderInterface::BASE_TO_ORDER_RATE, $rate);
    }
    
        /**
         * setBaseTotalCanceled method
         *
         * @param $baseTotalCanceled
         * @return void
         */
public function setBaseTotalCanceled($baseTotalCanceled)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_CANCELED, $baseTotalCanceled);
    }
    
        /**
         * setBaseTotalInvoiced method
         *
         * @param $baseTotalInvoiced
         * @return void
         */
public function setBaseTotalInvoiced($baseTotalInvoiced)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_INVOICED, $baseTotalInvoiced);
    }
    
        /**
         * setBaseTotalInvoicedCost method
         *
         * @param $baseTotalInvoicedCost
         * @return void
         */
public function setBaseTotalInvoicedCost($baseTotalInvoicedCost)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_INVOICED_COST, $baseTotalInvoicedCost);
    }
    
        /**
         * setBaseTotalOfflineRefunded method
         *
         * @param $baseTotalOfflineRefunded
         * @return void
         */
public function setBaseTotalOfflineRefunded($baseTotalOfflineRefunded)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_OFFLINE_REFUNDED, $baseTotalOfflineRefunded);
    }
    
        /**
         * setBaseTotalOnlineRefunded method
         *
         * @param $baseTotalOnlineRefunded
         * @return void
         */
public function setBaseTotalOnlineRefunded($baseTotalOnlineRefunded)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_ONLINE_REFUNDED, $baseTotalOnlineRefunded);
    }
    
        /**
         * setBaseTotalPaid method
         *
         * @param $baseTotalPaid
         * @return void
         */
public function setBaseTotalPaid($baseTotalPaid)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_PAID, $baseTotalPaid);
    }
    
        /**
         * setBaseTotalQtyOrdered method
         *
         * @param $baseTotalQtyOrdered
         * @return void
         */
public function setBaseTotalQtyOrdered($baseTotalQtyOrdered)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_QTY_ORDERED, $baseTotalQtyOrdered);
    }
    
        /**
         * setBaseTotalRefunded method
         *
         * @param $baseTotalRefunded
         * @return void
         */
public function setBaseTotalRefunded($baseTotalRefunded)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_REFUNDED, $baseTotalRefunded);
    }
    
        /**
         * setDiscountAmount method
         *
         * @param $amount
         * @return void
         */
public function setDiscountAmount($amount)
    {
        return $this->setData(OrderInterface::DISCOUNT_AMOUNT, $amount);
    }
    
        /**
         * setDiscountCanceled method
         *
         * @param $discountCanceled
         * @return void
         */
public function setDiscountCanceled($discountCanceled)
    {
        return $this->setData(OrderInterface::DISCOUNT_CANCELED, $discountCanceled);
    }
    
        /**
         * setDiscountInvoiced method
         *
         * @param $discountInvoiced
         * @return void
         */
public function setDiscountInvoiced($discountInvoiced)
    {
        return $this->setData(OrderInterface::DISCOUNT_INVOICED, $discountInvoiced);
    }
    
        /**
         * setDiscountRefunded method
         *
         * @param $discountRefunded
         * @return void
         */
public function setDiscountRefunded($discountRefunded)
    {
        return $this->setData(OrderInterface::DISCOUNT_REFUNDED, $discountRefunded);
    }
    
        /**
         * setGrandTotal method
         *
         * @param $amount
         * @return void
         */
public function setGrandTotal($amount)
    {
        return $this->setData(OrderInterface::GRAND_TOTAL, $amount);
    }
    
        /**
         * setShippingAmount method
         *
         * @param $amount
         * @return void
         */
public function setShippingAmount($amount)
    {
        return $this->setData(OrderInterface::SHIPPING_AMOUNT, $amount);
    }
    
        /**
         * setShippingCanceled method
         *
         * @param $shippingCanceled
         * @return void
         */
public function setShippingCanceled($shippingCanceled)
    {
        return $this->setData(OrderInterface::SHIPPING_CANCELED, $shippingCanceled);
    }
    
        /**
         * setShippingInvoiced method
         *
         * @param $shippingInvoiced
         * @return void
         */
public function setShippingInvoiced($shippingInvoiced)
    {
        return $this->setData(OrderInterface::SHIPPING_INVOICED, $shippingInvoiced);
    }
    
        /**
         * setShippingRefunded method
         *
         * @param $shippingRefunded
         * @return void
         */
public function setShippingRefunded($shippingRefunded)
    {
        return $this->setData(OrderInterface::SHIPPING_REFUNDED, $shippingRefunded);
    }
    
        /**
         * setShippingTaxAmount method
         *
         * @param $amount
         * @return void
         */
public function setShippingTaxAmount($amount)
    {
        return $this->setData(OrderInterface::SHIPPING_TAX_AMOUNT, $amount);
    }
    
        /**
         * setShippingTaxRefunded method
         *
         * @param $shippingTaxRefunded
         * @return void
         */
public function setShippingTaxRefunded($shippingTaxRefunded)
    {
        return $this->setData(OrderInterface::SHIPPING_TAX_REFUNDED, $shippingTaxRefunded);
    }
    
        /**
         * setStoreToBaseRate method
         *
         * @param $rate
         * @return void
         */
public function setStoreToBaseRate($rate)
    {
        return $this->setData(OrderInterface::STORE_TO_BASE_RATE, $rate);
    }
    
        /**
         * setStoreToOrderRate method
         *
         * @param $rate
         * @return void
         */
public function setStoreToOrderRate($rate)
    {
        return $this->setData(OrderInterface::STORE_TO_ORDER_RATE, $rate);
    }
    
        /**
         * setSubtotal method
         *
         * @param $amount
         * @return void
         */
public function setSubtotal($amount)
    {
        return $this->setData(OrderInterface::SUBTOTAL, $amount);
    }
    
        /**
         * setSubtotalCanceled method
         *
         * @param $subtotalCanceled
         * @return void
         */
public function setSubtotalCanceled($subtotalCanceled)
    {
        return $this->setData(OrderInterface::SUBTOTAL_CANCELED, $subtotalCanceled);
    }
    
        /**
         * setSubtotalInvoiced method
         *
         * @param $subtotalInvoiced
         * @return void
         */
public function setSubtotalInvoiced($subtotalInvoiced)
    {
        return $this->setData(OrderInterface::SUBTOTAL_INVOICED, $subtotalInvoiced);
    }
    
        /**
         * setSubtotalRefunded method
         *
         * @param $subtotalRefunded
         * @return void
         */
public function setSubtotalRefunded($subtotalRefunded)
    {
        return $this->setData(OrderInterface::SUBTOTAL_REFUNDED, $subtotalRefunded);
    }
    
        /**
         * setTaxAmount method
         *
         * @param $amount
         * @return void
         */
public function setTaxAmount($amount)
    {
        return $this->setData(OrderInterface::TAX_AMOUNT, $amount);
    }
    
        /**
         * setTaxCanceled method
         *
         * @param $taxCanceled
         * @return void
         */
public function setTaxCanceled($taxCanceled)
    {
        return $this->setData(OrderInterface::TAX_CANCELED, $taxCanceled);
    }
    
        /**
         * setTaxInvoiced method
         *
         * @param $taxInvoiced
         * @return void
         */
public function setTaxInvoiced($taxInvoiced)
    {
        return $this->setData(OrderInterface::TAX_INVOICED, $taxInvoiced);
    }
    
        /**
         * setTaxRefunded method
         *
         * @param $taxRefunded
         * @return void
         */
public function setTaxRefunded($taxRefunded)
    {
        return $this->setData(OrderInterface::TAX_REFUNDED, $taxRefunded);
    }
    
        /**
         * setTotalCanceled method
         *
         * @param $totalCanceled
         * @return void
         */
public function setTotalCanceled($totalCanceled)
    {
        return $this->setData(OrderInterface::TOTAL_CANCELED, $totalCanceled);
    }
    
        /**
         * setTotalInvoiced method
         *
         * @param $totalInvoiced
         * @return void
         */
public function setTotalInvoiced($totalInvoiced)
    {
        return $this->setData(OrderInterface::TOTAL_INVOICED, $totalInvoiced);
    }
    
        /**
         * setTotalOfflineRefunded method
         *
         * @param $totalOfflineRefunded
         * @return void
         */
public function setTotalOfflineRefunded($totalOfflineRefunded)
    {
        return $this->setData(OrderInterface::TOTAL_OFFLINE_REFUNDED, $totalOfflineRefunded);
    }
    
        /**
         * setTotalOnlineRefunded method
         *
         * @param $totalOnlineRefunded
         * @return void
         */
public function setTotalOnlineRefunded($totalOnlineRefunded)
    {
        return $this->setData(OrderInterface::TOTAL_ONLINE_REFUNDED, $totalOnlineRefunded);
    }
    
        /**
         * setTotalPaid method
         *
         * @param $totalPaid
         * @return void
         */
public function setTotalPaid($totalPaid)
    {
        return $this->setData(OrderInterface::TOTAL_PAID, $totalPaid);
    }
    
        /**
         * setTotalQtyOrdered method
         *
         * @param $totalQtyOrdered
         * @return void
         */
public function setTotalQtyOrdered($totalQtyOrdered)
    {
        return $this->setData(OrderInterface::TOTAL_QTY_ORDERED, $totalQtyOrdered);
    }
    
        /**
         * setTotalRefunded method
         *
         * @param $totalRefunded
         * @return void
         */
public function setTotalRefunded($totalRefunded)
    {
        return $this->setData(OrderInterface::TOTAL_REFUNDED, $totalRefunded);
    }
    
        /**
         * setCanShipPartially method
         *
         * @param $flag
         * @return void
         */
public function setCanShipPartially($flag)
    {
        return $this->setData(OrderInterface::CAN_SHIP_PARTIALLY, $flag);
    }
    
        /**
         * setCanShipPartiallyItem method
         *
         * @param $flag
         * @return void
         */
public function setCanShipPartiallyItem($flag)
    {
        return $this->setData(OrderInterface::CAN_SHIP_PARTIALLY_ITEM, $flag);
    }
    
        /**
         * setCustomerIsGuest method
         *
         * @param $customerIsGuest
         * @return void
         */
public function setCustomerIsGuest($customerIsGuest)
    {
        return $this->setData(OrderInterface::CUSTOMER_IS_GUEST, $customerIsGuest);
    }
    
        /**
         * setCustomerNoteNotify method
         *
         * @param $customerNoteNotify
         * @return void
         */
public function setCustomerNoteNotify($customerNoteNotify)
    {
        return $this->setData(OrderInterface::CUSTOMER_NOTE_NOTIFY, $customerNoteNotify);
    }
    
        /**
         * setBillingAddressId method
         *
         * @param $id
         * @return void
         */
public function setBillingAddressId($id)
    {
        return $this->setData(OrderInterface::BILLING_ADDRESS_ID, $id);
    }
    
        /**
         * setCustomerGroupId method
         *
         * @param $id
         * @return void
         */
public function setCustomerGroupId($id)
    {
        return $this->setData(OrderInterface::CUSTOMER_GROUP_ID, $id);
    }
    
        /**
         * setEditIncrement method
         *
         * @param $editIncrement
         * @return void
         */
public function setEditIncrement($editIncrement)
    {
        return $this->setData(OrderInterface::EDIT_INCREMENT, $editIncrement);
    }
    
        /**
         * setEmailSent method
         *
         * @param $emailSent
         * @return void
         */
public function setEmailSent($emailSent)
    {
        return $this->setData(OrderInterface::EMAIL_SENT, $emailSent);
    }
    
        /**
         * setForcedShipmentWithInvoice method
         *
         * @param $forcedShipmentWithInvoice
         * @return void
         */
public function setForcedShipmentWithInvoice($forcedShipmentWithInvoice)
    {
        return $this->setData(OrderInterface::FORCED_SHIPMENT_WITH_INVOICE, $forcedShipmentWithInvoice);
    }
    
        /**
         * setPaymentAuthExpiration method
         *
         * @param $paymentAuthExpiration
         * @return void
         */
public function setPaymentAuthExpiration($paymentAuthExpiration)
    {
        return $this->setData(OrderInterface::PAYMENT_AUTH_EXPIRATION, $paymentAuthExpiration);
    }
    
        /**
         * setQuoteAddressId method
         *
         * @param $id
         * @return void
         */
public function setQuoteAddressId($id)
    {
        return $this->setData(OrderInterface::QUOTE_ADDRESS_ID, $id);
    }
    
        /**
         * setQuoteId method
         *
         * @param $id
         * @return void
         */
public function setQuoteId($id)
    {
        return $this->setData(OrderInterface::QUOTE_ID, $id);
    }
    
        /**
         * setAdjustmentNegative method
         *
         * @param $adjustmentNegative
         * @return void
         */
public function setAdjustmentNegative($adjustmentNegative)
    {
        return $this->setData(OrderInterface::ADJUSTMENT_NEGATIVE, $adjustmentNegative);
    }
    
        /**
         * setAdjustmentPositive method
         *
         * @param $adjustmentPositive
         * @return void
         */
public function setAdjustmentPositive($adjustmentPositive)
    {
        return $this->setData(OrderInterface::ADJUSTMENT_POSITIVE, $adjustmentPositive);
    }
    
        /**
         * setBaseAdjustmentNegative method
         *
         * @param $baseAdjustmentNegative
         * @return void
         */
public function setBaseAdjustmentNegative($baseAdjustmentNegative)
    {
        return $this->setData(OrderInterface::BASE_ADJUSTMENT_NEGATIVE, $baseAdjustmentNegative);
    }
    
        /**
         * setBaseAdjustmentPositive method
         *
         * @param $baseAdjustmentPositive
         * @return void
         */
public function setBaseAdjustmentPositive($baseAdjustmentPositive)
    {
        return $this->setData(OrderInterface::BASE_ADJUSTMENT_POSITIVE, $baseAdjustmentPositive);
    }
    
        /**
         * setBaseShippingDiscountAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseShippingDiscountAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_DISCOUNT_AMOUNT, $amount);
    }
    
        /**
         * setBaseSubtotalInclTax method
         *
         * @param $amount
         * @return void
         */
public function setBaseSubtotalInclTax($amount)
    {
        return $this->setData(OrderInterface::BASE_SUBTOTAL_INCL_TAX, $amount);
    }
    
        /**
         * setBaseTotalDue method
         *
         * @param $baseTotalDue
         * @return void
         */
public function setBaseTotalDue($baseTotalDue)
    {
        return $this->setData(OrderInterface::BASE_TOTAL_DUE, $baseTotalDue);
    }
    
        /**
         * setPaymentAuthorizationAmount method
         *
         * @param $amount
         * @return void
         */
public function setPaymentAuthorizationAmount($amount)
    {
        return $this->setData(OrderInterface::PAYMENT_AUTHORIZATION_AMOUNT, $amount);
    }
    
        /**
         * setShippingDiscountAmount method
         *
         * @param $amount
         * @return void
         */
public function setShippingDiscountAmount($amount)
    {
        return $this->setData(OrderInterface::SHIPPING_DISCOUNT_AMOUNT, $amount);
    }
    
        /**
         * setSubtotalInclTax method
         *
         * @param $amount
         * @return void
         */
public function setSubtotalInclTax($amount)
    {
        return $this->setData(OrderInterface::SUBTOTAL_INCL_TAX, $amount);
    }
    
        /**
         * setTotalDue method
         *
         * @param $totalDue
         * @return void
         */
public function setTotalDue($totalDue)
    {
        return $this->setData(OrderInterface::TOTAL_DUE, $totalDue);
    }
    
        /**
         * setWeight method
         *
         * @param $weight
         * @return void
         */
public function setWeight($weight)
    {
        return $this->setData(OrderInterface::WEIGHT, $weight);
    }
    
        /**
         * setCustomerDob method
         *
         * @param $customerDob
         * @return void
         */
public function setCustomerDob($customerDob)
    {
        return $this->setData(OrderInterface::CUSTOMER_DOB, $customerDob);
    }
    
        /**
         * setIncrementId method
         *
         * @param $id
         * @return void
         */
public function setIncrementId($id)
    {
        return $this->setData(OrderInterface::INCREMENT_ID, $id);
    }
    
        /**
         * setAppliedRuleIds method
         *
         * @param $appliedRuleIds
         * @return void
         */
public function setAppliedRuleIds($appliedRuleIds)
    {
        return $this->setData(OrderInterface::APPLIED_RULE_IDS, $appliedRuleIds);
    }
    
        /**
         * setBaseCurrencyCode method
         *
         * @param $code
         * @return void
         */
public function setBaseCurrencyCode($code)
    {
        return $this->setData(OrderInterface::BASE_CURRENCY_CODE, $code);
    }
    
        /**
         * setCustomerEmail method
         *
         * @param $customerEmail
         * @return void
         */
public function setCustomerEmail($customerEmail)
    {
        return $this->setData(OrderInterface::CUSTOMER_EMAIL, $customerEmail);
    }
    
        /**
         * setCustomerFirstname method
         *
         * @param $customerFirstname
         * @return void
         */
public function setCustomerFirstname($customerFirstname)
    {
        return $this->setData(OrderInterface::CUSTOMER_FIRSTNAME, $customerFirstname);
    }
    
        /**
         * setCustomerLastname method
         *
         * @param $customerLastname
         * @return void
         */
public function setCustomerLastname($customerLastname)
    {
        return $this->setData(OrderInterface::CUSTOMER_LASTNAME, $customerLastname);
    }
    
        /**
         * setCustomerMiddlename method
         *
         * @param $customerMiddlename
         * @return void
         */
public function setCustomerMiddlename($customerMiddlename)
    {
        return $this->setData(OrderInterface::CUSTOMER_MIDDLENAME, $customerMiddlename);
    }
    
        /**
         * setCustomerPrefix method
         *
         * @param $customerPrefix
         * @return void
         */
public function setCustomerPrefix($customerPrefix)
    {
        return $this->setData(OrderInterface::CUSTOMER_PREFIX, $customerPrefix);
    }
    
        /**
         * setCustomerSuffix method
         *
         * @param $customerSuffix
         * @return void
         */
public function setCustomerSuffix($customerSuffix)
    {
        return $this->setData(OrderInterface::CUSTOMER_SUFFIX, $customerSuffix);
    }
    
        /**
         * setCustomerTaxvat method
         *
         * @param $customerTaxvat
         * @return void
         */
public function setCustomerTaxvat($customerTaxvat)
    {
        return $this->setData(OrderInterface::CUSTOMER_TAXVAT, $customerTaxvat);
    }
    
        /**
         * setDiscountDescription method
         *
         * @param $description
         * @return void
         */
public function setDiscountDescription($description)
    {
        return $this->setData(OrderInterface::DISCOUNT_DESCRIPTION, $description);
    }
    
        /**
         * setExtCustomerId method
         *
         * @param $id
         * @return void
         */
public function setExtCustomerId($id)
    {
        return $this->setData(OrderInterface::EXT_CUSTOMER_ID, $id);
    }
    
        /**
         * setExtOrderId method
         *
         * @param $id
         * @return void
         */
public function setExtOrderId($id)
    {
        return $this->setData(OrderInterface::EXT_ORDER_ID, $id);
    }
    
        /**
         * setGlobalCurrencyCode method
         *
         * @param $code
         * @return void
         */
public function setGlobalCurrencyCode($code)
    {
        return $this->setData(OrderInterface::GLOBAL_CURRENCY_CODE, $code);
    }
    
        /**
         * setHoldBeforeState method
         *
         * @param $holdBeforeState
         * @return void
         */
public function setHoldBeforeState($holdBeforeState)
    {
        return $this->setData(OrderInterface::HOLD_BEFORE_STATE, $holdBeforeState);
    }
    
        /**
         * setHoldBeforeStatus method
         *
         * @param $holdBeforeStatus
         * @return void
         */
public function setHoldBeforeStatus($holdBeforeStatus)
    {
        return $this->setData(OrderInterface::HOLD_BEFORE_STATUS, $holdBeforeStatus);
    }
    
        /**
         * setOrderCurrencyCode method
         *
         * @param $code
         * @return void
         */
public function setOrderCurrencyCode($code)
    {
        return $this->setData(OrderInterface::ORDER_CURRENCY_CODE, $code);
    }
    
        /**
         * setOriginalIncrementId method
         *
         * @param $id
         * @return void
         */
public function setOriginalIncrementId($id)
    {
        return $this->setData(OrderInterface::ORIGINAL_INCREMENT_ID, $id);
    }
    
        /**
         * setRelationChildId method
         *
         * @param $id
         * @return void
         */
public function setRelationChildId($id)
    {
        return $this->setData(OrderInterface::RELATION_CHILD_ID, $id);
    }
    
        /**
         * setRelationChildRealId method
         *
         * @param $realId
         * @return void
         */
public function setRelationChildRealId($realId)
    {
        return $this->setData(OrderInterface::RELATION_CHILD_REAL_ID, $realId);
    }
    
        /**
         * setRelationParentId method
         *
         * @param $id
         * @return void
         */
public function setRelationParentId($id)
    {
        return $this->setData(OrderInterface::RELATION_PARENT_ID, $id);
    }
    
        /**
         * setRelationParentRealId method
         *
         * @param $realId
         * @return void
         */
public function setRelationParentRealId($realId)
    {
        return $this->setData(OrderInterface::RELATION_PARENT_REAL_ID, $realId);
    }
    
        /**
         * setRemoteIp method
         *
         * @param $remoteIp
         * @return void
         */
public function setRemoteIp($remoteIp)
    {
        return $this->setData(OrderInterface::REMOTE_IP, $remoteIp);
    }
    
        /**
         * setStoreCurrencyCode method
         *
         * @param $code
         * @return void
         */
public function setStoreCurrencyCode($code)
    {
        return $this->setData(OrderInterface::STORE_CURRENCY_CODE, $code);
    }
    
        /**
         * setStoreName method
         *
         * @param $storeName
         * @return void
         */
public function setStoreName($storeName)
    {
        return $this->setData(OrderInterface::STORE_NAME, $storeName);
    }
    
        /**
         * setXForwardedFor method
         *
         * @param $xForwardedFor
         * @return void
         */
public function setXForwardedFor($xForwardedFor)
    {
        return $this->setData(OrderInterface::X_FORWARDED_FOR, $xForwardedFor);
    }
    
        /**
         * setCustomerNote method
         *
         * @param $customerNote
         * @return void
         */
public function setCustomerNote($customerNote)
    {
        return $this->setData(OrderInterface::CUSTOMER_NOTE, $customerNote);
    }
    
        /**
         * setUpdatedAt method
         *
         * @param $timestamp
         * @return void
         */
public function setUpdatedAt($timestamp)
    {
        return $this->setData(OrderInterface::UPDATED_AT, $timestamp);
    }
    
        /**
         * setTotalItemCount method
         *
         * @param $totalItemCount
         * @return void
         */
public function setTotalItemCount($totalItemCount)
    {
        return $this->setData(OrderInterface::TOTAL_ITEM_COUNT, $totalItemCount);
    }
    
        /**
         * setCustomerGender method
         *
         * @param $customerGender
         * @return void
         */
public function setCustomerGender($customerGender)
    {
        return $this->setData(OrderInterface::CUSTOMER_GENDER, $customerGender);
    }
    
        /**
         * setDiscountTaxCompensationAmount method
         *
         * @param $amount
         * @return void
         */
public function setDiscountTaxCompensationAmount($amount)
    {
        return $this->setData(OrderInterface::DISCOUNT_TAX_COMPENSATION_AMOUNT, $amount);
    }
    
        /**
         * setBaseDiscountTaxCompensationAmount method
         *
         * @param $amount
         * @return void
         */
public function setBaseDiscountTaxCompensationAmount($amount)
    {
        return $this->setData(OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_AMOUNT, $amount);
    }
    
        /**
         * setShippingDiscountTaxCompensationAmount method
         *
         * @param $amount
         * @return void
         */
public function setShippingDiscountTaxCompensationAmount($amount)
    {
        return $this->setData(OrderInterface::SHIPPING_DISCOUNT_TAX_COMPENSATION_AMOUNT, $amount);
    }
    
        /**
         * setBaseShippingDiscountTaxCompensationAmnt method
         *
         * @param $amnt
         * @return void
         */
public function setBaseShippingDiscountTaxCompensationAmnt($amnt)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_DISCOUNT_TAX_COMPENSATION_AMNT, $amnt);
    }
    
        /**
         * setDiscountTaxCompensationInvoiced method
         *
         * @param $discountTaxCompensationInvoiced
         * @return void
         */
public function setDiscountTaxCompensationInvoiced($discountTaxCompensationInvoiced)
    {
        return $this->setData(OrderInterface::DISCOUNT_TAX_COMPENSATION_INVOICED, $discountTaxCompensationInvoiced);
    }
    
        /**
         * setBaseDiscountTaxCompensationInvoiced method
         *
         * @param $baseDiscountTaxCompensationInvoiced
         * @return void
         */
public function setBaseDiscountTaxCompensationInvoiced($baseDiscountTaxCompensationInvoiced)
    {
        return $this->setData(
            OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_INVOICED,
            $baseDiscountTaxCompensationInvoiced
        );
    }
    
        /**
         * setDiscountTaxCompensationRefunded method
         *
         * @param $discountTaxCompensationRefunded
         * @return void
         */
public function setDiscountTaxCompensationRefunded($discountTaxCompensationRefunded)
    {
        return $this->setData(
            OrderInterface::DISCOUNT_TAX_COMPENSATION_REFUNDED,
            $discountTaxCompensationRefunded
        );
    }
    
        /**
         * setBaseDiscountTaxCompensationRefunded method
         *
         * @param $baseDiscountTaxCompensationRefunded
         * @return void
         */
public function setBaseDiscountTaxCompensationRefunded($baseDiscountTaxCompensationRefunded)
    {
        return $this->setData(
            OrderInterface::BASE_DISCOUNT_TAX_COMPENSATION_REFUNDED,
            $baseDiscountTaxCompensationRefunded
        );
    }
    
        /**
         * setShippingInclTax method
         *
         * @param $amount
         * @return void
         */
public function setShippingInclTax($amount)
    {
        return $this->setData(OrderInterface::SHIPPING_INCL_TAX, $amount);
    }
    
        /**
         * setBaseShippingInclTax method
         *
         * @param $amount
         * @return void
         */
public function setBaseShippingInclTax($amount)
    {
        return $this->setData(OrderInterface::BASE_SHIPPING_INCL_TAX, $amount);
    }
    
        /**
         * setShippingMethod method
         *
         * @param $shippingMethod
         * @return void
         */
public function setShippingMethod($shippingMethod)
    {
        return $this->setData('shipping_method', $shippingMethod);
    }
}
