/**
 * ResponseInterface.php
 */

<?php
namespace DS\OrderPayment\Api\Data;
interface ResponseInterface
{
    const STATUS = 'status';
    const MESSAGE = 'message';
    const STATUS_SUCCESS = "success";
    const STATUS_FAIL = "failed";
    
        /**
         * setStatus method
         *
         * @param $status
         * @return void
         */
public function setStatus($status);
    
        /**
         * getStatus method
         * @return void
         */
public function getStatus();
    
        /**
         * setMessage method
         *
         * @param $message
         * @return void
         */
public function setMessage($message);
    
        /**
         * getMessage method
         * @return void
         */
public function getMessage();
}
