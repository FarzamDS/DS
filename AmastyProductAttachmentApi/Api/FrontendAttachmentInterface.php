/**
 * FrontendAttachmentInterface.php
 */

<?php
namespace DS\AmastyProductAttachmentApi\Api;
interface FrontendAttachmentInterface
{
    
        /**
         * getByProductId method
         *
         * @param $productId
         * @param $extraUrlParams = []
         * @param $includeInOrderOnly = false
         * @param $amastyCustomerGroup = 0
         * @return void
         */
public function getByProductId(
        $productId,
        $extraUrlParams = [],
        $includeInOrderOnly = false,
        $amastyCustomerGroup = 0
    ); // Set variable value
}
