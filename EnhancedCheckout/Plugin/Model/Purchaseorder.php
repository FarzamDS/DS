/**
 * Purchaseorder.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Plugin\Model;

    /**
     * Purchaseorder class
     */
class Purchaseorder
{
    
        /**
         * aroundvalidate method
         *
         * @param $subject
         * @param $proceed
         * @return void
         */
public function aroundvalidate($subject, $proceed)
    {
        if (empty($subject->getInfoInstance()->getPoNumber())) {
            return $this;
        }
        return $this;
    }
}
