/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Adminhtml\Index;
use Magento\Customer\Controller\Adminhtml\Index as AdminHtmlIndex;

    /**
     * Index class
     *
     * @extends AdminHtmlIndex
     */
class Index extends AdminHtmlIndex
{
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->initCurrentCustomer();
        $resultLayout = $this->resultLayoutFactory->create(); // Set variable value
        return $resultLayout;
    }
}
