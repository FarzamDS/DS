/**
 * ResponseData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomApi\Model;
use Magento\Framework\Model\AbstractModel;
use DS\CustomApi\Api\Data\ResponseInterface;

    /**
     * ResponseData class
     *
     * @extends AbstractModel
     * @implements ResponseInterface
     */
class ResponseData extends AbstractModel implements ResponseInterface
{
    
        /**
         * setCode method
         *
         * @param $code
         * @return void
         */
public function setCode($code)
    {
        return $this->setData(ResponseInterface::CODE, $code);
    }
    
        /**
         * getCode method
         * @return void
         */
public function getCode()
    {
        return $this->getData(ResponseInterface::CODE);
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
