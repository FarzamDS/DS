/**
 * ResponseInterface.php
 */

<?php
namespace DS\CustomApi\Api\Data;
interface ResponseInterface
{
    const CODE = 'code';
    const MESSAGE = 'message';
    
        /**
         * setCode method
         *
         * @param $code
         * @return void
         */
public function setCode($code);
    
        /**
         * getCode method
         * @return void
         */
public function getCode();
    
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
