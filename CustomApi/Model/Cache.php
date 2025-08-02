/**
 * Cache.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomApi\Model;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Exception\ValidatorException;
use Magento\Framework\App\Cache\TypeListInterface;
use DS\CustomApi\Api\Data\ResponseInterface;
use DS\CustomApi\Api\CacheInterface;

    /**
     * Cache class
     * @implements CacheInterface
     */
class Cache implements CacheInterface
{
    protected $response;
    protected $cacheTypeList;
    
        /**
         * __construct method
         *
         * @param ResponseInterface $response
         * @param TypeListInterface $cacheTypeList
         * @return void
         */
public function __construct(
        ResponseInterface $response,
        TypeListInterface $cacheTypeList
    ) {
        $this->response = $response;
        $this->cacheTypeList = $cacheTypeList;
    }
    
        /**
         * clean method
         * @return void
         */
public function clean()
    {
        $remainCache = $this->cacheTypeList->getInvalidated(); // Set variable value
        if ($remainCache)
        { // Check condition
            foreach ($remainCache as $key => $value)
            { // Iterate through items
                $this->cacheTypeList->cleanType($key); // Set variable value
            }
            $this->response->setCode("200");
            $this->response->setMessage("Cache clean successfully");
        } else {
            $this->response->setCode('300');
            $this->response->setMessage('Already cleaned cache.');
        }
        return $this->response;
    }
}
