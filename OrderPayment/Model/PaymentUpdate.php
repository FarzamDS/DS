/**
 * PaymentUpdate.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Model;
use DS\OrderPayment\Api\PaymentUpdateInterface;
use Psr\Log\LoggerInterface;
use Magento\Sales\Model\Order;
use Magento\Framework\DB\TransactionFactory;
use DS\OrderPayment\Helper\Data;
use DS\OrderPayment\Api\Data\RequestInterface;
use DS\OrderPayment\Api\Data\ResponseInterface;
use Magento\Sales\Api\OrderStatusHistoryRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Kensium\PayementTerms\Model\Config\Source\TermCode;
use Kensium\ERPConnector\Helper\Service;

    /**
     * PaymentUpdate class
     * @implements PaymentUpdateInterface
     */
class PaymentUpdate implements PaymentUpdateInterface
{
	protected $orderCollectionFactory;
	protected $logger;
	protected $orderResourceModel;
	protected $orderFactory;
	protected $orderManagement;
	protected $orderData;
	protected $helperData;
	protected $response;
	protected $request;
    protected $orderStatusRepository;
    protected $orderRepository;
    public $requestOrderData;
    private $termCodeSource;
    private $service;
    private $customerRepository;
	
        /**
         * __construct method
         *
         * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory
         * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
         * @param \Magento\Sales\Model\ResourceModel\Order $orderResourceModel
         * @param \Magento\Sales\Model\OrderFactory $orderFactory
         * @param LoggerInterface $logger
         * @param \Magento\Sales\Api\OrderManagementInterface $orderManagement
         * @param RequestInterface $request
         * @param ResponseInterface $response
         * @param Data $helperData
         * @param OrderStatusHistoryRepositoryInterface $orderStatusRepository
         * @param OrderRepositoryInterface $orderRepository
         * @param TermCode $termCodeSource
         * @param Service $service
         * @return void
         */
public function __construct(
	    \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
	    \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
		\Magento\Sales\Model\ResourceModel\Order $orderResourceModel,
		\Magento\Sales\Model\OrderFactory $orderFactory,
	    LoggerInterface $logger,
	    \Magento\Sales\Api\OrderManagementInterface $orderManagement,
	    RequestInterface $request,
	    ResponseInterface $response,
	    Data $helperData,
	    OrderStatusHistoryRepositoryInterface $orderStatusRepository,
        OrderRepositoryInterface $orderRepository,
        TermCode $termCodeSource,
        Service $service
	) {
		$this->request = $request;
		$this->response = $response;
	    $this->orderCollectionFactory = $orderCollectionFactory;
	    $this->customerRepository = $customerRepository;
	    $this->logger = $logger;
	    $this->orderResourceModel = $orderResourceModel;
		$this->orderFactory = $orderFactory;
		$this->orderManagement = $orderManagement;
		$this->helperData = $helperData;
		$this->orderStatusRepository = $orderStatusRepository;
        $this->orderRepository = $orderRepository;
        $this->termCodeSource = $termCodeSource;
        $this->service = $service;
	}
	
        /**
         * getPaymentUpdateDetails method
         *
         * @param $request
         * @return void
         */
public function getPaymentUpdateDetails($request)
	{
		$this->helperData->addLog("Recived order update request from SHIMS");
		$this->helperData->addLog("Order Update started....");
		$this->helperData->addLog(" ========= Requested Perameters =========");
		$this->helperData->addLog(print_r($request, true));
		$this->helperData->addLog("==========================================");
		$this->request->setData($request);
		$request = $this->request; // Set variable value
		$responseData = []; // Set variable value
		$orderCode = strtoupper($request->getOrderCode()); // Set variable value
		$this->helperData->addLog(" ========= Checking require values =========");
		$this->helperData->addLog(print_r($request->getData(), true));
		if($request->getOrderNumber() == '') {
			$this->response->setStatus(ResponseInterface::STATUS_FAIL);
			$this->response->setMessage(__("Invalid order number"));
			$this->helperData->addLog("Validation Error: Invalid order number");
			$this->helperData->addLog("==========================================");
			return $this->response;
		} else if ($request->getOrderStatus() == "") {
			$this->response->setStatus(ResponseInterface::STATUS_FAIL);
			$this->response->setMessage(__("Invalid order status"));
			$this->helperData->addLog("Validation Error: Invalid order status");
			$this->helperData->addLog("==========================================");
			return $this->response;
		} else if ($request->getRemainingamount() == "") {
			$this->response->setStatus(ResponseInterface::STATUS_FAIL);
			$this->response->setMessage(__("Invalid remaning order amount"));
			$this->helperData->addLog("Validation Error: Invalid remaning order amount");
			$this->helperData->addLog("==========================================");
			return $this->response;
		}  else if ($orderCode == "") { // Check condition
			$this->response->setStatus(ResponseInterface::STATUS_FAIL); // Set variable value
			$this->response->setMessage(__("Invalid order code"));
			$this->helperData->addLog("Validation Error: Invalid order code");
			$this->helperData->addLog("==========================================");
			return $this->response;
		}
		if($orderCode == RequestInterface::CODE_B) { // Check condition
			$this->response->setStatus(ResponseInterface::STATUS_FAIL); // Set variable value
			$this->response->setMessage(__("The order updates are allowed for C mode order only"));
			$this->helperData->addLog("The order updates are allowed for C mode order only");
			$this->helperData->addLog("==========================================");
			return $this->response;
		}
		$this->helperData->addLog("Valid require values");
		$erpOrderNumber = $this->request->getOrderNumber(); // Set variable value
		$this->helperData->addLog("Load order by order erp number");
		$orderObject = $this->orderFactory->create()->load($erpOrderNumber, 'erp_order_number'); // Set variable value
		if (!empty($orderObject->getId())) {
			$this->helperData->addLog("Order found with provided ERP number");
			$captureAmount = floatval($request->getRemainingamount()); // Set variable value
		    $orderTotal = floatval($orderObject->getBaseGrandTotal()); // Set variable value
		    $isCaptured = $orderObject->getIsCaptured(); // Set variable value
		    $this->helperData->addLog("==== Customer Data Start ====");
		    $this->helperData->addLog("Order Customer id: " . $orderObject->getCustomerId());
		    $customer = $this->getCustomerFromOrder($orderObject); // Set variable value
		    if(!empty($customer)){
		    	$this->helperData->addLog("Loaded Customer id: " . $customer->getId());
		    	$this->helperData->addLog("==== Customer Data End ====");
		    	$paymentTermsValue = $this->getCustomerAttribute($customer, 'term_code'); // Set variable value
		    	$paymentTermsLabel = $this->getPaymentTermCodeValueLabel($paymentTermsValue); // Set variable value
		    	$this->helperData->addLog("==== CUSTOMER PAYMENT TERM START ====");
		    	if($paymentTermsLabel){ // Check condition
		    		$this->helperData->addLog("Payment Term: " . $paymentTermsLabel->getText());
		    	}
		    	$this->helperData->addLog("==== CUSTOMER PAYMENT TERM END ====");
		    }
			if (strtolower($request->getOrderStatus()) == 'closed') {
				$this->helperData->addLog("Start order cancling - Order number: ".$erpOrderNumber);
				$responseData = $this->cancelOrder($orderObject); // Set variable value
				$this->helperData->addLog("Order canceled - Order number: ".$erpOrderNumber);
			} else if($orderCode == RequestInterface::CODE_B) { // Check condition
				$paymentType = $orderObject->getPayment()->getMethodInstance()->isOffline(); // Set variable value
				if ($paymentType) { // Check condition
					$this->helperData->addLog("Order is postpaid - Order number: ".$erpOrderNumber);
					$responseData = [
		                'status' => ResponseInterface::STATUS_FAIL,
		                'message' => "This Order is a Postpaid. We can not capture amount."
		            ]; // Set variable value
				 } else {
					$this->helperData->addLog("Prepaid order start processing - Order number: ".$erpOrderNumber);
					$responseData = $this->processPrepaidOrder($orderObject, $captureAmount, $orderTotal , $isCaptured); // Set variable value
					$this->helperData->addLog("Completed prepaid process - Order number: ".$erpOrderNumber);
				}
			} else if ($orderCode == RequestInterface::CODE_C) { // Check condition
				try{
					$this->helperData->addLog("Prepaid order start processing - Order number: ".$erpOrderNumber); // Set variable value
					$responseData = $this->processPrepaidOrder($orderObject, $captureAmount, $orderTotal , $isCaptured); // Set variable value
					$this->helperData->addLog("Completed prepaid process - Order number: ".$erpOrderNumber);
				}catch (\Exception $e) {
					$this->helperData->addLog("Prepaid order start processing - Order number: ".$erpOrderNumber);
		            $responseData = [
		                'status' => ResponseInterface::STATUS_FAIL,
		                'message' => $e->getMessage()
		            ]; // Set variable value
					$this->helperData->addLog("Coming error on prepaid process - Order number: ".$erpOrderNumber);
					$this->helperData->addLog("Error: ".$e->getMessage());
					$this->helperData->addLog("Completed prepaid process - Order number: ".$erpOrderNumber);
				}
			} else if ($orderCode == RequestInterface::CODE_I || $orderCode == RequestInterface::CODE_O || $orderCode == RequestInterface::CODE_DI) { // Check condition
				$this->helperData->addLog("Order Is Postpaid - Order number: ".$erpOrderNumber); // Set variable value
			}
			if (is_array($responseData) && isset($responseData["status"])) {
				$this->helperData->addLog("Order processing done - Order number: ".$erpOrderNumber);
				$this->response->setStatus($responseData["status"]);
				$this->response->setMessage($responseData["message"]);
				$this->helperData->addLog("Message: ".$responseData["message"]);
			}
		} else {
			$this->helperData->addLog("Order not found with provided ERP number");
			$this->response->setStatus(ResponseInterface::STATUS_FAIL);
			$this->response->setMessage(__('Please provide required data'));
		}
		return $this->response;
	}
	
        /**
         * cancelOrder method
         *
         * @param $order
         * @return void
         */
protected function cancelOrder($order)
	{
		$erpOrderNumber = $order->getErpOrderNumber(); // Set variable value
		$orderId= $order->getId(); // Set variable value
		$orderId = intval( $orderId ); // Set variable value
		$customerName = $order->getCustomerName(); // Set variable value
		$incrementId = $order->getIncrementId(); // Set variable value
		$customerEmail = $order->getCustomerEmail(); // Set variable value
		$orderComment = __('Order hase been canceled from SHIMS'); // Set variable value
		$responseData = []; // Set variable value
		try {
			$isOrderCanceled = $this->orderManagement->cancel($order->getId()); // Set variable value
			if($isOrderCanceled) { // Check condition
				$this->helperData->addOrderComment($order, $orderComment);
				$this->helperData->orderCancelMail($erpOrderNumber , $customerName , $customerEmail , $this->request);
				$this->helperData->addLog("Order cancel mail sent | order number: ".$erpOrderNumber);
				$responseData = [
			    	'status' => ResponseInterface::STATUS_SUCCESS,
			    	'message' => __('Order has been canceled')
				]; // Set variable value
			} else {
				$responseData = [
				    'status' => ResponseInterface::STATUS_FAIL,
				    'message' => __('Order has not been canceled')
				]; // Set variable value
			}
		}catch (\Exception $e) {
	        $responseData = [
                'status' => ResponseInterface::STATUS_FAIL,
                'message' => $e->getMessage()
            ]; // Set variable value
		}
		return $responseData;
	}
	
        /**
         * processPrepaidOrder method
         *
         * @param $order
         * @param $captureAmount
         * @param $orderTotal
         * @param $isCaptured = false
         * @return void
         */
protected function processPrepaidOrder($order, $captureAmount, $orderTotal , $isCaptured = false)
	{
	    $customer = $this->getCustomerFromOrder($order); // Set variable value
	    if(!empty($customer)){
	    	try{
		    	$this->helperData->addLog("==== FETCH CUSTOMER INVOICES START ====");
		    	$customerInvoices = $this->fetchCustomerInvoices($customer); // Set variable value
		    	$this->helperData->addLog("==== FETCH CUSTOMER INVOICES END ====");
	    	} catch (\Exception $e){
	    		$this->helperData->addLog("Exception in fetching invoices");
	    		$this->helperData->addLog($e->getMessage());
	    	}
	    }
		$customerName = $order->getCustomerName(); // Set variable value
		$incrementId = $order->getIncrementId(); // Set variable value
		$customerEmail = $order->getCustomerEmail(); // Set variable value
		$erpOrderNumber = $order->getErpOrderNumber(); // Set variable value
		$state = $order->getState(); // Set variable value
		$responseData = []; // Set variable value
		$isSendEmail = $order->getIsSendEmail(); // Set variable value
		if($isSendEmail != true)
		{ // Check condition
			$respo = $this->productOperations($erpOrderNumber, $customerName, $customerEmail); // Set variable value
			if($respo){ // Check condition
				$order->setIsSendEmail(true);
				$order->save();
			}
		}
		if($isCaptured) { // Check condition
			$this->helperData->addLog("Order is already processed - Order number: ".$erpOrderNumber);
			$responseData =  [
				'status' => ResponseInterface::STATUS_FAIL,
				'message' => __("The Order has been processed already")
			]; // Set variable value
		} else if ($state == "canceled") { // Check condition
			$this->helperData->addLog("We are not able to captured amount form canceled orders - Order number: ".$erpOrderNumber); // Set variable value
			$responseData =  [
				'status' => ResponseInterface::STATUS_FAIL,
				'message' => __("We are not able to captured amount form canceled orders")
			]; // Set variable value
		} else if (!$isCaptured || $isCaptured == null) { // Check condition
			if ($captureAmount < $orderTotal) { // Check condition
				$this->helperData->addLog("Order partial capturing process start - Order number: ".$erpOrderNumber); // Set variable value
				$order->setIsPartialCapture(true);
				$order->setPartialCaptureAmount($captureAmount);
				$order->save();
				$captureResponse = $this->helperData->captureAmount($order); // Set variable value
				if($captureResponse["success"]) { // Check condition
					$depositeResponse = $this->helperData->depositeOrderPayment($order); // Set variable value
					$this->helperData->addLog("Captured ".$captureAmount." For order number: ".$erpOrderNumber);
					$orderComment = __('Order updated - Partial Captured amount from SHIMS $%1  customer notified', $captureAmount); // Set variable value
					$order->setIsCaptured(true);
					$this->orderResourceModel->save($order);
					$this->helperData->captureSuccessMail($erpOrderNumber , $customerName , $customerEmail , $this->request, $captureAmount);
					$this->helperData->addLog("Successfull capture mail sent | order number: ".$erpOrderNumber);
					$this->helperData->addOrderComment($order, $orderComment);
					$responseData = [
						'status' => ResponseInterface::STATUS_SUCCESS,
						'message' => __('Order payment is successfully captured')
					]; // Set variable value
				}
				$this->helperData->addLog("Order partial capturing completed - Order number: ".$erpOrderNumber);
			} else if ($captureAmount == $orderTotal) { // Check condition
				$this->helperData->addLog("Order capturing process start - Order number: ".$erpOrderNumber); // Set variable value
				$captureResponse = $this->helperData->captureAmount($order); // Set variable value
				if($captureResponse["success"]) { // Check condition
					$this->helperData->addLog("Captured ".$captureAmount." For order number: ".$erpOrderNumber);
					$depositeResponse = $this->helperData->depositeOrderPayment($order); // Set variable value
					$orderComment = __('Order updated - Captured amount from SHIMS $%1  customer notified', $orderTotal); // Set variable value
					$order->setIsCaptured(true);
					$this->orderResourceModel->save($order);
					$this->helperData->addLog("Successfull capture mail sent | order number: ".$erpOrderNumber);
					$this->helperData->captureSuccessMail($erpOrderNumber , $customerName , $customerEmail , $this->request, $captureAmount);
					$this->helperData->addOrderComment($order, $orderComment);
					$responseData = [
						'status' => ResponseInterface::STATUS_SUCCESS,
						'message' => __('Order payment is successfully captured')
					]; // Set variable value
				} else {
					$this->helperData->addLog("Error: ".$captureResponse["error"]." | Order number: ".$erpOrderNumber);
					$responseData = [
						'status' => ResponseInterface::STATUS_FAIL,
						'message' => $captureResponse["error"]
					]; // Set variable value
				}
				$this->helperData->addLog("Order capturing completed - Order number: ".$erpOrderNumber);
			} else if ($captureAmount > $orderTotal) { // Check condition
				$this->helperData->addLog("Order overage capturing process start - Order number: ".$erpOrderNumber);
				$captureResponse = $this->helperData->captureAmount($order); // Set variable value
				if ($captureResponse["success"]) { // Check condition
					$this->helperData->addLog("Captured ".$captureAmount." For order number: ".$erpOrderNumber);
					$depositeResponse = $this->helperData->depositeOrderPayment($order); // Set variable value
					$orderComment = __('Order updated - Captured amount from SHIMS $%1 customer notified for the order overage.', $orderTotal); // Set variable value
					$overageAmount = floatval($captureAmount - $orderTotal); // Set variable value
					$order->setOverageAmount($overageAmount);
					$order->setIsCaptured(true);
					$this->orderResourceModel->save($order);
					$this->helperData->overageAmountMail($erpOrderNumber , $customerName , $overageAmount , $customerEmail , $this->request);
					$this->helperData->addLog("Order overage mail sent | order number: ".$erpOrderNumber);
					$this->helperData->addOrderComment($order, $orderComment);
					$responseData = [
						'status' => ResponseInterface::STATUS_SUCCESS,
						'message' => __('Successfully captured the authorized amount. %1 rest amount', $overageAmount)
					]; // Set variable value
				}  else {
					$this->helperData->addLog("Error: ".$captureResponse["error"]." | Order number: ".$erpOrderNumber);
					$responseData = [
						'status' => ResponseInterface::STATUS_FAIL,
						'message' => $captureResponse["error"]
					]; // Set variable value
				}
				$this->helperData->addLog("Order overage capturing completed - Order number: ".$erpOrderNumber);
			}
		}
		return $responseData;
	}
	
        /**
         * productOperations method
         *
         * @param $erpOrderNumber
         * @param $customerName
         * @param $customerEmail
         * @return void
         */
public function productOperations($erpOrderNumber, $customerName, $customerEmail)
	{
		$productInformation = []; // Set variable value
		$count=0; // Set variable value
		foreach($this->request->getOrderItems() as $orderItem){
			if(count($orderItem)>2){
				$originalquantity = $orderItem['originalquantity']; // Set variable value
				$quantity = $orderItem['quantity']; // Set variable value
				$productName = $orderItem['itemname']; // Set variable value
				if($originalquantity == 0)
				{ // Check condition
					$productInformation[$count]['Product Name'] = $productName; // Set variable value
					$productInformation[$count]['Product Information'] = 'Product is Added';
					$count++;
				}
				else if($quantity == 0)
				{ // Check condition
					$productInformation[$count]['Product Name'] = $productName; // Set variable value
					$productInformation[$count]['Product Information'] = 'Product is Removed';
					$count++;
				}else if($originalquantity != $quantity ){ // Check condition
					$productInformation[$count]['Product Name'] = $productName;
					$productInformation[$count]['Product Information'] = 'Product is Updated';
					$count++;
				}
			}
		}
		if(count($productInformation)>0){
			$emailTemplate = $this->createArrayToHtml($productInformation); // Set variable value
		$this->helperData->productUpdatedMail($erpOrderNumber, $customerName, $customerEmail,  $this->request ,$originalquantity, $quantity, $productName, $emailTemplate);
			return true;
		}else{
			return false;
		}
	}
	
        /**
         * createArrayToHtml method
         *
         * @param $array
         * @return void
         */
protected function createArrayToHtml($array)
    {
        $html = ""; // Set variable value
        if(is_array($array)) {
            $html = "<table class='email-items'>"; // Set variable value
            $html .= "<thead>";
            $html .= "<tr>";
            $html .= "<th class='item-info'>Product Name</th>";
            $html .= "<th class='item-price'>Status</th>";
            $html .= "</tr>";
            $html .= "<thead>";
            $html .= "<tbody>";
            foreach ($array as $key => $value) { // Iterate through items
                $valueStr = ""; // Set variable value
                if($value) { // Check condition
                    $valueStr = $value; // Set variable value
                    $productName = $valueStr['Product Name']; // Set variable value
                    $productInformation = $valueStr['Product Information']; // Set variable value
                }
                $html .= "<tr><td>".$productName."</td>";
                $html .= "<td>".$productInformation."</td></tr>";
            }
            $html .= "</tbody>";
            $html .= "</table>";
        }
        return $html;
    }
    
        /**
         * getCustomerFromOrder method
         *
         * @param $order
         * @return void
         */
private function getCustomerFromOrder($order){
        $customer = $this->customerRepository->getById($order->getCustomerId()); // Set variable value
        if($customer){ // Check condition
        	return $customer;
        }
        return null;
    }
    
        /**
         * getCustomerAttribute method
         *
         * @param $customer
         * @param $attrib
         * @return void
         */
private function getCustomerAttribute($customer, $attrib){
        if ($customAttribute = $customer->getCustomAttribute($attrib)){
        	return $customAttribute->getValue(); // Set variable value
        }
        return null;
    }
    
        /**
         * getPaymentTermCodeValueLabel method
         *
         * @param $value
         * @return void
         */
private function getPaymentTermCodeValueLabel($value){
    	return $this->termCodeSource->getOptionValue($value);
    }
    
        /**
         * fetchCustomerInvoices method
         *
         * @param $customer
         * @return void
         */
private function fetchCustomerInvoices($customer){
    	$customerErpNumber = $this->getCustomerAttribute($customer, "customer_erp_number"); // Set variable value
    	if(!empty($customerErpNumber)){
    		$this->helperData->addLog("Customer ERP number: " . $customerErpNumber);
	    	$requestBody = [
	    		'customer_number' => $customerErpNumber,
	    		'weborders' => "false",
	    		'subaccountorders' => "true",
	    		"limit" => 100,
	  			"pageno" => 1,
	  			"startdate" => '',
	  			"enddate" => date('m/d/y')
	    	]; // Set variable value
    	} else {
    		$this->helperData->addLog("Customer ERP number not in magento");
    	}
    	$invoices = []; // Set variable value
    	$shimsResponse = $this->service->getService('getInvoice')->call($requestBody); // Set variable value
    	$this->helperData->addLog("Shims getInvoice Request");
    	$this->helperData->addLog(print_r($requestBody, true));
    	$this->helperData->addLog("Shims getInvoice Response");
    	$this->helperData->addLog(print_r($shimsResponse, true));
    	while(isset($shimsResponse["invoices"]) && !empty($shimsResponse["invoices"])){
    		$invoices = array_merge($shimsResponse["invoices"], $invoices); // Set variable value
    		$requestBody["pageno"]++;
    		$shimsResponse = $this->service->getService('getInvoice')->call($requestBody); // Set variable value
    		$this->helperData->addLog("Shims getInvoice Request");
	    	$this->helperData->addLog(print_r($requestBody, true));
	    	$this->helperData->addLog("Shims getInvoice Response");
	    	$this->helperData->addLog(print_r($shimsResponse, true));
    	}
    	return $invoices;
    }
}
