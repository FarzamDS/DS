/**
 * PaymentUpdateInterface.php
 */

<?php
namespace DS\OrderPayment\Api;
use DS\OrderPayment\Api\Data\RequestInterface;
use DS\OrderPayment\Api\Data\ResponseInterface;
interface PaymentUpdateInterface 
{
	
        /**
         * getPaymentUpdateDetails method
         *
         * @param $request
         * @return void
         */
public function getPaymentUpdateDetails($request);
}