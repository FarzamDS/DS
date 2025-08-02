/**
 * CacheInterface.php
 */

<?php
namespace DS\CustomApi\Api;
use DS\CustomApi\Api\Data\ResponceInterface;
interface CacheInterface
{
    
        /**
         * clean method
         * @return void
         */
public function clean();
}
