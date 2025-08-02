/**
 * Response.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Model;
use Magento\Framework\Model\AbstractModel;
use DS\OrderPayment\Api\Data\ResponseInterface;

    /**
     * Response class
     *
     * @extends AbstractModel
     * @implements ResponseInterface
     */
class Response extends AbstractModel implements ResponseInterface
{
    
        /**
         * setStatus method
         *
         * @param $status
         * @return void
         */
public function setStatus($status)
    {
        return $this->setData(ResponseInterface::STATUS, $status);
    }
    
        /**
         * getStatus method
         * @return void
         */
public function getStatus()
    {
        return $this->getData(ResponseInterface::STATUS);
    }
    
        /**
         * setMessage method
         *
         * @param $message
         * @return void
         */
public function setMessage($message)
    {
        return $this->setData(ResponseInterface::MESSAGE, $message);
    }
    
        /**
         * getMessage method
         * @return void
         */
public function getMessage()
    {
        return $this->getData(ResponseInterface::MESSAGE);
    }
}
